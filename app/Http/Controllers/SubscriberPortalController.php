<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Role;
use App\Models\SecuritySetting;
use App\Models\Subscriber;
use App\Models\SubscriberPackageChangeRequest;
use App\Models\User;
use App\Services\LoginAttemptPolicy;
use App\Services\NumericCaptcha;
use App\Services\PasswordPolicy;
use App\Services\TurnstileVerifier;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubscriberPortalController extends Controller
{
    public function login(Request $request, NumericCaptcha $captcha): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'SUBSCRIBER'
                ? redirect()->route('subscriber.dashboard')
                : redirect()->route('landing');
        }

        return view('subscriber.auth.login', ['captchaPrompt' => $captcha->issue($request)]);
    }

    public function register(PasswordPolicy $passwordPolicy): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'SUBSCRIBER'
                ? redirect()->route('subscriber.dashboard')
                : redirect()->route('landing');
        }

        return view('subscriber.auth.register', ['passwordPolicyDescription' => $passwordPolicy->description()]);
    }

    public function authenticate(Request $request, TurnstileVerifier $turnstile, NumericCaptcha $captcha, LoginAttemptPolicy $attemptPolicy): RedirectResponse
    {
        $email = $request->string('email')->toString();
        $user = User::query()->where('email', $email)->first();

        if ($user && ! $attemptPolicy->canAttempt($user)) {
            return back()->withErrors(['email' => $attemptPolicy->lockStatus($user)])->onlyInput('email');
        }

        if (! $captcha->verify($request, $request->input('captcha_answer'))) {
            return back()->withErrors(['captcha_answer' => 'Solve the numeric check before signing in.'])->onlyInput('email');
        }

        if (! $turnstile->verify($request->input('cf-turnstile-response'), 'subscriber_login', $request->ip())) {
            return back()->withErrors(['turnstile' => 'Please complete the security check.'])->onlyInput('email');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $rateLimitKey = $this->loginRateLimitKey($request, $credentials['email']);

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $secondsUntilRetry = RateLimiter::availableIn($rateLimitKey);

            return back()
                ->withErrors(['email' => "Too many login attempts. Try again in {$secondsUntilRetry} seconds."])
                ->onlyInput('email');
        }

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            RateLimiter::hit($rateLimitKey, 60);

            if ($user) {
                $user->refresh();

                if (! $attemptPolicy->canAttempt($user)) {
                    return back()->withErrors(['email' => $attemptPolicy->lockStatus($user)])->onlyInput('email');
                }
            }

            if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
                return back()
                    ->withErrors(['email' => 'Too many login attempts. Try again in 60 seconds.'])
                    ->onlyInput('email');
            }

            return back()->withErrors(['email' => 'The email or password is incorrect.'])->onlyInput('email');
        }

        RateLimiter::clear($rateLimitKey);
        $request->session()->regenerate();
        $user = $request->user();

        if ($user->role === 'SUBSCRIBER' && $user->subscriber()->where('status', 'SUSPENDED')->exists()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('subscriber.login')->withErrors([
                'email' => 'Your subscriber account has been suspended. Contact your service administrator for assistance.',
            ]);
        }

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

        return redirect($user->dashboardRoute());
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

        $region = $request->input('region');
        $provinces = filled($region) ? config('ph_locations.'.$region, []) : [];

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:32'],
            'middle_name' => ['nullable', 'string', 'max:32'],
            'last_name' => ['required', 'string', 'max:32'],
            'name_suffix' => ['nullable', 'string', 'max:10', Rule::in(array_keys(config('name_suffixes')))],
            'region' => ['required', 'string', Rule::in(array_keys(config('ph_locations')))],
            'province' => [Rule::requiredIf($region !== 'National Capital Region (NCR)'), 'nullable', 'string', Rule::in($provinces)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:11', 'regex:/^[0-9]{1,11}$/'],
            'address' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', app(PasswordPolicy::class)->rules(), 'confirmed'],
        ]);

        $data['name'] = User::formatStructuredName($data);

        $user = DB::transaction(function () use ($data): User {
            $role = Role::query()->where('role_key', 'SUBSCRIBER')->where('is_active', true)->firstOrFail();
            $user = User::query()->create([
                'name' => $data['name'],
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'] ?? null,
                'last_name' => $data['last_name'],
                'name_suffix' => $data['name_suffix'] ?? null,
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $role->role_key,
                'is_active' => true,
                'region' => $data['region'],
                'province' => $data['province'] ?? null,
            ]);
            $subscriber = Subscriber::query()->create([
                'subscriber_name' => $data['name'],
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'] ?? null,
                'last_name' => $data['last_name'],
                'name_suffix' => $data['name_suffix'] ?? null,
                'subscriber_phone' => $data['phone'],
                'subscriber_email' => $data['email'],
                'subscriber_address' => $data['address'],
                'region' => $data['region'],
                'province' => $data['province'] ?? null,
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
            'pendingPackageRequest' => $subscriber->packageChangeRequests()->with('package')->where('status', 'pending')->latest()->first(),
            'latestPackageRequest' => $subscriber->packageChangeRequests()->with('package')->latest()->first(),
            'packages' => Package::query()->where('status', true)->orderBy('price')->orderBy('name')->get(),
        ]);
    }

    public function updatePackage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'package_id' => ['required', 'string', Rule::exists('packages', 'package_id')->where('status', true)],
        ]);

        $subscriber = $request->user()->subscriber()->firstOrFail();
        $packageRequest = DB::transaction(function () use ($subscriber, $data): ?SubscriberPackageChangeRequest {
            $lockedSubscriber = Subscriber::query()->lockForUpdate()->findOrFail($subscriber->getKey());

            if ($lockedSubscriber->packageChangeRequests()->where('status', 'pending')->exists()) {
                return null;
            }

            if ($lockedSubscriber->packageAssignments()->where('package_id', $data['package_id'])->exists()
                || (string) $lockedSubscriber->package_id === (string) $data['package_id']) {
                return null;
            }

            return $lockedSubscriber->packageChangeRequests()->create([
                'package_id' => $data['package_id'],
                'status' => 'pending',
            ]);
        });

        if (! $packageRequest) {
            return back()->with('info', 'You already have a pending package request, or this package is already assigned to your account.');
        }

        $packageRequest->load('package');
        $recipients = User::query()
            ->where('is_active', true)
            ->where('is_locked', false)
            ->whereHas('roleDefinition', function ($roleQuery): void {
                $roleQuery->where('is_active', true)->where(function ($permissionsQuery): void {
                    $permissionsQuery->where('role_key', 'ADMIN')->orWhereJsonContains('permissions', 'subscribers');
                });
            })
            ->get();

        foreach ($recipients as $recipient) {
            $panelId = $recipient->role === 'ADMIN' ? 'admin' : 'staff';

            Notification::make()
                ->title('Subscriber package approval requested')
                ->body("{$subscriber->display_name} requested the {$packageRequest->package->name} package.")
                ->icon('heroicon-o-cube')
                ->warning()
                ->actions([
                    Action::make('review')
                        ->label('Review request')
                        ->url(route("filament.{$panelId}.pages.subscriber-package-approvals"))
                        ->markAsRead(),
                ])
                ->sendToDatabase($recipient, isEventDispatched: true);
        }

        return back()->with('success', 'Your package request was sent. It will be assigned after an administrator or authorized staff member approves it.');
    }

    public function profile(Request $request): View
    {
        return view('subscriber.profile', [
            'subscriber' => $request->user()->subscriber()->firstOrFail(),
        ]);
    }

    public function settings(PasswordPolicy $passwordPolicy): View
    {
        return view('subscriber.settings', [
            'passwordPolicyDescription' => $passwordPolicy->description(),
            'twoFactorAvailable' => SecuritySetting::current()->two_factor_available,
        ]);
    }
}
