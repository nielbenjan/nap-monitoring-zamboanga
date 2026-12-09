<?php

namespace App\Filament\Auth\Responses;

use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoleAwareLoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse
    {
        /** @var Request $request */
        $user = $request->user();

        if (! $user->hasTwoFactorEnabled()) {
            return redirect($user->dashboardRoute());
        }

        $request->session()->put('two_factor.pending_user_id', $user->getKey());
        Filament::auth()->logout();
        $request->session()->regenerate();

        return redirect()->route('two-factor.challenge');
    }
}
