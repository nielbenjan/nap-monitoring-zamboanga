<?php

namespace App\Filament\Pages;

use Filament\Facades\Filament;
use Filament\Pages\Page;

class PasswordResetApprovals extends Page
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $title = 'Password reset approvals';

    protected static ?string $slug = 'password-reset-approvals';

    public static function canAccess(): bool
    {
        return Filament::auth()->user()?->role === 'ADMIN';
    }

    public function mount(): void
    {
        redirect()->to(AccountSettings::getUrl(panel: 'admin').'#password-reset-approvals');
    }
}
