<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Modem;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Package;
use App\Models\Subscriber;
use App\Models\SubscriberModemAssignment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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
            $name = $record instanceof Subscriber
                ? $record->display_name
                : $record->{$configuration['name']};

            return [
                'id' => (string) $record->getKey(),
                'type' => $key,
                'label' => $configuration['label'],
                'name' => (string) ($name ?? 'Unnamed record'),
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

        if ($type === 'subscribers') {
            DB::transaction(function () use ($record): void {
                $subscriber = Subscriber::onlyTrashed()->whereKey($record)->lockForUpdate()->firstOrFail();

                if ($subscriber->nap_id && $subscriber->status !== 'DISCONNECTED') {
                    $nap = Nap::query()->lockForUpdate()->findOrFail($subscriber->nap_id);
                    $occupiedPorts = Subscriber::query()->where('nap_id', $nap->getKey())
                        ->whereNotNull('nap_port')->where('status', '!=', 'DISCONNECTED')->pluck('nap_port')->map(fn ($port): int => (int) $port)->all();
                    $port = $subscriber->original_port !== null ? (int) $subscriber->original_port : -1;

                    if ($port < 0 || $port >= $nap->max_subscribers || in_array($port, $occupiedPorts, true)) {
                        $port = -1;
                        for ($candidate = 0; $candidate < $nap->max_subscribers; $candidate++) {
                            if (! in_array($candidate, $occupiedPorts, true)) {
                                $port = $candidate;
                                break;
                            }
                        }
                    }

                    if ($port < 0) {
                        throw ValidationException::withMessages(['archive' => 'This subscriber cannot be restored because the NAP has no available port.']);
                    }

                    $subscriber->nap_port = $port;
                }

                $modemIds = $subscriber->modemAssignments()->whereNull('released_at')->pluck('modem_id')->all();

                if ($modemIds === [] && $subscriber->modem_id) {
                    $modemIds = [$subscriber->modem_id];
                }

                if ($modemIds !== []) {
                    $modems = Modem::query()->whereIn('id', $modemIds)->lockForUpdate()->get();

                    if ($modems->count() !== count($modemIds)) {
                        throw ValidationException::withMessages(['archive' => 'This subscriber cannot be restored because one or more assigned modems are no longer available.']);
                    }

                    foreach ($modems as $modem) {
                        $assignedElsewhere = SubscriberModemAssignment::query()
                            ->where('modem_id', $modem->getKey())
                            ->whereNull('released_at')
                            ->where('subscriber_id', '!=', $subscriber->getKey())
                            ->whereHas('subscriber')
                            ->exists();

                        if ($modem->status !== 'Available' || $assignedElsewhere) {
                            throw ValidationException::withMessages(['archive' => 'This subscriber cannot be restored because one or more assigned modems are no longer available.']);
                        }

                        $modem->update(['status' => 'In Use']);
                    }
                }

                $subscriber->port_freed_at = null;
                $subscriber->restore();
                $subscriber->save();
            });
        } else {
            $model::onlyTrashed()->whereKey($record)->firstOrFail()->restore();
        }

        return redirect()->route('archive.index', ['type' => $request->query('filter', $type)])
            ->with('success', self::ARCHIVE_TYPES[$type]['label'].' record restored.');
    }
}
