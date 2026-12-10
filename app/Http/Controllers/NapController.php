<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Nap;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NapController extends Controller
{
    public function index(): View
    {
        return view('naps', [
            'lcps' => Lcp::query()->with(['olt', 'naps'])->where('status', 'ACTIVE')->withCount('naps')->orderBy('lcp_name')->get(),
            'naps' => Nap::query()->with(['lcp.olt'])->withCount('subscribers')->latest()->paginate(50),
        ]);
    }

    public function details(Request $request, Nap $nap): JsonResponse
    {
        $nap->load(['lcp.olt', 'creator', 'updater', 'subscribers.package', 'subscribers.modem']);
        $canViewSubscribers = $request->user()->hasPermission('subscribers');

        return response()->json([
            'title' => $nap->nap_name,
            'kind' => 'NAP',
            'fields' => [
                ['label' => 'NAP number', 'value' => (string) $nap->nap_number],
                ['label' => 'Parent LCP', 'value' => $nap->lcp?->lcp_name ?? 'Unassigned'],
                ['label' => 'Parent OLT', 'value' => $nap->lcp?->olt?->olt_name ?? 'Unassigned'],
                ['label' => 'LCP port (0-based)', 'value' => (string) $nap->lcp_port],
                ['label' => 'Subscriber ports', 'value' => '0–'.($nap->max_subscribers - 1).' ('.$nap->max_subscribers.' total)'],
                ['label' => 'Assigned subscribers', 'value' => (string) $nap->subscribers->count()],
                ['label' => 'Address', 'value' => $nap->address ?: 'Not provided'],
                ['label' => 'Coordinates', 'value' => $nap->latitude !== null && $nap->longitude !== null ? $nap->latitude.', '.$nap->longitude : 'Not provided'],
                ['label' => 'Status', 'value' => ucfirst(strtolower($nap->status))],
                ['label' => 'Created by', 'value' => $nap->creator?->display_name ?? 'Unknown'],
                ['label' => 'Created', 'value' => $nap->created_at?->format('M j, Y g:i A') ?? 'Unknown'],
                ['label' => 'Updated by', 'value' => $nap->updater?->display_name ?? 'Not updated'],
            ],
            'childrenLabel' => $canViewSubscribers ? 'Subscribers on this NAP' : null,
            'children' => $canViewSubscribers ? $nap->subscribers->map(fn (Subscriber $subscriber): array => [
                'name' => $subscriber->display_name,
                'summary' => 'Port '.($subscriber->nap_port ?? 'unassigned').' · '.ucfirst(strtolower($subscriber->status)),
                'url' => route('subscribers.details', $subscriber),
            ])->values() : [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['user_id'] = $request->user()->getKey();
        Nap::query()->create($data);

        return back()->with('success', 'NAP created.');
    }

    public function update(Request $request, Nap $nap): RedirectResponse
    {
        $data = $this->validatedData($request, $nap);
        $data['updated_by'] = $request->user()->getKey();
        $nap->update($data);

        return back()->with('success', 'NAP updated.');
    }

    public function destroy(Nap $nap): RedirectResponse
    {
        $nap->delete();

        return back()->with('success', 'NAP moved to trash.');
    }

    /** @return array<string, int|string|null> */
    private function validatedData(Request $request, ?Nap $nap = null): array
    {
        $input = $request->validate([
            'lcp_id' => ['required', 'string', 'exists:lcps,lcp_id'],
            'nap_number' => ['required', 'integer', 'between:1,8'],
            'nap_name' => ['required', 'string', 'max:100'],
            'lcp_port' => ['required', 'integer', 'between:0,31'],
            'max_subscribers' => ['required', 'integer', 'between:1,32'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'status' => ['required', 'in:ACTIVE,INACTIVE'],
        ]);
        $lcp = Lcp::query()->where('status', 'ACTIVE')->findOrFail($input['lcp_id']);
        $maxSubscribers = (int) $input['max_subscribers'];
        $invalidExistingSubscriberPorts = $nap
            ? Subscriber::query()
                ->where('nap_id', $nap->getKey())
                ->whereNotNull('nap_port')
                ->whereNull('port_freed_at')
                ->where('status', '!=', 'DISCONNECTED')
                ->where('nap_port', '>=', $maxSubscribers)
                ->exists()
            : false;

        if ($invalidExistingSubscriberPorts) {
            throw ValidationException::withMessages([
                'max_subscribers' => 'The capacity cannot be reduced below currently assigned subscriber ports.',
            ]);
        }

        $usedLcpSlots = Nap::query()
            ->where('lcp_id', $lcp->getKey())
            ->when($nap, fn ($query) => $query->where('nap_id', '!=', $nap->getKey()))
            ->count();

        if ($usedLcpSlots >= $lcp->max_naps || $input['lcp_port'] >= $lcp->max_naps) {
            throw ValidationException::withMessages([
                'lcp_port' => 'The selected LCP has no available NAP ports.',
            ]);
        }

        $portIsAssigned = Nap::query()
            ->where('lcp_id', $lcp->getKey())
            ->where('lcp_port', $input['lcp_port'])
            ->when($nap, fn ($query) => $query->where('nap_id', '!=', $nap->getKey()))
            ->exists();
        $numberIsAssigned = Nap::query()
            ->where('lcp_id', $lcp->getKey())
            ->where('nap_number', $input['nap_number'])
            ->when($nap, fn ($query) => $query->where('nap_id', '!=', $nap->getKey()))
            ->exists();

        if ($portIsAssigned || $numberIsAssigned) {
            throw ValidationException::withMessages([
                $portIsAssigned ? 'lcp_port' : 'nap_number' => 'That NAP port or number is already in use under the selected LCP.',
            ]);
        }

        return [
            'lcp_id' => $input['lcp_id'],
            'nap_number' => $input['nap_number'],
            'nap_name' => $input['nap_name'],
            'lcp_port' => $input['lcp_port'],
            'address' => $input['address'] ?? null,
            'latitude' => $input['latitude'] ?? null,
            'longitude' => $input['longitude'] ?? null,
            'max_subscribers' => $maxSubscribers,
            'status' => $input['status'],
        ];
    }
}
