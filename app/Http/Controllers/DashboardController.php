<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Modem;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Package;
use App\Models\Subscriber;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = CarbonImmutable::today();
        $trendStart = $today->subDays(13)->startOfDay();
        $subscriberStatuses = Subscriber::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $subscriberTrend = DB::table('subscribers')
            ->whereNull('deleted_at')
            ->whereBetween('created_at', [$trendStart, $today->endOfDay()])
            ->selectRaw('DATE(created_at) as report_day, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'report_day');
        $trendRows = [];

        for ($day = $trendStart; $day <= $today; $day = $day->addDay()) {
            $trendRows[] = [
                'label' => $day->format('M j'),
                'value' => (int) ($subscriberTrend[$day->toDateString()] ?? 0),
            ];
        }

        $packageAdoption = Package::query()
            ->where('status', true)
            ->withCount(['subscribers' => fn ($query) => $query->whereHas('subscriber')])
            ->orderByDesc('subscribers_count')
            ->limit(5)
            ->get(['package_id', 'name']);

        return view('welcome', [
            'dashboardTotals' => [
                'modems' => Modem::query()->count(),
                'availableModems' => Modem::query()->where('status', 'Available')->count(),
                'olts' => Olt::query()->count(),
                'activeOlts' => Olt::query()->where('status', 'ACTIVE')->count(),
                'lcps' => Lcp::query()->count(),
                'activeLcps' => Lcp::query()->where('status', 'ACTIVE')->count(),
                'naps' => Nap::query()->count(),
                'activeNaps' => Nap::query()->where('status', 'ACTIVE')->count(),
                'subscribers' => Subscriber::query()->count(),
                'activeSubscribers' => (int) ($subscriberStatuses['ACTIVE'] ?? 0),
                'inactiveSubscribers' => (int) ($subscriberStatuses['INACTIVE'] ?? 0),
                'suspendedSubscribers' => (int) ($subscriberStatuses['SUSPENDED'] ?? 0),
                'disconnectedSubscribers' => (int) ($subscriberStatuses['DISCONNECTED'] ?? 0),
                'trashedSubscribers' => Subscriber::onlyTrashed()->count(),
                'onlineOlts' => Olt::query()->where('status', 'ACTIVE')->count(),
            ],
            'dashboardCharts' => [
                'subscriberTrend' => $trendRows,
                'subscriberStatuses' => [
                    'Active' => (int) ($subscriberStatuses['ACTIVE'] ?? 0),
                    'Inactive' => (int) ($subscriberStatuses['INACTIVE'] ?? 0),
                    'Suspended' => (int) ($subscriberStatuses['SUSPENDED'] ?? 0),
                    'Disconnected' => (int) ($subscriberStatuses['DISCONNECTED'] ?? 0),
                ],
                'equipment' => [
                    'OLTs' => Olt::query()->count(),
                    'LCPs' => Lcp::query()->count(),
                    'NAPs' => Nap::query()->count(),
                    'Modems' => Modem::query()->count(),
                ],
                'packages' => $packageAdoption->map(fn (Package $package): array => [
                    'name' => $package->name,
                    'subscribers' => $package->subscribers_count,
                ])->all(),
            ],
        ]);
    }
}
