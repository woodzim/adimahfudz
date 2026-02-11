<?php

use App\Http\Middleware\CheckWriter;
use App\Http\Middleware\CheckAdmin;
use App\Http\Middleware\SuperAdminMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php', // Added API routes
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register your custom middleware aliases
        $middleware->alias([
            'writer' => CheckWriter::class,
            'admin' => CheckAdmin::class,
            'superadmin' => SuperAdminMiddleware::class,
        ]);

        // Register global web middleware (includes auth, session, etc.)
        $middleware->web(append: [
            // Add any additional web middleware here
        ]);
    })
    ->withCommands([
        // Add your SEO commands here
        \App\Console\Commands\GenerateSitemap::class,
        \App\Console\Commands\TestSeo::class,
    ])
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();