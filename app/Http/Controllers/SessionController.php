<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TurnstileVerifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function home(Request $request): RedirectResponse
    {
        return $this->homeFor($request->user());
    }

    public function store(Request $request, TurnstileVerifier $turnstile): RedirectResponse
    {
        if (! $turnstile->verify($request->input('cf-turnstile-response'), 'staff_login', $request->ip())) {
            return back()->withErrors(['turnstile' => 'Please complete the security check.'])->onlyInput('email');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'The email or password is incorrect.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if (! $user->is_active || $user->role === 'SUBSCRIBER' || ! $user->roleDefinition?->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'This account cannot access staff sign-in.'])->onlyInput('email');
        }

        return $this->homeFor($user);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $role = $request->user()?->role;
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(match ($role) {
            'ADMIN' => 'filament.admin.auth.login',
            'SUBSCRIBER' => 'subscriber.login',
            default => 'login',
        });
    }

    private function homeFor(?User $user): RedirectResponse
    {
        if (! $user) {
            return redirect()->route('filament.admin.auth.login');
        }

        if (! $user->is_active || ! $user->roleDefinition?->is_active) {
            Auth::logout();

            return redirect()->route($user->role === 'SUBSCRIBER' ? 'subscriber.login' : 'filament.admin.auth.login');
        }

        if ($user->role === 'ADMIN') {
            return redirect()->route('filament.admin.pages.dashboard');
        }

        if ($user->role === 'SUBSCRIBER') {
            if ($user->subscriber_id) {
                return redirect()->route('subscriber.dashboard');
            }

            Auth::logout();

            return redirect()->route('subscriber.login');
        }

        foreach ([
            'olts' => 'filament.admin.resources.olts.index',
            'lcps' => 'filament.admin.resources.lcps.index',
            'naps' => 'filament.admin.resources.naps.index',
            'subscribers' => 'filament.admin.resources.subscribers.index',
        ] as $permission => $route) {
            if ($user->hasPermission($permission)) {
                return redirect()->route($route);
            }
        }

        Auth::logout();

        return redirect()->route('filament.admin.auth.login')->withErrors(['email' => 'This account has no active page permissions. Contact an administrator.']);
    }
}
