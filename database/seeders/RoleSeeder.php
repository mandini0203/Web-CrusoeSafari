<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Create roles
        $customerRole = Role::create(['name' => 'customer']);
        $staffRole = Role::create(['name' => 'park_staff']);
        $adminRole = Role::create(['name' => 'admin']);

        // Create permissions
        $permissions = [
            // Customer permissions
            'book_safari',
            'view_own_bookings',
            'cancel_booking',
            'write_review',
            
            // Staff permissions
            'manage_tours',
            'view_all_bookings',
            'manage_park_operations',
            'upload_photos',
            'manage_wildlife_data',
            
            // Admin permissions
            'manage_users',
            'manage_parks',
            'view_analytics',
            'system_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign permissions to roles
        $customerRole->givePermissionTo([
            'book_safari',
            'view_own_bookings',
            'cancel_booking',
            'write_review'
        ]);

        $staffRole->givePermissionTo([
            'manage_tours',
            'view_all_bookings',
            'manage_park_operations',
            'upload_photos',
            'manage_wildlife_data'
        ]);

        $adminRole->givePermissionTo(Permission::all());
    }
}