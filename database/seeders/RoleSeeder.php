<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Dashboard access
            'access admin dashboard',
            'access writer dashboard',
            
            // News permissions
            'view any news',
            'view own news',
            'create news',
            'edit any news',
            'edit own news',
            'delete any news',
            'delete own news',
            'publish news',
            
            // Gallery permissions
            'view gallery',
            'manage gallery',
            
            // Category permissions
            'view categories',
            'manage categories',
            
            // User permissions
            'view users',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $writerPermissions = [
            'access writer dashboard',
            'view own news',
            'create news',
            'edit own news',
            'delete own news',
            'view gallery',
            'view categories',
        ];

        $adminPermissions = [
            'access admin dashboard',
            'access writer dashboard',
            'view any news',
            'create news',
            'edit any news',
            'delete any news',
            'publish news',
            'view gallery',
            'manage gallery',
            'view categories',
            'manage categories',
            'view users',
            'manage users',
        ];

        $superAdminPermissions = Permission::all();

        // Create roles
        $writerRole = Role::firstOrCreate(['name' => 'writer']);
        $writerRole->syncPermissions($writerPermissions);

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions($adminPermissions);

        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdminRole->syncPermissions($superAdminPermissions);

        // Sync existing users with Spatie roles
        $users = User::all();
        foreach ($users as $user) {
            if ($user->role) {
                $user->syncRoles([$user->role]);
            }
        }
    }
}