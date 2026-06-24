<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register middleware aliases for use in routes
        $middleware->alias([
            'auth'          => \App\Shared\Middleware\CheckAuth::class,
            'guest'         => \App\Shared\Middleware\CheckGuest::class,
            'vendor.active' => \App\Shared\Middleware\CheckVendorActive::class,
            'role'          => \App\Shared\Middleware\CheckRole::class,
            'admin'         => \App\Shared\Middleware\CheckAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
