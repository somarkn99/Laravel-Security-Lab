<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

/*
|--------------------------------------------------------------------------
| SECURITY TRAINING LAB - Application Bootstrap (Laravel 11)
|--------------------------------------------------------------------------
| TRAINING NOTE: This is where middleware is registered globally or per-route.
| Notice that AdminMiddleware is defined here as 'admin' alias,
| but it is NOT applied to the admin routes in web.php.
| That is an intentional training vulnerability.
|--------------------------------------------------------------------------
*/

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // TRAINING NOTE: AdminMiddleware is registered here as alias 'admin'
        // but it is NOT used in routes/web.php on the admin routes.
        // This is an intentional gap to demonstrate.
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // VULNERABILITY: No custom exception handling configured.
        // With APP_DEBUG=true, all exceptions show full stack traces.
        // In production, you should configure custom error pages here.
    })->create();
