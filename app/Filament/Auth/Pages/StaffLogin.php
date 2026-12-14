<?php

namespace App\Filament\Auth\Pages;

use App\Filament\Auth\Responses\RoleAwareLoginResponse;
use App\Models\User;
use App\Services\LoginAttemptPolicy;
use App\Services\NumericCaptcha;
use App\Services\TurnstileVerifier;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Exposed;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class StaffLogin extends Login
{
    protected string $view = 'filament.auth.staff-login';

    public ?string $turnstileToken = null;

    public ?string $captchaPrompt = null;

    public function mount(): void
    {
        if (! Filament::auth()->check()) {
            redirect()->route('landing');

            return;
        }

        parent::mount();
        $this->captchaPrompt = app(NumericCaptcha::class)->issue(request());
    }

    #[Exposed]
    public function authenticate(): ?LoginResponse
    {
        if (! $this->isSubmittingMultiFactorChallenge()) {
            $email = is_string($this->data['email'] ?? null) ? $this->data['email'] : '';
            $user = User::query()->where('email', $email)->first();
            $attemptPolicy = app(LoginAttemptPolicy::class);

            if ($user && ! $attemptPolicy->canAttempt($user)) {
                throw ValidationException::withMessages(['data.email' => $attemptPolicy->lockStatus($user)]);
            }

            $isVerified = app(TurnstileVerifier::class)->verify($this->turnstileToken, 'staff_login', request()->ip());
            $this->turnstileToken = null;

            if (! $isVerified) {
                throw ValidationException::withMessages(['data.email' => 'Please complete the security check.']);
            }

            if (! app(NumericCaptcha::class)->verify(request(), $this->data['captchaAnswer'] ?? null)) {
                $this->captchaPrompt = app(NumericCaptcha::class)->issue(request());
                $this->data['captchaAnswer'] = null;
                throw ValidationException::withMessages(['data.captchaAnswer' => 'Solve the numeric check before signing in.']);
            }
        }

        try {
            $response = parent::authenticate();
        } catch (ValidationException $exception) {
            $this->data['captchaAnswer'] = null;
            $this->captchaPrompt = app(NumericCaptcha::class)->issue(request());
            $email = is_string($this->data['email'] ?? null) ? $this->data['email'] : '';
            $user = $email === '' ? null : User::query()->where('email', $email)->first();

            if ($user && ! app(LoginAttemptPolicy::class)->canAttempt($user)) {
                throw ValidationException::withMessages([
                    'data.email' => app(LoginAttemptPolicy::class)->lockStatus($user),
                ]);
            }

            throw $exception;
        }

        if ($response === null || ! Filament::auth()->check()) {
            return $response;
        }

        $user = Filament::auth()->user();

        if ($user !== null && method_exists($user, 'hasTwoFactorEnabled') && $user->hasTwoFactorEnabled()) {
            request()->session()->put('two_factor.remember', (bool) ($this->data['remember'] ?? false));
        }

        return app(RoleAwareLoginResponse::class);
    }

    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()->label('Email Address');
    }

    public function form(Schema $schema): Schema
    {
        return parent::form($schema)->components([
            $this->getEmailFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getRememberFormComponent(),
            TextInput::make('captchaAnswer')
                ->label(fn (): string => 'Numeric check: '.$this->captchaPrompt)
                ->extraFieldWrapperAttributes(['class' => 'nap-captcha-field'])
                ->visible(fn (): bool => filled($this->captchaPrompt))
                ->required()
                ->type('text')
                ->inputMode('numeric')
                ->maxLength(2)
                ->rule('regex:/^[0-9]{1,2}$/')
                ->extraInputAttributes([
                    'style' => 'width: 7.5rem; max-width: 7.5rem',
                    'onbeforeinput' => 'if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()',
                    'oninput' => "this.value = this.value.replace(/[^0-9]/g, '').slice(0, 2)",
                ])
                ->autocomplete(false),
        ]);
    }

    protected function rateLimit($maxAttempts, $decaySeconds = 60, $method = null, $component = null): void
    {
        $maxAttempts = min($maxAttempts, 5);
        $method ??= 'authenticate';
        $component ??= static::class;
        $rateLimitKey = $this->getRateLimitKey($method, $component);

        if ($this->isRateLimited($maxAttempts, $method, $component)) {
            throw new TooManyRequestsException(
                $component ?? static::class,
                $method ?? 'authenticate',
                request()->ip(),
                RateLimiter::availableIn($rateLimitKey),
            );
        }

        $this->hitRateLimiter($method, $decaySeconds, $component);
    }
}
