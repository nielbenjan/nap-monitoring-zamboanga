<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff dashboard - {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f4f7fb;color:#172536;font:14px Inter,ui-sans-serif,system-ui,sans-serif}.main{min-height:100vh;margin-left:0}.topbar{position:sticky;top:0;z-index:55;display:flex;align-items:center;justify-content:space-between;height:68px;padding:0 clamp(16px,3vw,40px);border-bottom:1px solid #e5eaf0;background:#fffffff2;backdrop-filter:blur(12px)}.topbar-left,.topbar-right{display:flex;align-items:center;gap:14px}.menu-toggle{display:grid;width:38px;height:38px;place-items:center;border:1px solid #dce4ee;border-radius:10px;background:#fff;color:#40556e;cursor:pointer}.topbar a{color:#3978f6;text-decoration:none}.user-name{font-weight:700}.user-role{display:block;margin-top:3px;color:#718198;font-size:11px}.signout{padding:9px 13px;border:1px solid #dce4ee;border-radius:8px;background:#fff;color:#40536b;font:inherit;font-size:12px;font-weight:650;cursor:pointer}.content{width:min(1500px,100%);margin:auto;padding:clamp(22px,4vw,48px)}.eyebrow{color:#3978f6;font-size:11px;font-weight:750;letter-spacing:.12em;text-transform:uppercase}.heading{margin:9px 0 8px;font-size:clamp(26px,3vw,36px);letter-spacing:-.04em}.intro{margin:0;color:#718198;line-height:1.6}.section-title{margin:34px 0 14px;font-size:17px;letter-spacing:-.02em}.workspace-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(240px,100%),1fr));gap:16px}.workspace-card{display:flex;min-height:150px;flex-direction:column;justify-content:space-between;padding:20px;border:1px solid #e2e8f0;border-radius:13px;background:#fff;box-shadow:0 4px 16px #1725360a;text-decoration:none;transition:transform .16s,border-color .16s,box-shadow .16s}.workspace-card:hover{transform:translateY(-2px);border-color:#b8c9e1;box-shadow:0 8px 24px #17253612}.workspace-icon{display:grid;width:38px;height:38px;place-items:center;border-radius:10px;background:#edf4ff;color:#3978f6;font-size:17px;font-weight:800}.workspace-card strong{margin-top:18px;color:#172536;font-size:15px}.workspace-card span:last-child{margin-top:5px;color:#718198;font-size:12px}.empty-state{padding:24px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;color:#718198}.workspace-sidebar-backdrop{z-index:1190!important}body.dark-mode{background:#101824;color:#e7edf6}body.dark-mode .topbar,body.dark-mode .workspace-card,body.dark-mode .empty-state{border-color:#334154;background:#182332;color:#e7edf6}body.dark-mode .workspace-card strong{color:#e7edf6}body.dark-mode .intro,body.dark-mode .user-role,body.dark-mode .workspace-card span:last-child{color:#a8b5c5}@media(max-width:600px){.topbar{height:60px;padding:0 12px}.topbar-right{gap:8px}.content{padding:24px 16px}.user-role{display:none}}
    </style>
</head>
<body>
    @include('components.workspace-sidebar')

    <main class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">☰</button>
                <span>Staff workspace</span>
            </div>
            <div class="topbar-right">
                <a href="{{ route('profile.edit') }}">Profile</a>
                <a href="{{ route('two-factor.show') }}">Security</a>
                <span><span class="user-name">{{ auth()->user()->display_name }}</span><small class="user-role">{{ auth()->user()->role_label }}</small></span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="signout" type="submit">Sign out</button></form>
            </div>
        </header>

        <section class="content">
            <div class="eyebrow">Staff portal</div>
            <h1 class="heading">Welcome, {{ auth()->user()->display_name }}</h1>
            <p class="intro">Your workspace is organized around the network tools available to your role.</p>

            <h2 class="section-title">Your workspaces</h2>
            <div class="workspace-grid">
                @php
                    $workspaces = [
                        'olts' => ['OLT Management', 'Manage optical line terminals.', 'olts.index', 'O'],
                        'lcps' => ['LCP Management', 'Manage local connection points.', 'lcps.index', 'L'],
                        'naps' => ['NAP Management', 'Manage network access points and capacity.', 'naps.index', 'N'],
                        'subscribers' => ['Subscribers', 'Review subscriber records and connections.', 'subscribers.index', 'S'],
                    ];
                    $availableWorkspaces = collect($workspaces)->filter(fn (array $workspace, string $permission): bool => auth()->user()->hasPermission($permission));
                @endphp

                @forelse ($availableWorkspaces as [$label, $description, $routeName, $icon])
                    <a class="workspace-card" href="{{ route($routeName) }}">
                        <span class="workspace-icon" aria-hidden="true">{{ $icon }}</span>
                        <strong>{{ $label }}</strong>
                        <span>{{ $description }}</span>
                    </a>
                @empty
                    <p class="empty-state">No workspaces are assigned to your account. Contact an administrator to review your role permissions.</p>
                @endforelse
            </div>
        </section>
    </main>

    <script>
        const menu = document.getElementById('menu-toggle');
        const backdrop = document.querySelector('.workspace-sidebar-backdrop');
        const desktopSidebar = window.matchMedia('(min-width: 681px)');
        const setSidebarOpen = (isOpen) => {
            if (desktopSidebar.matches) {
                document.body.classList.toggle('sidebar-closed', !isOpen);
                menu.setAttribute('aria-expanded', String(isOpen));
                return;
            }

            document.body.classList.toggle('sidebar-open', isOpen);
            menu.setAttribute('aria-expanded', String(isOpen));
        };
        const closeMenu = () => {
            setSidebarOpen(false);
        };
        menu.addEventListener('click', () => {
            const isOpen = desktopSidebar.matches
                ? document.body.classList.contains('sidebar-closed')
                : !document.body.classList.contains('sidebar-open');
            setSidebarOpen(isOpen);
        });
        backdrop.addEventListener('click', closeMenu);
        desktopSidebar.addEventListener('change', () => {
            document.body.classList.remove('sidebar-open', 'sidebar-closed');
            menu.setAttribute('aria-expanded', String(desktopSidebar.matches));
        });
        menu.setAttribute('aria-expanded', String(desktopSidebar.matches));
    </script>
</body>
</html>
