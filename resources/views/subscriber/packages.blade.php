@extends('subscriber.layout')
@section('title', 'Packages')
@section('content')
<main>
    @if (session('success'))<div class="notice">{{ session('success') }}</div>@endif
    @if (session('info'))<div class="notice">{{ session('info') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif

    <div class="heading">
        <div>
            <span class="eyebrow">Internet service</span>
            <h1>Available packages</h1>
            <p>Request a package below. It will be assigned after an administrator or authorized staff member reviews it.</p>
        </div>
    </div>

    @if ($pendingPackageRequest)
        <div class="notice" role="status">Your request for {{ $pendingPackageRequest->package?->name }} is waiting for admin or staff verification.</div>
    @elseif ($latestPackageRequest?->status === 'rejected')
        <div class="notice error" role="status">Your request for {{ $latestPackageRequest->package?->name }} was not approved. You may select another package.</div>
    @endif

    @if ($packages->isEmpty())
        <section class="card card-body">
            <h2>No packages available</h2>
            <p class="muted">Please check back later or contact the network team.</p>
        </section>
    @else
        <section class="package-grid">
            @foreach ($packages as $package)
                @php($isAssigned = in_array($package->package_id, $assignedPackageIds, true) || (string) $subscriber->package_id === (string) $package->package_id)
                <article class="card package">
                    <h3>{{ $package->name }}</h3>
                    <div class="speed">{{ $package->speed }}</div>
                    <div class="price">₱{{ number_format((float) $package->price, 2) }} <span class="muted" style="font-size:10px;font-weight:500">/ month</span></div>
                    <p>{{ $package->description ?: 'Reliable internet service for your connected home or business.' }}</p>
                    <form method="POST" action="{{ route('subscriber.package.update') }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="package_id" value="{{ $package->package_id }}">
                        <button class="button {{ $isAssigned || $pendingPackageRequest ? '' : 'primary' }}" type="submit" @disabled($isAssigned || $pendingPackageRequest)>
                            {{ $isAssigned ? 'Assigned package' : ($pendingPackageRequest ? 'Request pending' : 'Request package') }}
                        </button>
                    </form>
                </article>
            @endforeach
        </section>
    @endif
</main>
@endsection
