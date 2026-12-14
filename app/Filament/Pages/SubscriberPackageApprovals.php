<?php

namespace App\Filament\Pages;

use App\Models\SubscriberPackageChangeRequest;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Schema;
use UnitEnum;

class SubscriberPackageApprovals extends Page
{
    protected static ?string $navigationLabel = 'Package approvals';

    protected static ?string $title = 'Subscriber package approvals';

    protected static string|UnitEnum|null $navigationGroup = 'Management';

    protected static ?int $navigationSort = 88;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static ?string $slug = 'subscriber-package-approvals';

    protected string $view = 'filament.pages.subscriber-package-approvals';

    public static function canAccess(): bool
    {
        $user = Filament::auth()->user();

        return $user?->role === 'ADMIN' || ($user?->isStaff() && $user->hasPermission('subscribers'));
    }

    public static function getNavigationBadge(): ?string
    {
        if (! Schema::hasTable('subscriber_package_change_requests')) {
            return null;
        }

        $pendingCount = SubscriberPackageChangeRequest::query()->where('status', 'pending')->count();

        return $pendingCount > 0 ? (string) $pendingCount : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    protected function getViewData(): array
    {
        return [
            'requests' => SubscriberPackageChangeRequest::query()
                ->with(['subscriber', 'package', 'reviewer'])
                ->latest()
                ->paginate(20),
            'pendingCount' => SubscriberPackageChangeRequest::query()->where('status', 'pending')->count(),
        ];
    }
}
