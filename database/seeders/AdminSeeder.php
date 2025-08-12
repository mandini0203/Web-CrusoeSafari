<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First, ensure admin role exists
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        
        // Ensure customer and park_staff roles exist too
        Role::firstOrCreate(['name' => 'customer']);
        Role::firstOrCreate(['name' => 'park_staff']);

        // Create admin permissions
        $permissions = [
            'view-all-users',
            'view-all-bookings',
            'view-all-packages',
            'create-park-staff',
            'delete-park-staff',
            'manage-gallery',
            'view-admin-dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign all permissions to admin role
        $adminRole->syncPermissions($permissions);

        // Check if admin user already exists
        $existingAdmin = User::where('email', 'admin@crusoesafari.com')->first();
        
        if ($existingAdmin) {
            // Remove all existing roles first
            $existingAdmin->roles()->detach();
            
            // Assign admin role
            $existingAdmin->assignRole('admin');
            
            $this->command->info('Existing admin user updated with admin role!');
        } else {
            // Create new admin user
            $admin = User::create([
                'name' => 'System Administrator',
                'email' => 'admin@crusoesafari.com',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]);

            // Assign admin role
            $admin->assignRole('admin');
            
            $this->command->info('New admin user created successfully!');
        }

        $this->command->info('Email: admin@crusoesafari.com');
        $this->command->info('Password: admin123');
        $this->command->warn('Please change the default password after first login!');
        
        // Verify the role assignment
        $adminUser = User::where('email', 'admin@crusoesafari.com')->first();
        $this->command->info('Admin user roles: ' . $adminUser->getRoleNames()->implode(', '));
    }
}