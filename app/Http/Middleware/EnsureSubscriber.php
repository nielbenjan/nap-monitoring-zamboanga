<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriber
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->role === 'SUBSCRIBER' && $user->subscriber()->where('status', 'SUSPENDED')->exists()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('subscriber.login')->withErrors([
                'email' => 'Your subscriber account has been suspended. Contact your service administrator for assistance.',
            ]);
        }

        abort_unless($user?->is_active && ! $user->is_locked && $user->role === 'SUBSCRIBER' && $user->subscriber_id, 403);

        return $next($request);
    }
}
