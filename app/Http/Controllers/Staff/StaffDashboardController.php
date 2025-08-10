<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffDashboardController extends Controller
{
    public function index()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Check if user has park_staff role
        if ($user->role !== 'park_staff') {
            abort(403, 'Unauthorized access');
        }

        $staff = $user->parkStaff;
        
        // Check if staff record exists
        if (!$staff) {
            // Redirect to complete profile if staff record doesn't exist
            return redirect()->route('register')->with('error', 'Profile incomplete. Please complete your registration.');
        }
        
        return view('staff.dashboard', compact('user', 'staff'));
    }
}