<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:all,Active,Inactive'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50'],
        ]);
        $packages = Package::query()
            ->withCount(['subscribers' => fn ($query) => $query->whereHas('subscriber')])
            ->when(request()->boolean('trash'), fn ($query) => $query->onlyTrashed())
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $term = '%'.$filters['search'].'%';
                $query->where(function ($nested) use ($term): void {
                    $nested->where('name', 'like', $term)->orWhere('speed', 'like', $term)->orWhere('description', 'like', $term);
                });
            })
            ->when(($filters['status'] ?? 'all') !== 'all', fn ($query) => $query->where('status', $filters['status'] === 'Active'))
            ->orderBy('name')
            ->paginate((int) ($filters['per_page'] ?? 10))
            ->withQueryString();

        return view('packages', [
            'packages' => $packages,
            'totalPackages' => Package::query()->count(),
            'activePackages' => Package::query()->where('status', true)->count(),
            'inactivePackages' => Package::query()->where('status', false)->count(),
            'deletedPackages' => Package::onlyTrashed()->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'speed' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:1,0,Active,Inactive'],
        ]);
        $data['status'] = in_array((string) $data['status'], ['1', 'Active'], true);
        $data['user_id'] = $request->user()->getKey();
        Package::query()->create($data);

        return back()->with('success', 'Package created.');
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'speed' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:1,0,Active,Inactive'],
        ]);
        $data['status'] = in_array((string) $data['status'], ['1', 'Active'], true);
        $data['updated_by'] = $request->user()->getKey();
        $package->update($data);

        return back()->with('success', 'Package updated.');
    }

    public function bulkStatus(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'package_ids' => ['required', 'array', 'min:1', 'max:100'],
            'package_ids.*' => ['required', 'string', 'exists:packages,package_id'],
            'status' => ['required', 'in:1,0'],
        ]);
        Package::query()->whereIn('package_id', $data['package_ids'])->update([
            'status' => $data['status'] === '1',
            'updated_by' => $request->user()->getKey(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Selected packages updated.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return back()->with('success', 'Package moved to trash.');
    }

    public function restore(string $package): RedirectResponse
    {
        Package::onlyTrashed()->where('package_id', $package)->firstOrFail()->restore();

        return back()->with('success', 'Package restored.');
    }
}
