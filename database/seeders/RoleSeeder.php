<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'clothes read',
            'clothes create',
            'clothes update',
            'clothes delete',
            'clothes stock update',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Reset cache lagi setelah create permission
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $manager = Role::firstOrCreate([
            'name' => 'manager',
            'guard_name' => 'web',
        ]);

        $staff = Role::firstOrCreate([
            'name' => 'staff',
            'guard_name' => 'web',
        ]);

        // Assign permissions to manager
        $manager->syncPermissions([
            'clothes read',
            'clothes create',
            'clothes update',
            'clothes delete',
        ]);

        // Assign permissions to staff
        $staff->syncPermissions([
            'clothes read',
            'clothes stock update',
        ]);

        // Create users
        $user = User::firstOrCreate(
            ['email' => 'nasywa@gmail.com'],
            [
                'name' => 'Nasywa',
                'password' => Hash::make('251351018'),
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'jafa@gmail.com'],
            [
                'name' => 'Jafa',
                'password' => Hash::make('123456789'),
            ]
        );

        // Assign role
        $user->assignRole('manager');
        $user2->assignRole('staff');
    }
}
