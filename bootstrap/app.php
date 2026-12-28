<?php

use App\Http\Middleware\EnsureProfileComplete;
use App\Http\Middleware\IsInternal;
use App\Http\Middleware\SecurityHeaders;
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
        $middleware->trustHosts(at: [
            '^(www\.)?absen\.pkseunsri\.org$',
        ]);
        $middleware->append(SecurityHeaders::class);
        $middleware->alias([
            'isAdmin' => IsInternal::class,
            'profile.complete' => EnsureProfileComplete::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
