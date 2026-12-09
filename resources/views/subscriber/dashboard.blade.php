@extends('subscriber.layout')
@section('title', 'Overview')
@section('content')
<main>
    @if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
    <div class="heading"><div><span class="eyebrow">Subscriber account</span><h1>Welcome, {{ $subscriber->subscriber_name }}</h1><p>View your service request, package, and connection details.</p></div><a class="button primary" href="{{ route('subscriber.packages') }}">Browse packages</a></div>
    @if($subscriber->status === 'INACTIVE')<div class="notice" role="status">Your request is awaiting review. Service will be connected after the network team confirms your installation.</div>@endif
    <section class="stats-grid" aria-label="Account summary">
        <article class="card stat"><span>Service status</span><strong>{{ ucfirst(strtolower($subscriber->status)) }}</strong><small>{{ $subscriber->status === 'ACTIVE' ? 'Your connection is active.' : 'Status set by the network team.' }}</small></article>
        <article class="card stat"><span>Current package</span><strong>{{ $subscriber->package?->name ?? 'Not selected' }}</strong><small>{{ $subscriber->package?->speed ?? 'Choose an available package' }}</small></article>
        <article class="card stat"><span>Account number</span><strong>{{ $subscriber->account_no ?? 'Pending' }}</strong><small>Assigned during service activation</small></article>
    </section>
    <section class="card" style="margin-top:16px"><div class="card-head"><h2>Service details</h2><a class="button" href="{{ route('subscriber.profile') }}">Edit my profile</a></div><div class="card-body detail-list"><div class="detail"><span>Service address</span><strong>{{ $subscriber->subscriber_address ?: 'Not provided' }}</strong></div><div class="detail"><span>Contact number</span><strong>{{ $subscriber->subscriber_phone ?: 'Not provided' }}</strong></div><div class="detail"><span>Network access point</span><strong>{{ $subscriber->nap?->nap_name ?? 'Assigned after review' }}</strong></div><div class="detail"><span>Request date</span><strong>{{ $subscriber->created_at?->format('M j, Y') }}</strong></div></div></section>
</main>
@endsection
