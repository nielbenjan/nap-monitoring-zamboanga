<div class="nap-home nap-home--entering">
    <header class="nap-home__header">
        <div class="nap-home__header-inner">
            <a class="nap-home__brand" href="{{ route('landing') }}" aria-label="NAP Monitoring System home">
                <img class="nap-home__logo nap-home__logo--light" src="{{ asset('images/parasat-logo-black.png') }}" alt="Parasat HD">
                <img class="nap-home__logo nap-home__logo--dark" src="{{ asset('images/parasat-logo-white.png') }}" alt="">
                <span class="nap-home__brand-divider" aria-hidden="true"></span>
                <span class="nap-home__brand-name">NAP Monitoring System</span>
            </a>

            <nav class="nap-home__nav" aria-label="Main navigation">
                <a href="#overview">Overview</a>
                <a href="#workspace">Workspace</a>
            </nav>

            <div class="nap-home__theme" role="group" aria-label="Color theme">
                <button type="button" data-theme-mode="light" aria-pressed="false">Light</button>
                <button type="button" data-theme-mode="dark" aria-pressed="false">Dark</button>
                <button type="button" data-theme-mode="system" aria-pressed="false">System</button>
            </div>

            <div class="nap-home__actions">
                <a class="fi-btn fi-size-md fi-color-gray fi-outlined" href="{{ route('subscriber.login') }}">Subscriber Sign In</a>
                <a class="fi-btn fi-size-md fi-color-primary" href="{{ route('filament.admin.auth.login') }}">Staff Sign In</a>
            </div>
        </div>
    </header>

    <main class="nap-home__main">
        <div class="nap-home__page-heading">
            <div>
                <div class="nap-home__eyebrow"><span></span> Network Operations · Zamboanga</div>
                <h1>Keep every network<br><span>connection in view.</span></h1>
                <p>Manage network equipment, access points, and subscriber services across Zamboanga from one connected workspace.</p>
                <div class="nap-home__hero-actions">
                    <a class="fi-btn fi-size-md fi-color-primary" href="{{ route('filament.admin.auth.login') }}">Open Staff Workspace <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>

        <section id="overview" class="nap-home__overview" aria-label="System overview">
            <x-filament::section class="nap-home__welcome" heading="Network Overview" description="A shared workspace for the teams that plan, maintain, and support the local network.">
                <div class="nap-home__welcome-grid">
                    <div class="nap-home__welcome-copy">
                        <h2>See how the network connects.</h2>
                        <p>Keep equipment records, connection points, subscriber details, and service activity organized around the network they belong to.</p>
                        <div class="nap-home__welcome-actions">
                            <a class="fi-btn fi-size-md fi-color-primary" href="{{ route('filament.admin.auth.login') }}">Go to the Dashboard <span aria-hidden="true">→</span></a>
                            <a class="fi-btn fi-size-md fi-color-gray fi-outlined" href="#workspace">Explore The Workspace</a>
                        </div>
                    </div>

                    <div class="nap-home__topology" aria-label="Network layers: OLT, LCP, and NAP">
                        <div class="nap-home__topology-line nap-home__topology-line--vertical"></div>
                        <div class="nap-home__topology-line nap-home__topology-line--branch"></div>
                        <div class="nap-home__topology-node nap-home__topology-node--olt"><span class="nap-home__topology-icon">OLT</span><span><strong>Core equipment</strong><small>Optical line terminal</small></span></div>
                        <div class="nap-home__topology-children">
                            <div class="nap-home__topology-node"><span class="nap-home__topology-icon nap-home__topology-icon--green">LCP</span><span><strong>Connection points</strong><small>Local distribution</small></span></div>
                            <div class="nap-home__topology-node"><span class="nap-home__topology-icon nap-home__topology-icon--amber">NAP</span><span><strong>Access points</strong><small>Subscriber connections</small></span></div>
                        </div>
                    </div>
                </div>
            </x-filament::section>

            <div class="nap-home__summary-grid">
                <x-filament::section class="nap-home__summary-card" heading="Network Inventory">
                    <p>Manage devices, OLTs, LCPs, and NAPs, with their configuration and capacity.</p>
                </x-filament::section>
                <x-filament::section class="nap-home__summary-card" heading="Subscriber Services">
                    <p>Review subscriber records, service status, package assignments, and connection details.</p>
                </x-filament::section>
                <x-filament::section class="nap-home__summary-card" heading="Team Workspace">
                    <p>Give staff access to the tools and network information their roles require.</p>
                </x-filament::section>
            </div>
        </section>

        <section id="workspace" class="nap-home__workspace" aria-label="Workspace access">
            <x-filament::section heading="Choose your workspace" description="Sign in to continue to the tools available for your account.">
                <div class="nap-home__access-grid">
                    <div class="nap-home__access-card">
                        <div><span class="nap-home__access-mark">N</span></div>
                        <div class="nap-home__access-copy"><h2>Network Staff</h2><p>Manage network inventory, map locations, subscriber services, and reports.</p></div>
                        <a class="fi-btn fi-size-md fi-color-primary" href="{{ route('filament.admin.auth.login') }}">Staff Sign In <span aria-hidden="true">→</span></a>
                    </div>
                    <div class="nap-home__access-card">
                        <div><span class="nap-home__access-mark nap-home__access-mark--secondary">S</span></div>
                        <div class="nap-home__access-copy"><h2>Subscribers</h2><p>View service information or create an account to request a connection.</p></div>
                        <div class="nap-home__access-actions">
                            <a class="fi-btn fi-size-md fi-color-gray fi-outlined" href="{{ route('subscriber.login') }}">Sign In</a>
                            <a class="fi-btn fi-size-md fi-color-gray fi-outlined" href="{{ route('subscriber.register') }}">Create Account</a>
                        </div>
                    </div>
                </div>
            </x-filament::section>
        </section>

        <footer class="nap-home__footer">
            <span>Parasat Cable TV, Inc.</span>
            <span>NAP Monitoring System · Zamboanga City, Philippines · © {{ now()->year }}</span>
        </footer>
    </main>
