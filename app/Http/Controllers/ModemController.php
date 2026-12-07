<?php

namespace App\Http\Controllers;

use App\Models\Modem;
use App\Models\Package;
use App\Models\Subscriber;
use App\Models\SubscriberModemAssignment;
use App\Models\SubscriberPackageAssignment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ModemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:all,Available,In Use,Damage,Repair,POD'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50'],
        ]);
        $showDeleted = $request->boolean('trash');
        $search = trim($filters['search'] ?? '');
        $selectedStatus = $filters['status'] ?? 'all';
        $query = Modem::query()
            ->with(['packages', 'assignments' => fn (HasMany $query) => $query->whereNull('released_at')->whereHas('subscriber')->with('subscriber')])
            ->withCount(['assignments as assigned_subscribers_count' => fn (Builder $query) => $query->whereNull('released_at')->whereHas('subscriber')])
            ->when($showDeleted, fn (Builder $query) => $query->onlyTrashed())
            ->when(! $showDeleted, fn (Builder $query) => $query->whereNull('deleted_at'))
            ->when($selectedStatus !== 'all' && ! $showDeleted, fn (Builder $query) => $query->where('status', $selectedStatus))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $nested) use ($term): void {
                    $nested->where('serial_number', 'like', $term)
                        ->orWhere('model', 'like', $term)
                        ->orWhere('mac_address', 'like', $term)
                        ->orWhere('ip_address', 'like', $term)
                        ->orWhere('current_location', 'like', $term)
                        ->orWhereHas('assignments', fn (Builder $assignmentQuery) => $assignmentQuery
                            ->whereNull('released_at')
                            ->whereHas('subscriber', fn (Builder $subscriberQuery) => $subscriberQuery->where('subscriber_name', 'like', $term)))
                        ->orWhereHas('subscribers', fn (Builder $subscriberQuery) => $subscriberQuery->where('subscriber_name', 'like', $term));
                });
            })
            ->orderBy('serial_number');

        return view('modems.index', [
            'modems' => $query->paginate((int) ($filters['per_page'] ?? 25))->withQueryString(),
            'packages' => Package::query()->where('status', true)->orderBy('name')->get(),
            'filters' => ['search' => $search, 'status' => $selectedStatus, 'per_page' => (int) ($filters['per_page'] ?? 25)],
            'showDeleted' => $showDeleted,
            'totals' => [
                'total' => Modem::query()->count(),
                'available' => Modem::query()->where('status', 'Available')->count(),
                'in_use' => Modem::query()->where('status', 'In Use')->count(),
                'damaged' => Modem::query()->whereIn('status', ['Damage', 'Repair'])->count(),
                'deleted' => Modem::onlyTrashed()->count(),
                'all' => Modem::withTrashed()->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('modems.create', [
            'packages' => Package::query()->where('status', true)->orderBy('name')->get(),
            'todayModems' => Modem::query()
                ->with('packages')
                ->withCount(['assignments as subscribers_count' => fn (Builder $query) => $query->whereNull('released_at')->whereHas('subscriber')])
                ->whereDate('created_at', today())
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $action = $data['save_action'];
        unset($data['save_action']);
        $packageIds = $data['package_ids'] ?? [];
        unset($data['package_ids']);

        DB::transaction(function () use ($data, $packageIds): void {
            $modem = Modem::query()->create($data);
            $modem->packages()->sync($packageIds);
        });

        if ($action === 'another') {
            return redirect()->route('modems.create')->with('success', 'Modem added to inventory.');
        }

        return redirect()->route('modems.index')->with('success', 'Modem added to inventory.');
    }

    public function update(Request $request, Modem $modem): RedirectResponse
    {
        $data = $this->validatedData($request, $modem);
        $packageIds = $data['package_ids'] ?? [];

        DB::transaction(function () use ($data, $packageIds, $modem): void {
            $lockedModem = Modem::query()->lockForUpdate()->findOrFail($modem->getKey());
            $hasAssignedSubscribers = SubscriberModemAssignment::query()
                ->where('modem_id', $lockedModem->getKey())
                ->whereNull('released_at')
                ->whereHas('subscriber')
                ->exists()
                || Subscriber::query()->where('modem_id', $lockedModem->getKey())->exists();

            if ($hasAssignedSubscribers && $data['status'] !== 'In Use') {
                throw ValidationException::withMessages(['status' => 'This modem is assigned to a subscriber and must remain In Use.']);
            }

            if (! $hasAssignedSubscribers && $data['status'] === 'In Use') {
                throw ValidationException::withMessages(['status' => 'A modem can only be marked In Use when assigned to a subscriber.']);
            }

            if ($packageIds !== [] && SubscriberPackageAssignment::query()
                ->where('modem_id', $lockedModem->getKey())
                ->whereNotIn('package_id', $packageIds)
                ->whereHas('subscriber')
                ->exists()) {
                throw ValidationException::withMessages(['package_ids' => 'A package assigned to a current subscriber cannot be removed from this modem.']);
            }

            if ($packageIds === [] && SubscriberPackageAssignment::query()
                ->where('modem_id', $lockedModem->getKey())
                ->whereHas('subscriber')
                ->exists()) {
                throw ValidationException::withMessages(['package_ids' => 'A package assigned to a current subscriber cannot be removed from this modem.']);
            }

            $lockedModem->update([
                'serial_number' => $data['serial_number'],
                'model' => $data['model'],
                'mac_address' => $data['mac_address'] ?? null,
                'ip_address' => $data['ip_address'] ?? null,
                'status' => $data['status'],
                'current_location' => $data['current_location'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
            $lockedModem->packages()->sync($packageIds);

            Subscriber::withTrashed()->where('modem_id', $lockedModem->getKey())->update(['serial_no' => $data['serial_number']]);
        });

        return back()->with('success', 'Modem details updated.');
    }

    public function destroy(Modem $modem): RedirectResponse
    {
        DB::transaction(function () use ($modem): void {
            $lockedModem = Modem::query()->lockForUpdate()->findOrFail($modem->getKey());

            if (SubscriberModemAssignment::query()->where('modem_id', $lockedModem->getKey())->exists()
                || Subscriber::withTrashed()->where('modem_id', $lockedModem->getKey())->exists()) {
                throw ValidationException::withMessages(['modem' => 'Unassign this modem from its subscriber before archiving it.']);
            }

            $lockedModem->delete();
        });

        return back()->with('success', 'Modem moved to archive.');
    }

    /** @return array<string, mixed> */
    private function validatedData(Request $request, ?Modem $modem = null): array
    {
        return $request->validate([
            'serial_number' => ['required', 'string', 'max:50', Rule::unique('modems', 'serial_number')->ignore($modem?->getKey(), 'id')],
            'model' => ['required', 'string', 'max:100'],
            'mac_address' => ['nullable', 'string', 'regex:/\A(?:[0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}\z/', Rule::unique('modems', 'mac_address')->ignore($modem?->getKey(), 'id')],
            'ip_address' => ['nullable', 'ip', 'max:45'],
            'status' => ['required', Rule::in($modem ? ['Available', 'In Use', 'Damage', 'Repair', 'POD'] : ['Available', 'Damage', 'Repair', 'POD'])],
            'current_location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'package_ids' => [$request->input('status') === 'Available' ? 'required' : 'sometimes', 'array', 'min:1', 'max:25'],
            'package_ids.*' => ['required', 'string', 'distinct', Rule::exists('packages', 'package_id')->where('status', true)],
            'save_action' => [$modem ? 'sometimes' : 'required', Rule::in(['list', 'another'])],
        ]);
    }
}
