<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Lcp;
use App\Models\Olt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OltController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        return view('olts', [
            'olts' => Olt::query()
                ->with(['device', 'creator', 'updater'])
                ->withCount('lcps')
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($query) use ($search): void {
                        $query->where('olt_name', 'like', '%'.$search.'%')
                            ->orWhere('olt_ip', 'like', '%'.$search.'%')
                            ->orWhere('location', 'like', '%'.$search.'%')
                            ->orWhereHas('device', fn ($deviceQuery) => $deviceQuery->where('device_model', 'like', '%'.$search.'%'));
                    });
                })
                ->latest()
                ->paginate(25)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function toggleStatus(Request $request, Olt $olt): RedirectResponse
    {
        $olt->update([
            'status' => $olt->status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE',
            'updated_by' => $request->user()->getKey(),
        ]);

        return back()->with('success', 'OLT status updated.');
    }

    public function details(Request $request, Olt $olt): JsonResponse
    {
        $olt->load(['device', 'creator', 'updater', 'lcps.naps']);
        $canViewLcps = $request->user()->hasPermission('lcps');

        return response()->json([
            'title' => $olt->olt_name,
            'kind' => 'OLT',
            'fields' => [
                ['label' => 'Model', 'value' => $olt->device?->device_model ?? 'Unknown'],
                ['label' => 'IP address', 'value' => $olt->olt_ip],
                ['label' => 'Location', 'value' => $olt->location],
                ['label' => 'Coordinates', 'value' => $olt->latitude !== null && $olt->longitude !== null ? $olt->latitude.', '.$olt->longitude : 'Not provided'],
                ['label' => 'Frames', 'value' => (string) $olt->total_frames],
                ['label' => 'Slots', 'value' => (string) $olt->slots_per_frame],
                ['label' => 'Slot numbering', 'value' => '0–'.max(0, $olt->slots_per_frame - 1)],
                ['label' => 'Ports per slot', 'value' => '0–'.max(0, $olt->ports_per_slot - 1).' ('.$olt->ports_per_slot.' ports)'],
                ['label' => 'Total capacity', 'value' => (string) $olt->total_ports],
                ['label' => 'Assigned OLT ports', 'value' => (string) $olt->lcps->count()],
                ['label' => 'Available OLT ports', 'value' => (string) max(0, $olt->total_ports - $olt->lcps->count())],
                ['label' => 'Status', 'value' => ucfirst(strtolower($olt->status))],
                ['label' => 'Created by', 'value' => $olt->creator?->display_name ?? 'Unknown'],
                ['label' => 'Created', 'value' => $olt->created_at?->format('M j, Y g:i A') ?? 'Unknown'],
                ['label' => 'Updated by', 'value' => $olt->updater?->display_name ?? 'Not updated'],
            ],
            'childrenLabel' => $canViewLcps ? 'Connected LCPs' : null,
            'children' => $canViewLcps ? $olt->lcps->map(fn (Lcp $lcp): array => [
                'name' => $lcp->lcp_name,
                'summary' => 'Slot '.$lcp->slot.' · OLT port '.$lcp->port,
                'url' => route('lcps.details', $lcp),
            ])->values() : [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['user_id'] = $request->user()->getKey();
        Olt::query()->create($data);

        return back()->with('success', 'OLT created.');
    }

    public function update(Request $request, Olt $olt): RedirectResponse
    {
        $data = $this->validatedData($request, $olt);
        $data['updated_by'] = $request->user()->getKey();
        $olt->update($data);

        return back()->with('success', 'OLT updated.');
    }

    public function destroy(Olt $olt): RedirectResponse
    {
        $olt->delete();

        return back()->with('success', 'OLT moved to trash.');
    }

    /** @return array<string, int|string|null> */
    private function validatedData(Request $request, ?Olt $olt = null): array
    {
        $input = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('olts', 'olt_name')->ignore($olt?->getKey(), 'olt_id')],
            'device_id' => ['nullable', 'string', Rule::exists('devices', 'device_id')->where('status', 'ACTIVE')->whereIn('device_code', ['OLT-X7', 'OLT-X2'])],
            'version' => ['nullable', Rule::in(['X7', 'X2'])],
            'ip' => ['required', 'ip', 'max:50', Rule::unique('olts', 'olt_ip')->ignore($olt?->getKey(), 'olt_id')],
            'location' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'slots_per_frame' => ['nullable', 'integer', 'between:0,20'],
            'ports_per_slot' => ['nullable', 'integer', 'between:0,32'],
            'status' => ['required', 'in:ACTIVE,INACTIVE'],
        ]);
        $modelConfiguration = match ($input['version'] ?? null) {
            'X7' => ['code' => 'OLT-X7', 'slots' => 7, 'description' => 'Seven-slot frame with 16 ports per slot.'],
            'X2' => ['code' => 'OLT-X2', 'slots' => 2, 'description' => 'Two-slot frame with 16 ports per slot.'],
            default => null,
        };
        $frames = 1;
        $device = null;

        if (! empty($input['device_id'])) {
            $device = Device::query()->findOrFail($input['device_id']);
        } elseif ($modelConfiguration !== null) {
            $device = Device::query()->updateOrCreate(
                ['device_code' => $modelConfiguration['code']],
                [
                    'manufacturer' => 'Huawei',
                    'device_model' => $input['version'],
                    'description' => $modelConfiguration['description'],
                    'default_total_frames' => 1,
                    'default_slots_per_frame' => $modelConfiguration['slots'],
                    'default_ports_per_slot' => 16,
                    'slot_numbering' => 'zero-based',
                    'status' => 'ACTIVE',
                ],
            );
        }

        $slotsPerFrame = (int) ($input['slots_per_frame'] ?? min(20, max(0, $device?->default_slots_per_frame ?? 0)));
        $portsPerSlot = (int) ($input['ports_per_slot'] ?? min(32, max(0, $device?->default_ports_per_slot ?? 0)));

        if ($olt && Lcp::query()->where('olt_id', $olt->getKey())
            ->where(fn ($query) => $query->where('frame', '>=', $frames)
                ->orWhere('slot', '>=', $slotsPerFrame)
                ->orWhere('port', '>=', $portsPerSlot))->exists()) {
            throw ValidationException::withMessages([
                'slots_per_frame' => 'These OLT settings cannot be saved because existing LCP assignments exceed the configured capacity. Frame is fixed at 0.',
            ]);
        }

        return [
            'olt_name' => $input['name'],
            'device_id' => $device?->getKey(),
            'olt_ip' => $input['ip'],
            'location' => $input['location'],
            'latitude' => (float) $input['latitude'],
            'longitude' => (float) $input['longitude'],
            'total_frames' => (int) $frames,
            'slots_per_frame' => (int) $slotsPerFrame,
            'ports_per_slot' => (int) $portsPerSlot,
            'total_ports' => (int) $slotsPerFrame * (int) $portsPerSlot,
            'status' => $input['status'],
        ];
    }
}
