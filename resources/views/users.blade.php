<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User management - {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        :root{--ink:#14243a;--muted:#718198;--line:#e4eaf2;--blue:#3978f6;--canvas:#f4f7fb;--nav:#0c1423}*{box-sizing:border-box}body{margin:0;background:var(--canvas);color:var(--ink);font:14px Inter,ui-sans-serif,system-ui,sans-serif}.layout{min-height:100vh}.sidebar{position:fixed;inset:0 auto 0 0;width:248px;background:var(--nav);color:#dae5f5;padding:22px 14px;display:flex;flex-direction:column;z-index:5}.brand{display:flex;align-items:center;gap:11px;padding:2px 10px 24px;color:#fff;text-decoration:none;font-weight:750}.brand-mark{display:grid;place-items:center;width:36px;height:36px;border:1px solid #317f70;border-radius:12px;background:#12302e;color:#65e5c1}.brand small,.nav-label{display:block;color:#8da0ba;font-size:10px;font-weight:500}.nav-label{padding:12px 10px 8px;text-transform:uppercase;letter-spacing:.12em}.nav{display:grid;gap:4px}.nav a{display:flex;gap:12px;align-items:center;padding:10px;border-radius:8px;color:#bac8dc;text-decoration:none;font-size:12px}.nav a:hover,.nav a.active{background:#1c2738;color:#fff}.nav a.active{box-shadow:inset 2px 0 var(--blue)}.nav-separator{height:1px;background:#202c3e;margin:14px 6px 5px}.sidebar-spacer{flex:1}.sidebar-status{padding:10px;border:1px solid #263144;border-radius:9px;font-size:10px}.online-dot{color:#35d3a2}.main{margin-left:248px;min-height:100vh}.topbar{position:sticky;top:0;z-index:4;display:flex;justify-content:space-between;align-items:center;height:66px;padding:0 28px;background:#ffffffed;border-bottom:1px solid var(--line);backdrop-filter:blur(12px)}.crumb{display:flex;gap:10px;align-items:center;color:var(--muted)}.crumb strong{color:var(--ink)}.user{color:var(--muted)}.content{padding:30px;max-width:1500px;margin:auto}.heading{display:flex;align-items:flex-end;justify-content:space-between;gap:18px;margin-bottom:22px}.eyebrow{color:var(--blue);font-size:10px;font-weight:750;text-transform:uppercase;letter-spacing:.12em}.heading h1{margin:7px 0 4px;font-size:26px;letter-spacing:-.04em}.heading p{margin:0;color:var(--muted);font-size:12px}.button{border:1px solid var(--line);border-radius:8px;background:#fff;color:var(--ink);padding:10px 14px;font:inherit;font-size:12px;font-weight:650;cursor:pointer;text-decoration:none}.button.primary{background:var(--blue);color:#fff;border-color:var(--blue)}.button.small{padding:7px 9px;font-size:11px}.card{background:#fff;border:1px solid var(--line);border-radius:12px;box-shadow:0 5px 20px #162b4708;overflow:hidden}.card-head{display:flex;justify-content:space-between;align-items:center;padding:16px 18px;border-bottom:1px solid var(--line)}.card-head h2{margin:0;font-size:14px}.card-head span{color:var(--muted);font-size:11px}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;text-align:left;white-space:nowrap}th,td{padding:13px 17px;border-bottom:1px solid #edf1f6;font-size:12px}th{color:var(--muted);background:#fafbfd;font-size:10px;text-transform:uppercase;letter-spacing:.08em}td small{display:block;margin-top:4px;color:var(--muted);font-size:10px}.badge{display:inline-flex;align-items:center;padding:4px 8px;border-radius:99px;background:#eef3fb;color:#50627a;font-size:10px;font-weight:700}.badge.active{background:#e7f8f1;color:#11835f}.badge.inactive{background:#fff0f0;color:#c44552}.actions{display:flex;gap:6px;align-items:center}.flash{margin-bottom:16px;padding:12px 14px;border:1px solid #bee9d8;border-radius:8px;background:#effbf5;color:#117a59;font-size:12px}.errors{margin:0 0 15px;padding:12px 14px;border:1px solid #ffd1d6;border-radius:8px;background:#fff4f5;color:#ac3344;font-size:12px}.dialog{width:min(520px,calc(100% - 28px));padding:0;border:1px solid var(--line);border-radius:14px;box-shadow:0 24px 80px #101b2d38}.dialog::backdrop{background:#101b2d70;backdrop-filter:blur(2px)}.dialog form{padding:22px}.dialog h2{margin:0 0 5px;font-size:18px}.dialog-intro{margin:0 0 18px;color:var(--muted);font-size:12px}.field{display:grid;gap:6px;margin:13px 0}.field label{font-size:11px;font-weight:700;color:#52637a}.field input,.field select{height:40px;width:100%;padding:0 11px;border:1px solid #dce4ee;border-radius:8px;background:#fff;font:inherit;font-size:12px}.field input:focus,.field select:focus{outline:3px solid #3978f61c;border-color:var(--blue)}.dialog-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:20px}.empty{padding:38px;text-align:center;color:var(--muted)}.user-filters{display:grid;grid-template-columns:minmax(220px,1fr) 220px 180px auto auto;gap:10px;padding:14px 18px;border-bottom:1px solid var(--line);background:#fbfcfe}.user-filters input,.user-filters select{height:38px;min-width:0;padding:0 11px;border:1px solid #dce4ee;border-radius:8px;background:#fff;color:var(--ink);font:inherit;font-size:12px}.user-filters .button{display:inline-flex;align-items:center;justify-content:center;padding:0 14px}.pagination-wrap{display:flex;justify-content:flex-end;padding:12px 18px}.pagination-wrap nav{display:flex;gap:5px}.pagination-wrap a,.pagination-wrap span[aria-current],.pagination-wrap span[aria-disabled]{display:grid;min-width:34px;height:34px;place-items:center;padding:0 9px;border:1px solid var(--line);border-radius:7px;background:#fff;color:var(--ink);font-size:11px;text-decoration:none}.pagination-wrap span[aria-current]{border-color:var(--blue);background:var(--blue);color:#fff}.pagination-wrap span[aria-disabled]{color:#a4afbd}@media(max-width:960px){.user-filters{grid-template-columns:1fr 1fr}.user-filters input{grid-column:1/-1}}@media(max-width:780px){.sidebar{width:72px;padding:18px 8px}.brand{padding:4px;justify-content:center}.brand-copy,.nav-label,.nav a span:last-child,.sidebar-status{display:none}.nav a{justify-content:center}.main{margin-left:72px}.content{padding:20px 14px}.topbar{padding:0 14px}.heading{align-items:flex-start;flex-direction:column}.user-filters{grid-template-columns:1fr}.user-filters input{grid-column:auto}}
    </style>
<style>.sidebar{height:100vh;overflow:auto;z-index:10;transform:translateX(-100%);transition:transform .2s ease}body.sidebar-open .sidebar{transform:translateX(0)}.sidebar-backdrop{position:fixed;inset:0;z-index:9;display:none;border:0;background:#0b17266b}body.sidebar-open .sidebar-backdrop{display:block}.main{margin-left:0}.menu-toggle{display:grid;width:38px;height:38px;place-items:center;border:1px solid #dce4ee;border-radius:10px;background:#fff;color:#40556e;cursor:pointer}.signout{margin-left:0}.top-actions{display:flex;align-items:center;gap:14px}.user{display:grid;gap:2px}.user strong{color:var(--ink);font-size:12px}.user small{font-size:10px}.signout-submit{padding:9px 13px;border:1px solid var(--line);border-radius:8px;background:#fff;color:var(--ink);font:inherit;font-size:12px;font-weight:650;cursor:pointer}</style></head>
<body>
<div class="layout">
    @include('components.workspace-sidebar')
    <main class="main">
        <header class="topbar"><div class="crumb"><button class="menu-toggle" id="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">&#9776;</button>@if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">Workspace</a>@endif<span>/</span><strong>User management</strong></div><div class="top-actions"><span class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role_label }}</small></span><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button class="button signout-submit" type="submit">Sign out</button></form></div></header>
        <div class="content">
            @if (session('success'))<div class="flash">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif
            <section class="heading"><div><span class="eyebrow">Access administration</span><h1>Users</h1><p>Create staff accounts and assign access by department role.</p></div><button class="button primary" id="add-user" type="button">Add user</button></section>
            <section class="card"><div class="card-head"><h2>User accounts</h2><span>{{ $users->total() }} accounts</span></div>
                <form class="user-filters" method="GET" action="{{ route('users.index') }}">
                    <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="Search name, email, department, or role" aria-label="Search users">
                    <select name="role" aria-label="Filter by role"><option value="all">All roles</option>@foreach ($roles as $role)<option value="{{ $role->role_key }}" @selected($filters['role'] === $role->role_key)>{{ $role->name }}</option>@endforeach</select>
                    <select name="status" aria-label="Filter by status"><option value="all" @selected($filters['status'] === 'all')>All statuses</option><option value="active" @selected($filters['status'] === 'active')>Active</option><option value="inactive" @selected($filters['status'] === 'inactive')>Inactive</option></select>
                    <button class="button primary" type="submit">Search</button><a class="button" href="{{ route('users.index') }}">Reset</a>
                </form>
                @if ($users->count() === 0)<div class="empty">No user accounts match these filters.</div>@else
                    <div class="table-wrap"><table><thead><tr><th>User</th><th>Department</th><th>Role</th><th>Access</th><th>Status</th><th>Actions</th></tr></thead><tbody>
                    @foreach ($users as $user)
                        <tr data-id="{{ $user->getKey() }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}" data-role="{{ $user->role }}" data-admin="{{ $user->role === 'ADMIN' ? '1' : '0' }}">
                            <td><strong>{{ $user->name }}</strong><small>{{ $user->email }}</small></td><td>{{ $user->department?->name ?? 'Administration' }}</td><td><span class="badge">{{ $user->roleDefinition?->name ?? $user->role }}</span></td>
                            <td>{{ $user->role === 'ADMIN' ? 'All pages' : implode(', ', array_map(fn ($permission) => strtoupper($permission), $user->roleDefinition?->permissions ?? [])) }}</td>
                            <td><span class="badge {{ $user->is_active ? 'active' : 'inactive' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td><div class="actions">@if ($user->role !== 'ADMIN')<button class="button small edit-user" type="button">Edit</button><form method="POST" action="{{ route('users.active', $user) }}">@csrf @method('PATCH')<button class="button small" type="submit">{{ $user->is_active ? 'Deactivate' : 'Activate' }}</button></form>@else<span class="badge">Protected</span>@endif</div></td>
                        </tr>
                    @endforeach
                    </tbody></table></div>
                @endif
                @if ($users->hasPages())<div class="pagination-wrap">{{ $users->links() }}</div>@endif
            </section>
        </div>
    </main>
</div>
<dialog class="dialog" id="user-dialog"><form id="user-form" method="POST" action="{{ route('users.store') }}" data-update-url="{{ route('users.update', ['user' => '__ID__']) }}">@csrf<input type="hidden" name="_method" value="POST"><h2 id="dialog-title">Create user account</h2><p class="dialog-intro">Choose the department role to apply its page permissions automatically.</p>
    <div class="field"><label for="user-name">Full name</label><input id="user-name" name="name" required maxlength="255"></div><div class="field"><label for="user-email">Email address</label><input id="user-email" name="email" type="email" required maxlength="255"></div><div class="field"><label for="user-role">Department role</label><select id="user-role" name="role" required>@foreach ($assignableRoles as $role)<option value="{{ $role->role_key }}">{{ $role->name }} - {{ implode(', ', array_map(fn ($permission) => strtoupper($permission), $role->permissions ?? [])) }}</option>@endforeach</select></div><div class="field"><label for="user-password">{{ 'Password (minimum 12 characters)' }}</label><input id="user-password" name="password" type="password" minlength="12" autocomplete="new-password"><small id="password-hint">Set a temporary password and share it securely.</small></div><div class="field"><label for="user-password-confirmation">Confirm password</label><input id="user-password-confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password"></div><div class="dialog-actions"><button class="button" id="cancel-dialog" type="button">Cancel</button><button class="button primary" type="submit">Save account</button></div>
</form></dialog>
<script>
    const menu = document.getElementById('menu-toggle');
    const closeMenu = () => { document.body.classList.remove('sidebar-open'); menu.setAttribute('aria-expanded', 'false'); };
    menu.addEventListener('click', () => { const opened = document.body.classList.toggle('sidebar-open'); menu.setAttribute('aria-expanded', String(opened)); });
    document.querySelector('.sidebar-backdrop').addEventListener('click', closeMenu);
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });
    const dialog = document.getElementById('user-dialog');
    const form = document.getElementById('user-form');
    const method = form.querySelector('[name="_method"]');
    const password = document.getElementById('user-password');
    const confirmation = document.getElementById('user-password-confirmation');
    const resetForm = () => {
        form.reset(); form.action = @js(route('users.store')); method.value = 'POST';
        document.getElementById('dialog-title').textContent = 'Create user account';
        password.required = true; confirmation.required = true;
        document.getElementById('password-hint').textContent = 'Set a temporary password and share it securely.';
    };
    document.getElementById('add-user').addEventListener('click', () => { resetForm(); dialog.showModal(); });
    document.getElementById('cancel-dialog').addEventListener('click', () => dialog.close());
    document.querySelectorAll('.edit-user').forEach((button) => button.addEventListener('click', () => {
        const row = button.closest('tr'); resetForm();
        form.action = form.dataset.updateUrl.replace('__ID__', encodeURIComponent(row.dataset.id)); method.value = 'PUT';
        document.getElementById('dialog-title').textContent = 'Update user account';
        form.elements.name.value = row.dataset.name; form.elements.email.value = row.dataset.email; form.elements.role.value = row.dataset.role;
        password.required = false; confirmation.required = false;
        document.getElementById('password-hint').textContent = 'Leave blank to keep the current password.';
        dialog.showModal();
    }));
</script>
@include('components.account-menu')
@include('components.view-controls')
</body>
</html>
