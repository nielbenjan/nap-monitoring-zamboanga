<style>
    body:has(.app-sidebar){background:#f5f7fa;font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;font-size:13px;-webkit-font-smoothing:antialiased}
    body.dark-mode:has(.app-sidebar){background:#101824!important;color:#e7edf6!important;color-scheme:dark}
    .app-sidebar{position:fixed!important;inset:0 auto 0 0!important;z-index:1200!important;display:flex!important;width:min(var(--nap-workspace-sidebar-width,264px),86vw)!important;height:100dvh!important;flex-direction:column!important;gap:8px!important;padding:22px 14px!important;overflow-x:hidden!important;overflow-y:auto!important;background:#101d2b!important;color:#fff!important;transform:translateX(-105%)!important;transition:transform .2s ease!important;overscroll-behavior:contain}
    body.sidebar-open .app-sidebar{transform:translateX(0)!important}
    .workspace-sidebar-backdrop{position:fixed!important;inset:0!important;z-index:1190!important;display:none!important;border:0!important;background:rgb(11 23 38 / 48%)!important;cursor:pointer}
    body.sidebar-open .workspace-sidebar-backdrop{display:block!important}
    .main{margin-left:0!important}
    @media(min-width:681px){body:has(.app-sidebar) .app-sidebar{position:fixed!important;transform:translateX(0)!important}body:has(.app-sidebar) .main{margin-left:var(--nap-workspace-sidebar-width,264px)!important;transition:margin-left .2s ease!important}body.sidebar-closed .app-sidebar{transform:translateX(-105%)!important}body.sidebar-closed .main{margin-left:0!important}}
    .app-sidebar .brand{display:flex;align-items:center;gap:11px;margin:0 9px 14px;padding:2px 0 12px;color:#fff;text-decoration:none}
    .app-sidebar .brand-mark{display:grid;width:36px;height:36px;flex:0 0 36px;place-items:center;border:1px solid #7ad9ba58;border-radius:12px;background:#1ca98021;color:#7bdabb;font-size:11px;font-weight:800}
    .app-sidebar .brand-copy{font-size:14px;font-weight:750;letter-spacing:-.03em}
    .app-sidebar .brand-copy small{display:block;margin-top:3px;color:#9aa9b9;font-size:10px;font-weight:500;letter-spacing:0}
    .app-sidebar .workspace{display:flex;align-items:center;gap:10px;margin:1px 0 16px;padding:10px;border:1px solid #ffffff10;border-radius:10px;background:#ffffff08}
    .app-sidebar .workspace-avatar{display:grid;width:32px;height:32px;flex:0 0 32px;place-items:center;border-radius:9px;background:#354968;color:#dbe7f5;font-size:10px;font-weight:750}
    .app-sidebar .workspace-copy strong,.app-sidebar .workspace-copy small{display:block}
    .app-sidebar .workspace-copy strong{font-size:11px;font-weight:650}
    .app-sidebar .workspace-copy small{margin-top:3px;color:#9aa9b9;font-size:9px}
    .app-sidebar .nav-label{padding:8px 10px;color:#718197;font-size:9px;font-weight:750;letter-spacing:.12em;text-transform:uppercase}
    .app-sidebar .nav{display:grid;gap:4px}
    .app-sidebar .nav a{display:flex;min-height:39px;align-items:center;gap:10px;padding:0 11px;border:1px solid transparent;border-radius:8px;color:#a8b5c3;font-size:11px;font-weight:560;text-decoration:none;transition:background .18s ease,color .18s ease}
    .app-sidebar .nav a:hover{background:#ffffff0c;color:#fff}
    .app-sidebar .nav a.active{border-color:#ffffff0d;background:#ffffff12;color:#fff;box-shadow:inset 2px 0 #5c98ff}
    .app-sidebar .nav svg{width:16px;height:16px;flex:0 0 16px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
    .app-sidebar .nav a.active svg{color:#80aaff}
    .app-sidebar .nav-separator{height:1px;margin:12px 8px;background:#ffffff12}
    .app-sidebar .sidebar-spacer{flex:1}
    .app-sidebar .sidebar-status{display:flex;align-items:center;gap:9px;margin:12px 8px 4px;padding:10px 9px;border:1px solid #ffffff10;border-radius:9px;background:#ffffff07;color:#c5d2df;font-size:10px}
    .app-sidebar .online-dot{width:7px;height:7px;flex:0 0 7px;border-radius:50%;background:#52d4a1;box-shadow:0 0 0 4px #52d4a11c}
    body:has(.app-sidebar) .topbar{position:sticky;top:0;z-index:55;height:68px;padding:0 clamp(14px,2.2vw,32px);border-bottom:1px solid #e5eaf0;background:#fffffff2;backdrop-filter:blur(12px)}
    body:has(.app-sidebar) .menu-toggle{display:grid;width:38px;height:38px;flex:0 0 38px;place-items:center;border:1px solid #dce4ee;border-radius:10px;background:#fff;color:#40556e;cursor:pointer}
    body:has(.app-sidebar) .menu-toggle:hover{border-color:#b8c9e1;background:#f7f9fc}
    body:has(.app-sidebar) :is(.button,.primary,.primary-button,.secondary,.secondary-button,.row-action,.mini,.bulk-button,.filter-action,.restore,.signout-submit,.icon-button,.billing,.tool-button,.basemap,.close,.close-button,.profile-dialog-close,.global-view-toggle){transition:background-color .16s ease,border-color .16s ease,color .16s ease,box-shadow .16s ease,transform .16s ease}
    body:has(.app-sidebar) :is(.button,.primary,.primary-button,.secondary,.secondary-button,.row-action,.mini,.bulk-button,.filter-action,.restore,.signout-submit,.icon-button,.billing,.tool-button,.basemap,.close,.close-button,.profile-dialog-close){font-family:inherit;font-weight:650;cursor:pointer}
    body:has(.app-sidebar) :is(.primary,.primary-button,.button.primary,.filter-action){border-color:#3978f6!important;background:#3978f6!important;color:#fff!important;box-shadow:0 2px 5px rgb(57 120 246 / 16%)}
    body:has(.app-sidebar) :is(.primary,.primary-button,.button.primary,.filter-action):hover{border-color:#2865df!important;background:#2865df!important;box-shadow:0 4px 10px rgb(57 120 246 / 22%);transform:translateY(-1px)}
    body:has(.app-sidebar) :is(.secondary,.secondary-button,.row-action,.mini,.bulk-button,.restore,.button:not(.primary),.signout-submit,.icon-button,.billing,.basemap:not(.active),.close,.close-button,.profile-dialog-close){border:1px solid #dce4ee!important;border-radius:8px!important;background:#fff!important;color:#40536b!important;box-shadow:none}
    body:has(.app-sidebar) :is(.secondary,.secondary-button,.row-action,.mini,.bulk-button,.restore,.button:not(.primary),.signout-submit,.icon-button,.billing,.basemap:not(.active),.close,.close-button,.profile-dialog-close):hover{border-color:#b8c9e1!important;background:#f5f8fd!important;color:#2856a3!important}
    body:has(.app-sidebar) :is(.row-action.delete,.danger,.delete){border-color:#f0c8ce!important;background:#fff7f8!important;color:#b43e4e!important}
    body:has(.app-sidebar) :is(button,a,input[type=submit]):focus-visible{outline:3px solid rgb(57 120 246 / 28%);outline-offset:2px}
    body:has(.app-sidebar) :is(button,a):disabled{cursor:not-allowed;opacity:.55;transform:none}
    body.dark-mode:has(.app-sidebar) .topbar{border-color:#334154!important;background:#111c2b!important;color:#e7edf6!important}
    body.dark-mode:has(.app-sidebar) .topbar :is(.crumb,.breadcrumb,.user,.user-menu,.top-right,.top-actions){color:#c5d2e1!important}
    body.dark-mode:has(.app-sidebar) .topbar :is(.crumb strong,.breadcrumb strong,.user strong,.user-menu strong){color:#f0f4fa!important}
    body.dark-mode:has(.app-sidebar) :is(.menu-toggle,.icon-button,.billing,.secondary,.secondary-button,.row-action,.mini,.bulk-button,.filter-action,.restore,.button:not(.primary),.close,.close-button,.profile-dialog-close,.basemap:not(.active)){border-color:#334154!important;background:#182332!important;color:#dce5f1!important}
    body.dark-mode:has(.app-sidebar) :is(.menu-toggle,.icon-button,.billing,.secondary,.secondary-button,.row-action,.mini,.bulk-button,.filter-action,.restore,.button:not(.primary),.close,.close-button,.profile-dialog-close,.basemap:not(.active)):hover{border-color:#536a86!important;background:#243247!important;color:#fff!important}
    body.dark-mode:has(.app-sidebar) .filter-action{border-color:#3978f6!important;background:#3978f6!important;color:#fff!important}
    body.dark-mode:has(.app-sidebar) :is(.row-action.delete,.danger,.delete){border-color:#70404a!important;background:#33232b!important;color:#ffadb6!important}
    body:has(.app-sidebar) table{width:100%;max-width:100%;table-layout:fixed}
    body:has(.app-sidebar) :is(th,td){min-width:0;white-space:normal;overflow-wrap:anywhere;word-break:normal}
    body:has(.app-sidebar) td :is(form,.actions){min-width:0;flex-wrap:wrap}
    body:has(.app-sidebar) td :is(input,select){max-width:100%;min-width:0}
    @media(max-width:680px){body:has(.app-sidebar) .main{margin-left:0!important}body:has(.app-sidebar) .topbar{height:60px;padding:0 12px}}
</style>
@if (request()->routeIs('lcps.*', 'naps.*', 'modems.*', 'roles.*', 'users.*', 'archive.*', 'reports.*', 'profile.edit'))
    <style>
        body:has(.app-sidebar) :is(.content,.page){width:min(1600px,100%);margin-inline:auto;padding:28px clamp(16px,2.2vw,32px) 48px}
        body:has(.app-sidebar) :is(.page-heading,.heading){margin-bottom:20px}
        body:has(.app-sidebar) :is(.page-heading h1,.heading h1){color:#172536;font-size:26px;letter-spacing:-.035em}
        body:has(.app-sidebar) :is(.page-heading p,.heading p){color:#718198;font-size:12px}
        body:has(.app-sidebar) :is(.filters,.metric,.stat,.card,.dialog){border:1px solid #e2e8f0;border-radius:12px;background:#fff;color:#172536;box-shadow:0 4px 16px rgb(23 37 54 / 5%)}
        body:has(.app-sidebar) :is(.card-head,.dialog-head){border-color:#e8edf3}
        body:has(.app-sidebar) th{background:#f7f9fc;color:#6d7d91}
        body:has(.app-sidebar) td{color:#40536b}
        body:has(.app-sidebar) :is(input:not([type=checkbox]),select,textarea,.member-select){border-color:#dce4ee;border-radius:8px;background:#fff;color:#34465b}
        body.dark-mode:has(.app-sidebar) :is(.content,.page){color:#e7edf6}
        body.dark-mode:has(.app-sidebar) :is(.page-heading h1,.heading h1,.card-head h2,.dialog h2,.role-name){color:#e7edf6!important}
        body.dark-mode:has(.app-sidebar) :is(.page-heading p,.heading p,.card-head p,.card-head span,.eyebrow,.hint,.help,.result-count){color:#a8b5c5!important}
        body.dark-mode:has(.app-sidebar) :is(.filters,.metric,.stat,.card,.dialog){border-color:#334154!important;background:#182332!important;color:#e7edf6!important}
        body.dark-mode:has(.app-sidebar) :is(.card-head,.dialog-head){border-color:#334154!important}
        body.dark-mode:has(.app-sidebar) th{background:#131d2a!important;color:#c7d3e1!important}
        body.dark-mode:has(.app-sidebar) td{border-color:#334154!important;color:#dce5f1!important}
        body.dark-mode:has(.app-sidebar) :is(input:not([type=checkbox]),select,textarea,.member-select,.secondary,.row-action,.mini,.bulk-button,.button:not(.primary),.close,.profile-dialog-close){border-color:#334154!important;background:#131d2a!important;color:#dce5f1!important}
        body.dark-mode:has(.app-sidebar) :is(.row-action.delete,.danger,.delete){border-color:#70404a!important;background:#33232b!important;color:#ffadb6!important}
        body.dark-mode:has(.app-sidebar) :is(.badge,.pill){border:1px solid #405671!important;background:#26384f!important;color:#f1f6fd!important}
        body.dark-mode:has(.app-sidebar) :is(.badge.system,.badge.active,.pill.active,.pill.success){border-color:#28634f!important;background:#173d34!important;color:#aaf0d3!important}
        body.dark-mode:has(.app-sidebar) :is(.badge.inactive,.badge.danger,.pill.inactive,.pill.danger){border-color:#70404a!important;background:#3a2930!important;color:#ffc0c8!important}
        body.dark-mode:has(.app-sidebar) :is(.badge.warning,.pill.warning){border-color:#705a32!important;background:#3b321f!important;color:#ffe09a!important}
        @media(max-width:680px){body:has(.app-sidebar) :is(.content,.page){padding:20px 12px 36px}}
    </style>
@endif
@if (request()->routeIs('network-map'))
    <style>
        body:has(.app-sidebar) .main{position:relative;width:calc(100% - var(--nap-workspace-sidebar-width,264px));min-width:0;margin-left:var(--nap-workspace-sidebar-width,264px)!important}
        body:has(.app-sidebar) .page{width:min(1600px,100%);margin:0 auto;padding:20px clamp(14px,2.2vw,32px) 32px}
        body:has(.app-sidebar) .map-card{position:relative;width:100%;min-width:0}
        body:has(.app-sidebar) .map-tools{z-index:2!important}
        body:has(.app-sidebar) .map-canvas{height:clamp(400px,calc(100dvh - 360px),720px);min-height:400px;isolation:isolate;overflow:hidden}
        body.dark-mode:has(.app-sidebar) :is(.map-card,.map-heading,.toolbar,.filterbar,.map-tools){border-color:#334154!important;background:#182332!important;color:#e7edf6!important}
        body.dark-mode:has(.app-sidebar) .map-heading h1{color:#e7edf6!important}
        body.dark-mode:has(.app-sidebar) :is(.filters,.legend,.filter,.legend-item,.map-option,.map-footer,.map-footer strong){color:#c5d2e1!important}
        body.dark-mode:has(.app-sidebar) :is(.map-option select,.map-search){border-color:#334154!important;background:#131d2a!important;color:#dce5f1!important}
        body.dark-mode:has(.app-sidebar) .map-search input{color:#dce5f1!important}
        body.dark-mode:has(.app-sidebar) .basemaps{border-color:#334154!important;background:#131d2a!important}
        body.dark-mode:has(.app-sidebar) .tool-button:not(.primary):not(.teal):not(.selected){border-color:#334154!important;background:#182332!important;color:#dce5f1!important}
        body.dark-mode:has(.app-sidebar) .tool-button.selected,body.dark-mode:has(.app-sidebar) .basemap.active{border-color:#476ca8!important;background:#22334d!important;color:#a9c4ff!important}
        body.dark-mode:has(.app-sidebar) .demo-tag{border-color:#5a4930!important;background:#30291d!important;color:#e4c17b!important}
        @media(max-width:600px){body:has(.app-sidebar) .map-canvas{height:clamp(380px,62dvh,620px);min-height:380px}}
    </style>
@endif

<aside class="sidebar app-sidebar" id="workspace-sidebar">
    <a class="brand" href="{{ auth()->user()->role === 'ADMIN' ? route('dashboard') : route('landing') }}">
        <span class="brand-mark">NM</span>
        <span class="brand-copy">NAP Monitoring<small>Network operations</small></span>
    </a>
    <div class="workspace">
        <span class="workspace-avatar">NM</span>
        <span class="workspace-copy"><strong>Network workspace</strong><small>Operations environment</small></span>
    </div>
    <span class="nav-label">Workspace</span>
    <nav class="nav" aria-label="Workspace navigation">
        @if (auth()->user()->role === 'ADMIN')
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="8" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="15" width="7" height="6" rx="1.5"/></svg><span>Dashboard</span></a>
        @elseif (auth()->user()->isStaff())
            <a class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}" href="{{ route('staff.dashboard') }}"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="8" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="15" width="7" height="6" rx="1.5"/></svg><span>Dashboard</span></a>
        @endif
        @if (auth()->user()->hasPermission('lcps') || auth()->user()->hasPermission('naps') || auth()->user()->hasPermission('subscribers'))
            <a class="{{ request()->routeIs('modems.*') ? 'active' : '' }}" href="{{ route('modems.index') }}"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h8M8 15h5m3 3h.01"/></svg><span>Modem Inventory</span></a>
        @endif
        @if (auth()->user()->role === 'ADMIN')
            <a class="{{ request()->routeIs('network-map') ? 'active' : '' }}" href="{{ route('network-map') }}"><svg viewBox="0 0 24 24"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Z"/><path d="M9 3v15m6-12v15"/></svg><span>Network Map</span></a>
        @endif
        @if (auth()->user()->hasPermission('olts'))
            <a class="{{ request()->routeIs('olts.*') ? 'active' : '' }}" href="{{ route('olts.index') }}"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="7" rx="1.5"/><rect x="3" y="14" width="18" height="7" rx="1.5"/><path d="M7 7.5h.01M7 17.5h.01m4-10h6m-6 10h6"/></svg><span>OLT Management</span></a>
        @endif
        @if (auth()->user()->hasPermission('lcps'))
            <a class="{{ request()->routeIs('lcps.*') ? 'active' : '' }}" href="{{ route('lcps.index') }}"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="6" rx="1"/><rect x="14" y="15" width="7" height="6" rx="1"/><path d="M10 6h4a2 2 0 0 1 2 2v7m-6 3H8a2 2 0 0 1-2-2V9"/></svg><span>LCP Management</span></a>
        @endif
        @if (auth()->user()->hasPermission('naps'))
            <a class="{{ request()->routeIs('naps.*') ? 'active' : '' }}" href="{{ route('naps.index') }}"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>NAP Management</span></a>
        @endif
        @if (auth()->user()->role === 'ADMIN')
            <a class="{{ request()->routeIs('packages.*') ? 'active' : '' }}" href="{{ route('packages.index') }}"><svg viewBox="0 0 24 24"><rect x="4" y="7" width="16" height="13" rx="2"/><path d="M8 7V5a4 4 0 0 1 8 0v2m-4 5v3"/></svg><span>Packages</span></a>
        @endif
        @if (auth()->user()->hasPermission('subscribers'))
            <a class="{{ request()->routeIs('subscribers.*') ? 'active' : '' }}" href="{{ route('subscribers.index') }}"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 4v1"/></svg><span>Subscribers</span></a>
        @endif
    </nav>

    @if (auth()->user()->role === 'ADMIN')
        <div class="nav-separator"></div>
        <span class="nav-label">Administration</span>
        <nav class="nav" aria-label="Administration navigation">
            <a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><svg viewBox="0 0 24 24"><path d="M4 19V5m0 14h17M7 15l4-4 3 2 6-7"/></svg><span>Reports &amp; activity</span></a>
            <a class="{{ request()->routeIs('filament.admin.pages.password-reset-approvals') ? 'active' : '' }}" href="{{ route('filament.admin.pages.password-reset-approvals') }}"><svg viewBox="0 0 24 24"><circle cx="8" cy="15" r="4"/><path d="m11 12 8-8 3 3-8 8m-3-3 3 3m5-8 3 3"/></svg><span>Password reset approvals</span></a>
            <a class="{{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 4v1"/></svg><span>Roles</span></a>
            <a class="{{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 4v1"/></svg><span>Users</span></a>
            <a class="{{ request()->routeIs('archive.*') ? 'active' : '' }}" href="{{ route('archive.index') }}"><svg viewBox="0 0 24 24"><path d="M3 5h18v4H3zM5 9v11h14V9m-9 4h4"/></svg><span>Archived</span></a>
        </nav>
    @endif

    <div class="sidebar-spacer"></div>
    <div class="sidebar-status"><span class="online-dot"></span><span>All systems operational</span></div>
</aside>
<button class="sidebar-backdrop workspace-sidebar-backdrop" type="button" aria-label="Close navigation"></button>
@include('components.sidebar-resizer')
