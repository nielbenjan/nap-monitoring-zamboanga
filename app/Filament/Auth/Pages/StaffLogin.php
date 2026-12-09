<?php

namespace App\Filament\Auth\Pages;

use App\Filament\Auth\Responses\RoleAwareLoginResponse;
use App\Services\TurnstileVerifier;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Filament\Schemas\Components\Component;
use Filament\Support\Components\Attributes\Exposed;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class StaffLogin extends Login
{
    protected string $view = 'filament.auth.staff-login';

    public ?string $turnstileToken = null;

    #[Exposed]
    public function authenticate(): ?LoginResponse
    {
        if (! $this->isSubmittingMultiFactorChallenge()) {
            $isVerified = app(TurnstileVerifier::class)->verify($this->turnstileToken, 'staff_login', request()->ip());
            $this->turnstileToken = null;

            if (! $isVerified) {
                throw ValidationException::withMessages(['data.email' => 'Please complete the security check.']);
            }
        }

        $response = parent::authenticate();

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

    protected function rateLimit($maxAttempts, $decaySeconds = 60, $method = null, $component = null): void
    {
        $maxAttempts = min($maxAttempts, 3);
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
