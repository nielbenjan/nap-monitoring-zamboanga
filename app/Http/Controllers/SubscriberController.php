<?php

namespace App\Http\Controllers;

use App\Models\Modem;
use App\Models\Nap;
use App\Models\Package;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SubscriberController extends Controller
{
    public function details(Request $request, Subscriber $subscriber): JsonResponse
    {
        $subscriber->load(['nap.lcp.olt', 'package', 'modem', 'portalAccount', 'creator']);
        $fields = [
            ['label' => 'Account number', 'value' => $subscriber->account_no ?: 'Not assigned'],
            ['label' => 'Email', 'value' => $subscriber->subscriber_email ?: 'Not provided'],
            ['label' => 'Phone', 'value' => $subscriber->subscriber_phone ?: 'Not provided'],
            ['label' => 'Service address', 'value' => $subscriber->subscriber_address ?: 'Not provided'],
        ];

        if ($request->user()->hasPermission('olts')) {
            $fields[] = ['label' => 'OLT', 'value' => $subscriber->nap?->lcp?->olt?->olt_name ?? 'Not assigned'];
        }
        if ($request->user()->hasPermission('lcps')) {
            $fields[] = ['label' => 'LCP', 'value' => $subscriber->nap?->lcp?->lcp_name ?? 'Not assigned'];
        }

        $fields = array_merge($fields, [
            ['label' => 'NAP', 'value' => $subscriber->nap?->nap_name ?? 'Not assigned'],
            ['label' => 'NAP port (0-based)', 'value' => $subscriber->nap_port !== null ? (string) $subscriber->nap_port : 'Not assigned'],
            ['label' => 'Package', 'value' => $subscriber->package?->name ?? 'Not assigned'],
            ['label' => 'Speed', 'value' => $subscriber->package?->speed ?? 'Not assigned'],
            ['label' => 'Modem serial', 'value' => $subscriber->modem?->serial_number ?? $subscriber->serial_no ?? 'Not assigned'],
            ['label' => 'Status', 'value' => ucfirst(strtolower($subscriber->status))],
            ['label' => 'Activation date', 'value' => $subscriber->activation_date?->format('M j, Y') ?? 'Not activated'],
            ['label' => 'Subscription start', 'value' => $subscriber->subscription_start_date?->format('M j, Y') ?? 'Not set'],
            ['label' => 'Coordinates', 'value' => $subscriber->latitude !== null && $subscriber->longitude !== null ? $subscriber->latitude.', '.$subscriber->longitude : 'Not provided'],
            ['label' => 'Billing frequency', 'value' => ucfirst(str_replace('_', ' ', $subscriber->billing_frequency))],
            ['label' => 'Payment terms', 'value' => ucfirst($subscriber->payment_terms)],
            ['label' => 'Green tag', 'value' => $subscriber->green_tag !== null ? (string) $subscriber->green_tag : 'None'],
            ['label' => 'Created by', 'value' => $subscriber->creator?->name ?? 'Unknown'],
            ['label' => 'Created', 'value' => $subscriber->created_at?->format('M j, Y g:i A') ?? 'Unknown'],
            ['label' => 'Portal account', 'value' => $subscriber->portalAccount?->email ?? 'No linked portal account'],
        ]);

        return response()->json([
            'title' => $subscriber->subscriber_name,
            'kind' => 'Subscriber',
            'fields' => $fields,
            'childrenLabel' => null,
            'children' => [],
        ]);
    }

    public function index(Request $request): View
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $query = Subscriber::query()
            ->with(['nap.lcp.olt', 'package', 'modem'])
            ->when($request->boolean('trash'), fn ($builder) => $builder->onlyTrashed())
            ->when(! $request->boolean('trash'), fn ($builder) => $builder->whereNull('deleted_at'))
            ->when($request->filled('search'), function ($builder) use ($request): void {
                $term = '%'.$request->string('search')->trim().'%';
                $builder->where(function ($nested) use ($term): void {
                    $nested->where('subscriber_name', 'like', $term)
                        ->orWhere('account_no', 'like', $term)
                        ->orWhere('subscriber_phone', 'like', $term)
                        ->orWhere('subscriber_email', 'like', $term)
                        ->orWhere('serial_no', 'like', $term);
                });
            })
            ->when($request->filled('status') && $request->string('status')->lower()->toString() !== 'all', fn ($builder) => $builder->where('status', strtoupper($request->string('status'))))
            ->when($request->filled('nap_id'), fn ($builder) => $builder->where('nap_id', $request->string('nap_id')))
            ->when($request->filled('billing_frequency') && $request->string('billing_frequency')->lower()->toString() !== 'all', fn ($builder) => $builder->where('billing_frequency', $request->string('billing_frequency')->lower()))
            ->when($request->filled('tag'), fn ($builder) => $builder->where('green_tag', $request->integer('tag')))
            ->when($request->filled('date_from'), fn ($builder) => $builder->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($builder) => $builder->whereDate('created_at', '<=', $request->date('date_to')))
            ->latest('created_at');

        return view('subscribers', [
            'subscribers' => $query->paginate(min(max($request->integer('per_page', 25), 10), 100))->withQueryString(),
            'naps' => Nap::query()->where('status', 'ACTIVE')->with(['lcp.olt', 'subscribers'])->orderBy('nap_name')->get(),
            'packages' => Package::query()->where('status', true)->orderBy('name')->get(),
            'modems' => Modem::query()->whereIn('status', ['Available', 'In Use'])->orderBy('serial_number')->get(),
            'subscriberTotals' => [
                'total' => Subscriber::query()->count(),
                'active' => Subscriber::query()->where('status', 'ACTIVE')->count(),
                'inactive' => Subscriber::query()->where('status', 'INACTIVE')->count(),
                'suspended' => Subscriber::query()->where('status', 'SUSPENDED')->count(),
                'disconnected' => Subscriber::query()->where('status', 'DISCONNECTED')->count(),
                'trash' => Subscriber::onlyTrashed()->count(),
            ],
            'filteredTotal' => $query->count(),
            'showTrash' => $request->boolean('trash'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['user_id'] = $request->user()->getKey();

        DB::transaction(function () use ($data): void {
            $subscriber = new Subscriber;
            $this->synchronizeAssignments($data, $subscriber);
            $subscriber->fill($data)->save();
        });

        return redirect()->route('subscribers.index')->with('success', 'Subscriber created.');
    }

    public function update(Request $request, Subscriber $subscriber): RedirectResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data, $subscriber): void {
            $lockedSubscriber = Subscriber::query()->lockForUpdate()->findOrFail($subscriber->getKey());
            $this->synchronizeAssignments($data, $lockedSubscriber);
            $lockedSubscriber->update($data);
        });

        return back()->with('success', 'Subscriber updated.');
    }

    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        DB::transaction(function () use ($subscriber): void {
            $lockedSubscriber = Subscriber::query()->lockForUpdate()->findOrFail($subscriber->getKey());

            if ($lockedSubscriber->modem_id) {
                Modem::query()->whereKey($lockedSubscriber->modem_id)->update(['status' => 'Available']);
            }

            $lockedSubscriber->original_port = $lockedSubscriber->nap_port;
            $lockedSubscriber->port_freed_at = now();
            $lockedSubscriber->nap_port = null;
            $lockedSubscriber->delete();
        });

        return back()->with('success', 'Subscriber moved to archive.');
    }

    public function restore(string $subscriber): RedirectResponse
    {
        DB::transaction(function () use ($subscriber): void {
            $record = Subscriber::onlyTrashed()->where('subscriber_id', $subscriber)->lockForUpdate()->firstOrFail();

            if ($record->nap_id && $record->status !== 'DISCONNECTED') {
                $nap = Nap::query()->lockForUpdate()->findOrFail($record->nap_id);
                $occupiedPorts = Subscriber::query()->where('nap_id', $nap->getKey())
                    ->whereNotNull('nap_port')->where('status', '!=', 'DISCONNECTED')->pluck('nap_port')->map(fn ($port): int => (int) $port)->all();
                $port = $record->original_port !== null ? (int) $record->original_port : -1;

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
                    throw ValidationException::withMessages(['subscriber' => 'This subscriber cannot be restored because the NAP has no available port.']);
                }

                $record->nap_port = $port;
            }

            if ($record->modem_id) {
                $modem = Modem::query()->lockForUpdate()->find($record->modem_id);
                if (! $modem || $modem->status !== 'Available') {
                    throw ValidationException::withMessages(['subscriber' => 'This subscriber cannot be restored because its modem is no longer available.']);
                }
                $modem->update(['status' => 'In Use']);
            }

            $record->port_freed_at = null;
            $record->restore();
            $record->save();
        });

        return back()->with('success', 'Subscriber restored.');
    }

    /** @return array<string, int|string|float|bool|null> */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'account_no' => ['nullable', 'string', 'size:6'],
            'serial_no' => ['nullable', 'string', 'max:50'],
            'subscriber_name' => ['required', 'string', 'max:100'],
            'subscriber_phone' => ['nullable', 'string', 'max:20'],
            'subscriber_email' => ['nullable', 'email', 'max:100'],
            'subscriber_address' => ['nullable', 'string', 'max:255'],
            'nap_id' => ['nullable', 'string', 'exists:naps,nap_id'],
            'nap_port' => ['nullable', 'integer', 'min:0'],
            'package_id' => ['nullable', 'string', 'exists:packages,package_id'],
            'modem_id' => ['nullable', 'string', 'exists:modems,id'],
            'billing_frequency' => ['required', 'in:monthly,quarterly,semi_annual,annual'],
            'payment_terms' => ['required', 'in:prepaid,postpaid'],
            'status' => ['required', 'in:ACTIVE,INACTIVE,SUSPENDED,DISCONNECTED'],
            'activation_date' => ['nullable', 'date'],
            'green_tag' => ['nullable', 'integer', 'min:0'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);
    }

    /** @param array<string, int|string|float|bool|null> $data */
    private function synchronizeAssignments(array &$data, Subscriber $subscriber): void
    {
        if (! empty($data['nap_id']) && $data['status'] !== 'DISCONNECTED') {
            $nap = Nap::query()->where('status', 'ACTIVE')->lockForUpdate()->findOrFail($data['nap_id']);
            $occupiedPorts = Subscriber::query()
                ->where('nap_id', $nap->getKey())
                ->whereNotNull('nap_port')
                ->where('status', '!=', 'DISCONNECTED')
                ->when($subscriber->exists, fn ($query) => $query->where('subscriber_id', '!=', $subscriber->getKey()))
                ->pluck('nap_port')
                ->map(fn ($port): int => (int) $port)
                ->all();
            $selectedPort = isset($data['nap_port']) ? (int) $data['nap_port'] : null;

            if ($selectedPort !== null && $selectedPort >= $nap->max_subscribers) {
                throw ValidationException::withMessages([
                    'nap_port' => 'Choose a NAP port within the selected NAP capacity.',
                ]);
            }

            if ($selectedPort !== null && in_array($selectedPort, $occupiedPorts, true)) {
                throw ValidationException::withMessages([
                    'nap_port' => 'That NAP port is already assigned to another subscriber.',
                ]);
            }

            if ($selectedPort === null) {
                for ($port = 0; $port < $nap->max_subscribers; $port++) {
                    if (! in_array($port, $occupiedPorts, true)) {
                        $selectedPort = $port;
                        break;
                    }
                }
            }

            if ($selectedPort === null || $selectedPort > $nap->max_subscribers) {
                throw ValidationException::withMessages([
                    'nap_id' => 'The selected NAP has no available subscriber ports.',
                ]);
            }

            $data['nap_port'] = $selectedPort;
            $data['original_port'] = $selectedPort;
            $data['port_freed_at'] = null;
        } else {
            $data['nap_port'] = null;
        }

        $previousModemId = $subscriber->modem_id;
        $selectedModemId = $data['modem_id'] ?? null;

        if ($selectedModemId !== null) {
            $modem = Modem::query()->lockForUpdate()->findOrFail($selectedModemId);

            if ($modem->status !== 'Available' && $selectedModemId !== $previousModemId) {
                throw ValidationException::withMessages([
                    'modem_id' => 'The selected modem is no longer available.',
                ]);
            }

            $modem->update(['status' => 'In Use']);
            $data['serial_no'] = $modem->serial_number;
        }

        if ($previousModemId !== null && $previousModemId !== $selectedModemId) {
            Modem::query()->whereKey($previousModemId)->update(['status' => 'Available']);
        }

        if (isset($data['latitude'], $data['longitude'])) {
            $data['coordinates'] = $data['latitude'].', '.$data['longitude'];
        }
    }
}
