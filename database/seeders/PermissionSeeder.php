<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create basic permissions
        $permissions = [
            'access-admin-dashboard',
            'access-writer-dashboard',
            'view-news',
            'create-news',
            'edit-news',
            'delete-news',
            'publish-news',
            'manage-gallery',
            'manage-categories',
            'manage-users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles
        $writer = Role::firstOrCreate(['name' => 'writer', 'guard_name' => 'web']);
        $writer->syncPermissions([
            'access-writer-dashboard',
            'view-news',
            'create-news',
            'edit-news',
            'delete-news',
        ]);

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'access-admin-dashboard',
            'access-writer-dashboard',
            'view-news',
            'create-news',
            'edit-news',
            'delete-news',
            'publish-news',
            'manage-gallery',
            'manage-categories',
            'manage-users',
        ]);

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->givePermissionTo(Permission::all());

        // Assign roles to existing users based on their role field
        $users = User::all();
        foreach ($users as $user) {
            if ($user->role && $role = Role::where('name', $user->role)->first()) {
                $user->assignRole($role);
            }
        }
    }
}