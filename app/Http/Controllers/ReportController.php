<?php

namespace App\Http\Controllers;

use App\Models\ReportRun;
use App\Services\ReportData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function __construct(private ReportData $reportData) {}

    public function download(Request $request): Response
    {
        $data = $this->reportData->forRequest($request);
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
