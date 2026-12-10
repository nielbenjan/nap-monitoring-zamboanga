<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f8fc">
    <title>@yield('title', 'Subscriber portal') · {{ config('app.name', 'NAP Monitoring') }}</title>
    <style>
        :root{--ink:#14243a;--muted:#718198;--line:#e2e9f2;--blue:#3978f6;--canvas:#f4f7fb;--white:#fff;--navy:#101b2d;--green:#138a67;--red:#bd394d;--sidebar-collapsed:4.5rem;--nap-subscriber-sidebar-width:4.5rem;--header-height:4.25rem}
        html.dark{--ink:#e7edf6;--muted:#a8b5c5;--line:#334154;--canvas:#101824;--white:#182332;color-scheme:dark}
        *{box-sizing:border-box}body{margin:0;background:var(--canvas);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;-webkit-font-smoothing:antialiased}a{color:inherit;text-decoration:none}button,input,textarea,select{font:inherit}
        .portal-topbar{position:sticky;top:0;z-index:60;display:flex;height:var(--header-height);align-items:center;justify-content:space-between;gap:1rem;padding:0 clamp(1rem,2.4vw,2.75rem);border-bottom:1px solid var(--line);background:color-mix(in srgb,var(--white) 94%,transparent);backdrop-filter:blur(14px)}
        .portal-topbar__start,.portal-topbar__end,.portal-brand,.portal-location{display:flex;align-items:center}.portal-topbar__start,.portal-topbar__end{gap:1rem}.portal-brand{gap:.75rem;color:var(--ink);font-size:.9rem;font-weight:700;white-space:nowrap}.portal-brand img{display:block;width:auto;height:2rem;max-width:9rem;object-fit:contain}.portal-brand__divider{width:1px;height:1.5rem;background:var(--line)}.portal-brand__name{font-size:.85rem;font-weight:650;letter-spacing:-.02em}.portal-menu-toggle,.portal-theme-toggle{display:grid;width:2.3rem;height:2.3rem;flex:0 0 2.3rem;place-items:center;border:1px solid transparent;border-radius:.65rem;background:transparent;color:var(--muted);cursor:pointer;transition:background-color .16s ease,color .16s ease}.portal-menu-toggle:hover,.portal-theme-toggle:hover{background:color-mix(in srgb,var(--line) 50%,transparent);color:var(--ink)}.portal-menu-toggle svg,.portal-theme-toggle svg{width:1.2rem;height:1.2rem;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.portal-theme-toggle .moon-icon{display:none}.dark .portal-theme-toggle .sun-icon{display:none}.dark .portal-theme-toggle .moon-icon{display:block}.portal-location{gap:.35rem;color:var(--muted);font-size:.75rem;white-space:nowrap}.portal-location svg{width:1rem;height:1rem;fill:none;stroke:currentColor;stroke-width:1.8}.portal-user{display:flex;align-items:center;gap:.55rem;font-size:.75rem;font-weight:600;white-space:nowrap}.portal-user__avatar{display:grid;width:2rem;height:2rem;place-items:center;border-radius:50%;background:#111827;color:#fff;font-size:.7rem;font-weight:700}.dark .portal-user__avatar{background:#e7edf6;color:#101824}.portal-signout{margin:0}.portal-signout button{padding:.45rem .75rem;border:1px solid var(--line);border-radius:.5rem;background:var(--white);color:var(--muted);font-size:.72rem;font-weight:650;cursor:pointer}.portal-signout button:hover{color:var(--red)}
        .portal-account{position:relative}.portal-account-trigger{display:flex;align-items:center;gap:.55rem;padding:.25rem .4rem;border:1px solid transparent;border-radius:.7rem;background:transparent;color:var(--ink);cursor:pointer}.portal-account-trigger:hover,.portal-account-trigger[aria-expanded="true"]{border-color:var(--line);background:var(--white)}.portal-account-chevron{width:1rem;height:1rem;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;color:var(--muted)}.portal-account-menu{position:absolute;top:calc(100% + .55rem);right:0;z-index:80;display:grid;width:min(16rem,calc(100vw - 1.5rem));gap:.25rem;padding:.6rem;border:1px solid var(--line);border-radius:.85rem;background:var(--white);color:var(--ink);box-shadow:0 16px 36px rgb(15 23 42 / 16%)}.portal-account-menu[hidden]{display:none}.portal-account-menu__identity{display:grid;gap:.15rem;padding:.55rem .65rem .7rem;border-bottom:1px solid var(--line)}.portal-account-menu__identity strong{font-size:.78rem}.portal-account-menu__identity span{overflow:hidden;color:var(--muted);font-size:.68rem;text-overflow:ellipsis}.portal-account-menu>a,.portal-account-menu .portal-theme-toggle{display:flex;width:100%;min-height:2.5rem;align-items:center;justify-content:flex-start;gap:.65rem;padding:.45rem .65rem;border:0;border-radius:.55rem;background:transparent;color:var(--ink);font-size:.75rem;text-align:left;text-decoration:none}.portal-account-menu>a:hover,.portal-account-menu .portal-theme-toggle:hover{background:color-mix(in srgb,var(--line) 55%,transparent)}.portal-account-menu svg{width:1.05rem;height:1.05rem;flex:0 0 1.05rem}.portal-settings-theme-toggle{display:flex;width:auto;height:auto;min-height:2.5rem;flex:0 0 auto;gap:.65rem;padding:.45rem .8rem}.portal-settings-theme-toggle svg{width:1.1rem;height:1.1rem;flex:0 0 1.1rem}
        .portal-sidebar{position:fixed;inset:var(--header-height) auto 0 0;z-index:50;width:var(--nap-subscriber-sidebar-width);padding:.55rem .45rem;overflow-x:hidden;overflow-y:auto;border-right:1px solid var(--line);background:var(--white);box-shadow:2px 0 12px rgb(15 23 42 / 5%);transition:width 180ms ease}.portal-sidebar nav{display:grid;gap:.25rem}.portal-nav-link{display:flex;min-height:2.65rem;align-items:center;gap:.75rem;padding:.45rem .68rem;border:1px solid transparent;border-radius:.65rem;color:#6b7280;font-size:.85rem;font-weight:550;white-space:nowrap;transition:background-color 160ms ease,color 160ms ease}.dark .portal-nav-link{color:#a8b5c5}.portal-nav-link:hover,.portal-nav-link[aria-current="page"]{background:color-mix(in srgb,var(--blue) 10%,var(--white));color:#0873b9}.dark .portal-nav-link:hover,.dark .portal-nav-link[aria-current="page"]{background:#22334d;color:#9cc3ff}.portal-nav-link[aria-current="page"]{font-weight:700}.portal-nav-link svg{width:1.25rem;height:1.25rem;flex:0 0 1.25rem}.portal-nav-label{width:0;flex:0 0 0;overflow:hidden;opacity:0;transition:opacity 120ms ease,width 120ms ease}.portal-sidebar[data-sidebar-expanded="true"] .portal-nav-label{width:auto;flex:1 1 auto;opacity:1}
        .portal-main{min-height:calc(100dvh - var(--header-height));margin-left:var(--nap-subscriber-sidebar-width);padding:.1rem clamp(.75rem,2vw,2rem);transition:margin-left 180ms ease}.portal-main>main{width:min(1500px,calc(100% - 2rem));margin:1.6rem auto 3rem}.portal-main>main.profile-settings-page{width:min(1160px,calc(100% - 2rem))}.profile-settings-grid{display:grid;grid-template-columns:minmax(17rem,.75fr) minmax(0,1.75fr);align-items:start;gap:1rem}.profile-settings-grid>div{display:grid;min-width:0;gap:1rem}.profile-settings-card{min-width:0;overflow:hidden;border:1px solid var(--line);border-radius:.9rem;background:var(--white);color:var(--ink);box-shadow:0 5px 18px rgb(23 52 84 / 5%)}.profile-settings-card .fi-section-header{padding:1rem 1.2rem;border-bottom:1px solid var(--line)}.profile-settings-card .fi-section-content{padding:1rem 1.2rem}
        .heading{display:flex;align-items:flex-end;justify-content:space-between;gap:1.25rem;margin-bottom:1.4rem}.eyebrow{color:var(--blue);font-size:.65rem;font-weight:750;letter-spacing:.13em;text-transform:uppercase}.heading h1{margin:.5rem 0 .35rem;color:var(--ink);font-size:1.85rem;letter-spacing:-.045em}.heading p,.muted{margin:0;color:var(--muted);font-size:.75rem;line-height:1.7}.stats-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.9rem}.card{border:1px solid var(--line);border-radius:.9rem;background:var(--white);color:var(--ink);box-shadow:0 5px 18px rgb(23 52 84 / 5%)}.card-head{display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:1rem 1.2rem;border-bottom:1px solid var(--line)}.card-head h2{margin:0;color:var(--ink);font-size:.82rem}.card-body{padding:1.2rem}.stat{padding:1.2rem}.stat span{color:var(--muted);font-size:.7rem}.stat strong{display:block;margin:.65rem 0 .3rem;color:var(--ink);font-size:1.45rem;letter-spacing:-.04em}.stat small{color:var(--muted);font-size:.65rem}.status{display:inline-flex;align-items:center;padding:.3rem .55rem;border-radius:999px;background:#e9f8f2;color:var(--green);font-size:.65rem;font-weight:700}.status.pending{background:#fff4df;color:#a36912}.button{display:inline-flex;min-height:2.5rem;align-items:center;justify-content:center;gap:.5rem;padding:0 .9rem;border:1px solid var(--line);border-radius:.55rem;background:var(--white);color:var(--muted);font-size:.7rem;font-weight:700;cursor:pointer}.button.primary{border-color:var(--blue);background:var(--blue);color:#fff;box-shadow:0 5px 13px #3978f626}.button:hover{filter:brightness(.98)}.field{display:grid;gap:.45rem;margin-top:1rem}.field label{color:#435872;font-size:.7rem;font-weight:650}.field input,.field textarea,.field select{width:100%;min-height:2.6rem;padding:.6rem .75rem;border:1px solid var(--line);border-radius:.5rem;background:var(--white);color:var(--ink);font-size:.75rem}.field textarea{min-height:5.3rem;resize:vertical}.field input:focus,.field textarea:focus,.field select:focus{border-color:#75a0f6;outline:3px solid #3978f61a}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 .9rem}.notice{margin:0 0 1.1rem;padding:.75rem .9rem;border:1px solid #b7ead5;border-radius:.6rem;background:#effbf5;color:#137b5c;font-size:.7rem;line-height:1.6}.notice.error{border-color:#ffd0d6;background:#fff4f5;color:#ae3348}.actions{display:flex;justify-content:flex-end;gap:.55rem;margin-top:1.25rem}.package-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.9rem}.package{display:flex;flex-direction:column;min-height:12rem;padding:1.2rem}.package h3{margin:0;color:var(--ink);font-size:.9rem}.package .speed{margin:.5rem 0;color:var(--blue);font-size:.75rem;font-weight:700}.package .price{margin:.45rem 0 .75rem;color:var(--ink);font-size:1.25rem;font-weight:760}.package p{flex:1;margin:0 0 .9rem;color:var(--muted);font-size:.7rem;line-height:1.6}.detail-list{display:grid;gap:.65rem}.detail{display:flex;justify-content:space-between;gap:1rem;padding-bottom:.7rem;border-bottom:1px solid var(--line);font-size:.7rem}.detail span{color:var(--muted)}.detail strong{color:var(--ink);text-align:right}
        .dark .fi-section{border-color:#334154;background:#182332;color:#e7edf6}.dark .fi-section-header-heading,.dark .text-gray-950,.dark .text-gray-900,.dark .text-gray-800,.dark .text-gray-700{color:#e7edf6}.dark .text-gray-600,.dark .text-gray-500{color:#a8b5c5}.dark .border-gray-200,.dark .border-gray-300{border-color:#334154}.dark .bg-white{background:#182332}.dark .bg-gray-50{background:#131d2a}
        .portal-backdrop{display:none}
        :root{--canvas:#f9fafb;--nap-subscriber-sidebar-width:16rem;--header-height:4rem}
        body{font-size:.875rem}
        .portal-topbar{min-height:var(--header-height);padding-inline:1.5rem}
        .portal-brand-logo--dark{display:none}
        .dark .portal-brand-logo--light{display:none}
        .dark .portal-brand-logo--dark{display:block}
        .portal-sidebar{padding:1rem .75rem;background:var(--white);box-shadow:1px 0 8px rgb(15 23 42 / 5%)}
        .portal-sidebar nav{gap:.35rem}
        .portal-nav-link{min-height:2.75rem;border-radius:.5rem;font-size:.875rem}
        .portal-sidebar[data-sidebar-expanded="true"] .portal-nav-label{width:auto;flex:1 1 auto;opacity:1}
        .portal-main{padding:.1rem clamp(1rem,2vw,2rem)}
        .portal-main>main,.portal-main>main.profile-settings-page{width:min(1600px,100%);margin:1.5rem auto 3rem}
        .heading{margin-bottom:1.35rem}
        .heading h1{font-size:2rem;letter-spacing:-.04em}
        .heading p,.muted{font-size:.875rem}
        .card{border-radius:.75rem;box-shadow:0 1px 2px rgb(15 23 42 / 6%)}
        .card-head{padding:1rem 1.25rem}
        .card-head h2{font-size:1rem}
        .card-body{padding:1.25rem}
        .stat{padding:1.25rem}
        .stat span{font-size:.8rem}
        .stat strong{font-size:1.75rem}
        .stat small,.detail{font-size:.8rem}
        .stats-grid .stat:nth-child(1){border-color:transparent;background:#1769e0;color:#fff}
        .stats-grid .stat:nth-child(2){border-color:transparent;background:#168653;color:#fff}
        .stats-grid .stat:nth-child(3){border-color:transparent;background:#08aeca;color:#fff}
        .stats-grid .stat :is(span,strong,small){color:#fff}
        .package{border-radius:.75rem}
        .package h3{font-size:1rem}
        .package .price{font-size:1.4rem}
        .button{min-height:2.5rem;font-size:.8rem}
        .dark .portal-sidebar{border-color:#334154;background:#111827}
        .dark .portal-nav-link{color:#a8b5c5}
        .dark .portal-nav-link:hover,.dark .portal-nav-link[aria-current="page"]{background:#22334d;color:#9cc3ff}
        @media(max-width:900px){.stats-grid,.package-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.portal-location{display:none}}
        @media(max-width:767px){:root{--header-height:3.8rem;--sidebar-collapsed:0rem}.portal-topbar{padding-inline:.7rem}.portal-topbar__start,.portal-topbar__end{gap:.35rem}.portal-brand{gap:.45rem}.portal-brand img{height:1.65rem;max-width:7rem}.portal-brand__name{font-size:.7rem}.portal-user__name{display:none}.portal-sidebar{width:min(15rem,82vw);transform:translateX(-105%);border-right-color:var(--line);background:var(--white);box-shadow:0 12px 32px rgb(15 23 42 / 18%);transition:transform 180ms ease}.portal-sidebar nav{gap:.35rem}.portal-sidebar .portal-nav-label{width:auto;flex:1 1 auto;opacity:1}.portal-sidebar.is-mobile-open{transform:translateX(0)}.portal-main{margin-left:0;padding:.1rem .4rem}.portal-main>main{width:calc(100% - 1rem);margin:1.2rem auto 2rem}.portal-main>main.profile-settings-page{width:calc(100% - 1rem)}.profile-settings-grid{grid-template-columns:minmax(0,1fr)}.portal-menu-toggle{width:2rem;flex-basis:2rem}.portal-backdrop{position:fixed;inset:var(--header-height) 0 0;z-index:40;border:0;background:rgb(11 23 38 / 40%)}.portal-backdrop.is-visible{display:block}.stats-grid,.package-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.heading{align-items:flex-start;flex-direction:column}.heading h1{font-size:1.6rem}}
        @media(max-width:520px){.stats-grid,.package-grid,.form-grid{grid-template-columns:1fr}.portal-brand__divider,.portal-location,.portal-user__name{display:none}.portal-user__avatar{width:1.8rem;height:1.8rem}.portal-topbar__end{gap:.2rem}.auth-card{padding:1.45rem}}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;transition-duration:.01ms!important;animation-duration:.01ms!important}}
    </style>
    <script>
        try {
            if (localStorage.getItem('nap-monitoring-theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (error) {
            // Theme persistence is optional when browser storage is unavailable.
        }
    </script>
    @filamentStyles
    @vite('resources/css/app.css')
</head>
<body>
    @php($user = auth()->user())
    <header class="portal-topbar">
        <div class="portal-topbar__start">
            <button class="portal-menu-toggle" id="subscriber-menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <a class="portal-brand" href="{{ route('subscriber.dashboard') }}" aria-label="NAP Monitoring System subscriber portal">
                <img class="portal-brand-logo portal-brand-logo--light" src="{{ asset('images/parasat-logo-black.png') }}" alt="Parasat HD">
                <img class="portal-brand-logo portal-brand-logo--dark" src="{{ asset('images/parasat-logo-white.png') }}" alt="">
                <span class="portal-brand__divider" aria-hidden="true"></span>
                <span class="portal-brand__name">NAP Monitoring System</span>
            </a>
        </div>
        <div class="portal-topbar__end">
            <span class="portal-location"><x-filament::icon icon="heroicon-o-map-pin" /> Zamboanga</span>
            <div class="portal-account">
                <button class="portal-account-trigger" id="subscriber-account-toggle" type="button" aria-label="Open profile and settings menu" aria-expanded="false" aria-controls="subscriber-account-menu">
                    <span class="portal-user"><span class="portal-user__avatar">{{ strtoupper(substr($user->display_name, 0, 1)) }}</span><span class="portal-user__name">{{ $user->display_name }}</span></span>
                    <svg class="portal-account-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="portal-account-menu" id="subscriber-account-menu" hidden>
                    <div class="portal-account-menu__identity"><strong>{{ $user->display_name }}</strong><span>{{ $user->email }}</span></div>
                    <a href="{{ route('subscriber.profile') }}" @if (request()->routeIs('subscriber.profile')) aria-current="page" @endif><x-filament::icon icon="heroicon-o-user-circle" />Profile</a>
                    <a href="{{ route('subscriber.settings') }}" @if (request()->routeIs('subscriber.settings')) aria-current="page" @endif><x-filament::icon icon="heroicon-o-cog-6-tooth" />Settings</a>
                    <button class="portal-theme-toggle" id="subscriber-theme-toggle" data-subscriber-theme-toggle type="button" aria-label="Switch to dark mode" aria-pressed="false" title="Switch theme">
                        <svg class="sun-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42-1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                        <svg class="moon-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.9 13A8.5 8.5 0 0 1 11 3.1 8.7 8.7 0 1 0 20.9 13Z"/></svg>
                        <span class="portal-theme-label">Dark mode</span>
                    </button>
                </div>
            </div>
            <form class="portal-signout" method="POST" action="{{ route('logout') }}">@csrf<input type="hidden" name="portal" value="subscriber"><button type="submit">Sign out</button></form>
        </div>
    </header>

    <aside class="portal-sidebar" id="subscriber-sidebar" aria-label="Subscriber navigation">
        <nav>
            <a class="portal-nav-link" href="{{ route('subscriber.dashboard') }}" @if (request()->routeIs('subscriber.dashboard')) aria-current="page" @endif title="Overview">
                <x-filament::icon icon="heroicon-o-home" class="size-5" /><span class="portal-nav-label">Overview</span>
            </a>
            <a class="portal-nav-link" href="{{ route('subscriber.packages') }}" @if (request()->routeIs('subscriber.packages')) aria-current="page" @endif title="Packages">
                <x-filament::icon icon="heroicon-o-cube" class="size-5" /><span class="portal-nav-label">Packages</span>
            </a>
        </nav>
    </aside>
    <button class="portal-backdrop" id="subscriber-sidebar-backdrop" type="button" aria-label="Close navigation"></button>

    <div class="portal-main" id="subscriber-content">
        @yield('content')
    </div>

    @include('components.sidebar-resizer')

    <script>
        const subscriberSidebar = document.getElementById('subscriber-sidebar');
        const subscriberMenuToggle = document.getElementById('subscriber-menu-toggle');
        const subscriberSidebarBackdrop = document.getElementById('subscriber-sidebar-backdrop');
        const subscriberAccountToggle = document.getElementById('subscriber-account-toggle');
        const subscriberAccountMenu = document.getElementById('subscriber-account-menu');
        const subscriberThemeToggles = document.querySelectorAll('[data-subscriber-theme-toggle]');
        const subscriberDesktopSidebar = window.matchMedia('(min-width: 768px)');
        const setSubscriberThemeButtonState = (isDark) => {
            subscriberThemeToggles.forEach((button) => {
                button.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                button.setAttribute('aria-pressed', String(isDark));
                button.querySelector('.portal-theme-label').textContent = isDark ? 'Light mode' : 'Dark mode';
            });
        };
        setSubscriberThemeButtonState(document.documentElement.classList.contains('dark'));

        const setSubscriberAccountMenuOpen = (isOpen) => {
            subscriberAccountMenu.hidden = !isOpen;
            subscriberAccountToggle.setAttribute('aria-expanded', String(isOpen));
        };

        subscriberAccountToggle.addEventListener('click', () => {
            setSubscriberAccountMenuOpen(subscriberAccountMenu.hidden);
        });
        document.addEventListener('click', (event) => {
            if (!event.target.closest('.portal-account')) {
                setSubscriberAccountMenuOpen(false);
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setSubscriberAccountMenuOpen(false);
                subscriberAccountToggle.focus();
            }
        });

        const setSubscriberSidebarOpen = (isOpen) => {
            if (subscriberDesktopSidebar.matches) {
                if ((subscriberSidebar.dataset.sidebarExpanded === 'true') !== isOpen) {
                    window.NapSidebarResizer?.toggle(subscriberSidebar);
                }

                subscriberMenuToggle.setAttribute('aria-expanded', String(subscriberSidebar.dataset.sidebarExpanded === 'true'));
                return;
            }

            subscriberSidebar.classList.toggle('is-mobile-open', isOpen);
            subscriberSidebarBackdrop.classList.toggle('is-visible', isOpen);
            subscriberMenuToggle.setAttribute('aria-expanded', String(isOpen));
        };

        subscriberMenuToggle.addEventListener('click', () => {
            const isOpen = subscriberDesktopSidebar.matches
                ? subscriberSidebar.dataset.sidebarExpanded !== 'true'
                : ! subscriberSidebar.classList.contains('is-mobile-open');

            setSubscriberSidebarOpen(isOpen);
        });
        subscriberSidebarBackdrop.addEventListener('click', () => setSubscriberSidebarOpen(false));
        subscriberDesktopSidebar.addEventListener('change', () => setSubscriberSidebarOpen(false));

        subscriberThemeToggles.forEach((button) => button.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');

            setSubscriberThemeButtonState(isDark);
            try {
                localStorage.setItem('nap-monitoring-theme', isDark ? 'dark' : 'light');
            } catch (error) {
                // Theme changes remain active for this page if storage is unavailable.
            }
        }));
    </script>
    @include('components.session-timeout-warning')
    @filamentScripts
</body>
</html>
