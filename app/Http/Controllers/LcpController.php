<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Olt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LcpController extends Controller
{
    public function index(): View
    {
        return view('lcps', [
            'olts' => Olt::query()->where('status', 'ACTIVE')->with('lcps.naps')->orderBy('olt_name')->get(),
            'lcps' => Lcp::query()->with(['olt', 'naps.subscribers'])->latest()->paginate(50),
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
        $data = $this->validatedData($request);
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
    private function validatedData(Request $request): array
    {
        $input = $request->validate([
            'olt' => ['required', 'string', 'exists:olts,olt_id'],
            'name' => ['required', 'string', 'max:100'],
            'frame' => ['required', 'integer', 'min:1'],
            'slot' => ['required', 'integer', 'min:1'],
            'port' => ['required', 'integer', 'min:1'],
            'location' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'naps' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', 'in:active,inactive,ACTIVE,INACTIVE'],
        ]);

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
