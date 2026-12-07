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
        return Filament::auth()->user()?->role === 'ADMIN';
    }

    protected function getViewData(): array
    {
        $subscriberStatuses = [
            'ACTIVE' => 'Active',
            'INACTIVE' => 'Inactive',
            'SUSPENDED' => 'Suspended',
            'DISCONNECTED' => 'Disconnected',
        ];

        $subscriberCounts = collect($subscriberStatuses)
            ->mapWithKeys(fn (string $label, string $status): array => [
                $status => Subscriber::query()->where('status', $status)->count(),
            ]);

        $totalSubscribers = $subscriberCounts->sum();
        $activeNaps = Nap::query()->where('status', 'ACTIVE');
        $napCapacity = (int) (clone $activeNaps)->sum('max_subscribers');
        $assignedNapPorts = Subscriber::query()
            ->whereNotNull('nap_port')
            ->whereNull('port_freed_at')
            ->where('status', '!=', 'DISCONNECTED')
            ->whereHas('nap', fn ($query) => $query->where('status', 'ACTIVE'))
            ->count();

        $percentage = fn (int $value, int $total): int => $total > 0
            ? min(100, (int) round(($value / $total) * 100))
            : 0;

        $modemCount = Modem::query()->count();
        $oltCount = Olt::query()->count();
        $lcpCount = Lcp::query()->count();
        $napCount = Nap::query()->count();

        return [
            'inventoryCards' => [
                [
                    'label' => 'Modems',
                    'count' => $modemCount,
                    'detail' => Modem::query()->where('status', 'Available')->count().' available',
                    'href' => route('filament.admin.resources.modems.index'),
                    'tone' => 'blue',
                ],
                [
                    'label' => 'OLTs',
                    'count' => $oltCount,
                    'detail' => Olt::query()->where('status', 'ACTIVE')->count().' active',
                    'href' => route('filament.admin.resources.olts.index'),
                    'tone' => 'blue',
                ],
                [
                    'label' => 'LCPs',
                    'count' => $lcpCount,
                    'detail' => Lcp::query()->where('status', 'ACTIVE')->count().' active',
                    'href' => route('filament.admin.resources.lcps.index'),
                    'tone' => 'green',
                ],
                [
                    'label' => 'NAPs',
                    'count' => $napCount,
                    'detail' => Nap::query()->where('status', 'ACTIVE')->count().' active',
                    'href' => route('filament.admin.resources.naps.index'),
                    'tone' => 'amber',
                ],
                [
                    'label' => 'Subscribers',
                    'count' => $totalSubscribers,
                    'detail' => $subscriberCounts['ACTIVE'].' active',
                    'href' => route('filament.admin.resources.subscribers.index'),
                    'tone' => 'cyan',
                ],
            ],
            'subscriberStatuses' => collect($subscriberStatuses)
                ->map(fn (string $label, string $status): array => [
                    'label' => $label,
                    'count' => $subscriberCounts[$status],
                    'tone' => match ($status) {
                        'ACTIVE' => 'green',
                        'SUSPENDED' => 'amber',
                        'DISCONNECTED' => 'gray',
                        default => 'rose',
                    },
                ])
                ->values(),
            'topPackages' => Package::query()
                ->withCount(['subscribers' => fn ($query) => $query->whereHas('subscriber')])
                ->whereHas('subscribers', fn ($query) => $query->whereHas('subscriber'))
                ->orderByDesc('subscribers_count')
                ->limit(5)
                ->get(),
            'quickActions' => [
                ['label' => 'Add OLT', 'href' => route('filament.admin.resources.olts.index', ['action' => 'create']), 'tone' => 'blue'],
                ['label' => 'Add LCP', 'href' => route('filament.admin.resources.lcps.index', ['action' => 'create']), 'tone' => 'green'],
                ['label' => 'Add NAP', 'href' => route('filament.admin.resources.naps.index', ['action' => 'create']), 'tone' => 'amber'],
                ['label' => 'Add Subscriber', 'href' => route('filament.admin.resources.subscribers.index', ['action' => 'create']), 'tone' => 'cyan'],
            ],
            'healthMetrics' => [
                [
                    'label' => 'Active OLTs',
                    'value' => Olt::query()->where('status', 'ACTIVE')->count(),
                    'total' => $oltCount,
                    'percent' => $percentage(Olt::query()->where('status', 'ACTIVE')->count(), $oltCount),
                    'tone' => 'blue',
                ],
                [
                    'label' => 'Subscriber activity',
                    'value' => $subscriberCounts['ACTIVE'],
                    'total' => $totalSubscribers,
                    'percent' => $percentage($subscriberCounts['ACTIVE'], $totalSubscribers),
                    'tone' => 'green',
                ],
                [
                    'label' => 'Disconnected rate',
                    'value' => $subscriberCounts['DISCONNECTED'],
                    'total' => $totalSubscribers,
                    'percent' => $percentage($subscriberCounts['DISCONNECTED'], $totalSubscribers),
                    'tone' => 'gray',
                ],
                [
                    'label' => 'NAP capacity used',
                    'value' => $assignedNapPorts,
                    'total' => $napCapacity,
                    'percent' => $percentage($assignedNapPorts, $napCapacity),
                    'tone' => 'amber',
                ],
            ],
            'systemOverview' => [
                ['label' => 'OLTs', 'count' => $oltCount, 'tone' => 'blue'],
                ['label' => 'LCPs', 'count' => $lcpCount, 'tone' => 'green'],
                ['label' => 'NAPs', 'count' => $napCount, 'tone' => 'amber'],
                ['label' => 'Total subscribers', 'count' => $totalSubscribers, 'tone' => 'cyan'],
                ['label' => 'Active subscribers', 'count' => $subscriberCounts['ACTIVE'], 'tone' => 'green'],
                ['label' => 'Disconnected', 'count' => $subscriberCounts['DISCONNECTED'], 'tone' => 'gray'],
                ['label' => 'Inactive / suspended', 'count' => $subscriberCounts['INACTIVE'] + $subscriberCounts['SUSPENDED'], 'tone' => 'rose'],
            ],
        ];
    }
}
