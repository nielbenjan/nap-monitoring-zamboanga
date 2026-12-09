<?php

namespace App\Filament\Pages;

use App\Models\PasswordResetRequest as PasswordResetApproval;
use App\Services\PasswordResetAccountResolver;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Schema;
use UnitEnum;

class PasswordResetApprovals extends Page
{
    protected static ?string $navigationLabel = 'Password reset approvals';

    protected static ?string $title = 'Password reset approvals';

    protected static string|UnitEnum|null $navigationGroup = 'Management';

    protected static ?int $navigationSort = 89;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;

    protected static ?string $slug = 'password-reset-approvals';

    protected string $view = 'filament.pages.password-reset-approvals';

    public static function canAccess(): bool
    {
        return Filament::auth()->user()?->role === 'ADMIN';
    }

    public static function getNavigationBadge(): ?string
    {
        if (! Schema::hasTable('password_reset_requests')) {
            return null;
        }

        $pendingCount = PasswordResetApproval::query()->where('status', 'pending')->count();

        return $pendingCount > 0 ? (string) $pendingCount : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    protected function getViewData(): array
    {
        $requests = PasswordResetApproval::query()
            ->with(['user', 'reviewer'])
            ->latest()
            ->paginate(20);
        $accountResolver = app(PasswordResetAccountResolver::class);

        foreach ($requests as $passwordResetApproval) {
            if (! $passwordResetApproval->user) {
                $passwordResetApproval->setRelation('user', $accountResolver->findUser($passwordResetApproval->email));
            }
        }

        return [
            'requests' => $requests,
            'pendingCount' => PasswordResetApproval::query()->where('status', 'pending')->count(),
        ];
    }
}
