<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset roles and permissions
        // Spatie's permission cache should also be cleared
        // Spatie\Permission\PermissionRegistrar::class->clearPermissionCache();

        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $managerRole = Role::create(['name' => 'manager']);
        $userRole = Role::create(['name' => 'user']);

        // Create some basic permissions
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'manage roles']);
        Permission::create(['name' => 'view dashboard']);

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all());
        $managerRole->givePermissionTo(['manage users', 'view dashboard']);
        $userRole->givePermissionTo(['view dashboard']);

        $this->command->info('Roles and Permissions seeded successfully!');
    }
}
