<?php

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

        $middleware->redirectUsersTo(function (Request $request): string {
            $user = $request->user();
            if ($user?->role === 'ADMIN') {
                return route('dashboard');
            }
            if ($user?->role === 'SUBSCRIBER' && $user->subscriber_id && $user->is_active) {
                return route('subscriber.dashboard');
            }

            foreach (['olts' => 'olts.index', 'lcps' => 'lcps.index', 'naps' => 'naps.index', 'subscribers' => 'subscribers.index'] as $permission => $route) {
                if ($user?->hasPermission($permission)) {
                    return route($route);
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
