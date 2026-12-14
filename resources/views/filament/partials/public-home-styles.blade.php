<style>
    .fi-body,
    .fi-main-ctn,
    .fi-main,
    .fi-page,
    .fi-page-content {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        gap: 0 !important;
    }

    .fi-body { background: #f9fafb !important; }
    .dark .fi-body { background: #09090b !important; }

    .nap-home {
        min-height: 100vh;
        background: #f9fafb;
        color: #111827;
        --home-muted: #6b7280;
        --home-border: #e5e7eb;
        --home-panel: #fff;
        --home-subtle: #f3f4f6;
        --home-blue: #2563eb;
        --home-green: #059669;
        --home-amber: #d97706;
    }

    .dark .nap-home {
        background: #09090b;
        color: #f3f4f6;
        --home-muted: #a1a1aa;
        --home-border: #343840;
        --home-panel: #18181b;
        --home-subtle: #27272a;
        --home-blue: #60a5fa;
        --home-green: #34d399;
        --home-amber: #fbbf24;
    }

    .nap-home__header {
        position: sticky;
        z-index: 30;
        top: 0;
        border-bottom: 1px solid color-mix(in srgb, var(--home-border) 65%, transparent);
        background: color-mix(in srgb, var(--home-panel) 80%, transparent);
        backdrop-filter: blur(12px);
        box-shadow: 0 1px 14px rgb(0 0 0 / 4%);
        transition: transform 260ms cubic-bezier(.22,.61,.36,1), background-color 160ms ease;
        will-change: transform;
    }

    .dark .nap-home__header {
        border-bottom-color: rgb(113 113 122 / 10%);
        background: color-mix(in srgb, #18181b 8%, #09090b);
        box-shadow: 0 1px 12px rgb(0 0 0 / 8%);
    }

    .nap-home__header.is-hidden { transform: translateY(-105%); }
    .nap-home__header-inner { display: flex; width: min(1280px, 100%); min-height: 5.25rem; align-items: center; justify-content: space-between; gap: 1.5rem; margin: 0 auto; padding: .65rem 1.5rem; }
    .nap-home__brand { display: inline-flex; flex: 0 0 auto; align-items: center; gap: .55rem; color: inherit; text-decoration: none; }
    .nap-home__logo { width: auto; height: 3.8rem; max-width: 20rem; object-fit: contain; }
    .nap-home__logo--dark { display: none; }
    .dark .nap-home__logo--light { display: none; }
    .dark .nap-home__logo--dark { display: block; }
    .nap-home__brand-divider { width: 1px; height: 1.8rem; background: var(--home-border); }
    .nap-home__brand-name { font-size: .78rem; font-weight: 600; letter-spacing: 0; line-height: 1.1; }
    .nap-home__brand-name small { display: block; margin-top: .2rem; color: var(--home-muted); font-size: .62rem; font-weight: 400; }
    .nap-home__nav { display: flex; align-items: center; gap: 1.8rem; margin-left: auto; }
    .nap-home__nav a { color: var(--home-muted); font-size: .8125rem; font-weight: 500; text-decoration: none; transition: color 140ms ease; }
    .nap-home__nav a:hover { color: var(--home-blue); }
    .nap-home__actions { display: flex; align-items: center; gap: .6rem; }
    .nap-home .fi-btn { text-decoration: none; }
    .nap-home__theme { display: flex; flex: 0 0 auto; align-items: center; margin-left: .4rem; }
    .nap-home__theme button { display: grid; width: 2.55rem; height: 2.55rem; place-items: center; border: 1px solid var(--home-border); border-radius: 50%; background: var(--home-subtle); color: var(--home-muted); cursor: pointer; transition: color 120ms ease, background-color 120ms ease, border-color 120ms ease, transform 120ms ease; }
    .nap-home__theme button:hover { border-color: color-mix(in srgb, var(--home-blue) 45%, var(--home-border)); color: var(--home-blue); transform: translateY(-1px); }
    .nap-home__theme svg { width: 1.15rem; height: 1.15rem; fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.8; }
    .nap-home__theme-icon--moon { display: none; }
    .dark .nap-home__theme-icon--sun { display: none; }
    .dark .nap-home__theme-icon--moon { display: block; }

    .nap-home__main { width: min(1280px, 100%); margin: 0 auto; padding: 0 1.5rem 2rem; }
    .nap-home__page-heading { display: flex; min-height: 31rem; align-items: center; justify-content: space-between; gap: 2.5rem; padding: 4rem 0 5rem; }
    .nap-home__page-heading > div { max-width: 1000px; }
    .nap-home__page-heading h1 { margin: 1.25rem 0 1.1rem; color: inherit; font-size: clamp(3.5rem, 7.3vw, 6.25rem); font-weight: 720; letter-spacing: -.07em; line-height: .98; }
    .nap-home__page-heading h1 span { color: var(--home-blue); }
    .nap-home__page-heading p { max-width: 650px; margin: 0; color: var(--home-muted); font-size: 1.12rem; line-height: 1.75; }
    .nap-home__hero-actions { display: flex; margin-top: 2rem; }
    .nap-home__eyebrow { display: flex; align-items: center; gap: .5rem; color: var(--home-muted); font-size: .75rem; font-weight: 550; }
    .nap-home__eyebrow span { width: .5rem; height: .5rem; border-radius: 50%; background: var(--home-green); box-shadow: 0 0 0 3px color-mix(in srgb, var(--home-green) 15%, transparent); }
    .nap-home__overview { display: grid; gap: 2rem; scroll-margin-top: 5.5rem; }
    .nap-home .nap-home__welcome.fi-section { padding: .75rem; }
    .nap-home__welcome .fi-section-content { padding: 1.5rem; }
    .nap-home .fi-section { border-color: var(--home-border); background: var(--home-panel); }
    .nap-home__welcome-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(360px, .85fr); align-items: center; gap: 3rem; padding: 1.5rem; }
    .nap-home__welcome-copy h2 { margin: 0 0 .85rem; color: inherit; font-size: 1.75rem; font-weight: 650; letter-spacing: -.035em; }
    .nap-home__welcome-copy p, .nap-home__summary-card p, .nap-home__access-copy p { margin: 0; color: var(--home-muted); font-size: .875rem; line-height: 1.65; }
    .nap-home__welcome-actions { display: flex; flex-wrap: wrap; gap: .65rem; margin-top: 1.75rem; }

    .nap-home__topology { position: relative; display: grid; gap: .75rem; padding: 1rem; border: 1px solid var(--home-border); border-radius: .75rem; background: var(--home-subtle); }
    .nap-home__topology-line { position: absolute; z-index: 0; border-color: color-mix(in srgb, var(--home-blue) 38%, var(--home-border)); }
    .nap-home__topology-line--vertical { top: 3.7rem; left: 2.05rem; height: 3.15rem; border-left: 1px dashed; }
    .nap-home__topology-line--branch { top: 6.8rem; right: 2rem; left: 2.05rem; border-top: 1px dashed; }
    .nap-home__topology-node { position: relative; z-index: 1; display: flex; min-height: 3.15rem; align-items: center; gap: .7rem; padding: .5rem .65rem; border: 1px solid var(--home-border); border-radius: .625rem; background: var(--home-panel); }
    .nap-home__topology-node--olt { width: fit-content; min-width: 13.5rem; }
    .nap-home__topology-children { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem; padding-top: .35rem; }
    .nap-home__topology-icon { display: grid; width: 2.15rem; height: 2.15rem; flex: 0 0 auto; place-items: center; border-radius: .55rem; background: color-mix(in srgb, var(--home-blue) 12%, var(--home-panel)); color: var(--home-blue); font-size: .65rem; font-weight: 750; }
    .nap-home__topology-icon--green { background: color-mix(in srgb, var(--home-green) 12%, var(--home-panel)); color: var(--home-green); }
    .nap-home__topology-icon--amber { background: color-mix(in srgb, var(--home-amber) 12%, var(--home-panel)); color: var(--home-amber); }
    .nap-home__topology-node strong { display: block; color: inherit; font-size: .75rem; font-weight: 600; }
    .nap-home__topology-node small { display: block; margin-top: .15rem; color: var(--home-muted); font-size: .65rem; }

    .nap-home__summary-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.25rem; }
    .nap-home__summary-card .fi-section-content { min-height: 5.25rem; }
    .nap-home__summary-card .fi-section-header { padding-bottom: .65rem; }
    .nap-home__summary-card p { font-size: .8125rem; }
    .nap-home__footer { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: 1.5rem; padding: 1rem .25rem; border-top: 1px solid var(--home-border); color: var(--home-muted); font-size: .75rem; }

    .nap-home__page-heading .nap-home__eyebrow,
    .nap-home__page-heading h1,
    .nap-home__page-heading p,
    .nap-home__hero-actions,
    .nap-home__overview > .nap-home__welcome,
    .nap-home__summary-grid > *,
    .nap-home__footer {
        transition: opacity 650ms cubic-bezier(.16, 1, .3, 1), transform 650ms cubic-bezier(.16, 1, .3, 1);
    }

    .nap-home--entering .nap-home__page-heading .nap-home__eyebrow,
    .nap-home--entering .nap-home__page-heading h1,
    .nap-home--entering .nap-home__page-heading p,
    .nap-home--entering .nap-home__hero-actions,
    .nap-home--entering .nap-home__overview > .nap-home__welcome,
    .nap-home--entering .nap-home__summary-grid > *,
    .nap-home--entering .nap-home__footer {
        opacity: 0;
        transform: translate3d(0, 28px, 0);
    }

    .nap-home__page-heading h1 { transition-delay: 90ms; }
    .nap-home__page-heading p { transition-delay: 180ms; }
    .nap-home__hero-actions { transition-delay: 270ms; }
    .nap-home__overview > .nap-home__welcome { transition-delay: 410ms; }
    .nap-home__summary-grid > :nth-child(1) { transition-delay: 520ms; }
    .nap-home__summary-grid > :nth-child(2) { transition-delay: 620ms; }
    .nap-home__summary-grid > :nth-child(3) { transition-delay: 720ms; }
    .nap-home__footer { transition-delay: 950ms; }

    @media (max-width: 900px) {
        .nap-home__header-inner { padding-right: 1.25rem; padding-left: 1.25rem; }
        .nap-home__main { padding-right: 1.25rem; padding-left: 1.25rem; }
        .nap-home__nav { display: none; }
        .nap-home__welcome-grid { grid-template-columns: 1fr; }
        .nap-home__topology { max-width: 38rem; }
        .nap-home__page-heading { min-height: 27rem; }
        .nap-home__page-heading h1 { font-size: clamp(3.3rem, 8vw, 5rem); }
    }

    @media (max-width: 640px) {
        .nap-home__header-inner { min-height: 3.8rem; gap: .5rem; padding: .55rem .85rem; }
        .nap-home__logo { height: 2.3rem; max-width: 7rem; }
        .nap-home__brand { gap: .45rem; }
        .nap-home__brand-name { font-size: .68rem; }
        .nap-home__brand-name small { font-size: .56rem; }
        .nap-home__actions { gap: .35rem; }
        .nap-home__actions .fi-btn { min-height: 2rem; padding: 0 .55rem; font-size: .65rem; }
        .nap-home__header-inner { flex-wrap: wrap; }
        .nap-home__actions { order: 2; margin-left: auto; }
        .nap-home__theme { order: 2; width: auto; margin: 0 0 0 .35rem; }
        .nap-home__main { padding: 1.25rem .85rem; }
        .nap-home__page-heading { min-height: 0; align-items: flex-start; flex-direction: column; gap: 1.5rem; padding: 4.75rem 0 3.5rem; }
        .nap-home__page-heading h1 { font-size: clamp(3.2rem, 13vw, 4.5rem); }
        .nap-home__page-heading p { font-size: 1rem; }
        .nap-home__welcome-grid { gap: 2rem; padding: .5rem; }
        .nap-home__welcome-copy h2 { font-size: 1.45rem; }
        .nap-home .nap-home__welcome.fi-section { padding: .25rem; }
        .nap-home__welcome .fi-section-content { padding: .75rem; }
        .nap-home__summary-grid { grid-template-columns: 1fr; }
        .nap-home__topology-children { grid-template-columns: 1fr; }
        .nap-home__topology-line--vertical, .nap-home__topology-line--branch { display: none; }
        .nap-home__footer { align-items: flex-start; flex-direction: column; }
    }

    @media (prefers-reduced-motion: reduce) {
        .nap-home__header { transition-duration: .01ms !important; }
        .nap-home--entering .nap-home__page-heading .nap-home__eyebrow,
        .nap-home--entering .nap-home__page-heading h1,
        .nap-home--entering .nap-home__page-heading p,
        .nap-home--entering .nap-home__hero-actions,
        .nap-home--entering .nap-home__overview > .nap-home__welcome,
        .nap-home--entering .nap-home__summary-grid > *,
        .nap-home--entering .nap-home__footer { opacity: 1; transform: none; transition: none; }
    }

    .fi-body:has(.nap-login),
    .fi-main:has(.nap-login),
    .fi-page-content:has(.nap-login) {
        background: #08090b !important;
        color: #f4f4f5 !important;
        color-scheme: dark !important;
    }

    .nap-login {
        --login-bg: #08090b;
        --login-panel: #101114;
        --login-text: #f4f4f5;
        --login-muted: #a1a1aa;
        --login-line: #27282d;
        --login-accent: #168bd2;
        display: flex;
        min-height: 100svh;
        flex-direction: column;
        background: var(--login-bg);
        color: var(--login-text);
        color-scheme: dark;
        font-family: Inter, ui-sans-serif, system-ui, sans-serif;
    }

    .nap-login__header,
    .nap-login__footer {
        display: flex;
        width: min(1320px, 100%);
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        margin: 0 auto;
        padding: 1rem 2rem;
    }

    .nap-login__header { min-height: 4.5rem; border-bottom: 1px solid var(--login-line); }
    .nap-login__brand { display: inline-flex; align-items: center; gap: .65rem; color: inherit; text-decoration: none; }
    .nap-login__brand img { display: block; width: auto; height: 2.5rem; max-width: 8rem; object-fit: contain; }
    .nap-login__brand > span { width: 1px; height: 1.55rem; background: var(--login-line); }
    .nap-login__brand strong { font-size: .78rem; font-weight: 600; }

    .nap-login__main {
        display: grid;
        width: min(1320px, 100%);
        min-height: calc(100svh - 8rem);
        flex: 1;
        grid-template-columns: minmax(0, 1fr) minmax(390px, .72fr);
        align-items: center;
        gap: clamp(2.5rem, 6vw, 6rem);
        margin: 0 auto;
        padding: 2rem;
    }

    .nap-login__intro { max-width: 760px; }
    .nap-login__eyebrow { display: flex; align-items: center; gap: .6rem; color: var(--login-muted); font-size: .68rem; font-weight: 650; }
    .nap-login__eyebrow span { width: .45rem; height: .45rem; border-radius: 50%; background: #10b981; box-shadow: 0 0 0 3px rgb(16 185 129 / 12%); }
    .nap-login__intro h1 { margin: 1.5rem 0 1.25rem; color: var(--login-text); font-size: clamp(3.35rem, 6.2vw, 6.1rem); font-weight: 720; letter-spacing: -.07em; line-height: .96; }
    .nap-login__intro h1 span { color: #60a5fa; }
    .nap-login__intro > p { max-width: 610px; margin: 0; color: var(--login-muted); font-size: 1rem; line-height: 1.8; }
    .nap-login__capabilities { display: flex; flex-wrap: wrap; gap: .7rem 1.35rem; margin-top: 2rem; padding-top: 1.2rem; border-top: 1px solid var(--login-line); }
    .nap-login__capabilities span { display: flex; align-items: center; gap: .5rem; color: var(--login-muted); font-size: .72rem; }
    .nap-login__capabilities i { color: #60a5fa; font-size: .63rem; font-style: normal; }

    .nap-login__panel { padding: 1.6rem; border: 1px solid var(--login-line); background: var(--login-panel); box-shadow: 0 18px 55px rgb(0 0 0 / 28%); }
    .nap-login__panel-kicker { color: #38a9e5; font-size: .62rem; font-weight: 700; }
    .nap-login__panel h2 { margin: 1rem 0 .35rem; color: var(--login-text); font-size: 1.55rem; font-weight: 680; letter-spacing: -.035em; }
    .nap-login__panel-intro { margin: 0; color: var(--login-muted); font-size: .82rem; line-height: 1.6; }
    .nap-login__form { display: grid; gap: .45rem; margin-top: 1.2rem; }
    .nap-login__form > label:not(.nap-login__remember), .nap-login__captcha label { margin-top: .65rem; color: var(--login-text); font-size: .76rem; font-weight: 600; }
    .nap-login__form > label:not(.nap-login__remember)::after { content: '*'; margin-left: .15rem; color: #f87171; }
    .nap-login__form > input:not([type="checkbox"]), .nap-login__password input, .nap-login__captcha input { width: 100%; min-height: 2.75rem; padding: .65rem .75rem; border: 1px solid var(--login-line); border-radius: .4rem; background: #1b1c20; color: var(--login-text); font: inherit; font-size: .85rem; outline: none; }
    .nap-login__form > input:focus, .nap-login__password input:focus, .nap-login__captcha input:focus { border-color: #00a4e8; box-shadow: 0 0 0 1px #00a4e8; }
    .nap-login__password { position: relative; }
    .nap-login__password input { padding-right: 3rem; }
    .nap-login__password button { position: absolute; top: 50%; right: .35rem; display: grid; width: 2.1rem; height: 2.1rem; place-items: center; transform: translateY(-50%); border: 0; border-radius: .35rem; background: transparent; color: #71717a; cursor: pointer; }
    .nap-login__password button:hover { background: #27282d; color: var(--login-text); }
    .nap-login__password svg { width: 1rem; height: 1rem; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
    .nap-login__remember { display: flex; align-items: center; gap: .55rem; margin-top: .55rem; color: var(--login-text); font-size: .76rem; }
    .nap-login__remember input { width: 1rem; height: 1rem; accent-color: var(--login-accent); }
    .nap-login__captcha { display: flex; align-items: center; gap: .75rem; margin-top: 1.1rem; }
    .nap-login__captcha label { margin: 0; white-space: nowrap; }
    .nap-login__captcha input { width: 7.5rem; min-height: 2.5rem; }
    .nap-login__submit { width: 100%; min-height: 2.8rem; margin-top: .7rem; border: 0; border-radius: .4rem; background: #078dd1; color: #fff; font: inherit; font-size: .82rem; font-weight: 700; cursor: pointer; }
    .nap-login__submit:hover { background: #067bb7; }
    .nap-login__forgot { display: inline-flex; margin-top: .1rem; color: var(--login-text); font-size: .76rem; font-weight: 600; text-decoration: none; }
    .nap-login__forgot:hover { color: #38a9e5; text-decoration: underline; }
    .nap-login__status, .nap-login__error { margin: .8rem 0 0; padding: .65rem .75rem; border-radius: .4rem; font-size: .75rem; line-height: 1.5; }
    .nap-login__status { border: 1px solid #145c48; background: #10291f; color: #9ce8c9; }
    .nap-login__error { border: 1px solid #7f1d31; background: #350d18; color: #fecdd3; }
    .nap-login__footer { min-height: 3rem; border-top: 1px solid var(--login-line); color: var(--login-muted); font-size: .61rem; }

    @media (max-width: 900px) {
        .nap-login__main { min-height: auto; grid-template-columns: 1fr; gap: 2.5rem; padding-top: 2.5rem; padding-bottom: 2.5rem; }
        .nap-login__intro { max-width: 680px; }
        .nap-login__panel { width: min(600px, 100%); }
    }

    @media (max-width: 600px) {
        .nap-login__header, .nap-login__footer { padding-right: 1rem; padding-left: 1rem; }
        .nap-login__header { min-height: 3.8rem; }
        .nap-login__brand img { height: 2.2rem; max-width: 7rem; }
        .nap-login__brand strong { font-size: .68rem; }
        .nap-login__main { gap: 2rem; padding: 2rem 1rem; }
        .nap-login__intro h1 { font-size: clamp(3rem, 13vw, 4.25rem); }
        .nap-login__intro > p { font-size: .9rem; }
        .nap-login__capabilities { gap: .65rem 1rem; margin-top: 1.5rem; }
        .nap-login__capabilities span { font-size: .65rem; }
        .nap-login__panel { padding: 1.3rem; }
        .nap-login__captcha { flex-wrap: wrap; }
        .nap-login__footer { align-items: flex-start; flex-direction: column; justify-content: center; gap: .45rem; }
    }
</style>
