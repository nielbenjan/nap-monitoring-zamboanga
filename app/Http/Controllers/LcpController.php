<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Olt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LcpController extends Controller
{
    public function index(): View
    {
        return view('lcps', [
            'olts' => Olt::query()->where('status', 'ACTIVE')->with('device')->orderBy('olt_name')->get(),
            'lcps' => Lcp::query()->with(['olt', 'naps'])->withCount('naps')->latest()->paginate(50),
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
            'slot' => ['required', 'integer', 'min:0'],
            'port' => ['required', 'integer', 'min:0'],
            'location' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'naps' => ['required', 'integer', 'min:1', 'max:10000'],
            'status' => ['nullable', 'in:active,inactive,ACTIVE,INACTIVE'],
        ]);
        $olt = Olt::query()->where('status', 'ACTIVE')->findOrFail($input['olt']);

        if ($input['frame'] >= $olt->total_frames || $input['slot'] >= $olt->slots_per_frame || $input['port'] >= $olt->ports_per_slot) {
            throw ValidationException::withMessages([
                'port' => 'Select a frame, slot, and port within the selected OLT configuration.',
            ]);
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
