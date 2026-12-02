<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reports · {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        :root { --ink:#172536; --muted:#8190a1; --line:#e5eaf0; --blue:#3978f6; --nav:#101d2b; }
        * { box-sizing:border-box; }
        body { margin:0; background:#f5f7fa; color:var(--ink); font:13px Inter,ui-sans-serif,system-ui,sans-serif; }
        a { color:inherit; text-decoration:none; }
        .sidebar { position:fixed; inset:0 auto 0 0; z-index:10; display:flex; width:min(250px,86vw); height:100vh; height:100dvh; flex-direction:column; gap:8px; padding:22px 14px; overflow-y:auto; background:var(--nav); color:#fff; transform:translateX(-100%); transition:transform .2s ease; }
        body.sidebar-open .sidebar { transform:translateX(0); }
        .sidebar-backdrop { position:fixed; inset:0; z-index:9; display:none; border:0; background:rgb(11 23 38 / 42%); }
        body.sidebar-open .sidebar-backdrop { display:block; }
        .brand { margin:0 9px 14px; font-size:15px; font-weight:750; }.brand small { display:block; margin-top:4px; color:#9aa9b9; font-size:10px; font-weight:500; }
        .nav-label { padding:8px 10px; color:#718197; font-size:9px; font-weight:750; letter-spacing:.12em; text-transform:uppercase; }
        .nav a { display:flex; min-height:39px; align-items:center; gap:10px; padding:0 11px; border-radius:8px; color:#a8b5c3; font-size:11px; }
        .nav a:hover,.nav a.active { background:#ffffff13; color:#fff; }.nav a.active { box-shadow:inset 2px 0 #5c98ff; }
        .main { min-height:100vh; margin-left:0; }
        .topbar { position:sticky; top:0; z-index:5; display:flex; height:66px; align-items:center; justify-content:space-between; padding:0 28px; border-bottom:1px solid var(--line); background:#fffffff2; }
        .crumb { display:flex; gap:9px; align-items:center; color:var(--muted); font-size:11px; }.crumb strong { color:#33465b; }
        .top-actions { display:flex; align-items:center; gap:12px; }.user { color:#53657a; font-size:11px; }.user strong { display:block; color:#26384e; }.user small { display:block; margin-top:3px; color:#8895a4; }
        .logout { padding:8px 11px; border:1px solid #f0d8dc; border-radius:8px; background:#fff; color:#b34253; font:inherit; font-size:10px; cursor:pointer; }
        .content { width:min(1500px,100%); margin:auto; padding:30px 28px 50px; }
        .heading { display:flex; align-items:end; justify-content:space-between; gap:16px; margin-bottom:22px; }.eyebrow { color:#6481b1; font-size:9px; font-weight:750; letter-spacing:.12em; text-transform:uppercase; }
        h1 { margin:8px 0 5px; font-size:25px; letter-spacing:-.04em; }.heading p { margin:0; color:var(--muted); font-size:11px; }
        .button { display:inline-flex; min-height:37px; align-items:center; justify-content:center; padding:0 13px; border:1px solid #326ee6; border-radius:8px; background:var(--blue); color:#fff; font-size:10px; font-weight:700; cursor:pointer; }
        .button.secondary { border-color:#dce4ed; background:#fff; color:#40536b; }
        .filters { display:flex; flex-wrap:wrap; align-items:center; gap:9px; margin-bottom:16px; padding:13px; border:1px solid var(--line); border-radius:10px; background:#fff; }
        .filters label { display:grid; gap:5px; color:#728196; font-size:9px; }.filters select,.filters input { min-width:150px; height:34px; padding:0 9px; border:1px solid #dfe6ee; border-radius:7px; background:#fff; color:#34465b; font:inherit; font-size:10px; }
        .metric-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; margin-bottom:16px; }.metric { padding:16px; border:1px solid var(--line); border-radius:10px; background:#fff; box-shadow:0 4px 15px rgb(22 36 54 / 3%); }.metric span { color:#76869a; font-size:10px; }.metric strong { display:block; margin-top:9px; font-size:22px; letter-spacing:-.04em; }.metric small { display:block; margin-top:4px; color:#98a3b0; font-size:9px; }
        .grid { display:grid; grid-template-columns:minmax(0,1.3fr) minmax(260px,.7fr); gap:14px; }.card { overflow:hidden; border:1px solid var(--line); border-radius:10px; background:#fff; box-shadow:0 4px 16px rgb(22 36 54 / 3%); }.card-head { display:flex; min-height:57px; align-items:center; justify-content:space-between; gap:12px; padding:12px 15px; border-bottom:1px solid #edf0f4; }.card-head h2 { margin:0; font-size:12px; }.card-head p { margin:4px 0 0; color:var(--muted); font-size:9px; }.chart { height:260px; padding:14px; }.chart canvas { width:100%; height:100%; display:block; }
        .table-wrap { overflow:auto; } table { width:100%; border-collapse:collapse; text-align:left; } th,td { padding:10px 12px; border-bottom:1px solid #edf0f4; font-size:10px; white-space:nowrap; } th { color:#6e7f93; background:#f8fafc; font-size:9px; text-transform:uppercase; letter-spacing:.04em; } td { color:#40536b; }
        .empty { padding:22px; color:var(--muted); font-size:11px; text-align:center; }
        body.text-size-small { font-size:12px; } body.text-size-large { font-size:15px; }
        body.dark-mode { background:#101824; color:#e7edf6; color-scheme:dark; } body.dark-mode .topbar,body.dark-mode .filters,body.dark-mode .metric,body.dark-mode .card { border-color:#334154; background:#182332; color:#e7edf6; } body.dark-mode .filters select,body.dark-mode .filters input,body.dark-mode .button.secondary { border-color:#334154; background:#131d2a; color:#dce5f1; } body.dark-mode th { background:#131d2a; color:#c7d3e1; } body.dark-mode td { color:#dce5f1; border-color:#334154; }
        @media(max-width:1050px) { .metric-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }.grid { grid-template-columns:1fr; } }
        @media(max-width:680px) { .topbar { height:58px; padding:0 12px; }.content { padding:20px 12px 35px; }.heading { align-items:flex-start; flex-direction:column; }.filters { align-items:stretch; }.filters label,.filters select,.filters input { width:100%; }.metric-grid { gap:8px; }.metric { padding:12px; }.metric strong { font-size:19px; } }
        @media print { .sidebar,.topbar,.filters,.heading .button,.global-view-controls { display:none!important; }.main { margin:0; }.content { padding:0; }.card,.metric { box-shadow:none; break-inside:avoid; } body { background:#fff; } }
    </style>
</head>
<body>
<script>
    try {
        if (localStorage.getItem('nap-theme') === 'dark') document.body.classList.add('dark-mode');
        const size = localStorage.getItem('nap-text-size');
        if (size === 'small' || size === 'large') document.body.classList.add(`text-size-${size}`);
    } catch (error) { /* Keep the default page appearance when storage is unavailable. */ }
</script>
<aside class="sidebar" id="sidebar">
    @if (auth()->user()->role === 'ADMIN')<a class="brand" href="{{ route('dashboard') }}">NAP Monitoring<small>Network operations</small></a>@endif
    <span class="nav-label">Workspace</span><nav class="nav">
        @if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">Dashboard</a>@endif@if (auth()->user()->role === 'ADMIN')<a href="{{ route('network-map') }}">Network map</a>@endif
        @if (auth()->user()->hasPermission('olts'))<a href="{{ route('olts.index') }}">OLT management</a>@endif@if (auth()->user()->hasPermission('lcps'))<a href="{{ route('lcps.index') }}">LCP management</a>@endif
        @if (auth()->user()->hasPermission('naps'))<a href="{{ route('naps.index') }}">NAP management</a>@endif@if (auth()->user()->hasPermission('subscribers'))<a href="{{ route('subscribers.index') }}">Subscribers</a>@endif@if (auth()->user()->role === 'ADMIN')<a href="{{ route('packages.index') }}">Packages</a>@endif
    </nav><span class="nav-label">Management</span><nav class="nav">@if (auth()->user()->role === 'ADMIN')<a class="active" href="{{ route('reports.index') }}">Reports &amp; activity</a>@endif@if (auth()->user()->role === 'ADMIN')<a href="{{ route('roles.index') }}">Roles</a>@endif@if (auth()->user()->role === 'ADMIN')<a href="{{ route('users.index') }}">Users</a>@endif</nav>
</aside>
<button class="sidebar-backdrop" type="button" aria-label="Close navigation"></button>
<main class="main">
    <header class="topbar"><div class="crumb"><button class="button secondary" type="button" id="menu-toggle" aria-label="Toggle navigation">â˜°</button><span>Workspace</span><span>/</span><strong>Reports &amp; activity</strong></div><div class="top-actions"><div class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role_label }}</small></div><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button class="signout-submit" type="submit">Sign out</button></form></div></header>
    <div class="content">
        <section class="heading"><div><span class="eyebrow">Operations analytics</span><h1>{{ $title }}</h1><p>{{ $rangeLabel }} · Summary of subscribers, equipment, invoices, and payments.</p></div><a class="button" href="{{ route('reports.download', ['period' => $period, 'date' => $date->toDateString()]) }}">Download PDF</a></section>
        <form class="filters" method="GET" action="{{ route('reports.index') }}">
            <label>Report period<select name="period"><option value="daily" @selected($period === 'daily')>Daily</option><option value="weekly" @selected($period === 'weekly')>Weekly</option><option value="monthly" @selected($period === 'monthly')>Monthly</option><option value="yearly" @selected($period === 'yearly')>Yearly</option></select></label>
            <label>Reference date<input type="date" name="date" value="{{ $date->toDateString() }}"></label>
            <button class="button" type="submit">Update report</button>
        </form>
        <section class="metric-grid" aria-label="Report summary">
            <article class="metric"><span>New subscribers</span><strong>{{ number_format($metrics['subscribers']) }}</strong><small>Created during this period</small></article>
            <article class="metric"><span>Network additions</span><strong>{{ number_format($metrics['olts'] + $metrics['lcps'] + $metrics['naps']) }}</strong><small>{{ $metrics['olts'] }} OLTs · {{ $metrics['lcps'] }} LCPs · {{ $metrics['naps'] }} NAPs</small></article>
            <article class="metric"><span>Invoices issued</span><strong>{{ number_format($metrics['invoices']) }}</strong><small>PHP {{ number_format($metrics['invoiced'], 2) }} invoiced</small></article>
            <article class="metric"><span>Payments collected</span><strong>â‚±{{ number_format($metrics['payments'], 2) }}</strong><small>Completed payments only</small></article>
        </section>
        <section class="grid">
            <article class="card"><div class="card-head"><div><h2>{{ $rowLabel }} subscriber activity</h2><p>New subscriber records by {{ strtolower($rowLabel) }}</p></div></div><div class="chart"><canvas id="report-chart" aria-label="Subscriber activity bar chart" role="img">Subscriber activity chart</canvas></div></article>
            <article class="card"><div class="card-head"><div><h2>Report period</h2><p>{{ $rangeLabel }}</p></div></div><div class="table-wrap"><table><tbody><tr><th>Activity days</th><td>{{ count($dailyRows) }}</td></tr><tr><th>Subscribers</th><td>{{ number_format($metrics['subscribers']) }}</td></tr><tr><th>Invoiced</th><td>â‚±{{ number_format($metrics['invoiced'], 2) }}</td></tr><tr><th>Collected</th><td>â‚±{{ number_format($metrics['payments'], 2) }}</td></tr></tbody></table></div></article>
        </section>
        <article class="card" style="margin-top:14px"><div class="card-head"><div><h2>Daily breakdown</h2><p>Subscriber additions and completed payments</p></div></div><div class="table-wrap"><table><thead><tr><th>Date</th><th>New subscribers</th><th>Payments collected</th></tr></thead><tbody>@foreach ($dailyRows as $row)<tr><td>{{ $row['date'] }}</td><td>{{ number_format($row['subscribers']) }}</td><td>â‚±{{ number_format($row['payments'], 2) }}</td></tr>@endforeach</tbody></table></div></article>
        <article class="card" style="margin-top:14px"><div class="card-head"><div><h2>Recent activity</h2><p>Latest record changes across equipment, subscribers, and packages</p></div></div><div class="table-wrap"><table><thead><tr><th>When</th><th>Activity</th><th>Created by</th></tr></thead><tbody>@forelse ($activities as $activity)<tr><td>{{ $activity['date'] }}</td><td>{{ $activity['description'] }}</td><td>{{ $activity['user'] }}</td></tr>@empty<tr><td colspan="3" class="empty">No recent activity is available.</td></tr>@endforelse</tbody></table></div></article>
    </div>
</main>
<script>
    const reportChartData = @js($chartData);
    const drawReportChart = () => {
        const canvas = document.getElementById('report-chart'); const rect = canvas.getBoundingClientRect(); const ratio = window.devicePixelRatio || 1;
        canvas.width = Math.max(1, Math.floor(rect.width * ratio)); canvas.height = Math.max(1, Math.floor(rect.height * ratio));
        const context = canvas.getContext('2d'); context.setTransform(ratio, 0, 0, ratio, 0, 0);
        const width = rect.width; const height = rect.height; const left = 42; const right = 10; const top = 12; const bottom = 30;
        const plotWidth = width - left - right; const plotHeight = height - top - bottom; const max = Math.max(1, ...reportChartData.subscribers); const count = reportChartData.subscribers.length; const slot = plotWidth / Math.max(1, count);
        context.clearRect(0, 0, width, height); context.font = '9px system-ui'; context.textBaseline = 'middle';
        for (let tick = 0; tick <= 4; tick++) { const y = top + plotHeight * tick / 4; context.strokeStyle = '#edf1f6'; context.beginPath(); context.moveTo(left, y); context.lineTo(width - right, y); context.stroke(); context.fillStyle = '#8290a1'; context.textAlign = 'right'; context.fillText(String(Math.round(max * (4 - tick) / 4)), left - 7, y); }
        reportChartData.subscribers.forEach((value, index) => { const barHeight = value / max * plotHeight; const x = left + index * slot + Math.max(1, slot * .18); context.fillStyle = '#3978f6'; context.fillRect(x, top + plotHeight - barHeight, Math.max(2, slot * .64), Math.max(2, barHeight)); if (count < 10 || index % Math.ceil(count / 8) === 0 || index === count - 1) { context.fillStyle = '#718197'; context.textAlign = 'center'; context.fillText(reportChartData.labels[index], x + slot * .32, height - 12); } });
    };
    document.addEventListener('DOMContentLoaded', () => {
        drawReportChart();
        window.addEventListener('resize', drawReportChart);
        const menuButton = document.getElementById('menu-toggle');
        const closeMenu = () => { document.body.classList.remove('sidebar-open'); menuButton.setAttribute('aria-expanded', 'false'); };
        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.addEventListener('click', () => { const open = document.body.classList.toggle('sidebar-open'); menuButton.setAttribute('aria-expanded', String(open)); });
        document.querySelector('.sidebar-backdrop').addEventListener('click', closeMenu);
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });
    });
</script>
@include('components.account-menu')
@include('components.view-controls')
</body>
</html>
