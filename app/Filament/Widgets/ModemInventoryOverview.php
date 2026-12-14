<?php

namespace App\Filament\Widgets;

use App\Models\Modem;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ModemInventoryOverview extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = Filament::auth()->user();

        if (! $user?->is_active || ! $user->roleDefinition?->is_active) {
            return false;
        }

        return $user->role === 'ADMIN'
            || collect(['lcps', 'naps', 'subscribers'])
                ->contains(fn (string $permission): bool => $user->hasPermission($permission));
    }

    protected function getStats(): array
    {
        $allModems = Modem::withTrashed();
        $inventoryModems = Modem::query();
        $deletedCount = (clone $allModems)->onlyTrashed()->count();

        return [
            Stat::make('Total modems', (clone $inventoryModems)->count())
                ->description('Active inventory')
                ->icon('heroicon-o-wifi')
                ->color('primary'),
            Stat::make('Available', (clone $inventoryModems)->where('status', 'Available')->count())
                ->description('Ready for deployment')
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make('In use', (clone $inventoryModems)->where('status', 'In Use')->count())
                ->description('Assigned to subscribers')
                ->icon('heroicon-o-user')
                ->color('warning'),
            Stat::make('Damage / repair', (clone $inventoryModems)->whereIn('status', ['Damage', 'Repair'])->count())
                ->description('Needs attention')
                ->icon('heroicon-o-wrench-screwdriver')
                ->color('danger'),
            Stat::make('Deleted', $deletedCount)
                ->description('Soft deleted')
                ->icon('heroicon-o-trash')
                ->color('gray'),
            Stat::make('All records', (clone $allModems)->count())
                ->description('Including deleted')
                ->icon('heroicon-o-rectangle-stack')
                ->color('info'),
        ];
    }
}
