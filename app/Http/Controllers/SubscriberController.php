<?php

namespace App\Http\Controllers;

use App\Models\Modem;
use App\Models\Nap;
use App\Models\Package;
use App\Models\Subscriber;
use App\Models\SubscriberModemAssignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SubscriberController extends Controller
{
    public function details(Request $request, Subscriber $subscriber): JsonResponse
    {
        $subscriber->load(['nap.lcp.olt', 'package', 'modem', 'packageAssignments.package', 'packageAssignments.modem', 'modemAssignments.modem', 'portalAccount', 'creator']);
        $packageNames = $subscriber->packageAssignments->map(fn ($assignment): string => $assignment->package?->name ?? 'Unavailable package')->all();
        $packageSpeeds = $subscriber->packageAssignments->map(fn ($assignment): ?string => $assignment->package?->speed)->filter()->all();
        $serviceAssignments = $subscriber->packageAssignments
            ->map(fn ($assignment): string => ($assignment->modem?->serial_number ?? 'Package only').' → '.($assignment->package?->name ?? 'Unavailable package'))
            ->all();
        $pairedModemIds = $subscriber->packageAssignments->pluck('modem_id')->filter()->all();
        $modemSerials = $subscriber->modemAssignments
            ->whereNull('released_at')
            ->map(fn ($assignment): ?string => $assignment->modem?->serial_number)
            ->filter()
            ->values()
            ->all();

        foreach ($subscriber->modemAssignments->whereNull('released_at') as $assignment) {
            if (! in_array($assignment->modem_id, $pairedModemIds, true)) {
                $serviceAssignments[] = ($assignment->modem?->serial_number ?? 'Unavailable modem').' → No package assigned';
            }
        }

        if ($serviceAssignments === [] && ($subscriber->package_id || $subscriber->modem_id)) {
            $serviceAssignments[] = ($subscriber->modem?->serial_number ?? 'Package only').' → '.($subscriber->package?->name ?? 'No package assigned');
        }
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
            ['label' => 'Packages', 'value' => implode(', ', $packageNames) ?: ($subscriber->package?->name ?? 'Not assigned')],
            ['label' => 'Modem/package pairs', 'value' => implode("\n", $serviceAssignments) ?: 'Not assigned', 'multiline' => true],
            ['label' => 'Package speeds', 'value' => implode(', ', $packageSpeeds) ?: ($subscriber->package?->speed ?? 'Not assigned')],
            ['label' => 'Modems', 'value' => implode(', ', $modemSerials) ?: ($subscriber->modem?->serial_number ?? $subscriber->serial_no ?? 'Not assigned')],
            ['label' => 'Status', 'value' => ucfirst(strtolower($subscriber->status))],
            ['label' => 'Activation date', 'value' => $subscriber->activation_date?->format('M j, Y') ?? 'Not activated'],
            ['label' => 'Subscription start', 'value' => $subscriber->subscription_start_date?->format('M j, Y') ?? 'Not set'],
            ['label' => 'Coordinates', 'value' => $subscriber->latitude !== null && $subscriber->longitude !== null ? $subscriber->latitude.', '.$subscriber->longitude : 'Not provided'],
            ['label' => 'Billing frequency', 'value' => ucfirst(str_replace('_', ' ', $subscriber->billing_frequency))],
            ['label' => 'Payment terms', 'value' => ucfirst($subscriber->payment_terms)],
            ['label' => 'Green tag', 'value' => $subscriber->green_tag !== null ? (string) $subscriber->green_tag : 'None'],
            ['label' => 'Created by', 'value' => $subscriber->creator?->display_name ?? 'Unknown'],
            ['label' => 'Created', 'value' => $subscriber->created_at?->format('M j, Y g:i A') ?? 'Unknown'],
            ['label' => 'Portal account', 'value' => $subscriber->portalAccount?->email ?? 'No linked portal account'],
        ]);

        return response()->json([
            'title' => $subscriber->display_name,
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
            ->with(['nap.lcp.olt', 'package', 'modem', 'packageAssignments.package', 'packageAssignments.modem', 'modemAssignments.modem'])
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
            'modems' => Modem::query()->with('packages')->orderBy('serial_number')->get(),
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
            $subscriber->fill(Arr::except($data, ['services']))->save();
            $this->synchronizeAssignments($data, $subscriber);
            $subscriber->update($data);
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
            $lockedSubscriber->portalAccount()->update([
                'name' => $data['subscriber_name'],
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'] ?? null,
                'last_name' => $data['last_name'],
                'name_suffix' => $data['name_suffix'] ?? null,
                'region' => $data['region'],
                'province' => $data['province'] ?? null,
            ]);
        });

        return back()->with('success', 'Subscriber updated.');
    }

    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $this->archiveRecord($subscriber);

        return back()->with('success', 'Subscriber moved to archive.');
    }

    public function archiveRecord(Subscriber $subscriber): void
    {
        DB::transaction(function () use ($subscriber): void {
            $lockedSubscriber = Subscriber::query()->lockForUpdate()->findOrFail($subscriber->getKey());

            $assignedModemIds = $lockedSubscriber->modemAssignments()->whereNull('released_at')->pluck('modem_id')->all();

            if ($assignedModemIds !== []) {
                Modem::query()->whereIn('id', $assignedModemIds)->update(['status' => 'Available']);
            } elseif ($lockedSubscriber->modem_id) {
                Modem::query()->whereKey($lockedSubscriber->modem_id)->update(['status' => 'Available']);
            }

            $lockedSubscriber->original_port = $lockedSubscriber->nap_port;
            $lockedSubscriber->port_freed_at = now();
            $lockedSubscriber->nap_port = null;
            $lockedSubscriber->delete();
        });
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

            $modemAssignments = $record->modemAssignments()->whereNull('released_at')->get();
            $modemIdsToRestore = $modemAssignments->isNotEmpty()
                ? $modemAssignments->pluck('modem_id')->all()
                : ($record->modem_id ? [$record->modem_id] : []);

            if ($modemIdsToRestore !== []) {
                $modems = Modem::query()->whereIn('id', $modemIdsToRestore)->lockForUpdate()->get()->keyBy('id');

                if ($modems->count() !== count($modemIdsToRestore)) {
                    throw ValidationException::withMessages(['subscriber' => 'This subscriber cannot be restored because one or more assigned modems are no longer available.']);
                }

                foreach ($modems as $modem) {
                    $assignedElsewhere = SubscriberModemAssignment::query()
                        ->where('modem_id', $modem->getKey())
                        ->whereNull('released_at')
                        ->where('subscriber_id', '!=', $record->getKey())
                        ->whereHas('subscriber')
                        ->exists();

                    if ($modem->status !== 'Available' || $assignedElsewhere) {
                        throw ValidationException::withMessages(['subscriber' => 'This subscriber cannot be restored because one or more assigned modems are no longer available.']);
                    }

                    $modem->update(['status' => 'In Use']);
                }
            }

            $record->port_freed_at = null;
            $record->restore();
            $record->save();
        });

        return back()->with('success', 'Subscriber restored.');
    }

    /** @return array<string, mixed> */
    private function validatedData(Request $request): array
    {
        $region = $request->input('region');
        $provinces = filled($region) ? config('ph_locations.'.$region, []) : [];
        $data = $request->validate([
            'account_no' => ['nullable', 'string', 'size:6', 'regex:/^[0-9]+$/'],
            'serial_no' => ['nullable', 'string', 'max:50'],
            'first_name' => ['required', 'string', 'max:32'],
            'middle_name' => ['nullable', 'string', 'max:32'],
            'last_name' => ['required', 'string', 'max:32'],
            'name_suffix' => ['nullable', 'string', 'max:10', Rule::in(array_keys(config('name_suffixes')))],
            'region' => ['required', 'string', Rule::in(array_keys(config('ph_locations')))],
            'province' => [Rule::requiredIf($region !== 'National Capital Region (NCR)'), 'nullable', 'string', Rule::in($provinces)],
            'subscriber_phone' => ['nullable', 'string', 'max:11', 'regex:/^[0-9]{1,11}$/'],
            'subscriber_email' => ['nullable', 'email', 'max:100'],
            'subscriber_address' => ['required', 'string', 'max:255'],
            'nap_id' => ['required', 'string', 'exists:naps,nap_id'],
            'nap_port' => ['nullable', 'integer', 'min:0'],
            'services' => ['sometimes', 'array', 'max:25'],
            'services.*' => ['array:modem_id,package_id'],
            'services.*.modem_id' => ['nullable', 'string', 'exists:modems,id'],
            'services.*.package_id' => ['nullable', 'string', Rule::exists('packages', 'package_id')->where('status', true)],
            'billing_frequency' => ['required', 'in:monthly,quarterly,semi_annual,annual'],
            'subscription_start_date' => ['nullable', 'date'],
            'next_billing_date' => ['nullable', 'date'],
            'auto_invoice' => ['sometimes', 'boolean'],
            'payment_terms' => ['required', 'in:prepaid,postpaid'],
            'status' => ['required', 'in:ACTIVE,INACTIVE,SUSPENDED,DISCONNECTED'],
            'activation_date' => ['nullable', 'date'],
            'green_tag' => ['nullable', 'integer', 'min:0'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);
        $data['subscriber_name'] = Subscriber::formatStructuredName($data);
        $data['auto_invoice'] = (bool) ($data['auto_invoice'] ?? false);

        $selectedModemIds = [];
        $selectedPackageIds = [];

        foreach ($data['services'] ?? [] as $index => $service) {
            if (! empty($service['modem_id']) && empty($service['package_id'])) {
                throw ValidationException::withMessages([
                    "services.$index.package_id" => 'Choose a package for each selected modem.',
                ]);
            }

            if (! empty($service['modem_id'])) {
                $selectedModemIds[] = $service['modem_id'];
            }

            if (! empty($service['package_id'])) {
                $selectedPackageIds[] = $service['package_id'];
            }
        }

        if (count($selectedModemIds) !== count(array_unique($selectedModemIds))) {
            throw ValidationException::withMessages(['services' => 'Each modem can only be assigned once to a subscriber.']);
        }

        if (count($selectedPackageIds) !== count(array_unique($selectedPackageIds))) {
            throw ValidationException::withMessages(['services' => 'Each package can only be assigned once to a subscriber.']);
        }

        return $data;
    }

    /** @param array<string, mixed> $data */
    public function synchronizeAssignments(array &$data, Subscriber $subscriber): void
    {
        if (blank($data['next_billing_date'] ?? null) && filled($data['subscription_start_date'] ?? null)) {
            $billingIntervalMonths = match ($data['billing_frequency'] ?? $subscriber->billing_frequency) {
                'quarterly' => 3,
                'semi_annual' => 6,
                'annual' => 12,
                default => 1,
            };

            $data['next_billing_date'] = Carbon::parse($data['subscription_start_date'])
                ->addMonths($billingIntervalMonths)
                ->toDateString();
        }

        $rawServices = $data['services'] ?? [];
        $selectedModemIds = [];
        $selectedPackageIds = [];
        $availableModemsExist = Modem::query()
            ->where('status', 'Available')
            ->whereDoesntHave('assignments', fn ($query) => $query
                ->whereNull('released_at')
                ->whereHas('subscriber'))
            ->exists();
        $existingPackageIds = $subscriber->packageAssignments()
            ->pluck('package_id')
            ->map(fn (string $packageId): string => $packageId)
            ->all();

        if ($subscriber->package_id !== null) {
            $existingPackageIds[] = (string) $subscriber->package_id;
        }

        foreach ($rawServices as $index => $service) {
            $packageId = $service['package_id'] ?? null;
            $modemId = $service['modem_id'] ?? null;

            if ($packageId && ! in_array((string) $packageId, $existingPackageIds, true) && ! $availableModemsExist) {
                throw ValidationException::withMessages([
                    "services.$index.package_id" => 'A package cannot be selected until a modem is available.',
                ]);
            }

            if ($packageId && empty($modemId) && ! in_array((string) $packageId, $existingPackageIds, true)) {
                throw ValidationException::withMessages([
                    "services.$index.package_id" => 'Select an available modem before choosing a package.',
                ]);
            }

            if (! empty($service['modem_id']) && empty($service['package_id'])) {
                throw ValidationException::withMessages([
                    "services.$index.package_id" => 'Choose a package for each selected modem.',
                ]);
            }

            if (! empty($service['modem_id'])) {
                $selectedModemIds[] = (string) $service['modem_id'];
            }

            if (! empty($service['package_id'])) {
                $selectedPackageIds[] = (string) $service['package_id'];

                if (! Package::query()->whereKey($service['package_id'])->where('status', true)->exists()) {
                    throw ValidationException::withMessages([
                        "services.$index.package_id" => 'Choose an active package.',
                    ]);
                }
            }
        }

        if (count($selectedModemIds) !== count(array_unique($selectedModemIds))) {
            throw ValidationException::withMessages(['services' => 'Each modem can only be assigned once to a subscriber.']);
        }

        if (count($selectedPackageIds) !== count(array_unique($selectedPackageIds))) {
            throw ValidationException::withMessages(['services' => 'Each package can only be assigned once to a subscriber.']);
        }

        $services = collect($rawServices)
            ->filter(fn (array $service): bool => ! empty($service['package_id']) || ! empty($service['modem_id']))
            ->values();
        $packageIds = $services->pluck('package_id')->filter()->unique()->values()->all();
        $modemIds = $services->pluck('modem_id')->filter()->unique()->values()->all();
        unset($data['services']);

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

        if ($packageIds === []) {
            $subscriber->packageAssignments()->delete();
        } else {
            $subscriber->packageAssignments()->whereNotIn('package_id', $packageIds)->delete();
        }

        foreach ($services as $service) {
            if (empty($service['package_id'])) {
                continue;
            }

            $subscriber->packageAssignments()->updateOrCreate(
                ['package_id' => $service['package_id']],
                ['modem_id' => $service['modem_id'] ?: null],
            );
        }

        $data['package_id'] = $packageIds[0] ?? null;

        $currentModemIds = $subscriber->modemAssignments()
            ->whereNull('released_at')
            ->pluck('modem_id')
            ->map(fn ($modemId): string => (string) $modemId)
            ->all();
        $releasedModemIds = array_values(array_diff($currentModemIds, $modemIds));

        if ($releasedModemIds !== []) {
            $subscriber->modemAssignments()
                ->whereIn('modem_id', $releasedModemIds)
                ->whereNull('released_at')
                ->update(['released_at' => now(), 'updated_at' => now()]);
            Modem::query()->whereIn('id', $releasedModemIds)->update(['status' => 'Available']);
        }

        $selectedModems = collect();

        if ($modemIds !== []) {
            $selectedModems = Modem::query()->with('packages')->whereIn('id', $modemIds)->lockForUpdate()->get()->keyBy(fn (Modem $modem): string => (string) $modem->getKey());

            if ($selectedModems->count() !== count($modemIds)) {
                throw ValidationException::withMessages(['services' => 'One or more selected modems are no longer available.']);
            }

            $selectedModems = collect($modemIds)
                ->map(fn (string $modemId): ?Modem => $selectedModems->get($modemId))
                ->filter()
                ->values();

            foreach ($services as $index => $service) {
                $selectedModem = $selectedModems->firstWhere('id', $service['modem_id'] ?? null);

                if (! empty($service['modem_id']) && (! $selectedModem || ! $selectedModem->packages->contains('package_id', $service['package_id']))) {
                    throw ValidationException::withMessages([
                        "services.$index.package_id" => 'That package is not available for the selected modem.',
                    ]);
                }
            }

            foreach ($selectedModems as $modem) {
                $assignedElsewhere = SubscriberModemAssignment::query()
                    ->where('modem_id', $modem->getKey())
                    ->whereNull('released_at')
                    ->where('subscriber_id', '!=', $subscriber->getKey())
                    ->whereHas('subscriber')
                    ->exists();
                $alreadyAssignedHere = in_array((string) $modem->getKey(), $currentModemIds, true);

                if ($assignedElsewhere || ($modem->status !== 'Available' && ! $alreadyAssignedHere)) {
                    throw ValidationException::withMessages(['services' => 'One or more selected modems are no longer available.']);
                }

                $assignment = $subscriber->modemAssignments()->firstOrNew(['modem_id' => $modem->getKey()]);
                $assignment->released_at = null;
                $assignment->save();
                $modem->update(['status' => 'In Use']);
            }
        }

        $primaryModem = $selectedModems->first();
        $data['modem_id'] = $primaryModem?->getKey();

        if ($primaryModem) {
            $data['serial_no'] = $primaryModem->serial_number;
        }

        if (isset($data['latitude'], $data['longitude'])) {
            $data['coordinates'] = $data['latitude'].', '.$data['longitude'];
        }
    }
}
