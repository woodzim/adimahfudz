<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class DebugSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('=== SESSION DEBUG ===');
        Log::info('Session ID: ' . session()->getId());
        Log::info('Is authenticated: ' . (Auth::check() ? 'YES' : 'NO'));
        
        if (Auth::check()) {
            Log::info('Authenticated user ID: ' . Auth::id());
        }
        
        Log::info('Session data: ' . json_encode(session()->all()));
        Log::info('=== END SESSION DEBUG ===');
        
        return $next($request);
    }
}