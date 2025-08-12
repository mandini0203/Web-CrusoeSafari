<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use App\Models\ParkStaff;
use App\Models\Package;
use App\Models\Booking;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    // Remove the constructor middleware - we'll handle it in routes

    public function index()
    {
        // Get dashboard statistics
        $stats = [
            'total_users' => User::count(),
            'customers' => Customer::count(),
            'park_staff' => ParkStaff::count(),
            'packages' => Package::count(),
            'bookings' => Booking::count(),
            'gallery_images' => GalleryImage::count(),
            'total_revenue' => Booking::where('payment_status', 'paid')->sum('total_amount'),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
        ];

        // Recent activities
        $recentBookings = Booking::with(['customer', 'package.parkStaff'])
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['customer', 'park_staff']);
        })->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'recentUsers'));
    }

    public function users(Request $request)
    {
        $query = User::with(['roles', 'customer', 'parkStaff']);

        // Filter by role
        if ($request->filled('role')) {
            $query->whereHas('roles', function($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function packages(Request $request)
    {
        $query = Package::with(['parkStaff']);

        // Filter by park staff
        if ($request->filled('park_staff')) {
            $query->where('park_staff_user_id', $request->park_staff);
        }

        // Filter by status
        if ($request->filled('status')) {
            $status = $request->status === 'active' ? true : false;
            $query->where('is_active', $status);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $packages = $query->paginate(15);
        $parkStaff = ParkStaff::with('user')->get();

        return view('admin.packages', compact('packages', 'parkStaff'));
    }

    public function bookings(Request $request)
    {
        $query = Booking::with(['customer', 'package.parkStaff']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                  ->orWhere('contact_name', 'like', "%{$search}%")
                  ->orWhere('contact_email', 'like', "%{$search}%");
            });
        }

        $bookings = $query->latest()->paginate(15);

        return view('admin.bookings', compact('bookings'));
    }
}