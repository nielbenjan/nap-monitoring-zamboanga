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
        @media(max-width:680px){.topbar{height:58px;padding:0 12px}.content{padding:20px 12px 32px}.page-heading{align-items:flex-start;flex-direction:column}.actions{width:100%}.filters{align-items:stretch;flex-direction:column}.filters input,.filters select{width:100%}.result-count{margin:0}.user{display:none}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}}
    </style>
</head>
<body>
<aside class="sidebar">
    @if (auth()->user()->role === 'ADMIN')<a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">NM</span><span class="brand-copy">NAP Monitoring<small>Network operations</small></span></a>@endif
    <div class="workspace"><span class="workspace-avatar">NM</span><span class="workspace-copy"><strong>Network workspace</strong><small>Demo environment</small></span></div>
    <div class="nav-label">Workspace</div>
    <nav class="nav" aria-label="Workspace navigation">
        @if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}"><span>Dashboard</span></a>@endif@if (auth()->user()->role === 'ADMIN')<a href="{{ route('network-map') }}"><span>Network map</span></a>@endif
        @if (auth()->user()->hasPermission('olts'))<a href="{{ route('olts.index') }}"><span>OLT management</span></a>@endif@if (auth()->user()->hasPermission('lcps'))<a class="active" href="{{ route('lcps.index') }}"><span>LCP management</span></a>@endif
        @if (auth()->user()->hasPermission('naps'))<a href="{{ route('naps.index') }}"><span>NAP management</span></a>@endif@if (auth()->user()->hasPermission('subscribers'))<a href="{{ route('subscribers.index') }}"><span>Subscribers</span></a>@endif@if (auth()->user()->role === 'ADMIN')<a href="{{ route('packages.index') }}"><span>Packages</span></a>@endif
    </nav><div class="nav-separator"></div><div class="nav-label">Management</div><nav class="nav">@if (auth()->user()->role === 'ADMIN')<a href="{{ route('reports.index') }}"><span>Reports &amp; activity</span></a>@endif@if (auth()->user()->role === 'ADMIN')<a href="{{ route('roles.index') }}"><span>Roles</span></a>@endif@if (auth()->user()->role === 'ADMIN')<a href="{{ route('archive.index') }}"><span>Archived</span></a>@endif</nav>
    @if (auth()->user()->role === 'ADMIN')<nav class="nav"><a href="{{ route('users.index') }}"><span>Users</span></a></nav>@endif<div class="sidebar-spacer"></div><div class="sidebar-status"><span class="online-dot"></span> All systems operational</div>
