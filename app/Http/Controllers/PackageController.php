<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    /**
     * Display a listing of packages
     * Shows different views for staff vs customers
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        if ($user->hasRole('park_staff')) {
            // Staff view - show their packages
            $packages = Package::where('park_staff_user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
            $staff = $user->parkStaff;
            $customer = null;
            $selectedPark = null;
            
        } elseif ($user->hasRole('customer')) {
            // Customer view - show packages from selected park
            $parkUserId = $request->park_id;
            
            if (!$parkUserId) {
                return redirect()->route('customer.safari-tours')
                    ->withErrors(['error' => 'Please select a park first.']);
            }

            $selectedPark = User::where('id', $parkUserId)
                ->where('role', 'park_staff')
                ->with('parkStaff')
                ->first();

            if (!$selectedPark || !$selectedPark->parkStaff) {
                return redirect()->route('customer.safari-tours')
                    ->withErrors(['error' => 'Selected park not found.']);
            }

            $packages = Package::where('park_staff_user_id', $parkUserId)
                ->where('is_active', true)
                ->orderBy('price', 'asc')
                ->get();
            
            $customer = $user->customer;
            $staff = null;
            
        } else {
            abort(403, 'Unauthorized access');
        }

        return view('packages.index', compact('packages', 'staff', 'customer', 'selectedPark', 'user'));
    }

    /**
     * Show the form for creating a new package
     */
    public function create()
    {
        if (!Auth::check() || !Auth::user()->hasRole('park_staff')) {
            abort(403, 'Unauthorized access');
        }

        $staff = Auth::user()->parkStaff;
        
        if (!$staff) {
            abort(404, 'Staff information not found.');
        }
        
        return view('packages.create', compact('staff'));
    }

    /**
     * Store a newly created package in storage
     */
    public function store(Request $request)
    {
        if (!Auth::check() || !Auth::user()->hasRole('park_staff')) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_type' => 'required|in:hours,days',
            'duration_value' => 'required|integer|min:1',
            'max_participants' => 'required|integer|min:1',
            'difficulty_level' => 'required|in:Easy,Medium,Hard',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'features' => 'array',
            'includes' => 'array',
        ]);

        DB::beginTransaction();
        try {
            Package::create([
                'park_staff_user_id' => Auth::id(),
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'duration_type' => $request->duration_type,
                'duration_value' => $request->duration_value,
                'max_participants' => $request->max_participants,
                'difficulty_level' => $request->difficulty_level,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'features' => $request->features ?? [],
                'includes' => $request->includes ?? [],
                'is_active' => true,
            ]);

            DB::commit();
            return redirect()->route('packages.index')
                ->with('success', 'Package created successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to create package.'])->withInput();
        }
    }

    /**
     * Display the specified package
     */
    public function show(Package $package)
    {
        // Optional: implement if you want a detailed package view
        return view('packages.show', compact('package'));
    }

    /**
     * Show the form for editing the specified package
     */
    public function edit(Package $package)
    {
        // Check if user is authenticated and has park_staff role
        if (!Auth::check() || !Auth::user()->hasRole('park_staff')) {
            abort(403, 'Unauthorized access');
        }

        // Check if the package belongs to the authenticated staff member
        if ($package->park_staff_user_id !== Auth::id()) {
            abort(403, 'You can only edit your own packages.');
        }

        $staff = Auth::user()->parkStaff;
        
        // Make sure staff data exists
        if (!$staff) {
            abort(404, 'Staff information not found.');
        }

        return view('packages.edit', compact('package', 'staff'));
    }

    /**
     * Update the specified package in storage
     */
    public function update(Request $request, Package $package)
    {
        // Check if user is authenticated and has park_staff role
        if (!Auth::check() || !Auth::user()->hasRole('park_staff')) {
            abort(403, 'Unauthorized access');
        }

        // Check if the package belongs to the authenticated staff member
        if ($package->park_staff_user_id !== Auth::id()) {
            abort(403, 'You can only update your own packages.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_type' => 'required|in:hours,days',
            'duration_value' => 'required|integer|min:1',
            'max_participants' => 'required|integer|min:1',
            'difficulty_level' => 'required|in:Easy,Medium,Hard',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'features' => 'array',
            'includes' => 'array',
        ]);

        DB::beginTransaction();
        try {
            $package->update([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'duration_type' => $request->duration_type,
                'duration_value' => $request->duration_value,
                'max_participants' => $request->max_participants,
                'difficulty_level' => $request->difficulty_level,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'features' => $request->features ?? [],
                'includes' => $request->includes ?? [],
                'is_active' => $request->has('is_active'),
            ]);

            DB::commit();
            return redirect()->route('packages.index')
                ->with('success', 'Package updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to update package.'])->withInput();
        }
    }

    /**
     * Remove the specified package from storage
     */
    public function destroy(Package $package)
    {
        // Check if user is authenticated and has park_staff role
        if (!Auth::check() || !Auth::user()->hasRole('park_staff')) {
            abort(403, 'Unauthorized access');
        }

        // Check if the package belongs to the authenticated staff member
        if ($package->park_staff_user_id !== Auth::id()) {
            abort(403, 'You can only delete your own packages.');
        }

        DB::beginTransaction();
        try {
            $package->delete();
            DB::commit();
            return redirect()->route('packages.index')
                ->with('success', 'Package deleted successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to delete package.']);
        }
    }
}