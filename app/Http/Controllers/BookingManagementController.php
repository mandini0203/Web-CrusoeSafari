<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingManagementController extends Controller
{
    /**
     * Display bookings for both customers and park staff
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Check if user has permission to view bookings
        if (!$user->hasAnyRole(['customer', 'park_staff'])) {
            abort(403, 'Unauthorized access');
        }

        $query = Booking::with(['package', 'customer', 'paymentTransactions']);

        // Filter bookings based on user role
        if ($user->hasRole('customer')) {
            // Customers see only their own bookings
            $query->where('customer_user_id', $user->id);
        } elseif ($user->hasRole('park_staff')) {
            // Park staff see bookings for their packages only
            $staffPackageIds = Package::where('park_staff_user_id', $user->id)->pluck('id');
            $query->whereIn('package_id', $staffPackageIds);
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                  ->orWhere('contact_name', 'like', "%{$search}%")
                  ->orWhere('contact_email', 'like', "%{$search}%")
                  ->orWhereHas('package', function($packageQuery) use ($search) {
                      $packageQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Order by latest bookings first
        $bookings = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get statistics for the current user
        $stats = $this->getBookingStats($user);

        return view('bookings.manage', compact('bookings', 'stats'));
    }

    /**
     * Show booking details
     */
    public function show(Booking $booking)
    {
        $user = Auth::user();
        
        // Check authorization
        if ($user->hasRole('customer') && $booking->customer_user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        } elseif ($user->hasRole('park_staff') && $booking->package->park_staff_user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        // Load relationships
        $booking->load(['package', 'customer', 'paymentTransactions']);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Cancel/Delete booking (Customer only)
     */
    public function destroy(Booking $booking)
    {
        $user = Auth::user();
        
        // Only customers can delete their own bookings
        if (!$user->hasRole('customer') || $booking->customer_user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        // Check if booking can be cancelled
        if ($booking->status === 'completed') {
            return back()->withErrors(['error' => 'Cannot cancel completed bookings.']);
        }

        if ($booking->payment_status === 'paid' && $booking->booking_date->isPast()) {
            return back()->withErrors(['error' => 'Cannot cancel past bookings that have been paid.']);
        }

        DB::beginTransaction();
        try {
            // Update booking status instead of deleting
            $booking->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => 'Customer cancelled'
            ]);

            // If payment was made, mark for refund (you can implement refund logic here)
            if ($booking->payment_status === 'paid') {
                // You can add refund logic here using Stripe refunds
                // For now, just mark as refund_pending
                $booking->update(['payment_status' => 'refund_pending']);
            }

            DB::commit();

            return redirect()->route('bookings.manage')
                ->with('success', 'Booking cancelled successfully. Booking reference: ' . $booking->booking_reference);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Booking cancellation failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to cancel booking. Please try again.']);
        }
    }

    /**
     * Update booking status (Park Staff only)
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $user = Auth::user();
        
        // Only park staff can update booking status
        if (!$user->hasRole('park_staff') || $booking->package->park_staff_user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'staff_notes' => 'nullable|string|max:1000'
        ]);

        try {
            $booking->update([
                'status' => $request->status,
                'staff_notes' => $request->staff_notes,
                'updated_by_staff' => $user->id,
                'status_updated_at' => now()
            ]);

            return back()->with('success', 'Booking status updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Booking status update failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update booking status.']);
        }
    }

    /**
     * Get booking statistics based on user role
     */
    private function getBookingStats($user)
    {
        $query = Booking::query();

        if ($user->hasRole('customer')) {
            $query->where('customer_user_id', $user->id);
        } elseif ($user->hasRole('park_staff')) {
            $staffPackageIds = Package::where('park_staff_user_id', $user->id)->pluck('id');
            $query->whereIn('package_id', $staffPackageIds);
        }

        return [
            'total' => $query->count(),
            'confirmed' => $query->where('status', 'confirmed')->count(),
            'pending' => $query->where('status', 'pending')->count(),
            'completed' => $query->where('status', 'completed')->count(),
            'cancelled' => $query->where('status', 'cancelled')->count(),
            'paid' => $query->where('payment_status', 'paid')->count(),
            'total_revenue' => $query->where('payment_status', 'paid')->sum('total_amount'),
        ];
    }

    /**
     * Export bookings to CSV (Park Staff only)
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->hasRole('park_staff')) {
            abort(403, 'Unauthorized access');
        }

        $staffPackageIds = Package::where('park_staff_user_id', $user->id)->pluck('id');
        $bookings = Booking::with(['package', 'customer'])
            ->whereIn('package_id', $staffPackageIds)
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'bookings_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($bookings) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'Booking Reference',
                'Customer Name',
                'Customer Email',
                'Package Name',
                'Booking Date',
                'Participants',
                'Total Amount',
                'Status',
                'Payment Status',
                'Created Date'
            ]);

            // CSV Data
            foreach ($bookings as $booking) {
                fputcsv($file, [
                    $booking->booking_reference,
                    $booking->contact_name,
                    $booking->contact_email,
                    $booking->package->name,
                    $booking->booking_date->format('Y-m-d'),
                    $booking->number_of_participants,
                    $booking->total_amount,
                    ucfirst($booking->status),
                    ucfirst($booking->payment_status),
                    $booking->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}