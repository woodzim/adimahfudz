<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Allow superadmin (is_superadmin = 1) OR admin role
        if ($user->isSuperAdmin() || $user->role === 'admin') {
            return $next($request);
        }

        abort(403, 'Unauthorized access.');
    }
}