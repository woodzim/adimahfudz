<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Redirect authenticated users (visiting guest routes like 'masuk')
        // to a role-appropriate dashboard.
        RedirectIfAuthenticated::redirectUsing(function ($request) {
            if (Auth::check()) {
                $user = Auth::user();
                if ($user->role === 'admin' && Route::has('admin.dashboard')) {
                    return route('admin.dashboard');
                }

                if ($user->role === 'writer' && Route::has('writer.dashboard')) {
                    return route('writer.dashboard');
                }
            }

            return route('home');
        });
    }
}
