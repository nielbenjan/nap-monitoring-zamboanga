<?php

namespace App\Filament\Pages;

use App\Models\Role;
use App\Models\SecuritySetting;
use App\Models\User;
use App\Services\PasswordPolicy;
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
        ];
    }

    public static function canAccess(): bool
    {
        $user = Filament::auth()->user();

        return $user !== null && $user->role !== 'SUBSCRIBER';
    }
}
