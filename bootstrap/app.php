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
        $middleware->alias([
            'admin'      => \App\Http\Middleware\AdminMiddleware::class,
            'role'       => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'antispam'   => \App\Http\Middleware\BlockSpam::class,
        ]);

        // safarimitharry.com -> www.safarimitharry.com (301), before anything else.
        $middleware->prepend(\App\Http\Middleware\CanonicalHost::class);

        // Track page visits on every web request (runs after response is built)
        $middleware->appendToGroup('web', \App\Http\Middleware\TrackPageVisit::class);

        // Baseline security headers (HSTS, nosniff, clickjacking, referrer).
        $middleware->appendToGroup('web', \App\Http\Middleware\SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
