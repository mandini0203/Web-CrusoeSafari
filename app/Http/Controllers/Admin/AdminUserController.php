<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ParkStaff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;

class AdminUserController extends Controller
{
    // Remove the constructor middleware - we'll handle it in routes

    public function createParkStaff()
    {
        return view('admin.create-park-staff');
    }

    public function storeParkStaff(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'park_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:20'],
        ]);

        DB::beginTransaction();
        try {
            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(), // Auto-verify admin created accounts
            ]);

            // Assign park staff role
            $user->assignRole('park_staff');

            // Create park staff profile
            ParkStaff::create([
                'user_id' => $user->id,
                'park_name' => $request->park_name,
                'contact_number' => $request->contact_number,
            ]);

            DB::commit();

            return redirect()->route('admin.users')
                ->with('success', 'Park Staff created successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to create park staff: ' . $e->getMessage()])->withInput();
        }
    }

    public function deleteParkStaff(User $user)
    {
        // Verify user is park staff
        if (!$user->hasRole('park_staff')) {
            return back()->withErrors(['error' => 'User is not park staff.']);
        }

        // Check if park staff has packages
        $hasPackages = $user->parkStaff && $user->parkStaff->packages()->exists();
        if ($hasPackages) {
            return back()->withErrors(['error' => 'Cannot delete park staff with existing packages.']);
        }

        DB::beginTransaction();
        try {
            // Delete park staff profile
            if ($user->parkStaff) {
                $user->parkStaff->delete();
            }

            // Delete user
            $user->delete();

            DB::commit();

            return back()->with('success', 'Park Staff deleted successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to delete park staff: ' . $e->getMessage()]);
        }
    }

    public function show(User $user)
    {
        $user->load(['roles', 'customer', 'parkStaff']);
        
        // Get user-specific data
        $userData = [];
        
        if ($user->hasRole('customer')) {
            $userData['bookings'] = $user->bookings()->with(['package'])->latest()->take(5)->get();
            $userData['total_bookings'] = $user->bookings()->count();
            $userData['total_spent'] = $user->bookings()->where('payment_status', 'paid')->sum('total_amount');
        }
        
        if ($user->hasRole('park_staff')) {
            $userData['packages'] = $user->parkStaff->packages ?? collect();
            $userData['total_packages'] = $userData['packages']->count();
            $userData['total_bookings'] = $user->parkStaff 
                ? $user->parkStaff->packages->sum(function($package) { 
                    return $package->bookings->count(); 
                }) : 0;
        }

        return view('admin.user-details', compact('user', 'userData'));
    }
}