<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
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
        $lines = [
            'NAP Monitoring - '.$data['title'],
            'Reporting period: '.$data['rangeLabel'],
            'Generated: '.now()->format('Y-m-d H:i T'),
            '',
            'SUMMARY',
            'New subscribers: '.$data['metrics']['subscribers'],
            'New OLTs: '.$data['metrics']['olts'].' | New LCPs: '.$data['metrics']['lcps'].' | New NAPs: '.$data['metrics']['naps'],
            'Invoices issued: '.$data['metrics']['invoices'].' | Invoiced total: PHP '.number_format($data['metrics']['invoiced'], 2),
            'Completed payments: PHP '.number_format($data['metrics']['payments'], 2),
            '',
            strtoupper($data['rowLabel']).' BREAKDOWN',
            'Period                 Subscribers       Payments (PHP)',
        ];

        foreach ($data['dailyRows'] as $row) {
            $lines[] = str_pad($row['label'], 23).str_pad((string) $row['subscribers'], 18).number_format($row['payments'], 2);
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
        $subscriberRows = DB::table('subscribers')->whereNull('deleted_at')->whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as report_day, COUNT(*) as total')->groupByRaw('DATE(created_at)')->pluck('total', 'report_day');
        $paymentRows = DB::table('payments')->whereNull('deleted_at')->where('status', 'completed')
            ->whereBetween('payment_date', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('payment_date as report_day, SUM(amount) as total')->groupBy('payment_date')->pluck('total', 'report_day');

        $rowStart = $period === 'yearly' ? $start->startOfMonth() : $start->startOfDay();
        $rowEnd = $period === 'yearly' ? $end->startOfMonth() : $end->startOfDay();
        $increment = $period === 'yearly' ? 'addMonth' : 'addDay';
        $dailyRows = [];
        for ($bucket = $rowStart; $bucket <= $rowEnd; $bucket = $bucket->{$increment}()) {
            $bucketStart = $period === 'yearly' ? $bucket->startOfMonth() : $bucket;
            $bucketEnd = $period === 'yearly' ? $bucket->endOfMonth() : $bucket;
            $bucketSubscriberCount = 0;
            $bucketPaymentTotal = 0.0;
            for ($day = $bucketStart; $day <= $bucketEnd; $day = $day->addDay()) {
                $key = $day->toDateString();
                $bucketSubscriberCount += (int) ($subscriberRows[$key] ?? 0);
                $bucketPaymentTotal += (float) ($paymentRows[$key] ?? 0);
            }

            $dailyRows[] = [
                'label' => $period === 'yearly' ? $bucket->format('M Y') : $bucket->format('M j'),
                'date' => $period === 'yearly' ? $bucket->format('Y-m') : $bucket->toDateString(),
                'subscribers' => $bucketSubscriberCount,
                'payments' => $bucketPaymentTotal,
            ];
        }

        $metrics = [
            'subscribers' => DB::table('subscribers')->whereNull('deleted_at')->whereBetween('created_at', [$start, $end])->count(),
            'olts' => DB::table('olts')->whereNull('deleted_at')->whereBetween('created_at', [$start, $end])->count(),
            'lcps' => DB::table('lcps')->whereNull('deleted_at')->whereBetween('created_at', [$start, $end])->count(),
            'naps' => DB::table('naps')->whereNull('deleted_at')->whereBetween('created_at', [$start, $end])->count(),
            'invoices' => DB::table('invoices')->whereNull('deleted_at')->whereBetween('invoice_date', [$start->toDateString(), $end->toDateString()])->count(),
            'invoiced' => (float) DB::table('invoices')->whereNull('deleted_at')->whereBetween('invoice_date', [$start->toDateString(), $end->toDateString()])->sum('total'),
            'payments' => (float) DB::table('payments')->whereNull('deleted_at')->where('status', 'completed')->whereBetween('payment_date', [$start->toDateString(), $end->toDateString()])->sum('amount'),
        ];

        return [
            'period' => $period,
            'date' => $date,
            'title' => ucfirst($period).' report',
            'rangeLabel' => $start->format('M j, Y').' - '.$end->format('M j, Y'),
            'rowLabel' => $period === 'yearly' ? 'Monthly' : 'Daily',
            'metrics' => $metrics,
            'dailyRows' => $dailyRows,
            'activities' => $this->recentActivity(),
            'chartData' => [
                'labels' => array_column($dailyRows, 'label'),
                'subscribers' => array_column($dailyRows, 'subscribers'),
                'payments' => array_column($dailyRows, 'payments'),
            ],
        ];
    }

    /** @return array<int, array{date: string, description: string, user: string}> */
    private function recentActivity(): array
    {
        $sources = [
            ['table' => 'olts', 'id' => 'olt_id', 'name' => 'olt_name', 'type' => 'OLT'],
            ['table' => 'lcps', 'id' => 'lcp_id', 'name' => 'lcp_name', 'type' => 'LCP'],
            ['table' => 'naps', 'id' => 'nap_id', 'name' => 'nap_name', 'type' => 'NAP'],
            ['table' => 'subscribers', 'id' => 'subscriber_id', 'name' => 'subscriber_name', 'type' => 'Subscriber', 'updater' => null],
            ['table' => 'packages', 'id' => 'package_id', 'name' => 'name', 'type' => 'Package'],
        ];
        $activities = collect();

        foreach ($sources as $source) {
            /** @var Builder $query */
            $query = DB::table($source['table'].' as records')
                ->leftJoin('users as creators', 'creators.id', '=', 'records.user_id')
                ->whereNull('records.deleted_at')
                ->whereNotNull('records.created_at')
                ->select(['records.'.$source['id'].' as id', 'records.'.$source['name'].' as name', 'records.created_at', 'records.updated_at', 'creators.name as creator']);

            $updaterColumn = array_key_exists('updater', $source) ? $source['updater'] : 'updated_by';

            if ($updaterColumn !== null) {
                $query->leftJoin('users as editors', 'editors.id', '=', 'records.'.$updaterColumn)
                    ->addSelect('editors.name as editor');
            } else {
                $query->selectRaw('NULL as editor');
            }

            $query
                ->latest('records.created_at')
                ->limit(12);

            foreach ($query->get() as $record) {
                $activities->push([
                    'timestamp' => CarbonImmutable::parse($record->created_at),
                    'date' => CarbonImmutable::parse($record->created_at)->format('M j, Y H:i'),
                    'description' => $source['type'].' added: '.$record->name,
                    'user' => $record->creator ?: 'System',
                ]);

                if ($record->updated_at && CarbonImmutable::parse($record->updated_at)->gt(CarbonImmutable::parse($record->created_at))) {
                    $activities->push([
                        'timestamp' => CarbonImmutable::parse($record->updated_at),
                        'date' => CarbonImmutable::parse($record->updated_at)->format('M j, Y H:i'),
                        'description' => $source['type'].' updated: '.$record->name,
                        'user' => $record->editor ?: 'System',
                    ]);
                }
            }
        }

        return $activities->sortByDesc('timestamp')->take(20)->values()->map(fn (array $activity): array => [
            'date' => $activity['date'],
            'description' => $activity['description'],
            'user' => $activity['user'],
        ])->all();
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
