<?php

use App\Http\Middleware\ApplySessionLifetime;
use App\Http\Middleware\EnforceSessionTimeout;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->preventRequestForgery();
        $middleware->authenticateSessions();
        $middleware->prependToGroup('web', ApplySessionLifetime::class);
        $middleware->appendToGroup('web', EnforceSessionTimeout::class);

        $middleware->redirectUsersTo(function (Request $request): string {
            $user = $request->user();
            if ($user?->is_active && $user->roleDefinition?->is_active) {
                if ($user->role === 'SUBSCRIBER' && ! $user->subscriber_id) {
                    return route('subscriber.login');
                }

                if ($user->role === 'ADMIN' || $user->role === 'SUBSCRIBER' || $user->isStaff()) {
                    return $user->dashboardRoute();
                }
            }

            return route('landing');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
