<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Role;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\TurnstileVerifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubscriberPortalController extends Controller
{
    public function login(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'SUBSCRIBER'
                ? redirect()->route('subscriber.dashboard')
                : redirect()->route('landing');
        }

        return view('subscriber.auth.login');
    }

    public function register(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'SUBSCRIBER'
                ? redirect()->route('subscriber.dashboard')
                : redirect()->route('landing');
        }

        return view('subscriber.auth.register');
    }

    public function authenticate(Request $request, TurnstileVerifier $turnstile): RedirectResponse
    {
        if (! $turnstile->verify($request->input('cf-turnstile-response'), 'subscriber_login', $request->ip())) {
            return back()->withErrors(['turnstile' => 'Please complete the security check.'])->onlyInput('email');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $rateLimitKey = $this->loginRateLimitKey($request, $credentials['email']);

        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            $secondsUntilRetry = RateLimiter::availableIn($rateLimitKey);

            return back()
                ->withErrors(['email' => "Too many login attempts. Try again in {$secondsUntilRetry} seconds."])
                ->onlyInput('email');
        }

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            RateLimiter::hit($rateLimitKey, 60);

            if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
                return back()
                    ->withErrors(['email' => 'Too many login attempts. Try again in 60 seconds.'])
                    ->onlyInput('email');
            }

            return back()->withErrors(['email' => 'The email or password is incorrect.'])->onlyInput('email');
        }

        RateLimiter::clear($rateLimitKey);
        $request->session()->regenerate();
        $user = $request->user();
        if (! $user->is_active || $user->role !== 'SUBSCRIBER' || ! $user->subscriber_id || ! $user->roleDefinition?->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'This account cannot access the subscriber portal.'])->onlyInput('email');
        }

        if ($user->hasTwoFactorEnabled()) {
            Auth::logout();
            $request->session()->put('two_factor.pending_user_id', $user->getKey());
            $request->session()->put('two_factor.remember', $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->route('two-factor.challenge');
        }

        return redirect()->intended(route('subscriber.dashboard'));
    }

    private function loginRateLimitKey(Request $request, string $email): string
    {
        return 'subscriber-login:'.hash('sha256', mb_strtolower(trim($email)).'|'.$request->ip());
    }

    public function store(Request $request, TurnstileVerifier $turnstile): RedirectResponse
    {
        if (! $turnstile->verify($request->input('cf-turnstile-response'), 'subscriber_register', $request->ip())) {
            return back()->withErrors(['turnstile' => 'Please complete the security check.'])->withInput($request->except(['password', 'password_confirmation', 'cf-turnstile-response']));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data): User {
            $role = Role::query()->where('role_key', 'SUBSCRIBER')->where('is_active', true)->firstOrFail();
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $role->role_key,
                'is_active' => true,
            ]);
            $subscriber = Subscriber::query()->create([
                'subscriber_name' => $data['name'],
                'subscriber_phone' => $data['phone'],
                'subscriber_email' => $data['email'],
                'subscriber_address' => $data['address'],
                'status' => 'INACTIVE',
                'billing_frequency' => 'monthly',
                'payment_terms' => 'prepaid',
                'user_id' => $user->getKey(),
            ]);
            $user->subscriber()->associate($subscriber);
            $user->save();

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('subscriber.dashboard')->with('success', 'Your service request was submitted. It will appear as pending until the network team activates it.');
    }

    public function dashboard(Request $request): View
    {
        $subscriber = $request->user()->subscriber()->with(['package', 'nap.lcp.olt'])->firstOrFail();

        return view('subscriber.dashboard', compact('subscriber'));
    }

    public function packages(Request $request): View
    {
        $subscriber = $request->user()->subscriber()->with(['package', 'packageAssignments'])->firstOrFail();
        $assignedPackageIds = $subscriber->packageAssignments->pluck('package_id')->all();

        if ($assignedPackageIds === [] && $subscriber->package_id) {
            $assignedPackageIds = [$subscriber->package_id];
        }

        return view('subscriber.packages', [
            'subscriber' => $subscriber,
            'assignedPackageIds' => $assignedPackageIds,
            'packages' => Package::query()->where('status', true)->orderBy('price')->orderBy('name')->get(),
        ]);
    }

    public function updatePackage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'package_id' => ['required', 'string', Rule::exists('packages', 'package_id')->where('status', true)],
        ]);

        $subscriber = $request->user()->subscriber()->firstOrFail();
        DB::transaction(function () use ($subscriber, $data): void {
            $subscriber->update(['package_id' => $data['package_id']]);
            $subscriber->packageAssignments()->firstOrCreate(['package_id' => $data['package_id']]);
        });

        return back()->with('success', 'Your package selection has been updated.');
    }

    public function profile(Request $request): View
    {
        return view('subscriber.profile', [
            'subscriber' => $request->user()->subscriber()->firstOrFail(),
        ]);
    }

    public function settings(): View
    {
        return view('subscriber.settings');
    }
}
