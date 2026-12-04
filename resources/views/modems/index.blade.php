<div>
    <!-- Simplicity is the consequence of refined emotions. - Jean D'Alembert -->
</div>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modem inventory - {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        :root{--ink:#172536;--muted:#718198;--line:#e4eaf2;--blue:#3978f6;--canvas:#f4f7fb}*{box-sizing:border-box}body{margin:0;background:var(--canvas);color:var(--ink);font:13px Inter,ui-sans-serif,system-ui,sans-serif;-webkit-font-smoothing:antialiased}a{color:inherit;text-decoration:none}button,input,select{font:inherit}button{cursor:pointer}.layout{min-height:100vh}.topbar{position:sticky;top:0;z-index:4;display:flex;justify-content:space-between;align-items:center;height:62px;padding:0 24px;background:#ffffffed;border-bottom:1px solid var(--line);backdrop-filter:blur(12px)}.crumb,.top-actions{display:flex;align-items:center;gap:11px}.crumb{color:var(--muted)}.crumb strong{color:var(--ink)}.menu-toggle{display:grid;width:36px;height:36px;place-items:center;border:1px solid var(--line);border-radius:8px;background:#fff;color:#40556e}.top-actions{gap:14px}.user{display:grid;gap:2px;color:var(--ink);font-size:11px}.user small{color:var(--muted);font-size:10px}.header-signout button,.button{display:inline-flex;min-height:36px;align-items:center;justify-content:center;gap:7px;padding:0 12px;border:1px solid var(--line);border-radius:8px;background:#fff;color:var(--ink);font-size:11px;font-weight:650}.button.primary{border-color:var(--blue);background:var(--blue);color:#fff}.button.danger{color:#bf4651}.content{width:min(1600px,100%);margin:auto;padding:25px clamp(16px,2.2vw,32px) 48px}.heading{display:flex;justify-content:space-between;align-items:flex-end;gap:18px;margin-bottom:20px}.eyebrow{color:var(--blue);font-size:9px;font-weight:750;letter-spacing:.12em;text-transform:uppercase}.heading h1{margin:6px 0 4px;font-size:25px;letter-spacing:-.035em}.heading p{margin:0;color:var(--muted);font-size:12px}.stats{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:11px;margin-bottom:17px}.stat{display:flex;min-height:84px;align-items:center;justify-content:space-between;padding:14px 16px;border:1px solid var(--line);border-radius:11px;background:#fff;box-shadow:0 4px 16px #17253608}.stat small{display:block;color:var(--muted);font-size:10px}.stat strong{display:block;margin:5px 0 2px;font-size:20px;letter-spacing:-.04em}.stat span{color:var(--muted);font-size:9px}.stat-icon{display:grid;width:34px;height:34px;place-items:center;border-radius:10px;background:#eff4ff;color:#477bea;font-size:17px}.stat.green .stat-icon{background:#e9f8f1;color:#11835f}.stat.amber .stat-icon{background:#fff5df;color:#bb8417}.stat.red .stat-icon{background:#fff0f0;color:#c44552}.stat.gray .stat-icon{background:#edf0f4;color:#718198}.card{overflow:hidden;border:1px solid var(--line);border-radius:11px;background:#fff;box-shadow:0 4px 16px #17253608}.card-head{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:15px 17px;border-bottom:1px solid var(--line)}.card-head h2{margin:0;font-size:13px}.card-head span{color:var(--muted);font-size:10px}.filters{display:grid;grid-template-columns:minmax(220px,1fr) 190px 120px auto auto;gap:9px;padding:13px 16px;border-bottom:1px solid var(--line);background:#fbfcfe}.filters input,.filters select{height:36px;min-width:0;padding:0 10px;border:1px solid #dce4ee;border-radius:7px;background:#fff;color:#34465b;font-size:11px}.check{display:flex;align-items:center;gap:6px;color:#52637a;font-size:10px}.table-wrap{overflow:auto}table{width:100%;min-width:900px;border-collapse:collapse;text-align:left}th,td{padding:11px 13px;border-bottom:1px solid #edf1f6;font-size:11px}th{background:#f7f9fc;color:#6d7d91;font-size:9px;letter-spacing:.06em;text-transform:uppercase;white-space:nowrap}td{color:#40536b}td small{display:block;margin-top:3px;color:#8290a1;font-size:9px}.badge{display:inline-flex;align-items:center;padding:4px 8px;border-radius:99px;background:#eef3fb;color:#50627a;font-size:9px;font-weight:700}.badge.available{background:#e7f8f1;color:#11835f}.badge.in-use{background:#fff5df;color:#a8760c}.badge.damaged{background:#fff0f0;color:#bf4651}.actions{display:flex;align-items:center;gap:6px}.actions .button{min-height:29px;padding:0 9px;font-size:10px}.flash,.errors{margin-bottom:14px;padding:11px 13px;border-radius:8px;font-size:11px}.flash{border:1px solid #bee9d8;background:#effbf5;color:#117a59}.errors{border:1px solid #ffd1d6;background:#fff4f5;color:#ac3344}.empty{padding:35px;text-align:center;color:var(--muted);font-size:11px}.pagination-wrap{display:flex;justify-content:flex-end;padding:12px 16px}.pagination-wrap nav{display:flex;gap:5px}.pagination-wrap a,.pagination-wrap span[aria-current],.pagination-wrap span[aria-disabled]{display:grid;min-width:30px;height:30px;place-items:center;padding:0 8px;border:1px solid var(--line);border-radius:7px;background:#fff;color:var(--ink);font-size:10px;text-decoration:none}.pagination-wrap span[aria-current]{border-color:var(--blue);background:var(--blue);color:#fff}.pagination-wrap span[aria-disabled]{color:#a4afbd}.archived-note{margin:12px 16px;padding:10px 12px;border-radius:7px;background:#fff8e8;color:#8a681d;font-size:10px}body.dark-mode{background:#101824;color:#e7edf6}body.dark-mode .topbar,body.dark-mode .card,body.dark-mode .stat{border-color:#334154;background:#182332;color:#e7edf6}body.dark-mode .content,body.dark-mode .heading h1,body.dark-mode .card-head h2{color:#e7edf6}body.dark-mode th{background:#131d2a;color:#a8b5c5}body.dark-mode td{border-color:#334154;color:#dce5f1}body.dark-mode :is(.filters,.filters input,.filters select,.button,.header-signout button,.menu-toggle){border-color:#334154;background:#131d2a;color:#dce5f1}@media(max-width:1050px){.stats{grid-template-columns:repeat(3,minmax(0,1fr))}.filters{grid-template-columns:minmax(200px,1fr) 160px auto}.filters input[type=search]{grid-column:1/3}}@media(max-width:680px){.topbar{height:58px;padding:0 12px}.content{padding:19px 12px 34px}.heading{align-items:flex-start;flex-direction:column}.stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.stat{min-height:74px;padding:10px}.stat strong{font-size:17px}.filters{grid-template-columns:1fr 1fr}.filters input[type=search]{grid-column:1/-1}.filters .check{grid-column:1/-1}.user{display:none}}
    </style>
</head>
<body>
<div class="layout">
    @include('components.workspace-sidebar')
    <main class="main">
        <header class="topbar"><div class="crumb"><button class="menu-toggle" id="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">&#9776;</button>@if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">Workspace</a>@endif<span>/</span><strong>Modem inventory</strong></div><div class="top-actions"><span class="user"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role_label }}</small></span><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form></div></header>
        <div class="content">
            @if (session('success'))<div class="flash">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif
            <section class="heading"><div><span class="eyebrow">Equipment management</span><h1>Modem inventory</h1><p>Track modem details, availability, and subscriber assignments.</p></div><a class="button primary" href="{{ route('modems.create') }}">＋ Add modem</a></section>
            <section class="stats" aria-label="Modem inventory totals">
                <article class="stat"><div><small>Total modems</small><strong>{{ number_format($totals['total']) }}</strong><span>Active inventory</span></div><i class="stat-icon">⌁</i></article>
                <article class="stat green"><div><small>Available</small><strong>{{ number_format($totals['available']) }}</strong><span>Ready for assignment</span></div><i class="stat-icon">✓</i></article>
                <article class="stat amber"><div><small>In use</small><strong>{{ number_format($totals['in_use']) }}</strong><span>Assigned to subscribers</span></div><i class="stat-icon">●</i></article>
                <article class="stat red"><div><small>Damage / repair</small><strong>{{ number_format($totals['damaged']) }}</strong><span>Unavailable for assignment</span></div><i class="stat-icon">⚒</i></article>
                <article class="stat gray"><div><small>Deleted</small><strong>{{ number_format($totals['deleted']) }}</strong><span>Soft deleted</span></div><i class="stat-icon">▣</i></article>
                <article class="stat"><div><small>All records</small><strong>{{ number_format($totals['all']) }}</strong><span>Including deleted</span></div><i class="stat-icon">▤</i></article>
            </section>
            <section class="card">
                <div class="card-head"><h2>{{ $showDeleted ? 'Archived modems' : 'Modem inventory' }}</h2><span>Showing {{ $modems->firstItem() ?? 0 }}–{{ $modems->lastItem() ?? 0 }} of {{ number_format($modems->total()) }} records</span></div>
                <form class="filters" method="GET" action="{{ route('modems.index') }}">
                    <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="Search serial, model, MAC, location, or subscriber" aria-label="Search modems">
                    <select name="status" aria-label="Filter by status"><option value="all">All statuses</option>@foreach (['Available', 'In Use', 'Damage', 'Repair', 'POD'] as $status)<option value="{{ $status }}" @selected($filters['status'] === $status)>{{ in_array($status, ['Damage', 'Repair'], true) ? 'Damage / Repair - '.$status : $status }}</option>@endforeach</select>
                    <select name="per_page" aria-label="Rows per page">@foreach ([10, 25, 50] as $pageSize)<option value="{{ $pageSize }}" @selected($filters['per_page'] === $pageSize)>{{ $pageSize }} per page</option>@endforeach</select>
                    <label class="check"><input type="checkbox" name="trash" value="1" @checked($showDeleted)> Show deleted modems</label>
                    <button class="button" type="submit">Apply</button>
                </form>
                @if ($showDeleted)<p class="archived-note">Archived records are retained for audit. @if (auth()->user()->role === 'ADMIN') Restore them from <a href="{{ route('archive.index', ['type' => 'modems']) }}"><strong>Archived</strong></a>. @else Contact an administrator if a modem needs to be restored. @endif</p>@endif
                <div class="table-wrap"><table><thead><tr><th>Serial number</th><th>Model</th><th>MAC address</th><th>Status</th><th>Location</th><th>Assigned to</th><th>Latest activity</th><th>Actions</th></tr></thead><tbody>
                    @forelse ($modems as $modem)
                        <tr data-id="{{ $modem->getKey() }}" data-serial="{{ $modem->serial_number }}" data-model="{{ $modem->model }}" data-mac="{{ $modem->mac_address }}" data-ip="{{ $modem->ip_address }}" data-status="{{ $modem->status }}" data-location="{{ $modem->current_location }}" data-notes="{{ $modem->notes }}" data-assigned="{{ $modem->assigned_subscribers_count > 0 ? '1' : '0' }}">
                            <td><strong>{{ $modem->serial_number ?: 'No serial number' }}</strong></td><td>{{ $modem->model ?: '—' }}</td><td>{{ $modem->mac_address ?: '—' }}<small>{{ $modem->ip_address ?: '' }}</small></td>
                            <td><span class="badge {{ str($modem->status)->slug() }}">{{ in_array($modem->status, ['Damage', 'Repair'], true) ? 'Damage / Repair' : $modem->status }}</span></td><td>{{ $modem->current_location ?: '—' }}</td>
                            <td>@forelse ($modem->assignments as $assignment)<span class="badge">{{ $assignment->subscriber?->subscriber_name ?? 'Archived subscriber' }}</span>@empty<span class="muted">—</span>@endforelse</td>
                            <td>{{ $modem->updated_at?->format('Y-m-d H:i') ?? '—' }}<small>{{ $modem->trashed() ? 'Archived '.$modem->deleted_at?->format('Y-m-d H:i') : 'Last updated' }}</small></td>
                            <td><div class="actions">@if (! $showDeleted)<button class="button edit-modem" type="button">Edit</button><form method="POST" action="{{ route('modems.destroy', $modem) }}" onsubmit="return confirm('Move this modem to the archive?')">@csrf @method('DELETE')<button class="button danger" type="submit">Archive</button></form>@elseif (auth()->user()->role === 'ADMIN')<a class="button" href="{{ route('archive.index', ['type' => 'modems']) }}">Restore</a>@else<span class="badge">Archived</span>@endif</div></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="empty">{{ $showDeleted ? 'No archived modems found.' : 'No modems found. Add your first modem to inventory.' }}</td></tr>
                    @endforelse
                </tbody></table></div>
                @if ($modems->hasPages())<div class="pagination-wrap">{{ $modems->links() }}</div>@endif
            </section>
        </div>
    </main>
</div>
<dialog class="modem-dialog" id="modem-dialog"><form id="edit-modem-form" method="POST" data-update-url="{{ route('modems.update', ['modem' => '__ID__']) }}">@csrf @method('PUT')<h2>Edit modem</h2><p>Update inventory details. Assignment status follows the subscriber record.</p>
    <div class="form-grid"><label>Serial number<input name="serial_number" maxlength="50" required></label><label>Model<input name="model" maxlength="100" required></label><label>MAC address<input name="mac_address" placeholder="AA:BB:CC:DD:EE:FF"></label><label>IP address<input name="ip_address" placeholder="192.168.1.100"></label><label>Status<select name="status" required><option>Available</option><option>In Use</option><option>Damage</option><option>Repair</option><option>POD</option></select></label><label>Location<input name="current_location" maxlength="255"></label><label class="wide">Notes<textarea name="notes" rows="3"></textarea></label></div>
    <div class="dialog-actions"><button class="button" id="cancel-edit" type="button">Cancel</button><button class="button primary" type="submit">Save changes</button></div>
</form></dialog>
<style>.modem-dialog{width:min(650px,calc(100% - 28px));padding:0;border:1px solid var(--line);border-radius:13px;box-shadow:0 24px 80px #101b2d38}.modem-dialog::backdrop{background:#101b2d70;backdrop-filter:blur(2px)}.modem-dialog form{padding:22px}.modem-dialog h2{margin:0 0 5px;font-size:18px}.modem-dialog p{margin:0 0 16px;color:var(--muted);font-size:11px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:11px}.form-grid label{display:grid;gap:5px;color:#52637a;font-size:10px;font-weight:700}.form-grid input,.form-grid select,.form-grid textarea{width:100%;min-height:37px;padding:8px 10px;border:1px solid #dce4ee;border-radius:7px;background:#fff;color:var(--ink);font:inherit;font-size:11px}.form-grid .wide{grid-column:1/-1}.dialog-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:17px}@media(max-width:540px){.form-grid{grid-template-columns:1fr}.form-grid .wide{grid-column:auto}}</style>
<script>
    const menu = document.getElementById('menu-toggle');
    const closeMenu = () => { document.body.classList.remove('sidebar-open'); menu.setAttribute('aria-expanded', 'false'); };
    menu.addEventListener('click', () => { const opened = document.body.classList.toggle('sidebar-open'); menu.setAttribute('aria-expanded', String(opened)); });
    document.querySelector('.workspace-sidebar-backdrop').addEventListener('click', closeMenu);
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });
    const dialog = document.getElementById('modem-dialog');
    const form = document.getElementById('edit-modem-form');
    document.getElementById('cancel-edit').addEventListener('click', () => dialog.close());
    document.querySelectorAll('.edit-modem').forEach((button) => button.addEventListener('click', () => {
        const row = button.closest('tr');
        form.action = form.dataset.updateUrl.replace('__ID__', encodeURIComponent(row.dataset.id));
        const values = { serial_number: row.dataset.serial, model: row.dataset.model, mac_address: row.dataset.mac, ip_address: row.dataset.ip, status: row.dataset.status, current_location: row.dataset.location, notes: row.dataset.notes };
        Object.entries(values).forEach(([name, value]) => { form.elements.namedItem(name).value = value ?? ''; });
        const assigned = row.dataset.assigned === '1';
        Array.from(form.elements.status.options).forEach((option) => { option.disabled = assigned ? option.value !== 'In Use' : option.value === 'In Use'; });
        if (assigned) form.elements.status.value = 'In Use';
        if (assigned) form.elements.status.insertAdjacentHTML('beforebegin', '<small class="status-note">Status remains In Use while assigned.</small>');
        dialog.showModal();
    }));
    dialog.addEventListener('close', () => { Array.from(form.elements.status.options).forEach((option) => { option.disabled = false; }); document.querySelector('.status-note')?.remove(); });
</script>
@include('components.account-menu')
@include('components.view-controls')
</body>
</html>
