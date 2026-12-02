<?php

namespace App\Http\Controllers;

use App\Models\Modem;
use App\Models\Nap;
use App\Models\Package;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriberController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $query = Subscriber::query()
            ->with(['nap.lcp.olt', 'package', 'modem'])
            ->when($request->boolean('trash'), fn ($builder) => $builder->onlyTrashed())
            ->when(! $request->boolean('trash'), fn ($builder) => $builder->whereNull('deleted_at'))
            ->when($request->filled('search'), function ($builder) use ($request): void {
                $term = '%'.$request->string('search')->trim().'%';
                $builder->where(function ($nested) use ($term): void {
                    $nested->where('subscriber_name', 'like', $term)
                        ->orWhere('account_no', 'like', $term)
                        ->orWhere('subscriber_phone', 'like', $term)
                        ->orWhere('subscriber_email', 'like', $term)
                        ->orWhere('serial_no', 'like', $term);
                });
            })
            ->when($request->filled('status') && $request->string('status')->lower()->toString() !== 'all', fn ($builder) => $builder->where('status', strtoupper($request->string('status'))))
            ->when($request->filled('nap_id'), fn ($builder) => $builder->where('nap_id', $request->string('nap_id')))
            ->when($request->filled('billing_frequency') && $request->string('billing_frequency')->lower()->toString() !== 'all', fn ($builder) => $builder->where('billing_frequency', $request->string('billing_frequency')->lower()))
            ->when($request->filled('tag'), fn ($builder) => $builder->where('green_tag', $request->integer('tag')))
            ->when($request->filled('date_from'), fn ($builder) => $builder->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($builder) => $builder->whereDate('created_at', '<=', $request->date('date_to')))
            ->latest('created_at');

        return view('subscribers', [
            'subscribers' => $query->paginate(min(max($request->integer('per_page', 25), 10), 100))->withQueryString(),
            'naps' => Nap::query()->orderBy('nap_name')->get(),
            'packages' => Package::query()->where('status', true)->orderBy('name')->get(),
            'modems' => Modem::query()->where('status', 'Available')->orderBy('serial_number')->get(),
            'subscriberTotals' => [
                'total' => Subscriber::query()->count(),
                'active' => Subscriber::query()->where('status', 'ACTIVE')->count(),
                'inactive' => Subscriber::query()->where('status', 'INACTIVE')->count(),
                'suspended' => Subscriber::query()->where('status', 'SUSPENDED')->count(),
                'disconnected' => Subscriber::query()->where('status', 'DISCONNECTED')->count(),
                'trash' => Subscriber::onlyTrashed()->count(),
            ],
            'filteredTotal' => $query->count(),
            'showTrash' => $request->boolean('trash'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'account_no' => ['nullable', 'string', 'size:6'],
            'subscriber_name' => ['required', 'string', 'max:100'],
            'subscriber_phone' => ['nullable', 'string', 'max:20'],
            'subscriber_email' => ['nullable', 'email', 'max:100'],
            'subscriber_address' => ['nullable', 'string', 'max:255'],
            'nap_id' => ['nullable', 'string', 'exists:naps,nap_id'],
            'package_id' => ['nullable', 'string', 'exists:packages,package_id'],
            'modem_id' => ['nullable', 'string', 'exists:modems,id'],
            'billing_frequency' => ['required', 'in:monthly,quarterly,semi_annual,annual'],
            'payment_terms' => ['required', 'in:prepaid,postpaid'],
            'status' => ['required', 'in:ACTIVE,INACTIVE,SUSPENDED,DISCONNECTED'],
            'activation_date' => ['nullable', 'date'],
            'green_tag' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['user_id'] = $request->user()->getKey();
        Subscriber::query()->create($data);

        return back()->with('success', 'Subscriber created.');
    }

    public function update(Request $request, Subscriber $subscriber): RedirectResponse
    {
        $data = $request->validate([
            'account_no' => ['nullable', 'string', 'size:6'],
            'subscriber_name' => ['required', 'string', 'max:100'],
            'subscriber_phone' => ['nullable', 'string', 'max:20'],
            'subscriber_email' => ['nullable', 'email', 'max:100'],
            'subscriber_address' => ['nullable', 'string', 'max:255'],
            'nap_id' => ['nullable', 'string', 'exists:naps,nap_id'],
            'package_id' => ['nullable', 'string', 'exists:packages,package_id'],
            'modem_id' => ['nullable', 'string', 'exists:modems,id'],
            'billing_frequency' => ['required', 'in:monthly,quarterly,semi_annual,annual'],
            'payment_terms' => ['required', 'in:prepaid,postpaid'],
            'status' => ['required', 'in:ACTIVE,INACTIVE,SUSPENDED,DISCONNECTED'],
            'activation_date' => ['nullable', 'date'],
            'green_tag' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['updated_by'] = $request->user()->getKey();
        $subscriber->update($data);

        return back()->with('success', 'Subscriber updated.');
    }

    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back()->with('success', 'Subscriber moved to trash.');
    }

    public function restore(string $subscriber): RedirectResponse
    {
        Subscriber::onlyTrashed()->where('subscriber_id', $subscriber)->firstOrFail()->restore();

        return back()->with('success', 'Subscriber restored.');
    }
}
