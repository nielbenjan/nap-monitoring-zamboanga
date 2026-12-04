<div>
    <!-- The biggest battle is the war against ignorance. - Mustafa Kemal Atatürk -->
</div>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add modem - {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        :root{--ink:#172536;--muted:#718198;--line:#e4eaf2;--blue:#3978f6;--canvas:#f4f7fb}*{box-sizing:border-box}body{margin:0;background:var(--canvas);color:var(--ink);font:13px Inter,ui-sans-serif,system-ui,sans-serif;-webkit-font-smoothing:antialiased}a{color:inherit;text-decoration:none}button,input,select,textarea{font:inherit}button{cursor:pointer}.layout{min-height:100vh}.topbar{position:sticky;top:0;z-index:4;display:flex;justify-content:space-between;align-items:center;height:62px;padding:0 24px;background:#ffffffed;border-bottom:1px solid var(--line);backdrop-filter:blur(12px)}.crumb,.top-actions{display:flex;align-items:center;gap:11px}.crumb{color:var(--muted)}.crumb strong{color:var(--ink)}.menu-toggle{display:grid;width:36px;height:36px;place-items:center;border:1px solid var(--line);border-radius:8px;background:#fff;color:#40556e}.top-actions{gap:14px}.user{display:grid;gap:2px;color:var(--ink);font-size:11px}.user small{color:var(--muted);font-size:10px}.header-signout button,.button{display:inline-flex;min-height:36px;align-items:center;justify-content:center;gap:7px;padding:0 12px;border:1px solid var(--line);border-radius:8px;background:#fff;color:var(--ink);font-size:11px;font-weight:650}.button.primary{border-color:var(--blue);background:var(--blue);color:#fff}.button.secondary{border-color:#12b8d9;background:#12b8d9;color:#fff}.button.cancel{background:#697789;color:#fff}.content{width:min(1600px,100%);margin:auto;padding:25px clamp(16px,2.2vw,32px) 48px}.heading{margin-bottom:18px}.eyebrow{color:var(--blue);font-size:9px;font-weight:750;letter-spacing:.12em;text-transform:uppercase}.heading h1{margin:6px 0 4px;font-size:25px;letter-spacing:-.035em}.heading p{margin:0;color:var(--muted);font-size:12px}.columns{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(360px,1fr);gap:14px;align-items:start}.card{overflow:hidden;border:1px solid var(--line);border-radius:11px;background:#fff;box-shadow:0 4px 16px #17253608}.card-head{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:14px 16px;border-bottom:1px solid var(--line)}.card-head h2{display:flex;align-items:center;gap:8px;margin:0;font-size:12px}.card-head h2 i{display:grid;width:21px;height:21px;place-items:center;border-radius:6px;background:#edf4ff;color:var(--blue);font-style:normal}.card-head span{color:var(--muted);font-size:10px}.form-body{padding:15px 16px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:11px 12px}.field{display:grid;gap:5px;min-width:0}.field label{color:#52637a;font-size:10px;font-weight:700}.required{color:#dc4d5d}.field input,.field select,.field textarea{width:100%;min-height:36px;padding:8px 10px;border:1px solid #dce4ee;border-radius:7px;background:#fff;color:var(--ink);font-size:11px}.field textarea{min-height:62px;resize:vertical}.field input:focus,.field select:focus,.field textarea:focus{outline:3px solid #3978f61c;border-color:var(--blue)}.field small{color:var(--muted);font-size:9px}.wide{grid-column:1/-1}.form-actions{display:flex;justify-content:flex-end;flex-wrap:wrap;gap:7px;margin-top:14px;padding-top:12px;border-top:1px solid #edf1f6}.form-actions .left{margin-right:auto}.flash,.errors{margin-bottom:14px;padding:11px 13px;border-radius:8px;font-size:11px}.flash{border:1px solid #bee9d8;background:#effbf5;color:#117a59}.errors{border:1px solid #ffd1d6;background:#fff4f5;color:#ac3344}.today-list{padding:13px 15px}.today-date{display:flex;align-items:center;gap:6px;color:var(--muted);font-size:10px}.today-date strong{color:#40536b}.today-modem{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:8px;align-items:center;padding:11px 2px;border-bottom:1px solid #edf1f6}.today-modem:last-child{border-bottom:0}.today-modem strong{display:block;overflow:hidden;color:#26384f;font-size:10px;text-overflow:ellipsis}.today-modem small{display:block;margin-top:3px;color:var(--muted);font-size:9px}.badge{display:inline-flex;align-items:center;padding:4px 8px;border-radius:99px;background:#eef3fb;color:#50627a;font-size:9px;font-weight:700}.badge.available{background:#e7f8f1;color:#11835f}.badge.in-use{background:#fff5df;color:#a8760c}.badge.damaged{background:#fff0f0;color:#bf4651}.empty{display:grid;justify-items:center;gap:7px;padding:36px 14px;text-align:center}.empty-icon{display:grid;width:35px;height:35px;place-items:center;border-radius:50%;background:#e7f8f1;color:#15956a;font-size:18px}.empty strong{font-size:11px}.empty span{color:var(--muted);font-size:9px}.today-footer{padding:11px 15px;border-top:1px solid var(--line);color:var(--muted);font-size:9px}body.dark-mode{background:#101824;color:#e7edf6}body.dark-mode .topbar,body.dark-mode .card{border-color:#334154;background:#182332;color:#e7edf6}body.dark-mode .heading h1,body.dark-mode .card-head h2,body.dark-mode .today-modem strong{color:#e7edf6}body.dark-mode :is(.field input,.field select,.field textarea,.header-signout button,.menu-toggle){border-color:#334154;background:#131d2a;color:#dce5f1}@media(max-width:930px){.columns{grid-template-columns:1fr}.columns .right-column{grid-row:2}}@media(max-width:680px){.topbar{height:58px;padding:0 12px}.content{padding:19px 12px 34px}.columns{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}.wide{grid-column:auto}.form-actions{justify-content:stretch}.form-actions .button{flex:1}.form-actions .left{flex-basis:100%;margin:0}.user{display:none}}
        .today-filters{display:grid;grid-template-columns:minmax(0,1fr) 150px;gap:8px;padding:10px 13px;border-bottom:1px solid var(--line)}.today-filters input,.today-filters select{height:32px;min-width:0;padding:0 9px;border:1px solid #dce4ee;border-radius:6px;background:#fff;color:#40536b;font-size:10px}.today-list[hidden]{display:none}body.dark-mode:has(.app-sidebar) :is(.today-filters input,.today-filters select){border-color:#334154;background:#131d2a;color:#dce5f1}@media(max-width:680px){.today-filters{grid-template-columns:1fr}}
        .package-chooser{position:relative}.package-chooser summary{display:flex;min-height:36px;align-items:center;justify-content:space-between;padding:0 10px;border:1px solid #dce4ee;border-radius:7px;background:#fff;color:#40536b;font-size:11px;cursor:pointer;list-style:none}.package-chooser summary::-webkit-details-marker{display:none}.package-chooser summary::after{content:'▾';color:#718198}.package-choices{position:absolute;top:calc(100% + 4px);left:0;right:0;z-index:8;display:grid;max-height:220px;overflow:auto;padding:5px;border:1px solid #dce4ee;border-radius:7px;background:#fff;box-shadow:0 10px 24px #17253620}.package-choices label{display:flex;align-items:center;gap:8px;padding:8px 7px;border-radius:5px;color:#40536b;font-size:10px;cursor:pointer}.package-choices label:hover{background:#f2f6fc}.package-choices input{width:14px;height:14px;min-height:14px;margin:0;padding:0;accent-color:#3978f6}.package-chooser[open] summary{border-color:var(--blue)}body.dark-mode .package-chooser summary,body.dark-mode .package-choices{border-color:#334154;background:#131d2a;color:#dce5f1}body.dark-mode .package-choices label{color:#dce5f1}
    </style>
</head>
<body>
<div class="layout">
    @include('components.workspace-sidebar')
    <main class="main">
        <header class="topbar"><div class="crumb"><button class="menu-toggle" id="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">&#9776;</button>@if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">Workspace</a>@endif<span>/</span><a href="{{ route('modems.index') }}">Modem inventory</a><span>/</span><strong>Add modem</strong></div><div class="top-actions"><span class="user"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role_label }}</small></span><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form></div></header>
        <div class="content">
            @if (session('success'))<div class="flash">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif
            <section class="heading"><span class="eyebrow">Equipment management</span><h1>Add new modem</h1><p>Register a modem in inventory. Available modems can be assigned to subscribers.</p></section>
            <div class="columns">
                <section class="card">
                    <div class="card-head"><h2><i>＋</i> Add modem to inventory</h2><a href="{{ route('modems.index') }}"><span>View inventory →</span></a></div>
                    <form class="form-body" method="POST" action="{{ route('modems.store') }}">
                        @csrf
                        <div class="form-grid">
                            <div class="field"><label for="serial-number">Serial number <span class="required">*</span></label><input id="serial-number" name="serial_number" value="{{ old('serial_number') }}" placeholder="e.g., SN123456789" maxlength="50" required autofocus></div>
                            <div class="field"><label for="mac-address">MAC address</label><input id="mac-address" name="mac_address" value="{{ old('mac_address') }}" placeholder="e.g., AA:BB:CC:DD:EE:FF" maxlength="17"><small>Format: AA:BB:CC:DD:EE:FF</small></div>
                            <div class="field"><label for="model">Model <span class="required">*</span></label><input id="model" name="model" value="{{ old('model') }}" placeholder="e.g., Skyworth SK-D746" maxlength="100" required></div>
                            <div class="field"><label for="ip-address">IP address</label><input id="ip-address" name="ip_address" value="{{ old('ip_address') }}" placeholder="e.g., 192.168.1.100" maxlength="45"></div>
                            <div class="field"><label for="status">Status <span class="required">*</span></label><select id="status" name="status" required><option value="Available" @selected(old('status', 'Available') === 'Available')>Available</option><option value="Damage" @selected(old('status') === 'Damage')>Damage</option><option value="Repair" @selected(old('status') === 'Repair')>Repair</option><option value="POD" @selected(old('status') === 'POD')>POD</option></select><small>Assignment changes status to In Use automatically.</small></div>
                            <div class="field"><label for="current-location">Location</label><input id="current-location" name="current_location" value="{{ old('current_location') }}" placeholder="Warehouse" maxlength="255"></div>
                            <div class="field wide"><label>Packages available for this modem <span class="required">*</span></label><details class="package-chooser"><summary><span id="package-selection-label">Choose compatible packages</span></summary><div class="package-choices">@foreach ($packages as $package)<label><input type="checkbox" name="package_ids[]" value="{{ $package->getKey() }}" @checked(in_array($package->getKey(), old('package_ids', []), true))><span>{{ $package->name }} · {{ $package->speed }} · ₱{{ number_format((float) $package->price, 2) }}</span></label>@endforeach</div></details><small>Subscribers will only see these packages after selecting this modem. Choose at least one for an available modem.</small></div>
                            <div class="field wide"><label for="notes">Notes</label><textarea id="notes" name="notes" maxlength="5000" placeholder="Additional information about this modem...">{{ old('notes') }}</textarea></div>
                        </div>
                        <div class="form-actions"><a class="button cancel left" href="{{ route('modems.index') }}">← Cancel</a><button class="button secondary" type="submit" name="save_action" value="another">＋ Save &amp; add another</button><button class="button primary" type="submit" name="save_action" value="list">▣ Save &amp; go to list</button></div>
                    </form>
                </section>
                <section class="card right-column">
                    <div class="card-head"><h2><i>↻</i> Today’s added modems</h2><span>Today, {{ now()->format('F j, Y') }}</span></div>
                    <div class="today-filters"><input id="today-search" type="search" placeholder="Search today's modems..." aria-label="Search today's modems"><select id="today-status" aria-label="Filter today's modems"><option value="all">All statuses</option><option value="Available">Available</option><option value="In Use">In Use</option><option value="Damage">Damage</option><option value="Repair">Repair</option><option value="POD">POD</option></select></div>
                    @forelse ($todayModems as $modem)
                        <div class="today-list"><div class="today-modem" data-status="{{ $modem->status }}" data-search="{{ strtolower($modem->serial_number.' '.$modem->model.' '.$modem->current_location.' '.$modem->packages->pluck('name')->implode(' ')) }}"><div><strong>{{ $modem->serial_number }}</strong><small>{{ $modem->model }} · {{ $modem->current_location ?: 'Location not set' }}</small><small>Packages: {{ $modem->packages->pluck('name')->implode(', ') ?: 'None configured' }}</small></div><span class="badge {{ str($modem->status)->slug() }}">{{ in_array($modem->status, ['Damage', 'Repair'], true) ? 'Damage / Repair' : $modem->status }}</span></div></div>
                    @empty
                        <div class="empty"><i class="empty-icon">✓</i><strong>No modems added today</strong><span>Start adding modems above.<br>Today: {{ now()->format('F j, Y') }}</span></div>
                    @endforelse
                    @if ($todayModems->isNotEmpty())<div class="today-footer">Showing the latest {{ $todayModems->count() }} modem records added today.</div>@endif
                </section>
            </div>
        </div>
    </main>
</div>
<script>
    const menu = document.getElementById('menu-toggle');
    const closeMenu = () => { document.body.classList.remove('sidebar-open'); menu.setAttribute('aria-expanded', 'false'); };
    menu.addEventListener('click', () => { const opened = document.body.classList.toggle('sidebar-open'); menu.setAttribute('aria-expanded', String(opened)); });
    document.querySelector('.workspace-sidebar-backdrop').addEventListener('click', closeMenu);
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });
    const updateTodayModems = () => {
        const search = document.getElementById('today-search').value.trim().toLowerCase();
        const status = document.getElementById('today-status').value;
        document.querySelectorAll('.today-modem').forEach((row) => {
            row.closest('.today-list').hidden = !(row.dataset.search.includes(search) && (status === 'all' || row.dataset.status === status));
        });
    };
    document.getElementById('today-search').addEventListener('input', updateTodayModems);
    document.getElementById('today-status').addEventListener('change', updateTodayModems);
    const packageChecks = Array.from(document.querySelectorAll('.package-choices input'));
    const packageLabel = document.getElementById('package-selection-label');
    const updatePackageLabel = () => {
        const selectedCount = packageChecks.filter((checkbox) => checkbox.checked).length;
        packageLabel.textContent = selectedCount ? `${selectedCount} package${selectedCount === 1 ? '' : 's'} selected` : 'Choose compatible packages';
    };
    packageChecks.forEach((checkbox) => checkbox.addEventListener('change', updatePackageLabel));
    updatePackageLabel();
</script>
@include('components.account-menu')
@include('components.view-controls')
</body>
</html>
