<style>
    html.fi-theme-transition *,
    html.fi-theme-transition *::before,
    html.fi-theme-transition *::after {
        transition-property: color, fill, stroke !important;
        transition-duration: 80ms !important;
        transition-timing-function: cubic-bezier(.2, .8, .2, 1) !important;
    }

    html.fi-theme-transition :is(
        .fi-body, .fi-topbar, .fi-sidebar, .fi-main, .fi-section,
        .fi-ta-ctn, .fi-ta-header-ctn, .fi-ta-row, .fi-input-wrp,
        .fi-dropdown-panel, .fi-modal-window, .fi-sidebar-item-btn,
        .nap-dashboard__inventory-card, .nap-dashboard__status-card,
        .nap-dashboard__package-card, .nap-dashboard__action-card,
        .nap-dashboard__metric-card, .nap-dashboard__overview-row,
        .network-map-stat, .network-map-toolbar, .network-map-frame,
        .network-map-button, .network-map-filter
    ),
    html.fi-theme-transition .fi-topbar-ctn::before {
        transition-property: color, fill, stroke, background-color, border-color, box-shadow !important;
        transition-duration: 80ms !important;
        transition-timing-function: cubic-bezier(.2, .8, .2, 1) !important;
    }

    .fi-logo .nap-brand-lockup {
        display: inline-flex;
        height: 100%;
        align-items: center;
        gap: .55rem;
        white-space: nowrap;
    }

    .fi-logo .nap-brand-lockup img {
        display: block;
        width: auto;
        height: 3.8rem;
        max-width: 20rem;
        object-fit: contain;
    }

    .fi-logo .nap-brand-lockup__name {
        font-size: .78rem;
        font-weight: 600;
        letter-spacing: 0;
        line-height: 1.1;
    }

    .nap-topbar-location {
        display: inline-flex;
        align-items: center;
        gap: .2rem;
        margin-right: .75rem;
        color: #64748b;
        font-size: .68rem;
        font-weight: 500;
        line-height: 1;
        white-space: nowrap;
    }

    .nap-topbar-location svg {
        width: .85rem;
        height: .85rem;
        flex: 0 0 .85rem;
        stroke: currentColor;
        stroke-width: 1.7;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .dark .nap-topbar-location {
        color: #a1a1aa;
    }

    .fi-topbar-ctn {
        position: sticky;
        width: 100%;
        overflow: visible !important;
        isolation: isolate;
    }

    .fi-topbar-ctn::before {
        position: absolute;
        z-index: -1;
        inset: 0;
        border: 1px solid transparent;
        border-radius: 0;
        background-color: transparent;
        box-shadow: none;
        content: '';
        opacity: 0;
        pointer-events: none;
        transform: translateY(-8px) scale(.985);
        transition:
            inset 480ms cubic-bezier(.22, 1, .36, 1),
            border-radius 480ms cubic-bezier(.22, 1, .36, 1),
            background-color 360ms ease,
            border-color 360ms ease,
            box-shadow 420ms ease,
            backdrop-filter 420ms ease,
            opacity 260ms ease,
            transform 480ms cubic-bezier(.22, 1, .36, 1);
    }

    .fi-topbar-ctn > .fi-topbar {
        position: relative;
        z-index: 1;
    }

    .fi-topbar {
        background-color: transparent !important;
        box-shadow: none !important;
        padding-inline: 1.5rem;
        min-height: 4rem;
        padding-block: 0;
    }

    html.fi-scrolled .fi-topbar-ctn::before {
        inset: 0;
        border-bottom: 1px solid rgb(15 23 42 / 10%);
        border-radius: 0;
        background-color: rgb(255 255 255 / 88%);
        box-shadow: 0 8px 24px rgb(15 23 42 / 10%);
        backdrop-filter: blur(18px) saturate(1.2);
        opacity: 1;
        transform: translateY(0);
    }

    .dark.fi-scrolled .fi-topbar-ctn::before {
        border-bottom-color: rgb(255 255 255 / 10%);
        background-color: rgb(18 18 21 / 90%);
        box-shadow: 0 8px 24px rgb(0 0 0 / 24%);
    }

    @media (max-width: 640px) {
        .fi-topbar { padding-inline: 1rem; }
    }

    .fi-sidebar-item-btn {
        transform-origin: left center;
        transition:
            background-color 240ms ease,
            transform 280ms cubic-bezier(.2, .9, .25, 1.25),
            box-shadow 240ms ease;
    }

    .fi-sidebar-item-btn:hover {
        background-color: rgb(14 165 233 / 9%);
        transform: scale(1.035);
        box-shadow: 0 5px 16px rgb(0 0 0 / 12%);
    }

    .dark .fi-sidebar-item-btn:hover {
        background-color: rgb(56 189 248 / 14%);
    }

    .fi-sidebar-item-icon {
        transition: transform 280ms cubic-bezier(.2, .9, .25, 1.25);
    }

    .fi-sidebar-item-btn:hover .fi-sidebar-item-icon {
        transform: scale(1.08);
    }

    .fi-dropdown-panel[role="menu"] {
        transform-origin: top right;
        transition:
            opacity 220ms ease,
            transform 260ms cubic-bezier(.22, 1, .36, 1),
            box-shadow 220ms ease;
    }

    .fi-dropdown-panel[role="menu"].fi-opacity-0 {
        opacity: 0;
        transform: translateY(-6px) scale(.96);
    }

    .fi-page { position: relative; }

    .nap-enter-pending { opacity: 0 !important; }

    .nap-enter-item {
        animation: nap-stagger-enter 880ms cubic-bezier(.16, 1, .3, 1) both;
        animation-delay: var(--nap-enter-delay, 40ms);
        transform-origin: center bottom;
    }

    .fi-page:has(.fi-modal.fi-modal-open),
    .fi-page:has(.fi-modal-window[class*="fi-transition-leave"]) {
        z-index: 60;
    }

    @keyframes nap-stagger-enter {
        from {
            opacity: 0;
            filter: blur(7px);
            transform: perspective(900px) translateY(44px) scale(.96) rotateX(4deg);
        }

        to {
            opacity: 1;
            filter: blur(0);
        transform: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .fi-topbar-ctn::before {
            transition-duration: 480ms !important;
        }

        .fi-sidebar-item-btn,
        .fi-sidebar-item-icon {
            transition-duration: 280ms !important;
        }

        .fi-dropdown-panel[role="menu"] {
            transition-duration: 260ms !important;
        }

        .nap-enter-item {
            animation-duration: 880ms !important;
            animation-iteration-count: 1 !important;
        }

    }

</style>
