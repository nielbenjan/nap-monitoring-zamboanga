<?php

use App\Http\Middleware\ApplySessionLifetime;
use App\Http\Middleware\EnforceSessionTimeout;
use App\Services\ApplicationRouteUrl;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;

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

            $portal = $request->string('portal')->toString();
            if (! in_array($portal, ['admin', 'staff', 'subscriber'], true)) {
                $portal = match (true) {
                    $request->routeIs('subscriber.*') || $request->is('subscriber/*', 'subscribers', 'subscribers/*') => 'subscriber',
                    $request->routeIs('filament.admin.*') || $request->is('admin/*') => 'admin',
                    $request->routeIs('filament.staff.*') || $request->is('staff/*') => 'staff',
                    default => '',
                };
            }

            if ($portal !== '') {
                $routeName = match ($portal) {
                    'admin' => 'filament.admin.auth.login',
                    'subscriber' => 'subscriber.login',
                    default => 'filament.staff.auth.login',
                };
                $expiredSession = $request->routeIs('session.activity');

                return app(ApplicationRouteUrl::class)->to($request, $routeName, $expiredSession ? ['session' => 'expired'] : []);
            }

            return route('landing');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (HttpException $exception, Request $request) {
            if (
                $exception->getStatusCode() !== 419
                || ! ($exception->getPrevious() instanceof TokenMismatchException)
                || ! $request->routeIs('logout')
            ) {
                return null;
            }

            $user = $request->user();
            $lastActivity = $request->session()->get('security.last_activity');
            $timeoutMinutes = (int) config('session.lifetime', 120);
            $sessionTimedOut = is_numeric($lastActivity)
                && now()->timestamp - (int) $lastActivity >= $timeoutMinutes * 60;

            if (! $sessionTimedOut && $user) {
                return null;
            }

            $role = $user?->role ?? match ($request->input('portal')) {
                'admin' => 'ADMIN',
                'subscriber' => 'SUBSCRIBER',
                'staff' => 'STAFF',
                default => null,
            };

            if (! $role) {
                $refererPath = parse_url((string) $request->headers->get('referer'), PHP_URL_PATH) ?: '';
                $role = str_contains($refererPath, '/subscriber/')
                    ? 'SUBSCRIBER'
                    : (str_contains($refererPath, '/admin/') ? 'ADMIN' : 'STAFF');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $routeName = match ($role) {
                'ADMIN' => 'filament.admin.auth.login',
                'SUBSCRIBER' => 'subscriber.login',
                default => 'filament.staff.auth.login',
            };
            $loginUrl = app(ApplicationRouteUrl::class)->to($request, $routeName, ['session' => 'expired']);

            return redirect()->to($loginUrl)->with('status', 'Your session timed out. Please sign in again to continue.');
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
