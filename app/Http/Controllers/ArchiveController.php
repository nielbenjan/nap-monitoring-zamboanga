<?php

namespace App\Http\Controllers;

use App\Filament\Pages\ArchiveRecords;
use App\Models\Lcp;
use App\Models\Modem;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Package;
use App\Models\Subscriber;
use App\Models\SubscriberModemAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
        'users' => ['label' => 'Staff accounts', 'model' => User::class, 'name' => 'name'],
    ];

    public function index(Request $request): RedirectResponse
    {
        $panel = $request->user()->role === 'ADMIN' ? 'admin' : 'staff';

        return redirect()->to(ArchiveRecords::getUrl(
            parameters: $request->query(),
            panel: $panel,
        ));
    }

    /** @return array<string, mixed> */
    public function getArchiveData(Request $request): array
    {
        $availableTypes = $this->availableTypes($request->user());
        $validated = $request->validate([
            'type' => ['nullable', 'in:all,'.implode(',', array_keys($availableTypes))],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $type = $validated['type'] ?? 'all';
        $search = trim($validated['q'] ?? '');
        $types = $type === 'all' ? $availableTypes : [$type => $availableTypes[$type]];
        $archives = collect();
        $counts = [];
        $formatRecord = static function (Model $record, string $key, array $configuration): array {
            $name = $record instanceof Subscriber || $record instanceof User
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

        foreach ($availableTypes as $key => $configuration) {
            $model = $configuration['model'];
            $counts[$key] = $model::onlyTrashed()->count();
        }

        if ($type !== 'all') {
            $configuration = $availableTypes[$type];
            $model = $configuration['model'];
            $archives = $this->applyArchiveFilters($model::onlyTrashed(), $configuration, $search)
                ->latest('deleted_at')
                ->paginate(50)
                ->withQueryString()
                ->through(fn (Model $record): array => $formatRecord($record, $type, $configuration));
        } else {
            foreach ($types as $key => $configuration) {
                $model = $configuration['model'];
                $this->applyArchiveFilters($model::onlyTrashed(), $configuration, $search)
                    ->latest('deleted_at')
                    ->limit(15)
                    ->get()
                    ->each(fn (Model $record) => $archives->push($formatRecord($record, $key, $configuration)));
            }

            $archives = $archives->sortByDesc('deleted_at')->values();
        }

        return [
            'archives' => $archives,
            'archiveTotal' => $type === 'all' ? $archives->count() : $archives->total(),
            'counts' => $counts,
            'selectedType' => $type,
            'types' => $availableTypes,
            'search' => $search,
        ];
    }

    public function restore(Request $request, string $type, string $record): RedirectResponse
    {
        $availableTypes = $this->availableTypes($request->user());
        abort_unless(array_key_exists($type, $availableTypes), 404);
        $validated = $request->validate([
            'filter' => ['nullable', 'in:all,'.implode(',', array_keys($availableTypes))],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $model = $availableTypes[$type]['model'];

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

        $filter = $validated['filter'] ?? null;
        $redirectType = is_string($filter) && array_key_exists($filter, $availableTypes) ? $filter : $type;
        $redirectParameters = ['type' => $redirectType];

        if (($validated['q'] ?? '') !== '') {
            $redirectParameters['q'] = $validated['q'];
        }

        $panel = $request->user()->role === 'ADMIN' ? 'admin' : 'staff';

        return redirect()->to(ArchiveRecords::getUrl(
            parameters: $redirectParameters,
            panel: $panel,
        ))
            ->with('success', $availableTypes[$type]['label'].' record restored.');
    }

    /** @param array{label: string, model: class-string, name: string} $configuration */
    private function applyArchiveFilters(Builder $query, array $configuration, string $search): Builder
    {
        return $query
            ->when($search !== '', fn (Builder $query): Builder => $query->where(fn (Builder $query): Builder => $query
                ->where($configuration['name'], 'like', '%'.$search.'%')
                ->orWhereKey($search)));
    }

    /** @return array<string, array{label: string, model: class-string, name: string}> */
    private function availableTypes(User $user): array
    {
        abort_unless($user->role === 'ADMIN' || $user->isStaff(), 403);

        if ($user->role === 'ADMIN') {
            return self::ARCHIVE_TYPES;
        }

        return collect(self::ARCHIVE_TYPES)
            ->filter(fn (array $configuration, string $type): bool => match ($type) {
                'olts' => $user->hasPermission('olts'),
                'lcps' => $user->hasPermission('lcps'),
                'naps' => $user->hasPermission('naps'),
                'modems' => collect(['lcps', 'naps', 'subscribers'])->contains(fn (string $permission): bool => $user->hasPermission($permission)),
                'subscribers' => $user->hasPermission('subscribers'),
                default => false,
            })
            ->all();
    }
}
