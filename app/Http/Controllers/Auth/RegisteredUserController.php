<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use App\Models\ParkStaff;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $role = $request->query('role', 'customer');
        
        if (!in_array($role, ['customer', 'park_staff'])) {
            abort(404);
        }

        return view('auth.register', compact('role'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $role = $request->input('role', 'customer');

        if ($role === 'customer') {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);
        } elseif ($role === 'park_staff') {
            $request->validate([
                'park_name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
                'contact_number' => ['required', 'string', 'max:20'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);
        }

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $role === 'customer' ? $request->name : $request->park_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $role,
            ]);

            if ($role === 'customer') {
                Customer::create([
                    'user_id' => $user->id,
                    'name' => $request->name,
                ]);
                
                // Check if role exists before assigning
                $customerRole = Role::firstOrCreate(['name' => 'customer']);
                $user->assignRole('customer');
            } elseif ($role === 'park_staff') {
                ParkStaff::create([
                    'user_id' => $user->id,
                    'park_name' => $request->park_name,
                    'contact_number' => $request->contact_number,
                ]);
                
                // Check if role exists before assigning
                $staffRole = Role::firstOrCreate(['name' => 'park_staff']);
                $user->assignRole('park_staff');
            }

            DB::commit();

            event(new Registered($user));

            Auth::login($user);

            return $this->redirectToDashboard($user);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Registration failed. Please try again. Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Redirect to appropriate dashboard based on user role
     */
    private function redirectToDashboard(User $user): RedirectResponse
    {
        switch ($user->role) {
            case 'customer':
                return redirect()->route('customer.dashboard');
            case 'park_staff':
                return redirect()->route('staff.dashboard');
            default:
                return redirect()->route('dashboard');
        }
    }
}

