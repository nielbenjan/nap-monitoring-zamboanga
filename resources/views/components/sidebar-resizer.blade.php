<style>
    .nap-sidebar-resize-handle {
        position: absolute;
        z-index: 5;
        inset-block: 0;
        inset-inline-end: 0;
        width: 8px;
        cursor: col-resize;
        touch-action: none;
        user-select: none;
    }

    .nap-sidebar-resize-handle::before {
        position: absolute;
        inset-block: 0;
        inset-inline-start: 3px;
        width: 2px;
        background: transparent;
        content: '';
        transition: background-color 120ms ease;
    }

    .nap-sidebar-resize-handle:hover::before,
    .nap-sidebar-resize-handle:focus-visible::before,
    .nap-sidebar-resize-handle[aria-valuenow]:active::before {
        background: #60a5fa;
    }

    .nap-sidebar-resizing,
    .nap-sidebar-resizing * {
        cursor: col-resize !important;
        user-select: none !important;
    }

    @media (max-width: 1023px) {
        .nap-sidebar-resize-handle[data-sidebar-kind="filament"] { display: none; }
    }

    @media (max-width: 767px) {
        .nap-sidebar-resize-handle[data-sidebar-kind="subscriber"] { display: none; }
    }

    @media (max-width: 680px) {
        .nap-sidebar-resize-handle[data-sidebar-kind="workspace"] { display: none; }
    }
</style>

<script>
    (() => {
        const desktopSizes = {
            filament: 1024,
            subscriber: 768,
            workspace: 681,
        };
        const sidebarDefinitions = [
            { selector: '.fi-main-sidebar', kind: 'filament', minimum: 224, maximum: 420, initial: 256 },
            { selector: '#subscriber-sidebar', kind: 'subscriber', minimum: 72, maximum: 360, initial: 256 },
            { selector: '#workspace-sidebar', kind: 'workspace', minimum: 224, maximum: 420, initial: 264 },
        ];
        const widths = new WeakMap();

        const setSidebarWidth = (sidebar, kind, width, save = false) => {
            const definition = sidebarDefinitions.find((item) => item.kind === kind);
            const nextWidth = Math.round(Math.max(definition.minimum, Math.min(definition.maximum, width)));

            widths.set(sidebar, nextWidth);
            sidebar.dataset.sidebarExpanded = String(nextWidth >= 176);

            if (kind === 'subscriber') {
                document.documentElement.style.setProperty('--nap-subscriber-sidebar-width', `${nextWidth}px`);
            } else if (kind === 'workspace') {
                document.documentElement.style.setProperty('--nap-workspace-sidebar-width', `${nextWidth}px`);
            } else {
                document.documentElement.style.setProperty('--sidebar-width', `${nextWidth}px`);
                sidebar.style.width = `${nextWidth}px`;
                sidebar.style.flexBasis = `${nextWidth}px`;
            }

            const handle = sidebar.querySelector('.nap-sidebar-resize-handle');
            handle?.setAttribute('aria-valuenow', String(nextWidth));

            if (save) {
                try {
                    localStorage.setItem(`nap-sidebar-width-${kind}`, String(nextWidth));
                } catch (error) {
                    // Resizing still works when browser storage is unavailable.
                }
            }

            return nextWidth;
        };

        const readSavedWidth = (kind, fallback) => {
            try {
                const savedWidth = Number(localStorage.getItem(`nap-sidebar-width-${kind}`));

                return Number.isFinite(savedWidth) && savedWidth > 0 ? savedWidth : fallback;
            } catch (error) {
                return fallback;
            }
        };

        const setupSidebar = ({ selector, kind, minimum, maximum, initial }) => {
            const sidebar = document.querySelector(selector);

            if (!sidebar || sidebar.dataset.sidebarResizeReady === 'true') {
                return;
            }

            sidebar.dataset.sidebarResizeReady = 'true';
            const currentWidth = kind === 'filament'
                ? sidebar.getBoundingClientRect().width
                : initial;
            const handle = document.createElement('div');

            handle.className = 'nap-sidebar-resize-handle';
            handle.dataset.sidebarKind = kind;
            handle.setAttribute('role', 'separator');
            handle.setAttribute('aria-label', 'Resize navigation panel');
            handle.setAttribute('aria-orientation', 'vertical');
            handle.setAttribute('aria-valuemin', String(minimum));
            handle.setAttribute('aria-valuemax', String(maximum));
            handle.setAttribute('tabindex', '0');
            sidebar.append(handle);

            let width = readSavedWidth(kind, currentWidth || initial);
            let dragStart = null;

            let hasSavedWidth = false;
            try {
                hasSavedWidth = localStorage.getItem(`nap-sidebar-width-${kind}`) !== null;
            } catch (error) {
                hasSavedWidth = false;
            }

            if (kind !== 'filament' || hasSavedWidth) {
                width = setSidebarWidth(sidebar, kind, width);
            } else {
                width = Math.round(width);
                widths.set(sidebar, width);
                sidebar.dataset.sidebarExpanded = String(width >= 176);
                handle.setAttribute('aria-valuenow', String(width));
            }

            const resizeToPointer = (event) => {
                const direction = getComputedStyle(sidebar).direction === 'rtl' ? -1 : 1;

                setSidebarWidth(sidebar, kind, dragStart.width + ((event.clientX - dragStart.x) * direction));
            };

            handle.addEventListener('pointerdown', (event) => {
                if (window.innerWidth < desktopSizes[kind] || (kind === 'workspace' && document.body.classList.contains('sidebar-closed'))) {
                    return;
                }

                event.preventDefault();
                dragStart = { x: event.clientX, width: widths.get(sidebar) };
                handle.setPointerCapture(event.pointerId);
                document.documentElement.classList.add('nap-sidebar-resizing');
            });

            handle.addEventListener('pointermove', (event) => {
                if (dragStart) {
                    resizeToPointer(event);
                }
            });

            const finishResize = () => {
                if (!dragStart) {
                    return;
                }

                dragStart = null;
                document.documentElement.classList.remove('nap-sidebar-resizing');
                setSidebarWidth(sidebar, kind, widths.get(sidebar), true);
            };

            handle.addEventListener('pointerup', finishResize);
            handle.addEventListener('pointercancel', finishResize);
            handle.addEventListener('lostpointercapture', finishResize);
            handle.addEventListener('keydown', (event) => {
                const direction = getComputedStyle(sidebar).direction === 'rtl' ? -1 : 1;
                let nextWidth = widths.get(sidebar);

                if (event.key === 'ArrowRight') {
                    nextWidth += 16 * direction;
                } else if (event.key === 'ArrowLeft') {
                    nextWidth -= 16 * direction;
                } else if (event.key === 'Home') {
                    nextWidth = minimum;
                } else if (event.key === 'End') {
                    nextWidth = maximum;
                } else {
                    return;
                }

                event.preventDefault();
                setSidebarWidth(sidebar, kind, nextWidth, true);
            });
        };

        const initializeSidebarResizers = () => {
            sidebarDefinitions.forEach(setupSidebar);
        };

        window.NapSidebarResizer = {
            toggle(sidebar) {
                const currentWidth = widths.get(sidebar) ?? sidebar.getBoundingClientRect().width;
                const minimum = sidebarDefinitions.find((item) => item.selector === `#${sidebar.id}`)?.minimum ?? 72;

                return setSidebarWidth(sidebar, 'subscriber', currentWidth < 176 ? 240 : minimum, true);
            },
        };

        initializeSidebarResizers();
        document.addEventListener('livewire:navigated', initializeSidebarResizers);
    })();
</script>
