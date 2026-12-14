<?php

namespace App\Http\Controllers;

use App\Filament\Pages\AccountSettings;
use App\Models\Role;
use App\Models\SecuritySetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminSecuritySettingsController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'session_timeout_minutes' => ['required', 'integer', 'min:5', 'max:1440'],
            'password_min_length' => ['required', 'integer', 'min:8', 'max:128'],
            'password_require_uppercase' => ['nullable', 'boolean'],
            'password_require_lowercase' => ['nullable', 'boolean'],
            'password_require_number' => ['nullable', 'boolean'],
            'password_require_symbol' => ['nullable', 'boolean'],
            'two_factor_available' => ['nullable', 'boolean'],
        ]);

        foreach (['password_require_uppercase', 'password_require_lowercase', 'password_require_number', 'password_require_symbol', 'two_factor_available'] as $field) {
            $data[$field] = $request->boolean($field);
        }

        SecuritySetting::current()->update($data);

        return back()->with('security_status', 'Security settings updated and applied to all accounts.');
    }

    public function updateLoginCaptcha(Request $request): RedirectResponse
    {
        $request->validate([
            'numeric_captcha_enabled' => ['required', 'boolean'],
        ]);

        SecuritySetting::current()->update([
            'numeric_captcha_enabled' => $request->boolean('numeric_captcha_enabled'),
        ]);

        return redirect()
            ->to(AccountSettings::getUrl(panel: 'admin').'#login-captcha')
            ->with('security_status', 'Login CAPTCHA setting updated.');
    }

    public function updateAccount(Request $request, User $user): RedirectResponse
    {
        abort_if($user->role === 'ADMIN', 403);
        $data = $request->validate(['action' => ['required', Rule::in(['activate', 'deactivate', 'lock', 'unlock'])]]);

        if ($request->user()->is($user) && in_array($data['action'], ['deactivate', 'lock'], true)) {
            return back()->withErrors(['account' => 'You cannot disable or lock your own account.']);
        }

        match ($data['action']) {
            'activate' => $user->forceFill(['is_active' => true])->save(),
            'deactivate' => $user->forceFill(['is_active' => false])->save(),
            'lock' => $user->forceFill(['is_locked' => true, 'login_locked_until' => null])->save(),
            'unlock' => $user->forceFill(['is_locked' => false, 'login_failed_attempts' => 0, 'login_locked_until' => null])->save(),
        };

        return back()->with('security_status', 'Account control updated for '.$user->display_name.'.');
    }

    public function updateRole(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->role_key === 'ADMIN', 403);
        $permissions = $role->role_key === 'SUBSCRIBER'
            ? ['subscriber_dashboard', 'subscriber_packages', 'subscriber_profile']
            : ['olts', 'lcps', 'naps', 'subscribers'];
        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($permissions)],
        ]);
        $role->update(['permissions' => $data['permissions'] ?? []]);

        return back()->with('security_status', 'Access rules updated for '.$role->name.'.');
    }
}