</div>

@script
<script>
    (() => {
        const home = document.querySelector('.nap-home');
        if (home) window.requestAnimationFrame(() => window.requestAnimationFrame(() => home.classList.remove('nap-home--entering')));

        const themeButtons = [...document.querySelectorAll('[data-theme-mode]')];
        const themeKey = 'filament:theme:mode';
        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');

        const applyTheme = (mode, persist = false) => {
            const resolvedMode = mode === 'system' ? (systemTheme.matches ? 'dark' : 'light') : mode;
            document.documentElement.classList.toggle('dark', resolvedMode === 'dark');
            document.documentElement.style.colorScheme = resolvedMode;
            themeButtons.forEach((button) => {
                button.setAttribute('aria-pressed', String(button.dataset.themeMode === mode));
            });

            if (persist) {
                localStorage.setItem(themeKey, mode);
                window.dispatchEvent(new CustomEvent('theme-changed', { detail: mode }));
            }
        };

        applyTheme(localStorage.getItem(themeKey) || 'system');
        themeButtons.forEach((button) => {
            button.addEventListener('click', () => applyTheme(button.dataset.themeMode, true));
        });
        systemTheme.addEventListener('change', () => {
            if ((localStorage.getItem(themeKey) || 'system') === 'system') applyTheme('system');
        });

        const header = document.querySelector('.nap-home__header');
        if (!header || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        let previousY = window.scrollY;
        let scheduled = false;

        window.addEventListener('scroll', () => {
            if (scheduled) return;
            scheduled = true;
            window.requestAnimationFrame(() => {
                const currentY = window.scrollY;
                if (currentY < 80 || currentY < previousY - 4) header.classList.remove('is-hidden');
                else if (currentY > previousY + 4) header.classList.add('is-hidden');
                previousY = currentY;
                scheduled = false;
            });
        }, { passive: true });
    })();
</script>
@endscript
