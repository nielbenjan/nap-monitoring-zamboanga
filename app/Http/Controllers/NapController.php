<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Nap;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NapController extends Controller
{
    public function index(): View
    {
        return view('naps', [
            'lcps' => Lcp::query()->with('olt')->where('status', 'ACTIVE')->orderBy('lcp_name')->get(),
            'naps' => Nap::query()->with(['lcp.olt', 'subscribers'])->latest()->paginate(50),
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
        $data = $this->validatedData($request);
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
    private function validatedData(Request $request): array
    {
        return $request->validate([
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
    }
}
