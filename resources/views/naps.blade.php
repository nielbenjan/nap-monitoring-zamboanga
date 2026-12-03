<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d2b"><title>{{ config('app.name', 'NAP Monitoring') }} - NAP management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
    <style>
        :root{--ink:#172536;--muted:#8290a1;--line:#e5eaf0;--nav:#101d2b;--blue:#3978f6}*{box-sizing:border-box}body{margin:0;background:#f5f7fa;color:var(--ink);font:13px Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}a{color:inherit;text-decoration:none}button,input,select{font:inherit}button{cursor:pointer}
        .sidebar{position:fixed;inset:0 auto 0 0;z-index:10;display:flex;width:250px;flex-direction:column;padding:24px 15px 18px;background:var(--nav);color:white;transform:translateX(-100%);transition:transform .22s ease}body.sidebar-open .sidebar{transform:translateX(0)}.sidebar-backdrop{position:fixed;inset:0;z-index:9;display:none;border:0;background:#0b17266b}body.sidebar-open .sidebar-backdrop{display:block}.brand{display:flex;align-items:center;gap:11px;padding:0 10px 25px}.brand-mark{display:grid;width:37px;height:37px;place-items:center;border:1px solid #7ad9ba58;border-radius:12px;background:#1ca98021;color:#7bdabb;font-weight:800}.brand-copy{font-size:15px;font-weight:750}.brand-copy small{display:block;margin-top:3px;color:#9aa9b9;font-size:10px;font-weight:500}.workspace{display:flex;align-items:center;gap:10px;margin:1px 0 22px;padding:11px;border:1px solid #ffffff10;border-radius:10px;background:#ffffff08}.workspace-avatar{display:grid;width:33px;height:33px;place-items:center;border-radius:9px;background:#354968;color:#dbe7f5;font-size:11px;font-weight:750}.workspace-copy strong,.workspace-copy small{display:block}.workspace-copy strong{font-size:11px}.workspace-copy small{margin-top:4px;color:#9aa9b9;font-size:9px}.nav-label{padding:0 11px 8px;color:#708196;font-size:9px;font-weight:750;letter-spacing:.12em;text-transform:uppercase}.nav{display:grid;gap:4px}.nav a{display:flex;min-height:40px;align-items:center;gap:11px;padding:0 11px;border:1px solid transparent;border-radius:8px;color:#9aa9b9;font-size:11px}.nav a:hover{background:#ffffff0c;color:#fff}.nav a.active{border-color:#ffffff0d;background:#ffffff12;color:#fff;box-shadow:inset 2px 0 #5c98ff}.nav-separator{height:1px;margin:17px 8px;background:#ffffff12}.sidebar-spacer{flex:1}.sidebar-status{margin:0 8px 14px;padding:11px 9px;border:1px solid #ffffff10;border-radius:9px;color:#c5d2df;font-size:10px}
        .main{min-height:100vh}.topbar{position:sticky;top:0;z-index:8;display:flex;height:68px;align-items:center;justify-content:space-between;padding:0 28px;border-bottom:1px solid var(--line);background:#fffffff2;backdrop-filter:blur(12px)}.breadcrumb{display:flex;align-items:center;gap:10px;color:var(--muted);font-size:12px}.breadcrumb strong{color:#34465a}.menu-toggle{display:grid;width:36px;height:36px;place-items:center;border:1px solid #dce4ee;border-radius:10px;background:#fff;color:#40556e}.menu-toggle svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:1.8}.top-actions{display:flex;align-items:center;gap:10px}.user{display:flex;align-items:center;gap:8px;color:#516276;font-size:11px}.user-avatar{display:grid;width:32px;height:32px;place-items:center;border-radius:50%;background:#e9efff;color:#5378c8;font-weight:750}
        .content{width:min(1600px,100%);margin:auto;padding:28px clamp(16px,2.3vw,36px) 46px}.page-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:14px;margin-bottom:20px}.eyebrow{margin-bottom:7px;color:#5e7fd1;font-size:10px;font-weight:750;letter-spacing:.12em;text-transform:uppercase}.page-heading h1{margin:0;font-size:26px;letter-spacing:-.04em}.page-heading p{margin:7px 0 0;color:var(--muted);font-size:13px}.actions{display:flex;align-items:center;gap:9px}.primary,.secondary,.row-action{display:inline-flex;min-height:36px;align-items:center;justify-content:center;gap:7px;padding:0 12px;border:1px solid #dce4ed;border-radius:8px;background:white;color:#52647a;font-size:11px;font-weight:650}.primary{border-color:#326ee6;background:var(--blue);color:white}.notice{margin-bottom:14px;padding:12px 14px;border:1px solid #b8e2d2;border-radius:9px;background:#f1fbf6;color:#16865f}.errors{margin-bottom:14px;padding:12px 14px;border:1px solid #f0c4c8;border-radius:9px;background:#fff5f5;color:#ac3544}.filters,.card{border:1px solid #e2e8f0;border-radius:13px;background:white;box-shadow:0 5px 18px rgb(22 36 54 / 4%)}.filters{display:flex;align-items:center;gap:10px;margin-bottom:14px;padding:12px}.filters input,.filters select{height:37px;padding:0 10px;border:1px solid #dce4ed;border-radius:8px;background:#fff;color:#40546b}.filters input{width:min(370px,100%)}.result-count{margin-left:auto;color:var(--muted);font-size:11px}.card{overflow:hidden}.card-head{display:flex;align-items:center;justify-content:space-between;min-height:55px;padding:0 16px;border-bottom:1px solid #edf0f4}.card-head h2{margin:0;font-size:14px}.card-head span{color:#8794a3;font-size:11px}.table-wrap{overflow:auto}table{width:100%;min-width:900px;border-collapse:collapse;text-align:left}th{height:42px;padding:0 13px;background:#f8fafc;color:#6d7d91;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em}td{height:54px;padding:8px 13px;border-top:1px solid #edf0f4;color:#40546b;font-size:11px}td small{display:block;margin-top:4px;color:#93a0ae;font-size:10px}.pill{display:inline-flex;padding:5px 8px;border-radius:20px;background:#eaf7f1;color:#16865f;font-size:10px;font-weight:700}.pill.inactive{background:#f0f2f5;color:#738094}.row-actions{display:flex;gap:6px}.row-action{min-height:30px;padding:0 9px;font-size:10px}.row-action.delete{border-color:#f0d6da;color:#b43e4e}.empty{padding:46px 20px;color:#8794a3;text-align:center}.dialog{width:min(700px,calc(100% - 24px));max-height:90vh;padding:0;overflow:auto;border:1px solid #e2e8ef;border-radius:14px;background:#fff;color:var(--ink);box-shadow:0 24px 70px #101d2b3d}.dialog::backdrop{background:#0d1828a6;backdrop-filter:blur(3px)}.dialog-head{display:flex;justify-content:space-between;padding:18px 20px 14px;border-bottom:1px solid #edf0f4}.dialog-head h2{margin:0;font-size:16px}.dialog-head p{margin:5px 0 0;color:#8491a0;font-size:11px}.close{width:32px;height:32px;border:1px solid #e1e7ef;border-radius:8px;background:#fff;color:#52657b}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px;padding:18px 20px}.field{display:grid;gap:6px}.field.full{grid-column:1/-1}.field label{color:#53657a;font-size:11px;font-weight:650}.field input,.field select{width:100%;height:38px;padding:0 10px;border:1px solid #dce4ed;border-radius:8px;background:#fff;color:#34465b}.help{margin:0;color:#8794a3;font-size:10px;line-height:1.45}.dialog-actions{display:flex;justify-content:flex-end;gap:8px;padding:13px 20px 18px;border-top:1px solid #edf0f4}
        body.dark-mode{background:#101824;color:#e7edf6;color-scheme:dark}body.dark-mode .topbar,body.dark-mode .filters,body.dark-mode .card,body.dark-mode .dialog{border-color:#334154;background:#182332;color:#e7edf6}body.dark-mode .filters input,body.dark-mode .filters select,body.dark-mode .field input,body.dark-mode .field select{border-color:#334154;background:#131d2a;color:#dce5f1}body.dark-mode th{background:#131d2a;color:#c7d3e1}body.dark-mode td{border-color:#334154;color:#dce5f1}
        @media(max-width:680px){.topbar{height:58px;padding:0 12px}.content{padding:20px 12px 32px}.page-heading{align-items:flex-start;flex-direction:column}.actions{width:100%}.filters{align-items:stretch;flex-direction:column}.filters input,.filters select{width:100%}.result-count{margin:0}.user{display:none}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}}
    </style>
</head>
<body>
@include('components.workspace-sidebar')

<main class="main">
    <header class="topbar"><div class="breadcrumb"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 20 20"><path d="M3 5h14M3 10h14M3 15h14"/></svg></button>@if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">Workspace</a>@endif<span>/</span><strong>NAP management</strong></div><div class="top-actions"><span class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>{{ auth()->user()->name }}</span></div></header>
    <div class="content">
        <section class="page-heading"><div><div class="eyebrow">Network access layer</div><h1>Network Access Points</h1><p>Manage NAP capacity, subscriber ports, and parent LCP connections.</p></div><div class="actions"><button class="primary" id="open-create" type="button">Add NAP</button></div></section>
        @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="errors" role="alert"><strong>Please correct these fields:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <section class="filters"><input id="nap-search" type="search" placeholder="Search NAP, LCP, OLT, address..." aria-label="Search NAPs"><select id="status-filter" aria-label="Filter by status"><option value="all">All statuses</option><option value="active">Active</option><option value="inactive">Inactive</option></select><span class="result-count">{{ $naps->total() }} records</span></section>
        <section class="card"><div class="card-head"><h2>NAP inventory</h2><span>Usage from assigned subscribers</span></div><div class="table-wrap"><table><thead><tr><th>NAP</th><th>Parent LCP</th><th>OLT</th><th>LCP port</th><th>Subscriber ports</th><th>Address</th><th>Status</th><th>Actions</th></tr></thead><tbody id="nap-rows">
            @forelse ($naps as $nap)
                <tr data-id="{{ $nap->getKey() }}" data-lcp="{{ $nap->lcp_id }}" data-number="{{ $nap->nap_number }}" data-name="{{ $nap->nap_name }}" data-port="{{ $nap->lcp_port }}" data-capacity="{{ $nap->max_subscribers }}" data-address="{{ $nap->address }}" data-latitude="{{ $nap->latitude }}" data-longitude="{{ $nap->longitude }}" data-status="{{ strtolower($nap->status) }}">
                    <td><button class="entity-link" type="button" data-detail-url="{{ route('naps.details', $nap) }}">{{ $nap->nap_name }}</button><small>NAP #{{ $nap->nap_number }}</small></td><td>{{ $nap->lcp?->lcp_name ?? 'Unassigned LCP' }}</td><td>{{ $nap->lcp?->olt?->olt_name ?? '-' }}</td><td>{{ $nap->lcp_port }}</td><td>{{ $nap->subscribers_count }} / {{ $nap->max_subscribers }}</td><td>{{ $nap->address ?: '-' }}</td><td><span class="pill {{ strtolower($nap->status) === 'active' ? '' : 'inactive' }}">{{ ucfirst(strtolower($nap->status)) }}</span></td>
                    <td><div class="row-actions"><button class="row-action edit-nap" type="button">Edit</button><form method="POST" action="{{ route('naps.destroy', $nap) }}" onsubmit="return confirm('Move this NAP to archive?')">@csrf @method('DELETE')<button class="row-action delete" type="submit">Archive</button></form></div></td>
                </tr>
            @empty<tr><td colspan="8" class="empty">No NAPs have been added. Create an LCP before adding its NAPs.</td></tr>@endforelse
        </tbody></table></div></section>
    </div>
</main>
<dialog class="dialog" id="nap-dialog"><form id="nap-form" method="POST" action="{{ route('naps.store') }}" data-update-url="{{ route('naps.update', ['nap' => '__ID__']) }}">@csrf<input type="hidden" name="_method" value="POST">
    <div class="dialog-head"><div><h2 id="dialog-title">Add new NAP</h2><p>Connect the NAP to an available LCP port and set its subscriber capacity.</p></div><button class="close" id="close-dialog" type="button" aria-label="Close">&times;</button></div>
    <div class="form-grid">
        <div class="field full"><label for="nap-lcp">Parent LCP *</label><select id="nap-lcp" name="lcp_id" required>@forelse ($lcps as $lcp)<option value="{{ $lcp->getKey() }}" data-capacity="{{ $lcp->max_naps }}" data-ports="{{ $lcp->naps->map(fn ($nap) => $nap->lcp_port.':'.$nap->getKey())->implode(';') }}" data-next-number="{{ $lcp->naps->max('nap_number') + 1 }}">{{ $lcp->lcp_name }} · {{ $lcp->olt?->olt_name ?? 'OLT' }}</option>@empty<option value="">No active LCP available</option>@endforelse</select></div>
        <div class="field"><label for="nap-port">LCP port number *</label><select id="nap-port" name="lcp_port" required></select><p class="help">NAP port numbers start at 0.</p></div>
        <div class="field"><label for="nap-number">NAP number *</label><input id="nap-number" name="nap_number" type="number" min="1" required></div>
        <div class="field full"><label for="nap-name">NAP name *</label><input id="nap-name" name="nap_name" maxlength="100" required placeholder="e.g. Tetuan NAP 01"></div>
        <div class="field"><label for="nap-capacity">Subscriber port capacity</label><input id="nap-capacity" type="text" readonly><p class="help">Derived from the parent LCP: 4-port LCPs provide 16 subscriber ports; 8-port LCPs provide 8.</p></div>
        <div class="field"><label for="nap-status">Status</label><select id="nap-status" name="status"><option value="ACTIVE">Active</option><option value="INACTIVE">Inactive</option></select></div>
        <div class="field full"><label for="nap-address">Address</label><input id="nap-address" name="address" maxlength="255" placeholder="Street, barangay, city"></div>
        <div class="field full"><label for="nap-map-search">Choose location on map</label><input id="nap-map-search" type="search" placeholder="Enter latitude, longitude (e.g. 6.9214, 122.0790)"><div id="nap-picker-map" style="height:250px;border:1px solid #dce4ed;border-radius:9px;z-index:0"></div><p class="help">Click or drag the marker to set the NAP coordinates.</p></div>
        <div class="field"><label for="nap-latitude">Latitude</label><input id="nap-latitude" name="latitude" type="number" min="-90" max="90" step="any" placeholder="6.9214"></div>
        <div class="field"><label for="nap-longitude">Longitude</label><input id="nap-longitude" name="longitude" type="number" min="-180" max="180" step="any" placeholder="122.0790"></div>
    </div><div class="dialog-actions"><button class="secondary" id="cancel-dialog" type="button">Cancel</button><button class="primary" type="submit">Save NAP</button></div>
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

    const dialog = document.getElementById('nap-dialog');
    const form = document.getElementById('nap-form');
    const parent = document.getElementById('nap-lcp');
    const allLcpOptions = Array.from(parent.options).map((option) => option.cloneNode(true));
    const port = document.getElementById('nap-port');
    const number = document.getElementById('nap-number');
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
            pickerMap = L.map('nap-picker-map').setView(center, 14);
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
    function assignedNapPorts(lcpOption, napId = null) {
        return (lcpOption.dataset.ports || '')
            .split(';')
            .filter(Boolean)
            .map((assignment) => assignment.split(':'))
            .filter(([, assignedNapId]) => assignedNapId !== String(napId ?? ''));
    }

    function refreshLcpOptions(currentLcpId = null, currentNapId = null) {
        const availableLcps = allLcpOptions.filter((option) => option.value && Number(option.dataset.capacity) > assignedNapPorts(option, currentNapId).length);
        parent.replaceChildren(...availableLcps.map((option) => option.cloneNode(true)));
        parent.disabled = availableLcps.length === 0;

        if (availableLcps.length === 0) {
            const emptyOption = document.createElement('option');
            emptyOption.value = '';
            emptyOption.textContent = 'No LCP ports available';
            parent.append(emptyOption);
            return;
        }

        if (availableLcps.some((option) => option.value === String(currentLcpId))) parent.value = String(currentLcpId);
    }

    let editingNapId = null;
    function fillPorts(selected = null, napId = editingNapId) {
        const option = parent.selectedOptions[0];
        if (!option?.value) {
            port.replaceChildren();
            port.disabled = true;
            return;
        }

        const usedPorts = new Set(assignedNapPorts(option, napId).map(([usedPort]) => Number(usedPort)));
        const availablePorts = Array.from({ length: Number(option.dataset.capacity) }, (_, value) => value)
            .filter((value) => !usedPorts.has(value));
        port.replaceChildren();
        port.disabled = availablePorts.length === 0;
        if (availablePorts.length === 0) {
            const emptyOption = document.createElement('option');
            emptyOption.value = '';
            emptyOption.textContent = 'No LCP ports available';
            port.append(emptyOption);
        } else {
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Select an available port';
            placeholder.disabled = true;
            placeholder.selected = true;
            port.append(placeholder);

            availablePorts.forEach((value) => {
                const item = document.createElement('option');
                item.value = String(value);
                item.textContent = 'NAP port '+value;
                port.append(item);
            });
            if (availablePorts.includes(Number(selected))) port.value = String(selected);
        }

        document.getElementById('nap-capacity').value = Number(option.dataset.capacity) === 4 ? '16 subscriber ports' : '8 subscriber ports';
        number.value = option.dataset.nextNumber || '1';
    }
    function openForm(row = null) {
        form.reset();
        form.action = row ? form.dataset.updateUrl.replace('__ID__', row.dataset.id) : @js(route('naps.store'));
        form.elements.namedItem('_method').value = row ? 'PUT' : 'POST';
        editingNapId = row?.dataset.id ?? null;
        refreshLcpOptions(row?.dataset.lcp ?? null, editingNapId);
        document.getElementById('dialog-title').textContent = row ? 'Edit NAP' : 'Add new NAP';
        if (row) parent.value = row.dataset.lcp;
        fillPorts(row ? row.dataset.port : null);
        number.value = row?.dataset.number ?? number.value;
        form.elements.namedItem('nap_name').value = row?.dataset.name ?? '';
        form.elements.namedItem('address').value = row?.dataset.address ?? '';
        form.elements.namedItem('latitude').value = row?.dataset.latitude ?? '';
        form.elements.namedItem('longitude').value = row?.dataset.longitude ?? '';
        form.elements.namedItem('status').value = row?.dataset.status === 'inactive' ? 'INACTIVE' : 'ACTIVE';
        dialog.showModal();
        showPickerMap();
    }
    parent.addEventListener('change', () => fillPorts(null, editingNapId));
    document.getElementById('nap-map-search').addEventListener('change', (event) => {
        const coordinates = event.target.value.split(/[ ,]+/).map(Number);
        if (coordinates.length === 2 && coordinates.every(Number.isFinite) && Math.abs(coordinates[0]) <= 90 && Math.abs(coordinates[1]) <= 180) {
            pickerMap.setView(coordinates, 16);
            updateCoordinates({ lat: coordinates[0], lng: coordinates[1] });
        }
    });
    document.getElementById('open-create').addEventListener('click', () => openForm());
    document.querySelectorAll('.edit-nap').forEach((button) => button.addEventListener('click', () => openForm(button.closest('tr'))));
    document.getElementById('close-dialog').addEventListener('click', () => dialog.close());
    document.getElementById('cancel-dialog').addEventListener('click', () => dialog.close());
    const search = document.getElementById('nap-search');
    const status = document.getElementById('status-filter');
    function filterRows() {
        const query = search.value.toLowerCase().trim();
        document.querySelectorAll('#nap-rows tr[data-id]').forEach((row) => {
            row.hidden = !row.textContent.toLowerCase().includes(query) || (status.value !== 'all' && row.dataset.status !== status.value);
        });
    }
    search.addEventListener('input', filterRows);
    status.addEventListener('change', filterRows);
    @if ($errors->any()) openForm(); @endif
});
</script>
</body>
</html>
