<?php

namespace App\Http\Controllers;

use App\Filament\Pages\MyProfile;
use App\Models\SecuritySetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use PragmaRX\Google2FAQRCode\Google2FA;

class TwoFactorAuthenticationController extends Controller
{
    public function show(Request $request, Google2FA $google2fa): View
    {
        $user = $request->user();
        $secret = $request->session()->get('two_factor.setup_secret');
        $qrCode = is_string($secret)
            ? $google2fa->getQRCodeInline(config('app.name'), $user->email, $secret, 220)
            : null;

        return view('auth.two-factor', [
            'isEnabled' => $user->hasTwoFactorEnabled(),
            'canEnable' => SecuritySetting::current()->two_factor_available,
            'qrCode' => $qrCode,
            'secret' => $secret,
            'profileSettingsUrl' => $this->profileSettingsUrl($user),
        ]);
    }

    public function startSetup(Request $request, Google2FA $google2fa): RedirectResponse
    {
        abort_unless(SecuritySetting::current()->two_factor_available, 403, 'Two-factor enrollment is currently disabled by your administrator.');
        abort_if($request->user()->hasTwoFactorEnabled(), 409);

        $request->session()->put('two_factor.setup_secret', $google2fa->generateSecretKey(16));

        return redirect()->route('two-factor.show');
    }

    public function cancelSetup(Request $request): RedirectResponse
    {
        $request->session()->forget('two_factor.setup_secret');

        return redirect()->to($this->profileSettingsUrl($request->user()));
    }

    public function confirmSetup(Request $request, Google2FA $google2fa): RedirectResponse
    {
        abort_unless(SecuritySetting::current()->two_factor_available, 403, 'Two-factor enrollment is currently disabled by your administrator.');
        abort_if($request->user()->hasTwoFactorEnabled(), 409);

        $data = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);
        $secret = $request->session()->get('two_factor.setup_secret');

        if (! is_string($secret) || ! $google2fa->verifyKey($secret, $data['code'], 1)) {
            return back()->withErrors(['code' => 'The authentication code is invalid or expired.']);
        }

        $request->user()->forceFill(['app_authentication_secret' => $secret])->save();
        $request->session()->forget('two_factor.setup_secret');

        return redirect()->route('two-factor.show')->with('success', 'Two-factor authentication is enabled.');
    }

    public function disable(Request $request, Google2FA $google2fa): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'code' => ['required', 'digits:6'],
        ]);
        $user = $request->user();

        if (! $user->hasTwoFactorEnabled() || ! $google2fa->verifyKey($user->app_authentication_secret, $data['code'], 1)) {
            return back()->withErrors(['code' => 'The authentication code is invalid or expired.']);
        }

        $user->forceFill(['app_authentication_secret' => null])->save();

        return redirect()->route('two-factor.show')->with('success', 'Two-factor authentication is disabled.');
    }

    public function challenge(): View|RedirectResponse
    {
        $user = $this->pendingUser(request());

        if (! $user) {
            return redirect()->route('landing');
        }

        return view('auth.two-factor-challenge', ['user' => $user]);
    }

    public function verifyChallenge(Request $request, Google2FA $google2fa): RedirectResponse
    {
        $user = $this->pendingUser($request);

        abort_unless($user, 403);

        $data = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        if (! $user->hasTwoFactorEnabled() || ! $google2fa->verifyKey($user->app_authentication_secret, $data['code'], 1)) {
            return back()->withErrors(['code' => 'The authentication code is invalid or expired.']);
        }

        $remember = (bool) $request->session()->pull('two_factor.remember', false);
        $request->session()->forget('two_factor.pending_user_id');
        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect($user->dashboardRoute());
    }

    private function profileSettingsUrl(User $user): string
    {
        return match ($user->role) {
            'ADMIN' => MyProfile::getUrl(panel: 'admin'),
            'SUBSCRIBER' => route('subscriber.profile'),
            default => MyProfile::getUrl(panel: 'staff'),
        };
    }

    private function pendingUser(Request $request): ?User
    {
        $userId = $request->session()->get('two_factor.pending_user_id');

        if (! is_string($userId)) {
            return null;
        }

        $user = User::query()->find($userId);

        $hasPortalAccess = $user && match ($user->role) {
            'ADMIN' => true,
            'SUBSCRIBER' => (bool) $user->subscriber_id,
            default => $user->isStaff(),
        };

        if (! $user || ! $user->is_active || $user->is_locked || ! $user->roleDefinition?->is_active || ! $user->hasTwoFactorEnabled() || ! $hasPortalAccess) {
            $request->session()->forget(['two_factor.pending_user_id', 'two_factor.remember']);

            return null;
        }

        return $user;
    }
}
