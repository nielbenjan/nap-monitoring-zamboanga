<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Modem;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Package;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArchiveController extends Controller
{
    /** @var array<string, array{label: string, model: class-string, name: string}> */
    private const ARCHIVE_TYPES = [
        'packages' => ['label' => 'Packages', 'model' => Package::class, 'name' => 'name'],
        'subscribers' => ['label' => 'Subscribers', 'model' => Subscriber::class, 'name' => 'subscriber_name'],
        'olts' => ['label' => 'OLTs', 'model' => Olt::class, 'name' => 'olt_name'],
        'lcps' => ['label' => 'LCPs', 'model' => Lcp::class, 'name' => 'lcp_name'],
        'naps' => ['label' => 'NAPs', 'model' => Nap::class, 'name' => 'nap_name'],
        'modems' => ['label' => 'Modems', 'model' => Modem::class, 'name' => 'serial_number'],
    ];

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:all,packages,subscribers,olts,lcps,naps,modems'],
        ]);
        $type = $validated['type'] ?? 'all';
        $types = $type === 'all' ? self::ARCHIVE_TYPES : [$type => self::ARCHIVE_TYPES[$type]];
        $archives = collect();
        $counts = [];
        $formatRecord = static function (Model $record, string $key, array $configuration): array {
            return [
                'id' => (string) $record->getKey(),
                'type' => $key,
                'label' => $configuration['label'],
                'name' => (string) ($record->{$configuration['name']} ?? 'Unnamed record'),
                'deleted_at' => $record->deleted_at,
            ];
        };

        foreach (self::ARCHIVE_TYPES as $key => $configuration) {
            $model = $configuration['model'];
            $counts[$key] = $model::onlyTrashed()->count();
        }

        if ($type !== 'all') {
            $configuration = self::ARCHIVE_TYPES[$type];
            $model = $configuration['model'];
            $archives = $model::onlyTrashed()
                ->latest('deleted_at')
                ->paginate(50)
                ->withQueryString()
                ->through(fn (Model $record): array => $formatRecord($record, $type, $configuration));
        } else {
            foreach ($types as $key => $configuration) {
                $model = $configuration['model'];
                $model::onlyTrashed()
                    ->latest('deleted_at')
                    ->limit(15)
                    ->get()
                    ->each(fn (Model $record) => $archives->push($formatRecord($record, $key, $configuration)));
            }

            $archives = $archives->sortByDesc('deleted_at')->values();
        }

        return view('archives', [
            'archives' => $archives,
            'archiveTotal' => $type === 'all' ? $archives->count() : $archives->total(),
            'counts' => $counts,
            'selectedType' => $type,
            'types' => self::ARCHIVE_TYPES,
        ]);
    }

    public function restore(Request $request, string $type, string $record): RedirectResponse
    {
        abort_unless(array_key_exists($type, self::ARCHIVE_TYPES), 404);

        $model = self::ARCHIVE_TYPES[$type]['model'];
        $model::onlyTrashed()->whereKey($record)->firstOrFail()->restore();

        return redirect()->route('archive.index', ['type' => $request->query('filter', $type)])
            ->with('success', self::ARCHIVE_TYPES[$type]['label'].' record restored.');
    }
}
