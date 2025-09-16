<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\LoginCheck;
use App\Http\Middleware\Role;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register middleware aliases
        $middleware->alias([
            'logincheck' => LoginCheck::class,
            'role' => Role::class,
        ]);

        // Optional: Add global middleware
        // $middleware->append(LoginCheckMiddleware::class);

        // Optional: Add middleware groups
        $middleware->group('auth', [
            LoginCheck::class,
        ]);

        $middleware->group('admin', [
            LoginCheck::class,
            Role::class.':admin',
        ]);

        $middleware->group('teacher', [
            LoginCheckMiddleware::class,
            RoleMiddleware::class.':teacher',
        ]);

        $middleware->group('student', [
            LoginCheckMiddleware::class,
            RoleMiddleware::class.':student',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();