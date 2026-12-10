<x-filament-panels::page>
    <style>
        .password-reset-approvals { display:grid; gap:1rem; }
        .password-reset-approvals__summary { display:flex; align-items:center; justify-content:space-between; gap:1rem; }
        .password-reset-approvals__summary p { margin:0; color:#71717a; font-size:.875rem; }
        .dark .password-reset-approvals__summary p { color:#a1a1aa; }
        .password-reset-approvals__count { flex:0 0 auto; border-radius:999px; background:#fef3c7; padding:.35rem .7rem; color:#92400e; font-size:.75rem; font-weight:650; }
        .dark .password-reset-approvals__count { background:#422006; color:#fde68a; }
        .password-reset-approvals__table-wrap { overflow-x:auto; }
        .password-reset-approvals table { width:100%; min-width:58rem; border-collapse:collapse; text-align:left; }
        .password-reset-approvals th,.password-reset-approvals td { padding:.8rem 1rem; border-bottom:1px solid #e4e4e7; font-size:.8125rem; vertical-align:middle; }
        .password-reset-approvals th { color:#71717a; font-size:.6875rem; font-weight:600; letter-spacing:.06em; text-transform:uppercase; }
        .password-reset-approvals td { color:#3f3f46; }
        .password-reset-approvals tr:last-child td { border-bottom:0; }
        .dark .password-reset-approvals th,.dark .password-reset-approvals td { border-color:#3f3f46; color:#d4d4d8; }
        .password-reset-approvals__muted { display:block; margin-top:.2rem; color:#71717a; font-size:.75rem; }
        .password-reset-approvals__badge { display:inline-flex; border-radius:999px; background:#fef3c7; padding:.25rem .6rem; color:#92400e; font-size:.7rem; font-weight:650; text-transform:capitalize; }
        .password-reset-approvals__badge--approved { background:#dcfce7; color:#166534; }
        .password-reset-approvals__badge--rejected { background:#ffe4e6; color:#9f1239; }
        .dark .password-reset-approvals__badge { background:#422006; color:#fde68a; }
        .dark .password-reset-approvals__badge--approved { background:#052e16; color:#bbf7d0; }
        .dark .password-reset-approvals__badge--rejected { background:#4c0519; color:#fecdd3; }
        .password-reset-approvals__actions { display:flex; flex-wrap:wrap; gap:.5rem; }
        .password-reset-approvals__empty { padding:2.5rem 1rem; color:#71717a; text-align:center; }
        .dark .password-reset-approvals__empty,.dark .password-reset-approvals__muted { color:#a1a1aa; }
        .password-reset-approvals__alert { border-radius:.75rem; padding:.75rem 1rem; font-size:.875rem; }
        .password-reset-approvals__alert--success { border:1px solid #bbf7d0; background:#f0fdf4; color:#166534; }
        .password-reset-approvals__alert--error { border:1px solid #fecdd3; background:#fff1f2; color:#9f1239; }
        .dark .password-reset-approvals__alert--success { border-color:#14532d; background:#052e16; color:#bbf7d0; }
        .dark .password-reset-approvals__alert--error { border-color:#881337; background:#4c0519; color:#fecdd3; }
    </style>

    <div class="password-reset-approvals">
        <div class="password-reset-approvals__summary">
            <p>Review password reset requests before sending a reset link.</p>
            <span class="password-reset-approvals__count">{{ $pendingCount }} pending</span>
        </div>

        @if (session('success'))
            <div class="password-reset-approvals__alert password-reset-approvals__alert--success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="password-reset-approvals__alert password-reset-approvals__alert--error" role="alert">{{ $errors->first() }}</div>
        @endif

        <x-filament::section>
            @if ($requests->isEmpty())
                <div class="password-reset-approvals__empty">No password reset requests yet.</div>
            @else
                <div class="password-reset-approvals__table-wrap">
                    <table>
                        <thead><tr><th>User</th><th>Email</th><th>Requested</th><th>Status</th><th>Reviewed by</th><th>Actions</th></tr></thead>
                        <tbody>
                            @foreach ($requests as $passwordResetRequest)
                                <tr>
                                    <td>{{ $passwordResetRequest->user?->display_name ?? 'Unmatched email address' }}<span class="password-reset-approvals__muted">{{ $passwordResetRequest->user?->role_label ?? 'Unknown role' }}</span></td>
                                    <td>{{ $passwordResetRequest->email }}</td>
                                    <td>{{ $passwordResetRequest->created_at->format('M j, Y g:i A') }}</td>
                                    <td><span @class(['password-reset-approvals__badge', 'password-reset-approvals__badge--approved' => $passwordResetRequest->status === 'approved', 'password-reset-approvals__badge--rejected' => $passwordResetRequest->status === 'rejected'])>{{ $passwordResetRequest->status }}</span></td>
                                    <td>{{ $passwordResetRequest->reviewer?->display_name ?? '—' }}@if ($passwordResetRequest->reviewed_at)<span class="password-reset-approvals__muted">{{ $passwordResetRequest->reviewed_at->format('M j, Y g:i A') }}</span>@endif</td>
                                    <td>
                                        @if ($passwordResetRequest->status === 'pending')
                                            <div class="password-reset-approvals__actions">
                                                <form method="POST" action="{{ route('password-reset-approvals.approve', $passwordResetRequest) }}">@csrf<x-filament::button size="sm" color="success" type="submit" onclick="return confirm('Approve this request and email a reset link?')">Approve &amp; email link</x-filament::button></form>
                                                <form method="POST" action="{{ route('password-reset-approvals.reject', $passwordResetRequest) }}">@csrf<x-filament::button size="sm" color="gray" type="submit" onclick="return confirm('Reject this password reset request?')">Reject</x-filament::button></form>
                                            </div>
                                        @else
                                            <span class="password-reset-approvals__muted">Reviewed</span>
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