</aside>
<button class="sidebar-backdrop" type="button" aria-label="Close navigation"></button>
<main class="main">
    <header class="topbar"><div class="breadcrumb"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 20 20"><path d="M3 5h14M3 10h14M3 15h14"/></svg></button>@if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">Workspace</a>@endif<span>/</span><strong>LCP management</strong></div><div class="top-actions"><span class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>{{ auth()->user()->name }}</span></div></header>
    <div class="content">
        <section class="page-heading"><div><div class="eyebrow">Network distribution</div><h1>Local Connection Points</h1><p>Manage each LCP, its parent OLT connection, location, and NAP capacity.</p></div><div class="actions"><button class="primary" id="open-create" type="button">ï¼‹ Add new LCP</button></div></section>
        @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="errors" role="alert"><strong>Please correct these fields:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <section class="filters" aria-label="Filter LCPs"><input id="lcp-search" type="search" placeholder="Search LCP, OLT, address..." aria-label="Search LCPs"><select id="status-filter" aria-label="Filter by status"><option value="all">All statuses</option><option value="active">Active</option><option value="inactive">Inactive</option></select><span class="result-count">{{ $lcps->total() }} records</span></section>
        <section class="card"><div class="card-head"><h2>LCP inventory</h2><span>Records are saved to your database.</span></div><div class="table-wrap"><table><thead><tr><th>LCP</th><th>Parent OLT</th><th>Frame / slot / port</th><th>Address</th><th>NAP capacity</th><th>Coordinates</th><th>Status</th><th>Actions</th></tr></thead><tbody id="lcp-rows">
            @forelse ($lcps as $lcp)
                <tr data-id="{{ $lcp->getKey() }}" data-name="{{ $lcp->lcp_name }}" data-olt="{{ $lcp->olt_id }}" data-frame="{{ $lcp->frame }}" data-slot="{{ $lcp->slot }}" data-port="{{ $lcp->port }}" data-address="{{ $lcp->address }}" data-latitude="{{ $lcp->latitude }}" data-longitude="{{ $lcp->longitude }}" data-max-naps="{{ $lcp->max_naps }}" data-status="{{ strtolower($lcp->status) }}">
                    <td><strong>{{ $lcp->lcp_name }}</strong><small>{{ $lcp->naps_count }} connected NAPs</small></td><td>{{ $lcp->olt?->olt_name ?? 'Unassigned OLT' }}</td><td>{{ $lcp->frame }} / {{ $lcp->slot }} / {{ $lcp->port }}</td><td>{{ $lcp->address ?: '-' }}</td><td>{{ $lcp->naps_count }} / {{ $lcp->max_naps }}</td><td>{{ $lcp->latitude && $lcp->longitude ? $lcp->latitude.', '.$lcp->longitude : '-' }}</td><td><span class="pill {{ strtolower($lcp->status) === 'active' ? '' : 'inactive' }}">{{ ucfirst(strtolower($lcp->status)) }}</span></td>
                    <td><div class="row-actions"><button class="row-action edit-lcp" type="button">Edit</button><form method="POST" action="{{ route('lcps.destroy', $lcp) }}" onsubmit="return confirm('Move this LCP to archive?')">@csrf @method('DELETE')<button class="row-action delete" type="submit">Archive</button></form></div></td>
                </tr>
            @empty<tr><td colspan="8" class="empty">No LCPs yet. Add an LCP to connect it to an OLT.</td></tr>@endforelse
        </tbody></table></div></section>
    </div>
</main>
<dialog class="dialog" id="lcp-dialog"><form id="lcp-form" method="POST" action="{{ route('lcps.store') }}" data-update-url="{{ route('lcps.update', ['lcp' => '__ID__']) }}">@csrf<input type="hidden" name="_method" value="POST">
    <div class="dialog-head"><div><h2 id="dialog-title">Add new LCP</h2><p>Choose an available OLT port, then enter the LCP location and capacity.</p></div><button class="close" id="close-dialog" type="button" aria-label="Close">&times;</button></div>
    <div class="form-grid">
        <div class="field full"><label for="lcp-olt">Parent OLT *</label><select id="lcp-olt" name="olt" required>@forelse ($olts as $olt)<option value="{{ $olt->getKey() }}" data-frames="{{ $olt->total_frames }}" data-slots="{{ $olt->slots_per_frame }}" data-ports="{{ $olt->ports_per_slot }}">{{ $olt->olt_name }} · {{ $olt->location }}</option>@empty<option value="">No active OLT available</option>@endforelse</select></div>
        <div class="field full"><label for="lcp-name">LCP name *</label><input id="lcp-name" name="name" required maxlength="100" value="{{ old('name') }}" placeholder="e.g. Central LCP 01"></div>
        <div class="field full"><label>OLT port selection *</label><div class="form-grid" style="padding:0"><div class="field"><label for="lcp-frame">Frame</label><select id="lcp-frame" name="frame" required></select></div><div class="field"><label for="lcp-slot">Slot</label><select id="lcp-slot" name="slot" required></select></div><div class="field full"><label for="lcp-port">Port</label><select id="lcp-port" name="port" required></select></div></div><p class="help">Port numbering starts at 0. A port can be assigned to only one LCP.</p></div>
        <div class="field"><label for="lcp-location">Address</label><input id="lcp-location" name="location" maxlength="255" value="{{ old('location') }}" placeholder="Street, barangay, city"></div>
        <div class="field full"><label for="lcp-map-search">Choose location on map</label><input id="lcp-map-search" type="search" placeholder="Enter latitude, longitude (e.g. 6.9214, 122.0790)"><div id="lcp-picker-map" style="height:250px;border:1px solid #dce4ed;border-radius:9px;z-index:0"></div><p class="help">Click or drag the marker to set the LCP coordinates.</p></div>
        <div class="field"><label for="lcp-naps">Maximum NAPs *</label><input id="lcp-naps" name="naps" type="number" min="1" max="10000" value="{{ old('naps', 8) }}" required></div>
        <div class="field"><label for="lcp-latitude">Latitude</label><input id="lcp-latitude" name="latitude" type="number" min="-90" max="90" step="any" value="{{ old('latitude') }}" placeholder="6.9214"></div>
        <div class="field"><label for="lcp-longitude">Longitude</label><input id="lcp-longitude" name="longitude" type="number" min="-180" max="180" step="any" value="{{ old('longitude') }}" placeholder="122.0790"></div>
        <div class="field"><label for="lcp-status">Status</label><select id="lcp-status" name="status"><option value="ACTIVE">Active</option><option value="INACTIVE">Inactive</option></select></div>
    </div><div class="dialog-actions"><button class="secondary" id="cancel-dialog" type="button">Cancel</button><button class="primary" type="submit">Save LCP</button></div>
