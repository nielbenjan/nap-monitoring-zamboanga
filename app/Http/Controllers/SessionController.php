<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->homeFor(Auth::user());
        }

        return view('auth.login');
    }

    public function createAdmin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->homeFor(Auth::user());
        }

        return view('auth.login', ['adminLogin' => true]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->authenticate($request, false);
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        return $this->authenticate($request, true);
    }

    private function authenticate(Request $request, bool $administratorLogin): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()->withErrors(['email' => 'The email or password is incorrect.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();
        if (! $user->is_active) {
            Auth::logout();

            return back()->withErrors(['email' => 'This account is inactive.'])->onlyInput('email');
        }

        $isAdministrator = $user->role === 'ADMIN';
        if ($isAdministrator !== $administratorLogin || ! $user->roleDefinition?->is_active) {
            Auth::logout();

            return back()->withErrors(['email' => $administratorLogin
                ? 'Use an administrator account to sign in here.'
                : 'Administrator accounts must use the administrator sign-in page.'])->onlyInput('email');
        }

        return $this->homeFor($user);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $isAdministrator = $request->user()?->role === 'ADMIN';
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($isAdministrator ? 'admin.login' : 'login');
    }

    private function homeFor(?User $user): RedirectResponse
    {
        if (! $user) {
            return redirect()->route('login');
        }
        if ($user->role === 'ADMIN') {
            return redirect()->route('dashboard');
        }

        foreach (['olts' => 'olts.index', 'lcps' => 'lcps.index', 'naps' => 'naps.index', 'subscribers' => 'subscribers.index'] as $permission => $route) {
            if ($user->hasPermission($permission)) {
                return redirect()->route($route);
            }
        }

        Auth::logout();

        return redirect()->route('login')->withErrors(['email' => 'This account has no active page permissions. Contact an administrator.']);
    }
}
