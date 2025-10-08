<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'create-events',
            'edit-events',
            'delete-events',
            'view-events',
            'create-tickets',
            'edit-tickets',
            'delete-tickets',
            'view-tickets',
            'create-bookings',
            'view-bookings',
            'cancel-bookings',
            'make-payments',
            'view-payments',
            'manage-all',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $organizerRole = Role::firstOrCreate(['name' => 'organizer']);
        $organizerRole->givePermissionTo([
            'create-events',
            'edit-events',
            'delete-events',
            'view-events',
            'create-tickets',
            'edit-tickets',
            'delete-tickets',
            'view-tickets',
        ]);

        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $customerRole->givePermissionTo([
            'view-events',
            'view-tickets',
            'create-bookings',
            'view-bookings',
            'cancel-bookings',
            'make-payments',
            'view-payments',
        ]);
    }
}
