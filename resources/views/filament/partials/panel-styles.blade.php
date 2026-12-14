<style>
    .fi-user-menu .fi-dropdown-list:has(.fi-theme-switcher) { display: none; }
    .fi-theme-switcher { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .fi-theme-switcher > .fi-theme-switcher-btn:nth-child(3) { display: none; }

    .fi-ta-content-ctn { width: 100%; max-width: 100%; min-width: 0; }
    .fi-ta-table { width: 100% !important; max-width: 100% !important; min-width: 0 !important; table-layout: fixed !important; }
    .fi-ta-table > tbody { white-space: normal !important; }
    .fi-ta-table :is(.fi-ta-header-cell, .fi-ta-cell, .fi-ta-cell-content, .fi-ta-header-cell-sort-btn) { min-width: 0; white-space: normal !important; overflow-wrap: break-word; word-break: normal; hyphens: none; }
    .fi-ta-table .fi-ta-cell:has(.fi-ta-actions) .fi-ta-actions { flex-wrap: wrap; }
    .fi-ta-table .fi-ta-cell .fi-badge { max-width: 100%; white-space: normal; }
    .fi-ta-table :is(.fi-ta-header-cell, .fi-ta-cell) { padding-inline: clamp(.25rem, .7vw, .75rem); }
    .fi-ta-table :is(.fi-ta-actions, .fi-ta-cell:has(.fi-ta-actions) *) { min-width: 0; }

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

    body.modem-create-page-body .fi-main {
        width: 100% !important;
        max-width: none !important;
        min-height: calc(100dvh - 4rem) !important;
        padding: 0 !important;
    }

    body.modem-create-page-body .fi-page {
        display: flex;
        flex-direction: column;
        width: 100%;
        max-width: none;
        min-height: calc(100dvh - 4rem);
        padding: .5rem 1.25rem 1rem;
    }

    body.modem-create-page-body .fi-page > .fi-page-header-main-ctn {
        flex: 1;
        width: 100%;
        max-width: 100%;
        margin: 0;
        min-height: 0;
    }

    body.modem-create-page-body .fi-page-header-main-ctn {
        align-items: stretch;
        gap: 0;
        padding: 0 0 1rem !important;
        text-align: left;
    }

    body.modem-create-page-body .fi-page-main {
        display: flex;
        flex: 1;
        min-height: 0;
        flex-direction: column;
    }

    body.modem-create-page-body .fi-page-content {
        display: flex;
        flex: 1;
        width: 100%;
        max-width: 100%;
        min-height: 0;
        flex-direction: column;
        gap: 0;
    }

    body.modem-create-page-body .fi-page-content > * {
        width: 100% !important;
        max-width: 100% !important;
    }

    body.modem-create-page-body .fi-sc-form {
        flex: 1;
        width: 100% !important;
        max-width: none !important;
        min-height: 0;
        padding: clamp(1.25rem, 2vw, 2rem);
        border: 1px solid color-mix(in srgb, currentColor 18%, transparent);
        border-radius: .75rem;
        background: color-mix(in srgb, currentColor 2%, transparent);
    }

    body.modem-create-page-body .fi-sc-form .fi-fo-field-label-content {
        font-size: .75rem !important;
        line-height: 1.25rem;
    }

    body.modem-create-page-body .fi-sc-form .fi-fo-field-helper-text {
        font-size: .625rem !important;
        line-height: 1rem;
    }

    body.modem-create-page-body .fi-sc-form .fi-fo-field {
        row-gap: .25rem;
    }

    body.modem-create-page-body .fi-sc-form .fi-input,
    body.modem-create-page-body .fi-sc-form .fi-select-input {
        font-size: .75rem !important;
        line-height: 1.25rem;
    }

    body.modem-create-page-body .fi-sc-form .fi-input-wrp,
    body.modem-create-page-body .fi-sc-form .fi-select-input-ctn div[x-ref="select"] {
        min-height: 1.75rem;
    }

    body.modem-create-page-body .fi-sc-form .fi-input {
        padding: .25rem .5rem;
    }

    body.modem-create-page-body .fi-sc-form .fi-select-input {
        min-height: 1.75rem;
        padding: .25rem 2rem .25rem .5rem;
    }

    body.modem-create-page-body .fi-sc-form .fi-select-input-btn,
    body.modem-create-page-body .fi-sc-form .fi-select-input-value-ctn {
        min-height: 1.75rem;
        padding-block: .25rem;
    }

    body.modem-create-page-body .fi-sc-form .fi-fo-textarea textarea {
        height: 3rem;
        min-height: 3rem;
        padding: .35rem .5rem;
        line-height: 1.25rem;
    }

    body.modem-create-page-body .fi-sc-form .fi-btn {
        padding: .3rem .65rem;
        font-size: .75rem !important;
    }

    @media (max-width: 640px) {
        body.modem-create-page-body .fi-page { padding: .5rem .75rem .75rem; }
        body.modem-create-page-body .fi-page-header-main-ctn { padding-bottom: .5rem !important; }
        body.modem-create-page-body .fi-sc-form { padding: 1rem; }
    }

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

    .fi-body:has(.nap-staff-login),
    .fi-simple-layout:has(.nap-staff-login) {
        background: #f7f8fa !important;
    }

    .dark .fi-body:has(.nap-staff-login),
    .dark .fi-simple-layout:has(.nap-staff-login) {
        background: #08090b !important;
    }

    .fi-simple-main-ctn:has(.nap-staff-login) {
        width: 100%;
        max-width: none;
        padding: 0;
    }

    .fi-simple-main:has(.nap-staff-login) {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 0;
    }

    .nap-staff-login {
        --login-bg: #f7f8fa;
        --login-panel: #fff;
        --login-text: #111827;
        --login-muted: #64748b;
        --login-line: #dfe4eb;
        --login-accent: #168bd2;
        --login-subtle: #eef2f6;
        min-height: 100vh;
        background: var(--login-bg);
        color: var(--login-text);
        font-family: inherit;
    }

    .nap-staff-login * { font-family: inherit; }

    .dark .nap-staff-login {
        --login-bg: #08090b;
        --login-panel: #101114;
        --login-text: #f4f4f5;
        --login-muted: #a1a1aa;
        --login-line: #27282d;
        --login-accent: #38a9e5;
        --login-subtle: #15171a;
    }

    .nap-staff-login__header,
    .nap-staff-login__footer {
        display: flex;
        width: min(1320px, 100%);
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        margin: 0 auto;
        padding: 1.15rem 2rem;
    }

    .nap-staff-login__header { min-height: 5rem; border-bottom: 1px solid var(--login-line); }
    .nap-staff-login__brand { display: inline-flex; align-items: center; gap: .65rem; color: inherit; text-decoration: none; }
    .nap-staff-login__logo { display: block; width: auto; height: 3rem; max-width: 10rem; object-fit: contain; }
    .nap-staff-login__logo--dark { display: none; }
    .dark .nap-staff-login__logo--light { display: none; }
    .dark .nap-staff-login__logo--dark { display: block; }
    .nap-staff-login__divider { width: 1px; height: 1.7rem; background: var(--login-line); }
    .nap-staff-login__brand-name { font-size: .78rem; font-weight: 600; line-height: 1.15; }
    .nap-staff-login__brand-name small { display: block; margin-top: .2rem; color: var(--login-muted); font-size: .63rem; font-weight: 450; }
    .nap-staff-login__header-meta,
    .nap-staff-login__eyebrow,
    .nap-staff-login__panel-kicker,
    .nap-staff-login__footer { font-family: inherit; letter-spacing: 0; }
    .nap-staff-login__header-meta { display: flex; align-items: center; gap: .55rem; margin-left: auto; color: var(--login-muted); font-size: .67rem; }
    .nap-staff-login__header-meta span,
    .nap-staff-login__eyebrow span,
    .nap-staff-login__status-dot { width: .45rem; height: .45rem; border-radius: 50%; background: #10b981; box-shadow: 0 0 0 3px rgb(16 185 129 / 12%); }
    .nap-staff-login__home-link { color: var(--login-muted); font-size: .78rem; text-decoration: none; transition: color 140ms ease; }
    .nap-staff-login__home-link:hover { color: var(--login-accent); }

    .nap-staff-login__main { display: grid; width: min(1320px, 100%); min-height: calc(100svh - 9.5rem); grid-template-columns: minmax(0, 1fr) minmax(390px, .72fr); align-items: center; gap: clamp(2.5rem, 6vw, 6rem); margin: 0 auto; padding: 2rem; }
    .nap-staff-login__intro { max-width: 760px; }
    .nap-staff-login__eyebrow { display: flex; align-items: center; gap: .6rem; color: var(--login-muted); font-size: .68rem; font-weight: 650; }
    .nap-staff-login__intro h1 { margin: 1.5rem 0 1.25rem; color: var(--login-text); font-size: clamp(3.35rem, 6.2vw, 6.1rem); font-weight: 720; letter-spacing: -.07em; line-height: .96; }
    .nap-staff-login__intro h1 span { color: var(--login-accent); }
    .nap-staff-login__intro > p { max-width: 610px; margin: 0; color: var(--login-muted); font-size: 1rem; line-height: 1.8; }
    .nap-staff-login__capabilities { display: flex; flex-wrap: wrap; gap: .7rem 1.35rem; margin-top: 2.5rem; padding-top: 1.2rem; border-top: 1px solid var(--login-line); }
    .nap-staff-login__capabilities span { display: flex; align-items: center; gap: .5rem; color: var(--login-muted); font-size: .72rem; }
    .nap-staff-login__capabilities i { color: var(--login-accent); font-size: .63rem; font-style: normal; }

    .nap-staff-login__panel { padding: 1.6rem; border: 1px solid var(--login-line); background: var(--login-panel); box-shadow: 0 18px 55px rgb(0 0 0 / 8%); }
    .dark .nap-staff-login__panel { background-image: linear-gradient(rgb(255 255 255 / 1.5%) 1px, transparent 1px); background-size: 100% 3.2rem; box-shadow: 0 18px 55px rgb(0 0 0 / 28%); }
    .nap-staff-login__panel-kicker { color: var(--login-accent); font-size: .62rem; font-weight: 700; }
    .nap-staff-login__panel-kicker span { padding: 0 .25rem; color: var(--login-muted); }
    .nap-staff-login__panel-heading h2 { margin: 1rem 0 .35rem; color: var(--login-text); font-size: 1.55rem; font-weight: 680; letter-spacing: -.035em; }
    .nap-staff-login__panel-heading p { margin: 0; color: var(--login-muted); font-size: .82rem; line-height: 1.6; }
    .nap-staff-login__form { margin-top: 1.35rem; }
    .nap-staff-login__form .fi-sc-form { gap: 1.1rem; }
    .nap-staff-login__form .nap-captcha-field { display: flex; align-items: center; gap: .75rem; margin-top: 1rem; }
    .nap-staff-login__form .nap-captcha-field > .fi-fo-field-label-col { flex: 0 0 auto; }
    .nap-staff-login__form .nap-captcha-field .fi-fo-field-label { color: var(--login-text); font-size: .76rem; font-weight: 600; white-space: nowrap; }
    .nap-staff-login__form .nap-captcha-field > .fi-fo-field-content-col { flex: 0 0 7.5rem; min-width: 0; }
    .nap-staff-login__form .nap-captcha-field .fi-fo-text-input { width: 7.5rem; max-width: 7.5rem; }
    .nap-staff-login__form .nap-captcha-field .fi-input-wrp { min-height: 2.75rem; border: 1px solid var(--login-line); border-radius: .35rem; background: var(--login-panel); box-shadow: none; }
    .nap-staff-login__form .nap-captcha-field .fi-input { min-height: 2.75rem; padding: .65rem .75rem; background: transparent; color: var(--login-text); font-size: .85rem; }
    .nap-staff-login__panel-footer { display: flex; align-items: center; gap: .6rem; margin-top: 1.15rem; padding-top: .8rem; border-top: 1px solid var(--login-line); color: var(--login-muted); font-size: .68rem; }
    .nap-staff-login__status-dot { width: .4rem; height: .4rem; }
    .nap-staff-login__footer { min-height: 4.5rem; border-top: 1px solid var(--login-line); color: var(--login-muted); font-size: .61rem; }
    .nap-staff-login__footer i { padding: 0 .25rem; font-style: normal; }

    @media (max-width: 900px) {
        .nap-staff-login__main { min-height: auto; grid-template-columns: 1fr; gap: 2.5rem; padding-top: 2.5rem; padding-bottom: 2.5rem; }
        .nap-staff-login__intro { max-width: 680px; }
        .nap-staff-login__panel { width: min(600px, 100%); }
    }

    @media (max-width: 600px) {
        .nap-staff-login__form .nap-captcha-field { flex-wrap: wrap; }
        .nap-staff-login__header, .nap-staff-login__footer { padding-right: 1rem; padding-left: 1rem; }
        .nap-staff-login__header { gap: .75rem; }
        .nap-staff-login__logo { height: 2.35rem; max-width: 7rem; }
        .nap-staff-login__brand-name { font-size: .67rem; }
        .nap-staff-login__brand-name small { font-size: .57rem; }
        .nap-staff-login__header-meta { display: none; }
        .nap-staff-login__home-link { margin-left: auto; font-size: .68rem; }
        .nap-staff-login__main { gap: 2rem; padding: 2rem 1rem; }
        .nap-staff-login__intro h1 { font-size: clamp(3rem, 13vw, 4.25rem); }
        .nap-staff-login__intro > p { font-size: .9rem; }
        .nap-staff-login__capabilities { gap: .65rem 1rem; margin-top: 1.75rem; }
        .nap-staff-login__capabilities span { font-size: .65rem; }
        .nap-staff-login__panel { padding: 1.3rem; }
        .nap-staff-login__footer { align-items: flex-start; flex-direction: column; justify-content: center; gap: .45rem; }
    }

</style>
