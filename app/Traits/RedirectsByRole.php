<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait RedirectsByRole
{
    public function __construct()
    {
        Log::info('RedirectsByRole trait CONSTRUCTOR called');
    }
    
    protected function getRedirectUrlByRole($user)
    {
        Log::info('=== REDIRECTSBYROLE TRAIT CALLED ===');
        Log::info('Method getRedirectUrlByRole invoked');
        // DIRECT CHECK - No helper methods to avoid confusion
        $role = $user->role ?? '';
        $isSuperadmin = $user->is_superadmin ?? false;
        
        Log::info('RedirectsByRole - Raw data', [
            'role' => $role,
            'is_superadmin' => $isSuperadmin
        ]);
        
        // Check 1: Direct super-admin conditions
        if ($role === 'super-admin' || $isSuperadmin === true || $isSuperadmin === 1) {
            Log::info('RedirectsByRole - Super-admin detected via direct check');
            return route('admin.dashboard');
        }
        
        // Check 2: Admin role
        if ($role === 'admin') {
            Log::info('RedirectsByRole - Admin detected via direct check');
            return route('admin.dashboard');
        }
        
        // Check 3: Writer role
        if ($role === 'writer') {
            Log::info('RedirectsByRole - Writer detected via direct check');
            return route('writer.dashboard');
        }
        
        // Check 4: Spatie roles
        if (method_exists($user, 'hasRole')) {
            if ($user->hasRole('super-admin') || $user->hasRole('admin')) {
                Log::info('RedirectsByRole - Admin/Super-admin detected via Spatie');
                return route('admin.dashboard');
            }
            
            if ($user->hasRole('writer')) {
                Log::info('RedirectsByRole - Writer detected via Spatie');
                return route('writer.dashboard');
            }
        }
        
        // Check 5: Case-insensitive check (fallback)
        $lowerRole = strtolower(trim($role));
        $adminRoles = ['admin', 'super-admin', 'super_admin', 'superadmin', 'administrator'];
        $writerRoles = ['writer', 'penulis', 'author'];
        
        if (in_array($lowerRole, $adminRoles)) {
            Log::info('RedirectsByRole - Admin detected via case-insensitive check');
            return route('admin.dashboard');
        }
        
        if (in_array($lowerRole, $writerRoles)) {
            Log::info('RedirectsByRole - Writer detected via case-insensitive check');
            return route('writer.dashboard');
        }
        
        Log::warning('RedirectsByRole - No role matched for user', [
            'user_id' => $user->id,
            'role_attribute' => $role,
            'is_superadmin' => $isSuperadmin,
            'lower_role' => $lowerRole
        ]);
        
        return route('home');
    }
}