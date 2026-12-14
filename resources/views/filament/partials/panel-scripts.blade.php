@include('components.sidebar-resizer')

<script>
    (() => {
        const root = document.documentElement;
        let themeTransitionTimeout;
        let wasDarkMode = root.classList.contains('dark');

        document.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) return;

            const detailsAction = event.target.closest('.fi-no-notification-actions button, .fi-no-notification-actions a');

            if (detailsAction?.textContent.trim() !== 'View details') return;

            const notification = detailsAction.closest('.fi-no-notification');
            const title = notification?.querySelector('.fi-no-notification-title')?.textContent.trim();
            const body = notification?.querySelector('.fi-no-notification-body')?.textContent.trim();

            if (!body) return;

            event.preventDefault();
            event.stopImmediatePropagation();
            window.alert([title, body].filter(Boolean).join('\n\n'));
        }, true);

        const startThemeTransition = () => {
            root.classList.add('fi-theme-transition');
            window.clearTimeout(themeTransitionTimeout);
            themeTransitionTimeout = window.setTimeout(() => {
                root.classList.remove('fi-theme-transition');
            }, 140);
        };

        document.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) return;

            const themeButton = event.target.closest('.fi-theme-switcher-btn');

            if (themeButton && themeButton.getAttribute('aria-checked') !== 'true') {
                startThemeTransition();
            }
        }, true);

        new MutationObserver(() => {
            const isDarkMode = root.classList.contains('dark');

            if (isDarkMode === wasDarkMode) return;

            wasDarkMode = isDarkMode;
            startThemeTransition();
        }).observe(root, { attributes: true, attributeFilter: ['class'] });

        const updateTopbar = (event = null) => {
            const scrollTop = Math.max(
                window.scrollY || 0,
                document.scrollingElement?.scrollTop || 0,
                event?.target instanceof Element ? event.target.scrollTop : 0,
            );

            document.documentElement.classList.toggle('fi-scrolled', scrollTop > 12);
        };

        const animateCurrentPage = (dashboardOnly = false) => {
            const dashboard = document.querySelector('.nap-dashboard');
            const targets = dashboardOnly ? [] : [...document.querySelectorAll('.fi-header, .fi-section, .fi-ta-ctn, .network-map-heading, .network-map-summary, .network-map-empty, .network-map-toolbar, .network-map-frame')]
                .filter((element) => !element.closest('.nap-dashboard, .fi-modal, .fi-modal-window'));

            if (dashboard) targets.push(...dashboard.children);

            targets.forEach((element) => {
                element.classList.remove('nap-enter-item');
            });

            targets.forEach((element, index) => {
                element.style.setProperty('--nap-enter-delay', `${Math.min(40 + index * 90, 630)}ms`);
            });

            void document.body.offsetWidth;
            requestAnimationFrame(() => targets.forEach((element) => {
                element.classList.remove('nap-enter-pending');
                element.classList.add('nap-enter-item');
            }));
        };

        const initialize = () => {
            updateTopbar();
            animateCurrentPage();
        };

        window.addEventListener('scroll', updateTopbar, { passive: true });
        document.addEventListener('scroll', updateTopbar, { passive: true, capture: true });
        document.addEventListener('livewire:navigated', initialize);

        let dashboardAnimationTimeout;
        new MutationObserver((mutations) => {
            const dashboardChanged = mutations.some((mutation) => {
                if (mutation.target instanceof Element && mutation.target.closest('.nap-dashboard')) return true;

                return [...mutation.addedNodes].some((node) =>
                    node instanceof Element && (
                        node.matches('.nap-dashboard') ||
                        node.closest('.nap-dashboard') ||
                        node.querySelector('.nap-dashboard')
                    ),
                );
            });

            if (!dashboardChanged) return;

            const dashboard = document.querySelector('.nap-dashboard');
            if (dashboard) {
                [...dashboard.children].forEach((element) => element.classList.add('nap-enter-pending'));
            }

            window.clearTimeout(dashboardAnimationTimeout);
            dashboardAnimationTimeout = window.setTimeout(() => animateCurrentPage(true), 120);
        }).observe(document.body, { childList: true, subtree: true });

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initialize, { once: true });
        } else {
            initialize();
        }
    })();
</script>
@include('components.session-timeout-warning')
