<?php

namespace App\Http\Controllers;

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
            'DAILY ACTIVITY',
            'Date                 New subscribers       Payments (PHP)',
        ];

        foreach ($data['dailyRows'] as $row) {
            $lines[] = str_pad($row['label'], 22).str_pad((string) $row['subscribers'], 22).number_format($row['payments'], 2);
        }

        $pdf = $this->makePdf($lines);
        $filename = 'nap-monitoring-'.$data['period'].'-'.$data['date']->format('Y-m-d').'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /** @return array<string, mixed> */
    private function reportData(Request $request): array
    {
        $validated = $request->validate([
            'period' => ['nullable', 'in:daily,weekly,monthly'],
            'date' => ['nullable', 'date'],
        ]);
        $period = $validated['period'] ?? 'monthly';
        $date = CarbonImmutable::parse($validated['date'] ?? today()->toDateString());
        [$start, $end] = match ($period) {
            'daily' => [$date->startOfDay(), $date->endOfDay()],
            'weekly' => [$date->startOfWeek(), $date->endOfWeek()],
            default => [$date->startOfMonth(), $date->endOfMonth()],
        };
        $dateColumn = 'DATE(created_at)';
        $subscriberRows = DB::table('subscribers')
            ->whereNull('deleted_at')
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw($dateColumn.' as report_day, COUNT(*) as total')
            ->groupByRaw($dateColumn)
            ->pluck('total', 'report_day');
        $paymentRows = DB::table('payments')
            ->whereNull('deleted_at')
            ->where('status', 'completed')
            ->whereBetween('payment_date', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('payment_date as report_day, SUM(amount) as total')
            ->groupBy('payment_date')
            ->pluck('total', 'report_day');
        $dailyRows = [];
        for ($day = $start->startOfDay(); $day <= $end->startOfDay(); $day = $day->addDay()) {
            $key = $day->toDateString();
            $dailyRows[] = [
                'label' => $day->format('M j'),
                'date' => $key,
                'subscribers' => (int) ($subscriberRows[$key] ?? 0),
                'payments' => (float) ($paymentRows[$key] ?? 0),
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
            'rangeLabel' => $start->format('M j, Y').' – '.$end->format('M j, Y'),
            'metrics' => $metrics,
            'dailyRows' => $dailyRows,
            'chartData' => [
                'labels' => array_column($dailyRows, 'label'),
                'subscribers' => array_column($dailyRows, 'subscribers'),
                'payments' => array_column($dailyRows, 'payments'),
            ],
        ];
    }

    /** @param array<int, string> $lines */
    private function makePdf(array $lines): string
    {
        $stream = "BT\n/F1 9 Tf\n";
        $y = 748;
        foreach (array_slice($lines, 0, 48) as $line) {
            $encodedText = iconv('UTF-8', 'Windows-1252//TRANSLIT', $line);
            $escapedText = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $encodedText === false ? '' : $encodedText);
            $stream .= '1 0 0 1 48 '.$y.' Tm ('.$escapedText.") Tj\n";
            $y -= 14;
        }
        $stream .= "ET\n";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Length '.strlen($stream)." >>\nstream\n".$stream.'endstream',
        ];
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
        $pdf .= 'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$xrefOffset."\n%%EOF";

        return $pdf;
    }
}
