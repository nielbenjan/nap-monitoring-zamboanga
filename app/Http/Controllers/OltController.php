<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Olt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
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
            'device_id' => ['nullable', 'string', 'exists:devices,device_id'],
            'ip' => ['required', 'ip', 'max:50', Rule::unique('olts', 'olt_ip')->ignore($olt?->getKey(), 'olt_id')],
            'location' => ['required', 'string', 'max:255'],
            'frames' => ['nullable', 'integer', 'min:1', 'max:10'],
            'slots_per_frame' => ['nullable', 'integer', 'min:1', 'max:20'],
            'ports_per_slot' => ['nullable', 'integer', 'min:1', 'max:32'],
            'status' => ['required', 'in:ACTIVE,INACTIVE'],
        ]);
        $device = isset($input['device_id']) ? Device::query()->find($input['device_id']) : null;
        $frames = $input['frames'] ?? $device?->default_total_frames;
        $slotsPerFrame = $input['slots_per_frame'] ?? $device?->default_slots_per_frame;
        $portsPerSlot = $input['ports_per_slot'] ?? $device?->default_ports_per_slot;

        if (! $frames || ! $slotsPerFrame || ! $portsPerSlot) {
            throw ValidationException::withMessages([
                'frames' => 'Choose a device model or enter all hardware configuration values.',
            ]);
        }

        return [
            'olt_name' => $input['name'],
            'device_id' => $input['device_id'] ?? null,
            'olt_ip' => $input['ip'],
            'location' => $input['location'],
            'total_frames' => (int) $frames,
            'slots_per_frame' => (int) $slotsPerFrame,
            'ports_per_slot' => (int) $portsPerSlot,
            'total_ports' => (int) $frames * (int) $slotsPerFrame * (int) $portsPerSlot,
            'status' => $input['status'],
        ];
    }
}