</form></dialog>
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
    const selects = { frame: document.getElementById('lcp-frame'), slot: document.getElementById('lcp-slot'), port: document.getElementById('lcp-port') };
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
    function fillOptions(select, count) {
        select.replaceChildren();
        for (let number = 0; number < count; number++) {
            const option = document.createElement('option');
            option.value = String(number);
            option.textContent = String(number);
            select.append(option);
        }
    }
    function updatePortOptions(selected = {}) {
        const option = parent.selectedOptions[0];
        if (!option?.value) return;
        fillOptions(selects.frame, Number(option.dataset.frames));
        fillOptions(selects.slot, Number(option.dataset.slots));
        fillOptions(selects.port, Number(option.dataset.ports));
        Object.entries(selected).forEach(([key, value]) => { if (value !== undefined) selects[key].value = String(value); });
    }
    function openForm(row = null) {
        form.reset();
        form.action = row ? form.dataset.updateUrl.replace('__ID__', row.dataset.id) : @js(route('lcps.store'));
        form.elements.namedItem('_method').value = row ? 'PUT' : 'POST';
        document.getElementById('dialog-title').textContent = row ? 'Edit LCP' : 'Add new LCP';
        if (row) parent.value = row.dataset.olt;
        updatePortOptions(row ? { frame: row.dataset.frame, slot: row.dataset.slot, port: row.dataset.port } : {});
        form.elements.namedItem('name').value = row?.dataset.name ?? '';
        form.elements.namedItem('location').value = row?.dataset.address ?? '';
        form.elements.namedItem('naps').value = row?.dataset.maxNaps ?? '8';
        form.elements.namedItem('latitude').value = row?.dataset.latitude ?? '';
        form.elements.namedItem('longitude').value = row?.dataset.longitude ?? '';
        form.elements.namedItem('status').value = row?.dataset.status === 'inactive' ? 'INACTIVE' : 'ACTIVE';
        dialog.showModal();
        showPickerMap();
    }
    parent.addEventListener('change', () => updatePortOptions());
    document.getElementById('lcp-map-search').addEventListener('change', (event) => {
        const coordinates = event.target.value.split(/[ ,]+/).map(Number);
        if (coordinates.length === 2 && coordinates.every(Number.isFinite) && Math.abs(coordinates[0]) <= 90 && Math.abs(coordinates[1]) <= 180) {
            pickerMap.setView(coordinates, 16);
            updateCoordinates({ lat: coordinates[0], lng: coordinates[1] });
        }
    });
    document.getElementById('open-create').addEventListener('click', () => openForm());
    document.querySelectorAll('.edit-lcp').forEach((button) => button.addEventListener('click', () => openForm(button.closest('tr'))));
    document.getElementById('close-dialog').addEventListener('click', () => dialog.close());
    document.getElementById('cancel-dialog').addEventListener('click', () => dialog.close());
    const search = document.getElementById('lcp-search');
    const status = document.getElementById('status-filter');
    function filterRows() {
        const query = search.value.toLowerCase().trim();
        document.querySelectorAll('#lcp-rows tr[data-id]').forEach((row) => {
            const matches = row.textContent.toLowerCase().includes(query) && (status.value === 'all' || row.dataset.status === status.value);
            row.hidden = !matches;
        });
    }
    search.addEventListener('input', filterRows);
    status.addEventListener('change', filterRows);
    @if ($errors->any()) openForm(); @endif
});
</script>
</body>
</html>
