<?php

namespace App\Filament\Widgets;

use App\Models\Lcp;
use App\Models\Modem;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Package;
use App\Models\Subscriber;
use Filament\Facades\Filament;
use Filament\Widgets\Widget;

class DashboardOverviewWidget extends Widget
{
    protected static ?int $sort = -2;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.dashboard-overview';

    public static function canView(): bool
    {
        $user = Filament::auth()->user();

        return $user?->is_active
            && $user->roleDefinition?->is_active
            && collect(['olts', 'lcps', 'naps', 'subscribers'])
                ->contains(fn (string $permission): bool => $user->hasPermission($permission));
    }

    protected function getViewData(): array
    {
        $user = Filament::auth()->user();
        $isAdmin = $user?->role === 'ADMIN';
        $canViewSubscribers = $user?->hasPermission('subscribers') ?? false;
        $canViewNaps = $user?->hasPermission('naps') ?? false;
        $subscriberStatuses = [
            'ACTIVE' => 'Active',
            'INACTIVE' => 'Inactive',
            'SUSPENDED' => 'Suspended',
            'DISCONNECTED' => 'Disconnected',
        ];

        $subscriberCounts = $canViewSubscribers
            ? collect($subscriberStatuses)->mapWithKeys(fn (string $label, string $status): array => [
                $status => Subscriber::query()->where('status', $status)->count(),
            ])
            : collect();

        $totalSubscribers = (int) $subscriberCounts->sum();

        $percentage = fn (int $value, int $total): int => $total > 0
            ? min(100, (int) round(($value / $total) * 100))
            : 0;

        $inventoryCards = [];
        if ($isAdmin) {
            $inventoryCards[] = [
                'label' => 'Modems',
                'count' => Modem::query()->count(),
                'detail' => Modem::query()->where('status', 'Available')->count().' available',
                'href' => route('filament.admin.resources.modems.index'),
                'tone' => 'blue',
            ];
        }

        foreach ([
            'olts' => ['label' => 'OLTs', 'model' => Olt::class, 'route' => 'filament.admin.resources.olts.index', 'tone' => 'blue'],
            'lcps' => ['label' => 'LCPs', 'model' => Lcp::class, 'route' => 'filament.admin.resources.lcps.index', 'tone' => 'green'],
            'naps' => ['label' => 'NAPs', 'model' => Nap::class, 'route' => 'filament.admin.resources.naps.index', 'tone' => 'amber'],
        ] as $permission => $definition) {
            if (! $user?->hasPermission($permission)) {
                continue;
            }

            $query = $definition['model']::query();
            $inventoryCards[] = [
                'label' => $definition['label'],
                'count' => (clone $query)->count(),
                'detail' => (clone $query)->where('status', 'ACTIVE')->count().' active',
                'href' => route($definition['route']),
                'tone' => $definition['tone'],
            ];
        }

        if ($canViewSubscribers) {
            $inventoryCards[] = [
                'label' => 'Subscribers',
                'count' => $totalSubscribers,
                'detail' => ($subscriberCounts['ACTIVE'] ?? 0).' active',
                'href' => route('filament.admin.resources.subscribers.index'),
                'tone' => 'cyan',
            ];
        }

        $healthMetrics = [];
        foreach ([
            ['permission' => 'olts', 'label' => 'Active OLTs', 'model' => Olt::class, 'tone' => 'blue'],
            ['permission' => 'lcps', 'label' => 'Active LCPs', 'model' => Lcp::class, 'tone' => 'green'],
            ['permission' => 'naps', 'label' => 'Active NAPs', 'model' => Nap::class, 'tone' => 'amber'],
        ] as $definition) {
            if (! $user?->hasPermission($definition['permission'])) {
                continue;
            }

            $total = $definition['model']::query()->count();
            $active = $definition['model']::query()->where('status', 'ACTIVE')->count();
            $healthMetrics[] = [
                'label' => $definition['label'],
                'value' => $active,
                'total' => $total,
                'percent' => $percentage($active, $total),
                'tone' => $definition['tone'],
            ];
        }

        if ($canViewSubscribers) {
            $healthMetrics[] = [
                'label' => 'Active subscribers',
                'value' => $subscriberCounts['ACTIVE'],
                'total' => $totalSubscribers,
                'percent' => $percentage($subscriberCounts['ACTIVE'], $totalSubscribers),
                'tone' => 'cyan',
            ];

            $healthMetrics[] = [
                'label' => 'Disconnected subscribers',
                'value' => $subscriberCounts['DISCONNECTED'],
                'total' => $totalSubscribers,
                'percent' => $percentage($subscriberCounts['DISCONNECTED'], $totalSubscribers),
                'tone' => 'gray',
            ];
        }

        if ($canViewNaps && $canViewSubscribers) {
            $napCapacity = (int) Nap::query()->where('status', 'ACTIVE')->sum('max_subscribers');
            $assignedNapPorts = Subscriber::query()
                ->whereNotNull('nap_port')
                ->whereNull('port_freed_at')
                ->where('status', '!=', 'DISCONNECTED')
                ->whereHas('nap', fn ($query) => $query->where('status', 'ACTIVE'))
                ->count();
            $healthMetrics[] = [
                'label' => 'NAP capacity used',
                'value' => $assignedNapPorts,
                'total' => $napCapacity,
                'percent' => $percentage($assignedNapPorts, $napCapacity),
                'tone' => 'amber',
            ];
        }

        return [
            'dashboardTitle' => $isAdmin ? 'Administrator dashboard' : $user?->role_label.' dashboard',
            'dashboardDescription' => $isAdmin
                ? 'Overview of all network inventory and subscriber services.'
                : 'Overview for '.$user?->role_label.' with data limited to your assigned pages.',
            'inventoryCards' => $inventoryCards,
            'showSubscriberSections' => $canViewSubscribers,
            'showTopPackages' => $isAdmin,
            'subscriberStatuses' => collect($subscriberStatuses)
                ->when($canViewSubscribers, fn ($statuses) => $statuses->map(fn (string $label, string $status): array => [
                    'label' => $label,
                    'count' => $subscriberCounts[$status],
                    'tone' => match ($status) {
                        'ACTIVE' => 'green',
                        'SUSPENDED' => 'amber',
                        'DISCONNECTED' => 'gray',
                        default => 'rose',
                    },
                ]))
                ->values(),
            'topPackages' => $isAdmin ? Package::query()
                ->withCount(['subscribers' => fn ($query) => $query->whereHas('subscriber')])
                ->whereHas('subscribers', fn ($query) => $query->whereHas('subscriber'))
                ->orderByDesc('subscribers_count')
                ->limit(5)
                ->get() : collect(),
            'quickActions' => collect([
                'olts' => ['label' => 'Add OLT', 'href' => route('filament.admin.resources.olts.index', ['action' => 'create']), 'tone' => 'blue'],
                'lcps' => ['label' => 'Add LCP', 'href' => route('filament.admin.resources.lcps.index', ['action' => 'create']), 'tone' => 'green'],
                'naps' => ['label' => 'Add NAP', 'href' => route('filament.admin.resources.naps.index', ['action' => 'create']), 'tone' => 'amber'],
                'subscribers' => ['label' => 'Add Subscriber', 'href' => route('filament.admin.resources.subscribers.index', ['action' => 'create']), 'tone' => 'cyan'],
            ])->filter(fn (array $action, string $permission): bool => $user?->hasPermission($permission) ?? false)->values(),
            'healthMetrics' => $healthMetrics,
            'systemOverview' => collect($inventoryCards)->map(fn (array $card): array => [
                'label' => $card['label'],
                'count' => $card['count'],
                'tone' => $card['tone'],
            ])->all(),
        ];
    }
}
