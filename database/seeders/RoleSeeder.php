<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Clear any cached roles/permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        $permissions = [
            'view products',
            'manage products',
            'manage orders',
            'manage users',
            'view own orders',
            'update profile',
            'checkout',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $customer = Role::firstOrCreate(['name' => 'customer']);

        // Assign permissions to roles
        $admin->syncPermissions([
            'view products',
            'manage products',
            'manage orders',
            'manage users',
        ]);

        $customer->syncPermissions([
            'view products',
            'view own orders',
            'update profile',
            'checkout',
        ]);
    }
}
