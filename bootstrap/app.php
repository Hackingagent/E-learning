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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'adminAuthenticate' => \App\Http\Middleware\AdminAuthMiddleware::class,
            'instructorAuthenticate' => \App\Http\Middleware\InstructorAuthMiddleware::class,
            'studentAuthenticate' => \App\Http\Middleware\StudentAuthMiddleware::class,
            'isSuper' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
