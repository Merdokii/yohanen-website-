<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'admin',
            'owner',
            'manager',
            'clerk',
            'customer',
            'printing_company',
        ];

        foreach ($roles as $role) {
            Role::findOrCreate($role);
        }

        $permissions = [
            'access admin panel',
            'access owner dashboard',
            'access manager dashboard',
            'access clerk dashboard',
            'access customer dashboard',
            'access printing company dashboard',
            'manage users',
            'manage customers',
            'manage printing companies',
            'manage products',
            'manage pricing rules',
            'manage orders',
            'approve payments',
            'assign delivery',
            'track delivery',
            'manage designs',
            'manage cms',
            'manage testimonials',
            'manage portfolio',
            'manage notifications',
            'manage settings',
            'view analytics',
            'place orders',
            'view own orders',
            'manage own designs',
            'manage cart',
            'message support',
            'request delivery',
            'manage own delivery requests',
            'manage bulk orders',
            'use partner tools',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        Role::findByName('admin')->syncPermissions(Permission::all());

        Role::findByName('owner')->syncPermissions([
            'access owner dashboard',
            'manage products',
            'manage pricing rules',
            'manage orders',
            'manage customers',
            'manage printing companies',
            'assign delivery',
            'track delivery',
            'manage designs',
            'manage cms',
            'manage testimonials',
            'manage portfolio',
            'manage notifications',
            'view analytics',
        ]);

        Role::findByName('manager')->syncPermissions([
            'access manager dashboard',
            'manage orders',
            'manage customers',
            'assign delivery',
            'track delivery',
            'manage notifications',
            'view analytics',
        ]);

        Role::findByName('clerk')->syncPermissions([
            'access clerk dashboard',
            'manage orders',
            'approve payments',
            'track delivery',
            'message support',
        ]);

        Role::findByName('customer')->syncPermissions([
            'access customer dashboard',
            'place orders',
            'view own orders',
            'manage own designs',
            'manage cart',
            'message support',
        ]);

        Role::findByName('printing_company')->syncPermissions([
            'access printing company dashboard',
            'request delivery',
            'manage own delivery requests',
            'manage bulk orders',
            'use partner tools',
            'message support',
            'track delivery',
        ]);
    }
}
