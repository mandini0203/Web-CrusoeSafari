<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;

class CustomerProfileController extends Controller
{
    /**
     * Display the profile edit form.
     */
    public function edit()
    {
        // Check if user is authenticated and is customer
        if (!Auth::check() || Auth::user()->role !== 'customer') {
            abort(403, 'Unauthorized access');
        }

        $user = Auth::user();
        $customer = $user->customer;

        // Debug: Log user and customer data
        \Log::info('Profile edit - User ID: ' . $user->id);
        \Log::info('Profile edit - Customer exists: ' . ($customer ? 'Yes' : 'No'));

        if (!$customer) {
            // Create customer record if it doesn't exist
            $customer = $user->customer()->create([
                'name' => $user->name
            ]);
            \Log::info('Profile edit - Created new customer record');
        }

        return view('customer.profile.edit', compact('user', 'customer'));
    }

    /**
     * Update the profile information.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $customer = $user->customer;

        // Debug: Check what data is being sent
        \Log::info('Profile update request data:', $request->all());

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ], [
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.unique' => 'This email is already taken.',
        ]);

        DB::beginTransaction();

        try {
            // Update user table
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Update customer table
            if ($customer) {
                $customer->update([
                    'name' => $request->name,
                ]);
            } else {
                // Create customer record if it doesn't exist
                $user->customer()->create([
                    'name' => $request->name,
                ]);
            }

            DB::commit();

            return redirect()->route('customer.profile.edit')->with('success', 'Profile updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Profile update error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Profile update failed. Please try again.'])->withInput();
        }
    }

    /**
     * Update the password.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('customer.profile.edit')->with('success', 'Password updated successfully!');
    }

    /**
     * Delete the user account.
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => ['required'],
        ]);

        // Check if password is correct
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'The password is incorrect.']);
        }

        DB::beginTransaction();

        try {
            // Logout the user
            Auth::logout();

            // Delete the user (this will cascade delete the customer record)
            $user->delete();

            // Invalidate the session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            DB::commit();

            return redirect()->route('login')->with('success', 'Account deleted successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Account deletion failed. Please try again.']);
        }
    }
}