<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Using Spatie roles with fallback
        if ($user->hasRole('super-admin') || $user->isSuperAdmin()) {
            return $next($request);
        }

        abort(403, 'Unauthorized action.');
    }
}