<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PackagePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'view packages',
            'create packages', 
            'edit packages',
            'delete packages',
            'manage own packages',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to roles
        $parkStaffRole = Role::where('name', 'park_staff')->first();
        if ($parkStaffRole) {
            $parkStaffRole->givePermissionTo([
                'view packages',
                'create packages',
                'edit packages', 
                'delete packages',
                'manage own packages'
            ]);
        }

        $customerRole = Role::where('name', 'customer')->first();
        if ($customerRole) {
            $customerRole->givePermissionTo(['view packages']);
        }
    }
}