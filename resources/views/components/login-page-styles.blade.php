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
    .nap-staff-login__field { display: grid; gap: .45rem; margin-top: 1rem; }
    .nap-staff-login__field label { color: var(--login-text); font-size: .76rem; font-weight: 600; }
    .nap-staff-login__remember { display: flex; align-items: center; gap: .55rem; margin-top: 1rem; color: var(--login-text); font-size: .76rem; }
    .nap-staff-login__remember input { width: 1rem; height: 1rem; accent-color: var(--login-accent); }
    .nap-captcha-field { display: flex; align-items: center; gap: .75rem; margin-top: 1rem; }
    .nap-captcha-field > label,
    .nap-captcha-field .fi-fo-field-label { color: var(--login-text); font-size: .76rem; font-weight: 600; white-space: nowrap; }
    .nap-captcha-field > input { width: 7.5rem; min-width: 0; min-height: 2.75rem; padding: .65rem .75rem; border: 1px solid var(--login-line); border-radius: .35rem; background: var(--login-panel); color: var(--login-text); font-size: .85rem; outline: none; }
    .nap-captcha-field > input:focus { border-color: var(--login-accent); box-shadow: 0 0 0 3px color-mix(in srgb, var(--login-accent) 20%, transparent); }
    .nap-staff-login__field input:not([type="checkbox"]) { width: 100%; min-height: 2.75rem; padding: .65rem .75rem; border: 1px solid var(--login-line); border-radius: .35rem; background: var(--login-panel); color: var(--login-text); font-size: .85rem; outline: none; }
    .nap-staff-login__field input:focus { border-color: var(--login-accent); box-shadow: 0 0 0 3px color-mix(in srgb, var(--login-accent) 20%, transparent); }
    .nap-staff-login__password { position: relative; }
    .nap-staff-login__password input { padding-right: 3rem !important; }
    .nap-staff-login__password-toggle { position: absolute; top: 50%; right: .35rem; display: grid; width: 2.1rem; height: 2.1rem; place-items: center; transform: translateY(-50%); border: 0; border-radius: .35rem; background: transparent; color: var(--login-muted); cursor: pointer; }
    .nap-staff-login__password-toggle:hover { background: var(--login-subtle); color: var(--login-text); }
    .nap-staff-login__password-toggle svg { width: 1.1rem; height: 1.1rem; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
    .nap-staff-login__text-link { display: inline-flex; margin-top: .7rem; color: var(--login-accent); font-size: .76rem; font-weight: 600; text-decoration: none; }
    .nap-staff-login__text-link:hover { text-decoration: underline; }
    .nap-staff-login__field-error { color: #be123c; font-size: .7rem; }
    .nap-staff-login__submit { width: 100%; min-height: 2.8rem; margin-top: 1.2rem; border: 0; border-radius: .35rem; background: var(--login-accent); color: #fff; font-size: .82rem; font-weight: 700; cursor: pointer; }
    .nap-staff-login__submit:hover { filter: brightness(.95); }
    .nap-staff-login__notice { margin: 1rem 0 0; color: var(--login-muted); font-size: .72rem; }
    .nap-staff-login__notice a { color: var(--login-accent); font-weight: 650; }
    .nap-staff-login__error { margin: 1rem 0 0; padding: .7rem .8rem; border: 1px solid #fecdd3; border-radius: .45rem; background: #fff1f2; color: #be123c; font-size: .76rem; line-height: 1.5; }
    .dark .nap-staff-login__error { border-color: #881337; background: #4c0519; color: #fecdd3; }
    .nap-staff-login__footer { min-height: 4.5rem; border-top: 1px solid var(--login-line); color: var(--login-muted); font-size: .61rem; }
    .nap-staff-login__footer i { padding: 0 .25rem; font-style: normal; }

    @media (max-width: 900px) {
        .nap-staff-login__main { min-height: auto; grid-template-columns: 1fr; gap: 2.5rem; padding-top: 2.5rem; padding-bottom: 2.5rem; }
        .nap-staff-login__intro { max-width: 680px; }
        .nap-staff-login__panel { width: min(600px, 100%); }
    }

    @media (max-width: 600px) {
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
        .nap-captcha-field { flex-wrap: wrap; }
        .nap-staff-login__footer { align-items: flex-start; flex-direction: column; justify-content: center; gap: .45rem; }
    }
