<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\ParkStaff;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Check if user has customer role
        if ($user->role !== 'customer') {
            abort(403, 'Unauthorized access');
        }

        $customer = $user->customer;
        
        // Check if customer record exists
        if (!$customer) {
            // Create customer record if it doesn't exist
            $customer = $user->customer()->create([
                'name' => $user->name
            ]);
        }
        
        return view('customer.dashboard', compact('user', 'customer'));
    }

    public function safariTours()
    {
        // Check if user is authenticated and is customer
        if (!Auth::check() || Auth::user()->role !== 'customer') {
            abort(403, 'Unauthorized access');
        }

        $user = Auth::user();
        $customer = $user->customer;

        // Get all park staff with their park information
        $parkStaffUsers = User::where('role', 'park_staff')
            ->with('parkStaff')
            ->get();

        // Filter out users who don't have park staff records
        $availableParks = $parkStaffUsers->filter(function($user) {
            return $user->parkStaff !== null;
        });

        return view('customer.safari-tours', compact('user', 'customer', 'availableParks'));
    }
}