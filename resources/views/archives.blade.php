<div>
    <!-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca -->
</div>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d2b">
    <title>{{ config('app.name', 'NAP Monitoring') }} - Archived records</title>
    <style>
        :root { --ink:#172536; --muted:#8290a1; --line:#e5eaf0; --nav:#101d2b; --blue:#3978f6; }
        * { box-sizing:border-box; }
        body { margin:0; background:#f5f7fa; color:var(--ink); font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; font-size:13px; }
        a { color:inherit; text-decoration:none; }
        button,select { font:inherit; }
        .sidebar { position:fixed; inset:0 auto 0 0; z-index:10; display:flex; width:250px; flex-direction:column; padding:24px 15px 18px; background:var(--nav); color:#fff; transform:translateX(-100%); transition:transform .22s ease; }
        body.sidebar-open .sidebar { transform:translateX(0); }
        .sidebar-backdrop { position:fixed; inset:0; z-index:9; display:none; border:0; background:#0b17266b; }
        body.sidebar-open .sidebar-backdrop { display:block; }
        .brand { display:flex; align-items:center; gap:11px; padding:0 10px 25px; }
        .brand-mark { display:grid; width:37px; height:37px; place-items:center; border:1px solid #7ad9ba58; border-radius:12px; background:#1ca98021; color:#7bdabb; font-weight:800; }
        .brand-copy { font-size:15px; font-weight:750; }.brand-copy small { display:block; margin-top:3px; color:#9aa9b9; font-size:10px; font-weight:500; }
        .workspace { display:flex; align-items:center; gap:10px; margin:1px 0 22px; padding:11px; border:1px solid #ffffff10; border-radius:10px; background:#ffffff08; }
        .workspace-avatar { display:grid; width:33px; height:33px; place-items:center; border-radius:9px; background:#354968; color:#dbe7f5; font-size:11px; font-weight:750; }
        .workspace-copy strong,.workspace-copy small { display:block; }.workspace-copy strong { font-size:11px; }.workspace-copy small { margin-top:4px; color:#9aa9b9; font-size:9px; }
        .nav-label { padding:0 11px 8px; color:#708196; font-size:9px; font-weight:750; letter-spacing:.12em; text-transform:uppercase; }
        .nav { display:grid; gap:4px; }.nav a { display:flex; min-height:40px; align-items:center; gap:11px; padding:0 11px; border:1px solid transparent; border-radius:8px; color:#9aa9b9; font-size:11px; }.nav a:hover { background:#ffffff0c; color:#fff; }.nav a.active { border-color:#ffffff0d; background:#ffffff12; color:#fff; box-shadow:inset 2px 0 #5c98ff; }.nav svg { width:16px; height:16px; flex:0 0 16px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
        .nav-separator { height:1px; margin:17px 8px; background:#ffffff12; }.sidebar-spacer { flex:1; }.sidebar-status { margin:0 8px 14px; padding:11px 9px; border:1px solid #ffffff10; border-radius:9px; color:#c5d2df; font-size:10px; }
        .main { min-height:100vh; }.topbar { position:sticky; top:0; z-index:8; display:flex; height:68px; align-items:center; justify-content:space-between; padding:0 28px; border-bottom:1px solid var(--line); background:#fffffff2; backdrop-filter:blur(12px); }
        .crumb { display:flex; align-items:center; gap:10px; color:#8290a1; font-size:12px; }.crumb strong { color:#34465a; }.menu-toggle { display:grid; width:36px; height:36px; place-items:center; border:1px solid #dce4ee; border-radius:10px; background:#fff; color:#40556e; }
        .menu-toggle svg { width:17px; height:17px; fill:none; stroke:currentColor; stroke-width:1.8; }.top-actions { display:flex; align-items:center; gap:10px; }.user { display:flex; align-items:center; gap:8px; color:#516276; font-size:11px; }.user-avatar { display:grid; width:32px; height:32px; place-items:center; border-radius:50%; background:#e9efff; color:#5378c8; font-weight:750; }
        .content { width:min(1500px,100%); margin:auto; padding:30px clamp(16px,2.5vw,40px) 48px; }.heading { display:flex; align-items:flex-end; justify-content:space-between; gap:16px; margin-bottom:22px; }.eyebrow { margin-bottom:8px; color:#5e7fd1; font-size:10px; font-weight:750; letter-spacing:.12em; text-transform:uppercase; }.heading h1 { margin:0; font-size:27px; letter-spacing:-.04em; }.heading p { margin:7px 0 0; color:var(--muted); font-size:13px; }
        .filters,.card { border:1px solid #e2e8f0; border-radius:13px; background:#fff; box-shadow:0 5px 18px rgb(22 36 54 / 4%); }.filters { display:flex; align-items:center; justify-content:space-between; gap:14px; margin-bottom:15px; padding:14px; }.filters label { display:grid; gap:5px; color:#718197; font-size:10px; font-weight:650; }.filters select { min-width:220px; height:38px; padding:0 10px; border:1px solid #dce4ed; border-radius:8px; background:#fff; color:#354a62; }
        .count { margin-left:auto; color:#718197; font-size:11px; }.card { overflow:hidden; }.card-head { display:flex; align-items:center; justify-content:space-between; min-height:54px; padding:0 17px; border-bottom:1px solid #edf0f4; }.card-head h2 { margin:0; font-size:14px; }.card-head span { color:#8794a3; font-size:11px; }
        .table-wrap { overflow-x:auto; }table { width:100%; min-width:620px; border-collapse:collapse; text-align:left; }th { height:42px; padding:0 16px; background:#f8fafc; color:#6d7d91; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.04em; }td { height:58px; padding:8px 16px; border-top:1px solid #edf0f4; color:#40546b; font-size:12px; }td small { display:block; margin-top:4px; color:#93a0ae; font-size:10px; }
        .badge { display:inline-flex; padding:5px 8px; border-radius:20px; background:#eef3fb; color:#55709a; font-size:10px; font-weight:700; }.restore { min-height:32px; padding:0 10px; border:1px solid #b8e2d2; border-radius:7px; background:#f1fbf6; color:#16865f; font-size:10px; font-weight:700; }.empty { padding:55px 20px; color:#8794a3; text-align:center; }.notice { margin-bottom:14px; padding:12px 14px; border:1px solid #b8e2d2; border-radius:9px; background:#f1fbf6; color:#16865f; }
        .pager { display:flex; align-items:center; justify-content:space-between; padding:12px 16px; border-top:1px solid #edf0f4; color:#8290a1; font-size:11px; }.pager a,.pager span { padding:7px 10px; border:1px solid #dce4ed; border-radius:7px; }.pager a { color:#426ab3; }.pager span[aria-disabled="true"] { opacity:.45; }
        body.dark-mode { background:#101824; color:#e7edf6; color-scheme:dark; } body.dark-mode .topbar,body.dark-mode .filters,body.dark-mode .card { border-color:#334154; background:#182332; color:#e7edf6; } body.dark-mode .filters select { border-color:#334154; background:#131d2a; color:#dce5f1; } body.dark-mode th { background:#131d2a; color:#c7d3e1; } body.dark-mode td { border-color:#334154; color:#dce5f1; }
        @media(max-width:680px) { .topbar { height:58px; padding:0 12px; }.content { padding:20px 12px 35px; }.heading { align-items:flex-start; flex-direction:column; }.filters { align-items:stretch; flex-direction:column; }.filters select { width:100%; }.count { margin:0; }.user { display:none; } }
    </style>
</head>
<body>
<aside class="sidebar">
    @if (auth()->user()->role === 'ADMIN')<a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">NM</span><span class="brand-copy">NAP Monitoring<small>Network operations</small></span></a>@endif
    <div class="workspace"><span class="workspace-avatar">NM</span><span class="workspace-copy"><strong>Network workspace</strong><small>Demo environment</small></span></div>
    <div class="nav-label">Workspace</div>
    <nav class="nav" aria-label="Workspace navigation">
        @if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">â—« <span>Dashboard</span></a>@endif
        @if (auth()->user()->role === 'ADMIN')<a href="{{ route('network-map') }}">– <span>Network map</span></a>@endif
        @if (auth()->user()->hasPermission('olts'))<a href="{{ route('olts.index') }}">â–¤ <span>OLT management</span></a>@endif
        @if (auth()->user()->hasPermission('lcps'))<a href="{{ route('lcps.index') }}">˜ <span>LCP management</span></a>@endif
        @if (auth()->user()->hasPermission('naps'))<a href="{{ route('naps.index') }}">– <span>NAP management</span></a>@endif
        @if (auth()->user()->hasPermission('subscribers'))<a href="{{ route('subscribers.index') }}">§ <span>Subscribers</span></a>@endif
        @if (auth()->user()->role === 'ADMIN')<a href="{{ route('packages.index') }}">â–£ <span>Packages</span></a>@endif
    </nav>
    <div class="nav-separator"></div><div class="nav-label">Management</div>
    <nav class="nav">@if (auth()->user()->role === 'ADMIN')<a href="{{ route('reports.index') }}"> <span>Reports &amp; activity</span></a>@endif@if (auth()->user()->role === 'ADMIN')<a href="{{ route('roles.index') }}">™ <span>Roles</span></a>@endif@if (auth()->user()->role === 'ADMIN')<a class="active" href="{{ route('archive.index') }}">â–± <span>Archived</span></a>@endif</nav>
    @if (auth()->user()->role === 'ADMIN')<nav class="nav"><a href="{{ route('users.index') }}"><span>Users</span></a></nav>@endif<div class="sidebar-spacer"></div><div class="sidebar-status"><span class="online-dot"></span> All systems operational</div>
</aside>
<button class="sidebar-backdrop" type="button" aria-label="Close navigation"></button>
<main class="main">
    <header class="topbar">
        <div class="crumb"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 20 20"><path d="M3 5h14M3 10h14M3 15h14"/></svg></button>@if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">Workspace</a>@endif<span>/</span><strong>Archived</strong></div>
        <div class="top-actions"><span class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">NO</span><strong>{{ auth()->user()->name }}</strong></span></div>
    </header>
    <div class="content">
        <section class="heading"><div><div class="eyebrow">Records management</div><h1>Archived records</h1><p>Review deleted records and restore them when needed.</p></div><span class="badge">{{ array_sum($counts) }} archived</span></section>
        @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
        <form class="filters" method="GET" action="{{ route('archive.index') }}">
            <label for="archive-type">Record type
                <select id="archive-type" name="type" onchange="this.form.submit()">
                    <option value="all" @selected($selectedType === 'all')>All record types ({{ array_sum($counts) }})</option>
                    @foreach ($types as $key => $configuration)
                        <option value="{{ $key }}" @selected($selectedType === $key)>{{ $configuration['label'] }} ({{ $counts[$key] }})</option>
                    @endforeach
                </select>
            </label>
            <span class="count">{{ $archiveTotal }} archived records @if ($selectedType === 'all') · latest 15 per type @endif</span>
        </form>
        <section class="card" aria-labelledby="archive-list-title">
            <div class="card-head"><h2 id="archive-list-title">{{ $selectedType === 'all' ? 'All archived records' : $types[$selectedType]['label'] }}</h2><span>Restore returns a record to its original page.</span></div>
            @if ($archives->isEmpty())
                <div class="empty">No archived records found for this type.</div>
            @else
                <div class="table-wrap"><table><thead><tr><th>Record</th><th>Type</th><th>Archived on</th><th>Action</th></tr></thead><tbody>
                    @foreach ($archives as $archive)
                        <tr><td><strong>{{ $archive['name'] }}</strong><small>ID: {{ $archive['id'] }}</small></td><td><span class="badge">{{ $archive['label'] }}</span></td><td>{{ $archive['deleted_at']?->format('M j, Y g:i A') }}</td><td><form method="POST" action="{{ route('archive.restore', ['type' => $archive['type'], 'record' => $archive['id'], 'filter' => $selectedType]) }}">@csrf<button class="restore" type="submit">Restore</button></form></td></tr>
                    @endforeach
                </tbody></table></div>
                @if ($selectedType !== 'all' && $archives->hasPages())
                    <div class="pager"><span>Page {{ $archives->currentPage() }} of {{ $archives->lastPage() }}</span><div>@if ($archives->previousPageUrl())<a href="{{ $archives->previousPageUrl() }}">Previous</a>@else<span aria-disabled="true">Previous</span>@endif @if ($archives->nextPageUrl())<a href="{{ $archives->nextPageUrl() }}">Next</a>@else<span aria-disabled="true">Next</span>@endif</div></div>
                @endif
            @endif
        </section>
    </div>
</main>
@include('components.account-menu')
@include('components.view-controls')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const backdrop = document.querySelector('.sidebar-backdrop');
    if (!menuButton || !backdrop) return;
    const closeMenu = () => { document.body.classList.remove('sidebar-open'); menuButton.setAttribute('aria-expanded', 'false'); };
    menuButton.addEventListener('click', () => {
        const isOpen = document.body.classList.toggle('sidebar-open');
        menuButton.setAttribute('aria-expanded', String(isOpen));
    });
    backdrop.addEventListener('click', closeMenu);
    document.querySelectorAll('.sidebar .nav a').forEach((link) => link.addEventListener('click', closeMenu));
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });
});
</script>
</body>
</html>
