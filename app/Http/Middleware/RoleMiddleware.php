<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Check Spatie roles first, then fallback to old role attribute
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }
        
        // Fallback to old role system
        if (in_array($user->role, $roles)) {
            return $next($request);
        }
        
        // Special case for super-admin
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        abort(403, 'Unauthorized access.');
    }
}