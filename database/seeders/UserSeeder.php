<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Make sure roles exist first
        $this->call([PermissionSeeder::class]); // Call PermissionSeeder first
        
        // Or create roles directly if PermissionSeeder doesn't exist yet
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $writerRole = Role::firstOrCreate(['name' => 'writer', 'guard_name' => 'web']);
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);

        // --- Super Admin (with is_superadmin flag) ---
        $superAdminEmail = 'adimahfudz@admin.com';
        $superAdminPassword = 'adimahfudz123'; 

        $superAdmin = User::updateOrCreate(
            ['email' => $superAdminEmail], 
            [                        
                'name' => 'Adi Mahfudz Wuhadji',
                'email_verified_at' => now(),
                'role' => 'super-admin', // Change from 'admin' to 'super-admin'
                'is_superadmin' => true, // Keep this for backward compatibility
                'password' => Hash::make($superAdminPassword),
            ]
        );
        
        // Assign Spatie role
        $superAdmin->assignRole($superAdminRole);
        $superAdmin->syncRoles([$superAdminRole]); // Ensure only super-admin role

        // --- Admin User ---
        // $adminEmail = 'bagas@example.com';
        // $adminPassword = 'password';

        // $admin = User::updateOrCreate(
        //     ['email' => $adminEmail], 
        //     [                        
        //         'name' => 'Bagas Admin',
        //         'email_verified_at' => now(),
        //         'role' => 'admin',
        //         'is_superadmin' => false,
        //         'password' => Hash::make($adminPassword),
        //     ]
        // );
        
        // // Assign Spatie role
        // $admin->assignRole($adminRole);
        // $admin->syncRoles([$adminRole]); // Ensure only admin role

        // --- Writer User ---
        $writerEmail = 'dumegmediacenter@gmail.com';
        $writerPassword = 'Niaga0110';

        $writer = User::updateOrCreate(
            ['email' => $writerEmail], 
            [                          
                'name' => 'Dumeg Media Center',
                'email_verified_at' => now(),
                'role' => 'writer',
                'is_superadmin' => false,
                'password' => Hash::make($writerPassword),
            ]
        );
        
        // Assign Spatie role
        $writer->assignRole($writerRole);
        $writer->syncRoles([$writerRole]); // Ensure only writer role

        // // --- Optional: Create additional test users ---
        // $testWriter = User::updateOrCreate(
        //     ['email' => 'writer@example.com'], 
        //     [                          
        //         'name' => 'Test Writer',
        //         'email_verified_at' => now(),
        //         'role' => 'writer',
        //         'is_superadmin' => false,
        //         'password' => Hash::make('password'),
        //     ]
        // );
        // $testWriter->assignRole($writerRole);

        $this->command->info('--------------------------------------------------');
        $this->command->info('✔ User Seeder Berhasil Dijalankan!');
        $this->command->info('--------------------------------------------------');
        $this->command->info('Super Admin User:');
        $this->command->line("  Email   : {$superAdminEmail}");
        $this->command->line("  Password: {$superAdminPassword}");
        $this->command->line("  Role    : super-admin (Spatie) + is_superadmin = true");
        $this->command->newLine();
        
        // $this->command->info('Admin User:');
        // $this->command->line("  Email   : {$adminEmail}");
        // $this->command->line("  Password: {$adminPassword}");
        // $this->command->line("  Role    : admin (Spatie)");
        // $this->command->newLine();
        
        // $this->command->info('Writer Users:');
        // $this->command->line("  1. Email: {$writerEmail}");
        // $this->command->line("     Password: {$writerPassword}");
        // $this->command->line("     Name: Dumeg Media Center");
        // $this->command->line("  2. Email: writer@example.com");
        // $this->command->line("     Password: password");
        // $this->command->line("     Name: Test Writer");
        // $this->command->info('--------------------------------------------------');
        
        // Display Spatie role info
        $this->command->info('Spatie Roles Assigned:');
        foreach (['adimahfudz@admin.com', 'dumegmediacenter@gmail.com'] as $email) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $this->command->line("  {$user->email}: " . implode(', ', $user->getRoleNames()->toArray()));
            }
        }
        $this->command->info('--------------------------------------------------');

    }
}