<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Nap;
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
            'nap_number' => ['required', 'integer', 'min:1'],
            'nap_name' => ['required', 'string', 'max:100'],
            'lcp_port' => ['required', 'integer', 'min:1'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'max_subscribers' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:ACTIVE,INACTIVE'],
        ]);
        $lcp = Lcp::query()->where('status', 'ACTIVE')->findOrFail($input['lcp_id']);
        $usedLcpSlots = Nap::query()
            ->where('lcp_id', $lcp->getKey())
            ->when($nap, fn ($query) => $query->where('nap_id', '!=', $nap->getKey()))
            ->count();

        if ($usedLcpSlots >= $lcp->max_naps || $input['lcp_port'] > $lcp->max_naps) {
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

        return $input;
    }
}
