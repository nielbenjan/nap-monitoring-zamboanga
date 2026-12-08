<?php

namespace App\Filament\Auth\Pages;

use App\Services\TurnstileVerifier;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login;
use Filament\Schemas\Components\Component;
use Filament\Support\Components\Attributes\Exposed;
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

        return parent::authenticate();
    }

    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()->label('Email Address');
    }
}
