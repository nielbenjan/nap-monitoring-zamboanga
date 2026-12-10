<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $sessionTimedOut = is_numeric($lastActivity)
            && now()->timestamp - (int) $lastActivity >= $timeoutMinutes * 60;

        if ($user->is_locked || ! $user->is_active || $sessionTimedOut) {
            $role = $user->role;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $response = redirect()->route(match ($role) {
                'ADMIN' => 'filament.admin.auth.login',
                'SUBSCRIBER' => 'subscriber.login',
                default => 'filament.staff.auth.login',
            }, $sessionTimedOut ? ['session' => 'expired'] : []);

            if ($sessionTimedOut) {
                $response->with('status', 'Your session timed out. Please sign in again to continue.');
            }

            return $response;
        }

        $request->session()->put('security.last_activity', now()->timestamp);

        return $next($request);
    }
}
