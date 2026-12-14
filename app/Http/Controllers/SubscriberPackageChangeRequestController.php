<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\SubscriberPackageChangeRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubscriberPackageChangeRequestController extends Controller
{
    public function approve(Request $request, SubscriberPackageChangeRequest $subscriberPackageChangeRequest): RedirectResponse
    {
        DB::transaction(function () use ($request, $subscriberPackageChangeRequest): void {
            $changeRequest = SubscriberPackageChangeRequest::query()
                ->lockForUpdate()
                ->findOrFail($subscriberPackageChangeRequest->getKey());

            if ($changeRequest->status !== 'pending') {
                throw ValidationException::withMessages(['request' => 'This package request has already been reviewed.']);
            }

            $package = Package::query()
                ->whereKey($changeRequest->package_id)
                ->where('status', true)
                ->first();

            if (! $package) {
                throw ValidationException::withMessages(['request' => 'This package is no longer available. The request remains pending until another package is selected.']);
            }

            $subscriber = $changeRequest->subscriber()->lockForUpdate()->firstOrFail();
            $subscriber->update(['package_id' => $package->getKey()]);
            $subscriber->packageAssignments()->firstOrCreate(['package_id' => $package->getKey()]);

            $changeRequest->update([
                'status' => 'approved',
                'reviewed_by' => $request->user()->getKey(),
                'reviewed_at' => now(),
            ]);
        });

        return back()->with('success', 'The requested package was approved and assigned to the subscriber.');
    }

    public function reject(Request $request, SubscriberPackageChangeRequest $subscriberPackageChangeRequest): RedirectResponse
    {
        $wasRejected = DB::transaction(function () use ($request, $subscriberPackageChangeRequest): bool {
            $changeRequest = SubscriberPackageChangeRequest::query()
                ->lockForUpdate()
                ->findOrFail($subscriberPackageChangeRequest->getKey());

            if ($changeRequest->status !== 'pending') {
                return false;
            }

            $changeRequest->update([
                'status' => 'rejected',
                'reviewed_by' => $request->user()->getKey(),
                'reviewed_at' => now(),
            ]);

            return true;
        });

        return back()->with(
            $wasRejected ? 'success' : 'info',
            $wasRejected ? 'The package request was rejected.' : 'This package request has already been reviewed.',
        );
    }
}
