@extends('subscriber.layout')
@section('title', 'Packages')
@section('content')
<main>
    @if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    <div class="heading"><div><span class="eyebrow">Internet service</span><h1>Available packages</h1><p>Choose the plan that fits your home or business. Your selection is attached to your subscriber account.</p></div></div>
    @if($packages->isEmpty())<section class="card card-body"><h2>No packages available</h2><p class="muted">Please check back later or contact the network team.</p></section>@else
        <section class="package-grid">@foreach($packages as $package)<article class="card package"><h3>{{ $package->name }}</h3><div class="speed">{{ $package->speed }}</div><div class="price">₱{{ number_format((float) $package->price, 2) }} <span class="muted" style="font-size:10px;font-weight:500">/ month</span></div><p>{{ $package->description ?: 'Reliable internet service for your connected home or business.' }}</p><form method="POST" action="{{ route('subscriber.package.update') }}">@csrf @method('PATCH')<input type="hidden" name="package_id" value="{{ $package->package_id }}"><button class="button {{ $subscriber->package_id === $package->package_id ? '' : 'primary' }}" type="submit" @disabled($subscriber->package_id === $package->package_id)>{{ $subscriber->package_id === $package->package_id ? 'Current package' : 'Choose package' }}</button></form></article>@endforeach</section>
    @endif
</main>
@endsection
