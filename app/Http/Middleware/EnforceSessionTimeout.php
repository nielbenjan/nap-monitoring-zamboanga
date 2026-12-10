<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class EnforceSessionTimeout
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $lastActivity = $request->session()->get('security.last_activity');
        $timeoutMinutes = (int) config('session.lifetime', 120);

        if ($user->is_locked || ! $user->is_active || (is_numeric($lastActivity) && now()->timestamp - (int) $lastActivity >= $timeoutMinutes * 60)) {
            $role = $user->role;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return new RedirectResponse(route(match ($role) {
                'ADMIN' => 'filament.admin.auth.login',
                'SUBSCRIBER' => 'subscriber.login',
                default => 'filament.staff.auth.login',
            }));
        }

        $request->session()->put('security.last_activity', now()->timestamp);

        return $next($request);
    }
}
