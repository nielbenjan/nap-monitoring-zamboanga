<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ApplicationRouteUrl;
use App\Services\LoginAttemptPolicy;
use App\Services\NumericCaptcha;
use App\Services\TurnstileVerifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SessionController extends Controller
{
    public function expired(Request $request, ApplicationRouteUrl $routeUrl): RedirectResponse
    {
        $role = $request->user()?->role ?? match ($request->string('portal')->toString()) {
            'admin' => 'ADMIN',
            'subscriber' => 'SUBSCRIBER',
            default => 'STAFF',
        };

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to($routeUrl->to($request, match ($role) {
            'ADMIN' => 'filament.admin.auth.login',
            'SUBSCRIBER' => 'subscriber.login',
            default => 'filament.staff.auth.login',
        }, ['session' => 'expired']))->with('status', 'Your session timed out. Please sign in again to continue.');
    }

    public function activity(Request $request): Response
    {
        $request->session()->put('security.last_activity', now()->timestamp);

        return response()->noContent();
    }

    public function home(Request $request): RedirectResponse
    {
        return $this->homeFor($request->user());
    }

    public function store(Request $request, TurnstileVerifier $turnstile, LoginAttemptPolicy $attemptPolicy, NumericCaptcha $captcha): RedirectResponse
    {
        if (! $captcha->verify($request, $request->input('captcha_answer'))) {
            return back()->withErrors(['captcha_answer' => 'Solve the numeric check before signing in.'])->onlyInput('email');
        }

        if (! $turnstile->verify($request->input('cf-turnstile-response'), 'staff_login', $request->ip())) {
            return back()->withErrors(['turnstile' => 'Please complete the security check.'])->onlyInput('email');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();

        if ($user && ! $attemptPolicy->canAttempt($user)) {
            return back()->withErrors(['email' => $attemptPolicy->lockStatus($user)])->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            if ($user) {
                $user->refresh();

                if (! $attemptPolicy->canAttempt($user)) {
                    return back()->withErrors(['email' => $attemptPolicy->lockStatus($user)])->onlyInput('email');
                }
            }

            return back()->withErrors(['email' => 'The email or password is incorrect.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if (! $user->is_active || in_array($user->role, ['ADMIN', 'SUBSCRIBER'], true) || ! $user->roleDefinition?->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'This account cannot access staff sign-in. Use the correct portal for your account.'])->onlyInput('email');
        }

        if ($user->hasTwoFactorEnabled()) {
            $request->session()->put('two_factor.pending_user_id', $user->getKey());
            $request->session()->put('two_factor.remember', $request->boolean('remember'));
            Auth::logout();
            $request->session()->regenerate();

            return redirect()->route('two-factor.challenge');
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
            default => 'filament.staff.auth.login',
        });
    }

    private function homeFor(?User $user): RedirectResponse
    {
        if (! $user) {
            return redirect()->route('filament.staff.auth.login');
        }

        if (! $user->is_active || ! $user->roleDefinition?->is_active) {
            Auth::logout();

            return redirect()->route(match ($user->role) {
                'ADMIN' => 'filament.admin.auth.login',
                'SUBSCRIBER' => 'subscriber.login',
                default => 'filament.staff.auth.login',
            });
        }

        if ($user->role === 'SUBSCRIBER') {
            if ($user->subscriber_id) {
                return redirect()->route('subscriber.dashboard');
            }

            Auth::logout();

            return redirect()->route('subscriber.login');
        }

        if ($user->role === 'ADMIN') {
            return redirect()->route('dashboard');
        }

        if ($user->isStaff()) {
            return redirect()->route('staff.dashboard');
        }

        Auth::logout();

        return redirect()->route('filament.staff.auth.login')->withErrors(['email' => 'This account has no active page permissions. Contact an administrator.']);
    }
}
