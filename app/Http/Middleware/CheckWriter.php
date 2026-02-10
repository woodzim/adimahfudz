<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckWriter
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Using Spatie roles with fallback to old system
        if ($user->hasRole(['writer', 'admin', 'super-admin']) || 
            in_array($user->role, ['writer', 'admin']) || 
            $user->isSuperAdmin()) {
            return $next($request);
        }

        abort(403, 'Unauthorized access.');
    }
}