<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d2b"><title>{{ config('app.name', 'NAP Monitoring') }} - LCP management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
    <style>
        :root{--ink:#172536;--muted:#8290a1;--line:#e5eaf0;--nav:#101d2b;--blue:#3978f6}*{box-sizing:border-box}body{margin:0;background:#f5f7fa;color:var(--ink);font:13px Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}a{color:inherit;text-decoration:none}button,input,select{font:inherit}button{cursor:pointer}
        .sidebar{position:fixed;inset:0 auto 0 0;z-index:10;display:flex;width:250px;flex-direction:column;padding:24px 15px 18px;background:var(--nav);color:white;transform:translateX(-100%);transition:transform .22s ease}body.sidebar-open .sidebar{transform:translateX(0)}.sidebar-backdrop{position:fixed;inset:0;z-index:9;display:none;border:0;background:#0b17266b}body.sidebar-open .sidebar-backdrop{display:block}
        .brand{display:flex;align-items:center;gap:11px;padding:0 10px 25px}.brand-mark{display:grid;width:37px;height:37px;place-items:center;border:1px solid #7ad9ba58;border-radius:12px;background:#1ca98021;color:#7bdabb;font-weight:800}.brand-copy{font-size:15px;font-weight:750}.brand-copy small{display:block;margin-top:3px;color:#9aa9b9;font-size:10px;font-weight:500}.workspace{display:flex;align-items:center;gap:10px;margin:1px 0 22px;padding:11px;border:1px solid #ffffff10;border-radius:10px;background:#ffffff08}.workspace-avatar{display:grid;width:33px;height:33px;place-items:center;border-radius:9px;background:#354968;color:#dbe7f5;font-size:11px;font-weight:750}.workspace-copy strong,.workspace-copy small{display:block}.workspace-copy strong{font-size:11px}.workspace-copy small{margin-top:4px;color:#9aa9b9;font-size:9px}.nav-label{padding:0 11px 8px;color:#708196;font-size:9px;font-weight:750;letter-spacing:.12em;text-transform:uppercase}.nav{display:grid;gap:4px}.nav a{display:flex;min-height:40px;align-items:center;gap:11px;padding:0 11px;border:1px solid transparent;border-radius:8px;color:#9aa9b9;font-size:11px}.nav a:hover{background:#ffffff0c;color:#fff}.nav a.active{border-color:#ffffff0d;background:#ffffff12;color:#fff;box-shadow:inset 2px 0 #5c98ff}.nav svg{width:16px;height:16px;flex:0 0 16px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.nav-separator{height:1px;margin:17px 8px;background:#ffffff12}.sidebar-spacer{flex:1}.sidebar-status{margin:0 8px 14px;padding:11px 9px;border:1px solid #ffffff10;border-radius:9px;color:#c5d2df;font-size:10px}
        .main{min-height:100vh}.topbar{position:sticky;top:0;z-index:8;display:flex;height:68px;align-items:center;justify-content:space-between;padding:0 28px;border-bottom:1px solid var(--line);background:#fffffff2;backdrop-filter:blur(12px)}.breadcrumb{display:flex;align-items:center;gap:10px;color:var(--muted);font-size:12px}.breadcrumb strong{color:#34465a}.menu-toggle{display:grid;width:36px;height:36px;place-items:center;border:1px solid #dce4ee;border-radius:10px;background:#fff;color:#40556e}.menu-toggle svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:1.8}.top-actions{display:flex;align-items:center;gap:10px}.user{display:flex;align-items:center;gap:8px;color:#516276;font-size:11px}.user-avatar{display:grid;width:32px;height:32px;place-items:center;border-radius:50%;background:#e9efff;color:#5378c8;font-weight:750}
        .content{width:min(1600px,100%);margin:auto;padding:28px clamp(16px,2.3vw,36px) 46px}.page-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:14px;margin-bottom:20px}.eyebrow{margin-bottom:7px;color:#5e7fd1;font-size:10px;font-weight:750;letter-spacing:.12em;text-transform:uppercase}.page-heading h1{margin:0;font-size:26px;letter-spacing:-.04em}.page-heading p{margin:7px 0 0;color:var(--muted);font-size:13px}.actions{display:flex;align-items:center;gap:9px}.primary,.secondary,.row-action{display:inline-flex;min-height:36px;align-items:center;justify-content:center;gap:7px;padding:0 12px;border:1px solid #dce4ed;border-radius:8px;background:white;color:#52647a;font-size:11px;font-weight:650}.primary{border-color:#326ee6;background:var(--blue);color:white}.primary svg{width:14px;height:14px;fill:none;stroke:currentColor;stroke-width:2}.notice{margin-bottom:14px;padding:12px 14px;border:1px solid #b8e2d2;border-radius:9px;background:#f1fbf6;color:#16865f}.errors{margin-bottom:14px;padding:12px 14px;border:1px solid #f0c4c8;border-radius:9px;background:#fff5f5;color:#ac3544}.filters,.card{border:1px solid #e2e8f0;border-radius:13px;background:white;box-shadow:0 5px 18px rgb(22 36 54 / 4%)}.filters{display:flex;align-items:center;gap:10px;margin-bottom:14px;padding:12px}.filters input,.filters select{height:37px;padding:0 10px;border:1px solid #dce4ed;border-radius:8px;background:#fff;color:#40546b}.filters input{width:min(370px,100%)}.result-count{margin-left:auto;color:var(--muted);font-size:11px}.card{overflow:hidden}.card-head{display:flex;align-items:center;justify-content:space-between;min-height:55px;padding:0 16px;border-bottom:1px solid #edf0f4}.card-head h2{margin:0;font-size:14px}.card-head span{color:#8794a3;font-size:11px}.table-wrap{overflow:auto}table{width:100%;min-width:850px;border-collapse:collapse;text-align:left}th{height:42px;padding:0 13px;background:#f8fafc;color:#6d7d91;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em}td{height:54px;padding:8px 13px;border-top:1px solid #edf0f4;color:#40546b;font-size:11px}td small{display:block;margin-top:4px;color:#93a0ae;font-size:10px}.pill{display:inline-flex;padding:5px 8px;border-radius:20px;background:#eaf7f1;color:#16865f;font-size:10px;font-weight:700}.pill.inactive{background:#f0f2f5;color:#738094}.row-actions{display:flex;gap:6px}.row-action{min-height:30px;padding:0 9px;font-size:10px}.row-action.delete{border-color:#f0d6da;color:#b43e4e}.empty{padding:46px 20px;color:#8794a3;text-align:center}.dialog{width:min(700px,calc(100% - 24px));max-height:90vh;padding:0;overflow:auto;border:1px solid #e2e8ef;border-radius:14px;background:#fff;color:var(--ink);box-shadow:0 24px 70px #101d2b3d}.dialog::backdrop{background:#0d1828a6;backdrop-filter:blur(3px)}.dialog-head{display:flex;justify-content:space-between;padding:18px 20px 14px;border-bottom:1px solid #edf0f4}.dialog-head h2{margin:0;font-size:16px}.dialog-head p{margin:5px 0 0;color:#8491a0;font-size:11px}.close{width:32px;height:32px;border:1px solid #e1e7ef;border-radius:8px;background:#fff;color:#52657b}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px;padding:18px 20px}.field{display:grid;gap:6px}.field.full{grid-column:1/-1}.field label{color:#53657a;font-size:11px;font-weight:650}.field input,.field select{width:100%;height:38px;padding:0 10px;border:1px solid #dce4ed;border-radius:8px;background:#fff;color:#34465b}.help{margin:0;color:#8794a3;font-size:10px;line-height:1.45}.dialog-actions{display:flex;justify-content:flex-end;gap:8px;padding:13px 20px 18px;border-top:1px solid #edf0f4}
        body.dark-mode{background:#101824;color:#e7edf6;color-scheme:dark}body.dark-mode .topbar,body.dark-mode .filters,body.dark-mode .card,body.dark-mode .dialog{border-color:#334154;background:#182332;color:#e7edf6}body.dark-mode .filters input,body.dark-mode .filters select,body.dark-mode .field input,body.dark-mode .field select{border-color:#334154;background:#131d2a;color:#dce5f1}body.dark-mode th{background:#131d2a;color:#c7d3e1}body.dark-mode td{border-color:#334154;color:#dce5f1}
        .hierarchy-list{display:grid;gap:8px;padding:12px}.hierarchy-olt,.hierarchy-lcp{overflow:hidden;border:1px solid #e5eaf0;border-radius:9px;background:#fff}.hierarchy-olt-toggle,.hierarchy-lcp-toggle{display:flex;width:100%;align-items:center;justify-content:space-between;gap:14px;padding:14px 16px;border:0;background:transparent;color:#263a51;text-align:left}.hierarchy-olt-toggle{background:#edf4ff;font-weight:750}.hierarchy-lcp-toggle{font-weight:700}.hierarchy-olt-meta,.hierarchy-lcp-meta{display:flex;align-items:center;gap:12px}.hierarchy-olt-location,.hierarchy-lcp-location{color:#78899c;font-size:11px;font-weight:500}.hierarchy-count{color:#718197;font-size:10px;font-weight:500}.hierarchy-lcps{display:grid;gap:7px;padding:10px 12px 12px}.hierarchy-lcps[hidden],.hierarchy-lcp-details[hidden],.hierarchy-olt-lcps[hidden]{display:none}.hierarchy-lcp{border-color:#e9edf2}.hierarchy-lcp-details{padding:12px;border-top:1px solid #e9edf2;background:#f7f9fc}.hierarchy-details-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px}.hierarchy-details-grid div{padding:9px;border:1px solid #e5eaf0;border-radius:7px;background:#fff}.hierarchy-details-grid small,.hierarchy-details-grid strong{display:block}.hierarchy-details-grid small{margin-bottom:4px;color:#8290a1;font-size:9px}.hierarchy-details-grid strong{color:#34495e;font-size:10px}.hierarchy-naps{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px}.hierarchy-naps a{padding:6px 9px;border:1px solid #dce5f0;border-radius:6px;background:#fff;color:#2864c2;font-size:10px}body.dark-mode .hierarchy-olt,body.dark-mode .hierarchy-lcp{border-color:#334154;background:#182332}body.dark-mode .hierarchy-olt-toggle{background:#1c3048;color:#e7edf6}body.dark-mode .hierarchy-lcp-toggle{color:#e7edf6}body.dark-mode .hierarchy-lcp-details{border-color:#334154;background:#131d2a}body.dark-mode .hierarchy-details-grid div,body.dark-mode .hierarchy-naps a{border-color:#334154;background:#182332;color:#dce5f1}body.dark-mode .hierarchy-details-grid strong{color:#e7edf6}.inventory-table{min-width:1200px}.inventory-table th{height:36px;background:#202a36;color:#fff;font-size:9px}.inventory-table td{height:43px;font-size:10px}.olt-group td{height:34px;border-top:0;background:#eaf2ff;color:#1760c5;font-weight:750}.olt-group small{display:inline;margin:0 0 0 8px;color:#70839b}.lcp-name-button{padding:0;border:0;background:transparent;color:#172536;font-size:10px;font-weight:750;text-align:left;cursor:pointer}.lcp-name-button:hover{color:#2869df;text-decoration:underline}.port-label{display:inline-block;padding:3px 5px;border-radius:3px;background:#566271;color:white;font:700 8px ui-monospace,monospace}.metric-badge{display:inline-flex;min-width:22px;justify-content:center;padding:3px 5px;border-radius:3px;background:#08b8d8;color:#fff;font-size:9px;font-weight:750}.metric-badge.used{background:#f3b700;color:#342600}.metric-badge.available{background:#168b58}.utilization{display:flex;align-items:center;gap:6px}.utilization-track{width:48px;height:8px;overflow:hidden;border-radius:8px;background:#e9edf1}.utilization-track span{display:block;height:100%;background:#198b5a}.utilization-track span.high{background:#dc3545}.status-form{margin:0}.status-toggle{display:flex;align-items:center;gap:5px;padding:0;border:0;background:transparent}.status-switch{position:relative;width:23px;height:12px;border-radius:9px;background:#287cf6}.status-switch::after{position:absolute;top:2px;right:2px;width:8px;height:8px;border-radius:50%;background:#fff;content:""}.status-switch.inactive{background:#aab4c0}.status-switch.inactive::after{right:auto;left:2px}.status-badge{padding:3px 6px;border-radius:3px;background:#168b58;color:#fff;font-size:8px;font-weight:750;text-transform:uppercase}.status-badge.inactive{background:#8993a0}.row-actions{display:flex;align-items:center;gap:4px}.icon-action{display:grid;width:23px;height:23px;place-items:center;border:1px solid #e3e8ee;border-radius:4px;background:#fff;color:#53677e}.icon-action svg{width:12px;height:12px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.icon-action.edit{background:#ffc928;color:#463600}.icon-action.archive{background:#9099a4;color:white}.icon-action.map{background:#09b9d8;color:white}.lcp-details-row[hidden]{display:none}.lcp-details-panel{display:grid;grid-template-columns:minmax(280px,1fr) minmax(300px,1.2fr);gap:14px;padding:14px;background:#f6f9fd}.detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:7px}.detail-item{display:grid;gap:3px;padding:8px;border:1px solid #e6ebf2;border-radius:6px;background:#fff}.detail-item span{color:#7c8b9b;font-size:8px}.detail-item strong{overflow-wrap:anywhere;color:#2c4058;font-size:9px}.connected-naps{padding:10px;border:1px solid #e6ebf2;border-radius:7px;background:#fff}.connected-naps h3{margin:0 0 8px;font-size:10px}.nap-detail-link{display:flex;width:100%;justify-content:space-between;gap:8px;margin-top:5px;padding:7px;border:1px solid #edf0f4;border-radius:5px;background:#fafbfd;color:#2864c2;text-align:left;cursor:pointer}.nap-detail-link strong,.nap-detail-link small{display:block}.nap-detail-link strong{font-size:9px}.nap-detail-link small{margin-top:3px;color:#78879a;font-size:8px}.table-pagination{display:flex;justify-content:flex-end;align-items:center;gap:10px;padding:10px 14px;color:#7b8998;font-size:10px}.table-pagination a,.table-pagination span{padding:6px 9px;border:1px solid #e1e7ef;border-radius:6px;background:white;color:#53677d}.table-pagination span{border-color:transparent;background:transparent}.table-pagination [aria-disabled="true"]{color:#aab4c0}.filter-form{display:flex;width:100%;align-items:center;gap:9px}.filter-form input,.filter-form select{height:36px;padding:0 10px;border:1px solid #dce4ed;border-radius:7px;background:#fff;color:#40546b}.filter-form input{flex:1;min-width:180px}.filter-form select{min-width:150px}.filter-submit{height:36px;padding:0 12px;border:1px solid #326ee6;border-radius:7px;background:#3978f6;color:#fff;font-size:10px;font-weight:650}.archive-link{display:inline-flex;min-height:36px;align-items:center;padding:0 11px;border:1px solid #dce4ed;border-radius:8px;background:white;color:#52647a;font-size:10px;font-weight:650}body.dark-mode .olt-group td{background:#1c3048;color:#8db7ff}body.dark-mode .lcp-name-button{color:#e7edf6}body.dark-mode .lcp-details-panel{background:#131d2a}body.dark-mode .detail-item,body.dark-mode .connected-naps,body.dark-mode .nap-detail-link{border-color:#334154;background:#182332;color:#e7edf6}body.dark-mode .detail-item strong{color:#e7edf6}body.dark-mode .nap-detail-link small{color:#aab7c6}body.dark-mode .filter-form input,body.dark-mode .filter-form select{border-color:#334154;background:#131d2a;color:#e7edf6}body.dark-mode .table-pagination a{border-color:#334154;background:#131d2a;color:#dce5f1}
        @media(max-width:850px){.filter-form{flex-wrap:wrap}.filter-form input{flex-basis:100%}.lcp-details-panel{grid-template-columns:1fr}.hierarchy-details-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:680px){.hierarchy-olt-toggle,.hierarchy-lcp-toggle{align-items:flex-start;flex-direction:column;gap:6px}.hierarchy-details-grid{grid-template-columns:1fr}.topbar{height:58px;padding:0 12px}.content{padding:20px 12px 32px}.page-heading{align-items:flex-start;flex-direction:column}.actions{width:100%}.filters{align-items:stretch;flex-direction:column}.filters input,.filters select{width:100%}.result-count{margin:0}.user{display:none}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}}
    </style>
</head>
<body>
@include('components.workspace-sidebar')

<main class="main">
    <header class="topbar"><div class="breadcrumb"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 20 20"><path d="M3 5h14M3 10h14M3 15h14"/></svg></button>@if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">Workspace</a>@endif<span>/</span><strong>LCP management</strong></div><div class="top-actions"><span class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>{{ auth()->user()->name }}</span></div></header>
    <div class="content">
        <section class="page-heading"><div><div class="eyebrow">Network distribution</div><h1>Local Connection Points</h1><p>OLT ports, NAP capacity, connection status, and location.</p></div><div class="actions">@if (auth()->user()->role === 'ADMIN')<a class="archive-link" href="{{ route('archive.index', ['type' => 'lcps']) }}">Archived</a>@endif<button class="primary" id="open-create" type="button">Add LCP</button></div></section>
        @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="errors" role="alert"><strong>Please correct these fields:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <section class="filters" aria-label="Filter LCPs"><form class="filter-form" method="GET" action="{{ route('lcps.index') }}"><input type="search" name="search" value="{{ $search }}" placeholder="Search LCP, OLT, address..." aria-label="Search LCPs"><select name="olt" aria-label="Filter by OLT"><option value="">All OLTs</option>@foreach ($olts as $olt)<option value="{{ $olt->getKey() }}" @selected($selectedOltFilter === $olt->getKey())>{{ $olt->olt_name }}</option>@endforeach</select><select name="status" aria-label="Filter by status"><option value="all" @selected($selectedStatus === 'all')>All statuses</option><option value="ACTIVE" @selected($selectedStatus === 'ACTIVE')>Active</option><option value="INACTIVE" @selected($selectedStatus === 'INACTIVE')>Inactive</option></select><button class="filter-submit" type="submit">Filter</button><span class="result-count">{{ $lcps->total() }} records</span></form></section>
        <section class="card"><div class="card-head"><h2>OLT to LCP connections</h2><span>{{ $lcps->total() }} LCP records</span></div>
            <div class="hierarchy-list">
                @forelse ($lcps->getCollection()->groupBy('olt_id') as $oltId => $oltLcps)
                    @php
                        $parentOlt = $oltLcps->first()->olt;
                        $oltPanelId = 'connected-lcps-'.($oltId ?? 'unassigned');
                    @endphp
                    <article class="hierarchy-olt">
                        <button class="hierarchy-olt-toggle" type="button" data-olt-toggle aria-expanded="false" aria-controls="{{ $oltPanelId }}">
                            <span class="hierarchy-olt-meta"><strong>{{ $parentOlt?->olt_name ?? 'Unassigned OLT' }}</strong><span class="hierarchy-olt-location">{{ $parentOlt?->location ?? 'No location set' }}</span></span>
                            <span class="hierarchy-count">{{ $oltLcps->count() }} connected {{ \Illuminate\Support\Str::plural('LCP', $oltLcps->count()) }} <span aria-hidden="true">⌄</span></span>
                        </button>
                        <div class="hierarchy-lcps" id="{{ $oltPanelId }}" hidden>
                            @foreach ($oltLcps as $lcp)
                                @php
                                    $maxNaps = (int) $lcp->max_naps;
                                    $usedNaps = (int) $lcp->naps_count;
                                    $availableNaps = max(0, $maxNaps - $usedNaps);
                                    $detailsId = 'lcp-details-'.$lcp->getKey();
                                @endphp
                                <article class="hierarchy-lcp" data-lcp-record data-id="{{ $lcp->getKey() }}" data-name="{{ $lcp->lcp_name }}" data-olt="{{ $lcp->olt_id }}" data-frame="{{ $lcp->frame }}" data-slot="{{ $lcp->slot }}" data-port="{{ $lcp->port }}" data-address="{{ $lcp->address }}" data-latitude="{{ $lcp->latitude }}" data-longitude="{{ $lcp->longitude }}" data-max-naps="{{ $maxNaps }}" data-status="{{ strtolower($lcp->status) }}">
                                    <button class="hierarchy-lcp-toggle" type="button" data-lcp-toggle aria-expanded="false" aria-controls="{{ $detailsId }}">
                                        <span class="hierarchy-lcp-meta"><strong>{{ $lcp->lcp_name }}</strong><span class="hierarchy-lcp-location">{{ $lcp->address ?: 'Location not set' }}</span></span>
                                        <span aria-hidden="true">+</span>
                                    </button>
                                    <div class="hierarchy-lcp-details" id="{{ $detailsId }}" hidden>
                                        <div class="hierarchy-details-grid">
                                            <div><small>Connected OLT</small><strong>{{ $parentOlt?->olt_name ?? 'Unassigned' }} · {{ $parentOlt?->location ?? 'No location set' }}</strong></div>
                                            <div><small>OLT address</small><strong>{{ $parentOlt?->olt_ip ?? 'Not provided' }}</strong></div>
                                            <div><small>Slot / OLT port</small><strong>{{ $lcp->slot }} / {{ $lcp->port }}</strong></div>
                                            <div><small>LCP location</small><strong>{{ $lcp->address ?: 'Not provided' }}</strong></div>
                                            <div><small>Coordinates</small><strong>{{ $lcp->latitude !== null && $lcp->longitude !== null ? $lcp->latitude.', '.$lcp->longitude : 'Not provided' }}</strong></div>
                                            <div><small>NAP capacity</small><strong>{{ $maxNaps }} NAPs · {{ $maxNaps === 4 ? 16 : 8 }} subscribers each</strong></div>
                                            <div><small>Available NAPs</small><strong>{{ $availableNaps }}</strong></div><div><small>Status</small><strong>{{ ucfirst(strtolower($lcp->status)) }}</strong></div><div><small>Status</small><strong>{{ ucfirst(strtolower($lcp->status)) }}</strong></div>
                                            <div><small>Created / updated by</small><strong>{{ $lcp->creator?->name ?? 'Unknown' }} / {{ $lcp->updater?->name ?? 'Not updated' }}</strong></div>
                                        </div>
                                        <div class="hierarchy-naps"><strong>Connected NAPs:</strong>
                                            @if (auth()->user()->hasPermission('naps'))
                                                @forelse ($lcp->naps as $nap)<a href="#" data-detail-url="{{ route('naps.details', $nap) }}">{{ $nap->nap_name }} · port {{ $nap->lcp_port }} · {{ $nap->subscribers_count }}/{{ $nap->max_subscribers }} subscribers</a>@empty<span class="hierarchy-count">None</span>@endforelse
                                            @else<span class="hierarchy-count">Not available for your role</span>@endif
                                        </div>
                                        <div class="row-actions" style="margin-top:10px"><form class="status-form" method="POST" action="{{ route('lcps.status', $lcp) }}">@csrf @method('PATCH')<button class="status-toggle" type="submit">{{ $lcp->status === 'ACTIVE' ? 'Deactivate' : 'Activate' }}</button></form><button class="row-action edit-lcp" type="button">Edit LCP</button>
                                            @if (auth()->user()->role === 'ADMIN')<form method="POST" action="{{ route('lcps.destroy', $lcp) }}" onsubmit="return confirm('Move this LCP to archive?')">@csrf @method('DELETE')<button class="row-action delete" type="submit">Archive</button></form>@endif
                                            @if ($lcp->latitude !== null && $lcp->longitude !== null)<a class="row-action" target="_blank" rel="noopener" href="https://www.google.com/maps?q={{ $lcp->latitude }},{{ $lcp->longitude }}">Map</a>@endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </article>
                @empty
                    <div class="empty">{{ $search !== '' || $selectedOltFilter !== '' || $selectedStatus !== 'all' ? 'No LCPs match these filters.' : 'No LCPs yet. Add an LCP to connect it to an OLT.' }}</div>
                @endforelse
            </div>
            <div class="table-pagination"><span>Showing {{ $lcps->firstItem() ?? 0 }}–{{ $lcps->lastItem() ?? 0 }} of {{ $lcps->total() }} LCPs</span>@if ($lcps->onFirstPage())<span aria-disabled="true">Previous</span>@else<a href="{{ $lcps->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $lcps->currentPage() }} of {{ $lcps->lastPage() }}</span>@if ($lcps->hasMorePages())<a href="{{ $lcps->nextPageUrl() }}">Next</a>@else<span aria-disabled="true">Next</span>@endif</div>
        </section>
    </div>
</main>
<dialog class="dialog" id="lcp-dialog"><form id="lcp-form" method="POST" action="{{ route('lcps.store') }}" data-update-url="{{ route('lcps.update', ['lcp' => '__ID__']) }}">@csrf<input type="hidden" name="_method" value="POST">
    <div class="dialog-head"><div><h2 id="dialog-title">Add new LCP</h2><p>Choose an available OLT port, then enter the LCP location and capacity.</p></div><button class="close" id="close-dialog" type="button" aria-label="Close">&times;</button></div>
    <div class="form-grid">
        <div class="field full"><label for="lcp-olt">Parent OLT *</label><select id="lcp-olt" name="olt" required>@forelse ($olts as $olt)<option value="{{ $olt->getKey() }}" data-frames="{{ $olt->total_frames }}" data-slots="{{ $olt->slots_per_frame }}" data-ports="{{ $olt->ports_per_slot }}" data-assigned-ports="{{ $olt->lcps->map(fn ($lcp) => $lcp->frame.':'.$lcp->slot.':'.$lcp->port.':'.$lcp->getKey())->implode(';') }}">{{ $olt->olt_name }} · {{ $olt->location }}</option>@empty<option value="">No active OLT available</option>@endforelse</select></div>
        <div class="field full"><label for="lcp-name">LCP name *</label><input id="lcp-name" name="name" required maxlength="100" value="{{ old('name') }}" placeholder="e.g. Central LCP 01"></div>
        <input type="hidden" name="frame" value="0"><div class="field full"><label>OLT port selection *</label><div class="form-grid" style="padding:0"><div class="field"><label for="lcp-slot">Slot (1 to 7)</label><select id="lcp-slot" name="slot" required></select></div><div class="field full"><label for="lcp-port">Port (0 to 15)</label><select id="lcp-port" name="port" required></select></div></div><p class="help">Slots are numbered 1 to 7. Ports are numbered 0 to 15 and can be assigned to only one LCP.</p></div>
        <div class="field"><label for="lcp-location">Address</label><input id="lcp-location" name="location" maxlength="255" value="{{ old('location') }}" placeholder="Street, barangay, city"></div>
        <div class="field full"><label for="lcp-map-search">Choose location on map</label><input id="lcp-map-search" type="search" placeholder="Enter latitude, longitude (e.g. 6.9214, 122.0790)"><div id="lcp-picker-map" style="height:250px;border:1px solid #dce4ed;border-radius:9px;z-index:0"></div><p class="help">Click or drag the marker to set the LCP coordinates.</p></div>
        <div class="field"><label for="lcp-naps">NAP port capacity *</label><select id="lcp-naps" name="naps" required><option value="4">4 NAPs · 16 subscribers each</option><option value="8" selected>8 NAPs · 8 subscribers each</option></select></div>
        <div class="field"><label for="lcp-latitude">Latitude</label><input id="lcp-latitude" name="latitude" type="number" min="-90" max="90" step="any" value="{{ old('latitude') }}" placeholder="6.9214"></div>
        <div class="field"><label for="lcp-longitude">Longitude</label><input id="lcp-longitude" name="longitude" type="number" min="-180" max="180" step="any" value="{{ old('longitude') }}" placeholder="122.0790"></div>
        <div class="field"><label for="lcp-status">Status</label><select id="lcp-status" name="status"><option value="ACTIVE">Active</option><option value="INACTIVE">Inactive</option></select></div>
    </div><div class="dialog-actions"><button class="secondary" id="cancel-dialog" type="button">Cancel</button><button class="primary" type="submit">Save LCP</button></div>
</form></dialog>
@include('components.network-detail-modal')
@include('components.account-menu')
@include('components.view-controls')
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const backdrop = document.querySelector('.sidebar-backdrop');
    const closeMenu = () => { document.body.classList.remove('sidebar-open'); menuButton.setAttribute('aria-expanded', 'false'); };
    menuButton.addEventListener('click', () => { const open = document.body.classList.toggle('sidebar-open'); menuButton.setAttribute('aria-expanded', String(open)); });
    backdrop.addEventListener('click', closeMenu);
    document.querySelectorAll('.sidebar .nav a').forEach((link) => link.addEventListener('click', closeMenu));
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });

    const dialog = document.getElementById('lcp-dialog');
    const form = document.getElementById('lcp-form');
    const parent = document.getElementById('lcp-olt');
    const selects = { slot: document.getElementById('lcp-slot'), port: document.getElementById('lcp-port') };
    const allOltOptions = Array.from(parent.options).map((option) => option.cloneNode(true));
    const latitude = form.elements.namedItem('latitude');
    const longitude = form.elements.namedItem('longitude');
    let pickerMap;
    let pickerMarker;
    function updateCoordinates(latlng) {
        latitude.value = latlng.lat.toFixed(8);
        longitude.value = latlng.lng.toFixed(8);
        pickerMarker?.setLatLng(latlng);
    }
    function showPickerMap() {
        const center = [Number(latitude.value) || 6.9214, Number(longitude.value) || 122.0790];
        if (!pickerMap) {
            pickerMap = L.map('lcp-picker-map').setView(center, 14);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(pickerMap);
            pickerMarker = L.marker(center, { draggable: true }).addTo(pickerMap);
            pickerMap.on('click', (event) => updateCoordinates(event.latlng));
            pickerMarker.on('dragend', (event) => updateCoordinates(event.target.getLatLng()));
        } else {
            pickerMap.setView(center, 14);
            pickerMarker.setLatLng(center);
        }
        window.setTimeout(() => pickerMap.invalidateSize(), 80);
    }
    function setOptions(select, values, emptyLabel) {
        select.replaceChildren();
        select.disabled = values.length === 0;

        if (values.length === 0) {
            const emptyOption = document.createElement('option');
            emptyOption.value = '';
            emptyOption.textContent = emptyLabel;
            select.append(emptyOption);
            return;
        }

        values.forEach((value) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = value;
            select.append(option);
        });
    }

    function assignedOltPorts(oltOption, lcpId = null) {
        return (oltOption.dataset.assignedPorts || '')
            .split(';')
            .filter(Boolean)
            .map((assignment) => assignment.split(':'))
            .filter(([, , , assignedLcpId]) => assignedLcpId !== String(lcpId ?? ''));
    }

    function oltHasAvailablePort(oltOption, lcpId = null) {
        const assigned = new Set(assignedOltPorts(oltOption, lcpId)
            .map(([frame, slot, port]) => `${frame}:${slot}:${port}`));
        const frames = Number(oltOption.dataset.frames);
        const slots = Number(oltOption.dataset.slots);
        const ports = Number(oltOption.dataset.ports);

        for (let frame = 0; frame < frames; frame++) {
            for (let slot = 1; slot <= slots; slot++) {
                for (let port = 0; port < ports; port++) {
                    if (!assigned.has(`${frame}:${slot}:${port}`)) return true;
                }
            }
        }

        return false;
    }

    function refreshOltOptions(currentOltId = null, currentLcpId = null) {
        const availableOlts = allOltOptions.filter((option) => option.value && oltHasAvailablePort(option, currentLcpId));
        parent.replaceChildren(...availableOlts.map((option) => option.cloneNode(true)));
        parent.disabled = availableOlts.length === 0;

        if (availableOlts.length === 0) {
            const emptyOption = document.createElement('option');
            emptyOption.value = '';
            emptyOption.textContent = 'No OLT ports available';
            parent.append(emptyOption);
            return;
        }

        if (availableOlts.some((option) => option.value === String(currentOltId))) parent.value = String(currentOltId);
    }

    let editingLcpId = null;
    function updatePortOptions(selected = {}) {
        const oltOption = parent.selectedOptions[0];
        if (!oltOption?.value) return;

        const assignments = assignedOltPorts(oltOption, selected.lcpId);
        const slotCount = Number(oltOption.dataset.slots);
        const portCount = Number(oltOption.dataset.ports);
        const availablePortsFor = (slot) => {
            const usedPorts = new Set(assignments
                .filter(([assignedFrame, assignedSlot]) => assignedFrame === '0' && assignedSlot === String(slot))
                .map(([, , port]) => port));

            return Array.from({ length: portCount }, (_, port) => String(port))
                .filter((port) => !usedPorts.has(port));
        };
        const availableSlots = Array.from({ length: slotCount }, (_, index) => String(index + 1))
            .filter((slot) => availablePortsFor(slot).length > 0);
        setOptions(selects.slot, availableSlots, 'No available slots');

        const slot = availableSlots.includes(String(selected.slot)) ? String(selected.slot) : availableSlots[0];
        if (slot === undefined) {
            setOptions(selects.port, [], 'No available ports');
            return;
        }
        selects.slot.value = slot;

        const availablePorts = availablePortsFor(slot);
        setOptions(selects.port, availablePorts, 'No available ports');
        if (availablePorts.includes(String(selected.port))) selects.port.value = String(selected.port);
    }
    function openForm(row = null, selectedOltId = null) {
        form.reset();
        form.action = row ? form.dataset.updateUrl.replace('__ID__', row.dataset.id) : @js(route('lcps.store'));
        form.elements.namedItem('_method').value = row ? 'PUT' : 'POST';
        editingLcpId = row?.dataset.id ?? null;
        refreshOltOptions(row?.dataset.olt ?? selectedOltId, editingLcpId);
        form.elements.namedItem('frame').value = '0';
        document.getElementById('dialog-title').textContent = row ? 'Edit LCP' : 'Add new LCP';
        if (row) parent.value = row.dataset.olt;
        else if (selectedOltId) parent.value = selectedOltId;
        updatePortOptions(row ? { frame: row.dataset.frame, slot: row.dataset.slot, port: row.dataset.port, lcpId: row.dataset.id } : {});
        form.elements.namedItem('name').value = row?.dataset.name ?? '';
        form.elements.namedItem('location').value = row?.dataset.address ?? '';
        form.elements.namedItem('naps').value = row?.dataset.maxNaps ?? '8';
        form.elements.namedItem('latitude').value = row?.dataset.latitude ?? '';
        form.elements.namedItem('longitude').value = row?.dataset.longitude ?? '';
        form.elements.namedItem('status').value = row?.dataset.status === 'inactive' ? 'INACTIVE' : 'ACTIVE';
        dialog.showModal();
        showPickerMap();
    }
    parent.addEventListener('change', () => { editingLcpId = null; updatePortOptions(); });
    selects.slot.addEventListener('change', () => updatePortOptions({ slot: selects.slot.value, lcpId: editingLcpId }));
    document.getElementById('lcp-map-search').addEventListener('change', (event) => {
        const coordinates = event.target.value.split(/[ ,]+/).map(Number);
        if (coordinates.length === 2 && coordinates.every(Number.isFinite) && Math.abs(coordinates[0]) <= 90 && Math.abs(coordinates[1]) <= 180) {
            pickerMap.setView(coordinates, 16);
            updateCoordinates({ lat: coordinates[0], lng: coordinates[1] });
        }
    });
    document.getElementById('open-create').addEventListener('click', () => openForm());
    document.querySelectorAll('.edit-lcp').forEach((button) => button.addEventListener('click', () => openForm(button.closest('[data-lcp-record]'))));
    document.getElementById('close-dialog').addEventListener('click', () => dialog.close());
    document.getElementById('cancel-dialog').addEventListener('click', () => dialog.close());
    document.querySelectorAll('[data-olt-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const panel = document.getElementById(button.getAttribute('aria-controls'));
            const shouldExpand = panel.hidden;
            panel.hidden = !shouldExpand;
            button.setAttribute('aria-expanded', String(shouldExpand));
            if (!shouldExpand) {
                panel.querySelectorAll('.hierarchy-lcp-details:not([hidden])').forEach((details) => {
                    details.hidden = true;
                    panel.querySelectorAll(`[aria-controls="${details.id}"]`).forEach((toggle) => toggle.setAttribute('aria-expanded', 'false'));
                });
            }
        });
    });
    document.querySelectorAll('[data-lcp-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const details = document.getElementById(button.getAttribute('aria-controls'));
            const shouldExpand = details.hidden;
            details.hidden = !shouldExpand;
            document.querySelectorAll(`[aria-controls="${details.id}"]`).forEach((toggle) => {
                toggle.setAttribute('aria-expanded', String(shouldExpand));
                toggle.setAttribute('aria-label', shouldExpand ? 'Hide LCP details' : 'Show LCP details');
            });
        });
    });
    @if (isset($selectedOltId) && $selectedOltId && !session('success')) openForm(null, @js($selectedOltId)); @elseif ($errors->any()) openForm(); @endif
});
</script>
</body>
</html>
