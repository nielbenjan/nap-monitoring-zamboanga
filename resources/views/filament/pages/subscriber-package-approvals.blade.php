<x-filament-panels::page>
    <style>
        .package-approvals { display:grid; gap:1rem; }
        .package-approvals__summary { display:flex; align-items:center; justify-content:space-between; gap:1rem; }
        .package-approvals__summary p { margin:0; color:#71717a; font-size:.875rem; }
        .dark .package-approvals__summary p { color:#a1a1aa; }
        .package-approvals__count { flex:0 0 auto; border-radius:999px; background:#fef3c7; padding:.35rem .7rem; color:#92400e; font-size:.75rem; font-weight:650; }
        .dark .package-approvals__count { background:#422006; color:#fde68a; }
        .package-approvals__alert { border-radius:.75rem; padding:.75rem 1rem; font-size:.875rem; }
        .package-approvals__alert--success { border:1px solid #bbf7d0; background:#f0fdf4; color:#166534; }
        .package-approvals__alert--info { border:1px solid #bae6fd; background:#f0f9ff; color:#075985; }
        .package-approvals__alert--error { border:1px solid #fecdd3; background:#fff1f2; color:#9f1239; }
        .dark .package-approvals__alert--success { border-color:#14532d; background:#052e16; color:#bbf7d0; }
        .dark .package-approvals__alert--info { border-color:#075985; background:#082f49; color:#bae6fd; }
        .dark .package-approvals__alert--error { border-color:#881337; background:#4c0519; color:#fecdd3; }
        .package-approvals__table-wrap { overflow-x:auto; }
        .package-approvals table { width:100%; min-width:64rem; border-collapse:collapse; text-align:left; }
        .package-approvals th,.package-approvals td { padding:.8rem 1rem; border-bottom:1px solid #e4e4e7; font-size:.8125rem; vertical-align:middle; }
        .package-approvals th { color:#71717a; font-size:.6875rem; font-weight:600; letter-spacing:.06em; text-transform:uppercase; white-space:nowrap; }
        .package-approvals td { color:#3f3f46; }
        .package-approvals tr:last-child td { border-bottom:0; }
        .dark .package-approvals th,.dark .package-approvals td { border-color:#3f3f46; color:#d4d4d8; }
        .package-approvals__muted { display:block; margin-top:.2rem; color:#71717a; font-size:.75rem; }
        .dark .package-approvals__muted { color:#a1a1aa; }
        .package-approvals__badge { display:inline-flex; border-radius:999px; background:#fef3c7; padding:.25rem .6rem; color:#92400e; font-size:.7rem; font-weight:650; text-transform:capitalize; }
        .package-approvals__badge--approved { background:#dcfce7; color:#166534; }
        .package-approvals__badge--rejected { background:#ffe4e6; color:#9f1239; }
        .dark .package-approvals__badge { background:#422006; color:#fde68a; }
        .dark .package-approvals__badge--approved { background:#052e16; color:#bbf7d0; }
        .dark .package-approvals__badge--rejected { background:#4c0519; color:#fecdd3; }
        .package-approvals__actions { display:flex; flex-wrap:wrap; gap:.5rem; }
        .package-approvals__empty { padding:2.5rem 1rem; color:#71717a; text-align:center; }
        .dark .package-approvals__empty { color:#a1a1aa; }
        @media (max-width:640px) { .package-approvals__summary { align-items:flex-start; flex-direction:column; } }
    </style>

    <div class="package-approvals">
        <div class="package-approvals__summary">
            <p>Review subscriber package selections. A package is assigned only after approval.</p>
            <span class="package-approvals__count">{{ $pendingCount }} pending</span>
        </div>

        @if (session('success'))
            <div class="package-approvals__alert package-approvals__alert--success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="package-approvals__alert package-approvals__alert--info" role="status">{{ session('info') }}</div>
        @endif
        @if ($errors->any())
            <div class="package-approvals__alert package-approvals__alert--error" role="alert">{{ $errors->first() }}</div>
        @endif

        <x-filament::section>
            @if ($requests->isEmpty())
                <div class="package-approvals__empty">No package requests have been submitted.</div>
            @else
                <div class="package-approvals__table-wrap">
                    <table>
                        <thead>
                            <tr><th>Subscriber</th><th>Requested package</th><th>Requested</th><th>Status</th><th>Reviewed by</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($requests as $packageRequest)
                                <tr>
                                    <td>
                                        {{ $packageRequest->subscriber?->display_name ?? 'Subscriber unavailable' }}
                                        <span class="package-approvals__muted">Account {{ $packageRequest->subscriber?->account_no ?? '—' }}</span>
                                    </td>
                                    <td>{{ $packageRequest->package?->name ?? 'Package unavailable' }}</td>
                                    <td>{{ $packageRequest->created_at->format('M j, Y g:i A') }}</td>
                                    <td>
                                        <span @class([
                                            'package-approvals__badge',
                                            'package-approvals__badge--approved' => $packageRequest->status === 'approved',
                                            'package-approvals__badge--rejected' => $packageRequest->status === 'rejected',
                                        ])>{{ ucfirst($packageRequest->status) }}</span>
                                    </td>
                                    <td>{{ $packageRequest->reviewer?->display_name ?? '—' }}</td>
                                    <td>
                                        @if ($packageRequest->status === 'pending')
                                            <div class="package-approvals__actions">
                                                <form method="POST" action="{{ route('subscriber-package-requests.approve', $packageRequest) }}">
                                                    @csrf
                                                    <x-filament::button size="sm" color="success" type="submit">Approve and assign</x-filament::button>
                                                </form>
                                                <form method="POST" action="{{ route('subscriber-package-requests.reject', $packageRequest) }}">
                                                    @csrf
                                                    <x-filament::button size="sm" color="gray" type="submit">Reject</x-filament::button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="package-approvals__muted">Reviewed {{ $packageRequest->reviewed_at?->format('M j, Y g:i A') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $requests->links() }}
            @endif
        </x-filament::section>
    </div>
</x-filament-panels::page>
