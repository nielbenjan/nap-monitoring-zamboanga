<?php

namespace App\Filament\Pages;

use App\Models\PasswordResetRequest;
use App\Models\Role;
use App\Models\SecuritySetting;
use App\Models\User;
use App\Services\PasswordPolicy;
use App\Services\PasswordResetAccountResolver;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;

class AccountSettings extends Page
{
    protected static bool $shouldRegisterNavigation = false;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $slug = 'settings';

    protected static ?string $title = 'Settings';

    protected string $view = 'filament.pages.account-settings';

    protected Width|string|null $maxContentWidth = Width::Full;

    protected function getViewData(): array
    {
        $isAdministrator = Filament::auth()->user()?->role === 'ADMIN';
        $passwordResetRequests = $isAdministrator
            ? PasswordResetRequest::query()->with(['user', 'reviewer'])->latest()->paginate(20, ['*'], 'passwordResetApprovalsPage')->fragment('password-reset-approvals')
            : null;

        if ($passwordResetRequests !== null) {
            $accountResolver = app(PasswordResetAccountResolver::class);

            foreach ($passwordResetRequests as $passwordResetRequest) {
                if (! $passwordResetRequest->user) {
                    $passwordResetRequest->setRelation('user', $accountResolver->findUser($passwordResetRequest->email));
                }
            }
        }

        return [
            'securitySettings' => SecuritySetting::current(),
            'securityUsers' => User::query()
                ->where('role', '<>', 'ADMIN')
                ->with('roleDefinition')
                ->orderBy('role')
                ->orderBy('name')
                ->paginate(25, ['*'], 'securityUsersPage'),
            'securityRoles' => Role::query()->where('role_key', '<>', 'ADMIN')->orderBy('name')->get(),
            'passwordPolicyDescription' => app(PasswordPolicy::class)->description(),
            'passwordResetRequests' => $passwordResetRequests,
            'pendingPasswordResetCount' => $isAdministrator
                ? PasswordResetRequest::query()->where('status', 'pending')->count()
                : 0,
        ];
    }

    public static function canAccess(): bool
    {
        $user = Filament::auth()->user();

        return $user !== null && $user->role !== 'SUBSCRIBER';
    }
}
