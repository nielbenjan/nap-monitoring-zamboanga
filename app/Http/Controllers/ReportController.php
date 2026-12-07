<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\ReportRun;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        return view('reports', $this->reportData($request));
    }

    public function download(Request $request): Response
    {
        $data = $this->reportData($request);
        $reportRun = ReportRun::query()->create([
            'user_id' => $request->user()?->getKey(),
            'period' => $data['period'],
            'reference_date' => $data['date']->toDateString(),
            'period_start' => $data['start']->toDateString(),
            'period_end' => $data['end']->toDateString(),
            'metrics' => $data['metrics'],
            'breakdown' => $data['dailyRows'],
        ]);
        AuditLog::query()->create([
            'user_id' => $request->user()?->getKey(),
            'action' => 'generated',
            'auditable_type' => ReportRun::class,
            'auditable_id' => (string) $reportRun->getKey(),
            'subject_label' => ucfirst($data['period']).' report',
            'metadata' => [
                'metrics' => $data['metrics'],
                'period_start' => $data['start']->toDateString(),
                'period_end' => $data['end']->toDateString(),
            ],
        ]);
        $lines = [
            'NAP Monitoring - '.$data['title'],
            'Reporting period: '.$data['rangeLabel'],
            'Generated: '.now()->format('Y-m-d H:i T'),
            '',
            'SUMMARY',
            'New subscribers: '.$data['metrics']['subscribers'],
            'New OLTs: '.$data['metrics']['olts'],
            'New LCPs: '.$data['metrics']['lcps'],
            'New NAPs: '.$data['metrics']['naps'],
            '',
            strtoupper($data['rowLabel']).' BREAKDOWN',
            'Period                 Subscribers       OLTs       LCPs       NAPs',
        ];

        foreach ($data['dailyRows'] as $row) {
            $lines[] = str_pad($row['label'], 23)
                .str_pad((string) $row['subscribers'], 18)
                .str_pad((string) $row['olts'], 11)
                .str_pad((string) $row['lcps'], 11)
                .(string) $row['naps'];
        }

        $lines[] = '';
        $lines[] = 'RECENT ACTIVITY';
        foreach ($data['activities'] as $activity) {
            $lines[] = $activity['date'].' | '.$activity['description'].' | '.$activity['user'];
        }

        return response($this->makePdf($lines), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="nap-monitoring-'.$data['period'].'-'.$data['date']->format('Y-m-d').'.pdf"',
        ]);
    }

    /** @return array<string, mixed> */
    private function reportData(Request $request): array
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
                    'user' => $log->user?->name ?? 'System',
                ];
            })
            ->all();
    }

    /** @param array<int, string> $lines */
    private function makePdf(array $lines): string
    {
        $pages = array_chunk($lines, 48);
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
        ];
        $pageReferences = [];

        foreach ($pages as $index => $pageLines) {
            $pageObjectId = 4 + ($index * 2);
            $contentObjectId = $pageObjectId + 1;
            $pageReferences[] = $pageObjectId.' 0 R';
            $stream = "BT\n/F1 9 Tf\n";
            $y = 748;
            foreach ($pageLines as $line) {
                $encodedText = iconv('UTF-8', 'Windows-1252//TRANSLIT', $line);
                $escapedText = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $encodedText === false ? '' : $encodedText);
                $stream .= '1 0 0 1 48 '.$y.' Tm ('.$escapedText.") Tj\n";
                $y -= 14;
            }
            $stream .= "ET\n";
            $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 3 0 R >> >> /Contents '.$contentObjectId.' 0 R >>';
            $objects[] = '<< /Length '.strlen($stream).">>\nstream\n".$stream.'endstream';
        }

        $objects[1] = '<< /Type /Pages /Kids ['.implode(' ', $pageReferences).'] /Count '.count($pages).' >>';
        $pdf = "%PDF-1.4\n%NAP\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= 'trailer << /Size '.(count($objects) + 1).">>\nstartxref\n".$xrefOffset."\n%%EOF";

        return $pdf;
    }
}
