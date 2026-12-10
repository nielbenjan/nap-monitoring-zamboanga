<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Nap;
use App\Models\Olt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LcpController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'olt' => ['nullable', 'string', 'exists:olts,olt_id'],
            'add_olt' => ['nullable', 'string', 'exists:olts,olt_id'],
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:all,ACTIVE,INACTIVE'],
        ]);
        $selectedOltId = isset($validated['add_olt'])
            ? Olt::query()->where('status', 'ACTIVE')->whereKey($validated['add_olt'])->value('olt_id')
            : null;
        $search = trim($validated['search'] ?? '');
        $selectedOltFilter = $validated['olt'] ?? '';
        $selectedStatus = $validated['status'] ?? 'all';
        $lcps = Lcp::query()
            ->with(['olt', 'creator', 'updater', 'naps' => fn ($query) => $query->withCount('subscribers')])
            ->withCount('naps')
            ->when($selectedOltFilter !== '', fn ($query) => $query->where('olt_id', $selectedOltFilter))
            ->when($selectedStatus !== 'all', fn ($query) => $query->where('status', $selectedStatus))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('lcp_name', 'like', '%'.$search.'%')
                        ->orWhere('address', 'like', '%'.$search.'%')
                        ->orWhereHas('olt', fn ($oltQuery) => $oltQuery->where('olt_name', 'like', '%'.$search.'%')->orWhere('location', 'like', '%'.$search.'%'));
                });
            })
            ->orderBy('olt_id')
            ->orderBy('lcp_name')
            ->paginate(50)
            ->withQueryString();

        return view('lcps', [
            'olts' => Olt::query()
                ->where('status', 'ACTIVE')
                ->with([
                    'device',
                    'lcps:olt_id,frame,slot,port,lcp_id',
                ])
                ->orderBy('olt_name')
                ->get(),
            'lcps' => $lcps,
            'selectedOltId' => $selectedOltId,
            'selectedOltFilter' => $selectedOltFilter,
            'selectedStatus' => $selectedStatus,
            'search' => $search,
        ]);
    }

    public function toggleStatus(Request $request, Lcp $lcp): RedirectResponse
    {
        $lcp->update([
            'status' => $lcp->status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE',
            'updated_by' => $request->user()->getKey(),
        ]);

        return back()->with('success', 'LCP status updated.');
    }

    public function details(Request $request, Lcp $lcp): JsonResponse
    {
        $lcp->load(['olt', 'creator', 'updater', 'naps']);
        $canViewNaps = $request->user()->hasPermission('naps');

        return response()->json([
            'title' => $lcp->lcp_name,
            'kind' => 'LCP',
            'fields' => [
                ['label' => 'Parent OLT', 'value' => $lcp->olt?->olt_name ?? 'Unassigned'],
                ['label' => 'Slot / OLT port (0-based)', 'value' => $lcp->slot.' / '.$lcp->port],
                ['label' => 'NAP capacity', 'value' => $lcp->max_naps.' NAP ports (0–'.($lcp->max_naps - 1).')'],
                ['label' => 'Connected NAPs', 'value' => (string) $lcp->naps->count()],
                ['label' => 'Subscribers per NAP', 'value' => (string) ($lcp->max_naps === 4 ? 16 : 8)],
                ['label' => 'Address', 'value' => $lcp->address ?: 'Not provided'],
                ['label' => 'Coordinates', 'value' => $lcp->latitude !== null && $lcp->longitude !== null ? $lcp->latitude.', '.$lcp->longitude : 'Not provided'],
                ['label' => 'Status', 'value' => ucfirst(strtolower($lcp->status))],
                ['label' => 'Created by', 'value' => $lcp->creator?->display_name ?? 'Unknown'],
                ['label' => 'Created', 'value' => $lcp->created_at?->format('M j, Y g:i A') ?? 'Unknown'],
                ['label' => 'Updated by', 'value' => $lcp->updater?->display_name ?? 'Not updated'],
            ],
            'childrenLabel' => $canViewNaps ? 'Connected NAPs' : null,
            'children' => $canViewNaps ? $lcp->naps->map(fn (Nap $nap): array => [
                'name' => $nap->nap_name,
                'summary' => 'LCP port '.$nap->lcp_port.' · '.$nap->max_subscribers.' subscriber ports',
                'url' => route('naps.details', $nap),
            ])->values() : [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['user_id'] = $request->user()->getKey();
        Lcp::query()->create($data);

        return back()->with('success', 'LCP created.');
    }

    public function update(Request $request, Lcp $lcp): RedirectResponse
    {
        $data = $this->validatedData($request, $lcp);
        $data['updated_by'] = $request->user()->getKey();
        $lcp->update($data);

        return back()->with('success', 'LCP updated.');
    }

    public function destroy(Lcp $lcp): RedirectResponse
    {
        $lcp->delete();

        return back()->with('success', 'LCP moved to trash.');
    }

    /** @return array<string, int|string|null> */
    private function validatedData(Request $request, ?Lcp $lcp = null): array
    {
        $input = $request->validate([
            'olt' => ['required', 'string', 'exists:olts,olt_id'],
            'name' => ['required', 'string', 'max:100'],
            'frame' => ['required', 'integer', 'min:0'],
            'slot' => ['required', 'integer', 'between:0,19'],
            'port' => ['required', 'integer', 'between:0,31'],
            'location' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'naps' => ['required', 'integer', 'in:4,8'],
            'status' => ['nullable', 'in:active,inactive,ACTIVE,INACTIVE'],
        ]);
        $olt = Olt::query()->where('status', 'ACTIVE')->findOrFail($input['olt']);

        if ($input['frame'] >= min(10, $olt->total_frames)
            || $input['slot'] >= min(20, $olt->slots_per_frame)
            || $input['port'] >= min(32, $olt->ports_per_slot)) {
            throw ValidationException::withMessages([
                'port' => 'Select an available slot and OLT port within the selected OLT configuration.',
            ]);
        }

        if ($lcp) {
            $subscriberCapacity = (int) $input['naps'] === 4 ? 16 : 8;
            $invalidExistingNapPorts = Nap::query()->where('lcp_id', $lcp->getKey())
                ->where('lcp_port', '>=', (int) $input['naps'])->exists();
            $invalidExistingSubscriberPorts = Nap::query()->where('lcp_id', $lcp->getKey())
                ->whereHas('subscribers', fn ($query) => $query->whereNotNull('nap_port')->where('nap_port', '>=', $subscriberCapacity))->exists();

            if ($invalidExistingNapPorts || $invalidExistingSubscriberPorts) {
                throw ValidationException::withMessages([
                    'naps' => 'The new LCP capacity would invalidate existing NAP or subscriber port assignments.',
                ]);
            }
        }

        $portIsAssigned = Lcp::query()
            ->where('olt_id', $olt->getKey())
            ->where('frame', $input['frame'])
            ->where('slot', $input['slot'])
            ->where('port', $input['port'])
            ->when($lcp, fn ($query) => $query->where('lcp_id', '!=', $lcp->getKey()))
            ->exists();

        if ($portIsAssigned) {
            throw ValidationException::withMessages([
                'port' => 'That OLT port is already assigned to an LCP.',
            ]);
        }

        return [
            'olt_id' => $input['olt'],
            'lcp_name' => $input['name'],
            'frame' => $input['frame'],
            'slot' => $input['slot'],
            'port' => $input['port'],
            'address' => $input['location'] ?? null,
            'latitude' => $input['latitude'] ?? null,
            'longitude' => $input['longitude'] ?? null,
            'max_naps' => $input['naps'],
            'status' => strtoupper($input['status'] ?? 'ACTIVE'),
        ];
    }
}
