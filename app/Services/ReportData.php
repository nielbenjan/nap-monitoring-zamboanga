<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\ReportRun;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportData
{
    /** @return array<string, mixed> */
    public function forRequest(Request $request): array
    {
        $validated = $request->validate([
            'period' => ['nullable', 'in:daily,weekly,monthly,yearly'],
            'date' => ['nullable', 'date'],
        ]);
        $period = $validated['period'] ?? 'monthly';
        $date = CarbonImmutable::parse($validated['date'] ?? today()->toDateString());
        [$start, $end] = match ($period) {
            'daily' => [$date->startOfDay(), $date->endOfDay()],
            'weekly' => [$date->startOfWeek(), $date->endOfWeek()],
            'yearly' => [$date->startOfYear(), $date->endOfYear()],
            default => [$date->startOfMonth(), $date->endOfMonth()],
        };
        $activityRows = [];
        foreach (['subscribers', 'olts', 'lcps', 'naps'] as $table) {
            $activityRows[$table] = DB::table($table)
                ->whereNull('deleted_at')
                ->whereBetween('created_at', [$start, $end])
                ->selectRaw('DATE(created_at) as report_day, COUNT(*) as total')
                ->groupByRaw('DATE(created_at)')
                ->pluck('total', 'report_day');
        }

        $rowStart = $period === 'yearly' ? $start->startOfMonth() : $start->startOfDay();
        $rowEnd = $period === 'yearly' ? $end->startOfMonth() : $end->startOfDay();
        $increment = $period === 'yearly' ? 'addMonth' : 'addDay';
        $dailyRows = [];
        for ($bucket = $rowStart; $bucket <= $rowEnd; $bucket = $bucket->{$increment}()) {
            $bucketStart = $period === 'yearly' ? $bucket->startOfMonth() : $bucket;
            $bucketEnd = $period === 'yearly' ? $bucket->endOfMonth() : $bucket;
            $bucketCounts = array_fill_keys(array_keys($activityRows), 0);
            for ($day = $bucketStart; $day <= $bucketEnd; $day = $day->addDay()) {
                $key = $day->toDateString();
                foreach ($activityRows as $table => $dailyTotals) {
                    $bucketCounts[$table] += (int) ($dailyTotals[$key] ?? 0);
                }
            }

            $dailyRows[] = [
                'label' => $period === 'yearly' ? $bucket->format('M Y') : $bucket->format('M j'),
                'date' => $period === 'yearly' ? $bucket->format('Y-m') : $bucket->toDateString(),
                'subscribers' => $bucketCounts['subscribers'],
                'olts' => $bucketCounts['olts'],
                'lcps' => $bucketCounts['lcps'],
                'naps' => $bucketCounts['naps'],
            ];
        }

        $metrics = [
            'subscribers' => (int) $activityRows['subscribers']->sum(),
            'olts' => (int) $activityRows['olts']->sum(),
            'lcps' => (int) $activityRows['lcps']->sum(),
            'naps' => (int) $activityRows['naps']->sum(),
        ];

        return [
            'period' => $period,
            'date' => $date,
            'title' => ucfirst($period).' report',
            'rangeLabel' => $start->format('M j, Y').' - '.$end->format('M j, Y'),
            'start' => $start,
            'end' => $end,
            'rowLabel' => $period === 'yearly' ? 'Monthly' : 'Daily',
            'metrics' => $metrics,
            'dailyRows' => $dailyRows,
            'reportRuns' => ReportRun::query()->with('user')->latest()->limit(12)->get(),
            'activities' => $this->recentActivity(),
            'chartData' => [
                'labels' => array_column($dailyRows, 'label'),
                'subscribers' => array_column($dailyRows, 'subscribers'),
            ],
        ];
    }

    /** @return array<int, array{date: string, description: string, user: string}> */
    private function recentActivity(): array
    {
        return AuditLog::query()
            ->with('user:id,name')
            ->latest()
            ->limit(30)
            ->get()
            ->map(function (AuditLog $log): array {
                $type = class_basename($log->auditable_type);
                $type = $type === 'ReportRun' ? 'Report' : preg_replace('/(?<!^)[A-Z]/', ' $0', $type);
                $verb = match ($log->action) {
                    'created' => 'added',
                    'updated' => 'updated',
                    'archived' => 'archived',
                    'deleted' => 'deleted',
                    'restored' => 'restored',
                    'generated' => 'generated',
                    default => $log->action,
                };

                return [
                    'date' => $log->created_at?->format('M j, Y H:i') ?? '',
                    'description' => trim($type.' '.$verb.($log->subject_label ? ': '.$log->subject_label : '')),
                    'user' => $log->user?->display_name ?? 'System',
                ];
            })
            ->all();
    }
}
