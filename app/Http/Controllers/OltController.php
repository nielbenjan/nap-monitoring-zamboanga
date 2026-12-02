<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Olt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OltController extends Controller
{
    public function index(): View
    {
        return view('olts', [
            'olts' => Olt::query()->with(['device', 'lcps.naps.subscribers', 'creator', 'updater'])->latest()->paginate(25),
            'devices' => Device::query()->where('status', 'ACTIVE')->orderBy('device_model')->get(),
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
        $data = $this->validatedData($request);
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
    private function validatedData(Request $request): array
    {
        $input = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'ip' => ['required', 'ip', 'max:50'],
            'location' => ['required', 'string', 'max:255'],
            'configuration' => ['required', 'regex:/^\s*\d+\s*F\s*\/\s*\d+\s*S\s*\/\s*\d+\s*P\s*$/i'],
            'total' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ]);
        preg_match('/(\d+)\s*F\s*\/\s*(\d+)\s*S\s*\/\s*(\d+)\s*P/i', $input['configuration'], $parts);

        return [
            'olt_name' => $input['name'],
            'olt_ip' => $input['ip'],
            'location' => $input['location'],
            'total_frames' => (int) $parts[1],
            'slots_per_frame' => (int) $parts[2],
            'ports_per_slot' => (int) $parts[3],
            'total_ports' => (int) $parts[1] * (int) $parts[2] * (int) $parts[3],
            'status' => 'ACTIVE',
        ];
    }
}
