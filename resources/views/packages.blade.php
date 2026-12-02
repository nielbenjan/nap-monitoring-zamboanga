<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d2b">
    <title>{{ config('app.name', 'NAP Monitoring') }} â€” Packages</title>
    <style>
        :root { --ink:#172536; --muted:#8290a1; --line:#e5eaf0; --blue:#3978f6; --nav:#101d2b; }
        * { box-sizing:border-box; }
        body { margin:0; background:#f5f7fa; color:var(--ink); font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; font-size:13px; -webkit-font-smoothing:antialiased; }
        a { color:inherit; text-decoration:none; }
        button,input,select { font:inherit; }
        button { cursor:pointer; }
        .sidebar { position:fixed; inset:0 auto 0 0; z-index:10; display:flex; width:250px; flex-direction:column; padding:24px 15px 18px; background:var(--nav); color:#fff; transform:translateX(-100%); transition:transform .22s ease; }
        body.sidebar-open .sidebar { transform:translateX(0); }
        .sidebar-backdrop { position:fixed; inset:0; z-index:9; display:none; border:0; background:#0b17266b; }
        body.sidebar-open .sidebar-backdrop { display:block; }
        .brand { display:flex; align-items:center; gap:11px; padding:0 10px 25px; }
        .brand-mark { display:grid; width:37px; height:37px; place-items:center; border:1px solid #7ad9ba58; border-radius:12px; background:#1ca98021; color:#7bdabb; }
        .brand-mark svg { width:21px; height:21px; }
        .brand-copy { font-size:15px; font-weight:750; letter-spacing:-.04em; }.brand-copy small { display:block; margin-top:3px; color:#9aa9b9; font-size:10px; font-weight:500; }
        .workspace { display:flex; align-items:center; gap:10px; margin:1px 0 22px; padding:11px; border:1px solid #ffffff10; border-radius:10px; background:#ffffff08; }
        .workspace-avatar { display:grid; width:33px; height:33px; flex:0 0 33px; place-items:center; border-radius:9px; background:#354968; color:#dbe7f5; font-size:11px; font-weight:750; }
        .workspace-copy strong,.workspace-copy small { display:block; }.workspace-copy strong { font-size:11px; font-weight:650; }.workspace-copy small { margin-top:4px; color:#9aa9b9; font-size:9px; }
        .nav-label { padding:0 11px 8px; color:#708196; font-size:9px; font-weight:750; letter-spacing:.12em; text-transform:uppercase; }
        .nav { display:grid; gap:4px; }.nav a { display:flex; min-height:40px; align-items:center; gap:11px; padding:0 11px; border:1px solid transparent; border-radius:8px; color:#9aa9b9; font-size:11px; font-weight:560; }.nav a:hover { background:#ffffff0c; color:#fff; }.nav a.active { border-color:#ffffff0d; background:#ffffff12; color:#fff; box-shadow:inset 2px 0 #5c98ff; }.nav a.active svg { color:#80aaff; }.nav svg { width:16px; height:16px; flex:0 0 16px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
        .nav-separator { height:1px; margin:17px 8px; background:#ffffff12; }.sidebar-spacer { flex:1; }.sidebar-status { display:flex; align-items:center; gap:9px; margin:0 8px 14px; padding:11px 9px; border:1px solid #ffffff10; border-radius:9px; background:#ffffff07; color:#c5d2df; font-size:10px; }.online-dot { width:7px; height:7px; border-radius:50%; background:#52d4a1; box-shadow:0 0 0 4px #52d4a11c; }.logout { display:flex; min-height:39px; align-items:center; gap:11px; padding:0 11px; border-top:1px solid #ffffff12; color:#bac5d0; font-size:11px; }
        .main { min-height:100vh; margin-left:0; }.topbar { position:sticky; top:0; z-index:5; display:flex; height:62px; align-items:center; justify-content:space-between; padding:0 24px; border-bottom:1px solid var(--line); background:#ffffffed; backdrop-filter:blur(12px); }.crumb { display:flex; align-items:center; gap:10px; font-size:11px; }.crumb svg { width:15px; height:15px; color:#53657a; }.menu-toggle,.icon-button { display:grid; width:32px; height:32px; place-items:center; border:1px solid #e2e8ef; border-radius:8px; background:#fff; color:#5b6d81; }.menu-toggle svg,.icon-button svg { width:15px; height:15px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }.top-right { display:flex; align-items:center; gap:8px; }.billing { display:inline-flex; height:32px; align-items:center; gap:6px; padding:0 9px; border:1px solid #cde8d9; border-radius:7px; background:#fff; color:#198754; font-size:10px; }.billing svg { width:14px; height:14px; fill:none; stroke:currentColor; stroke-width:1.7; }.user { display:flex; align-items:center; gap:8px; margin-left:5px; color:#516276; font-size:10px; }.user-avatar { display:grid; width:29px; height:29px; place-items:center; border-radius:50%; background:#e9efff; color:#5378c8; font-size:9px; font-weight:750; }
        .content { width:min(1700px,100%); margin:0 auto; padding:22px 20px 38px; }.page-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:15px; margin-bottom:13px; }.page-heading h1 { margin:0; font-size:21px; font-weight:700; letter-spacing:-.045em; }.page-heading p { margin:5px 0 0; color:var(--muted); font-size:10px; }.heading-actions { display:flex; align-items:center; gap:8px; }.demo-tag { padding:6px 9px; border:1px solid #f1e4c8; border-radius:20px; background:#fff9ed; color:#997332; font-size:9px; font-weight:650; }.primary { display:inline-flex; min-height:34px; align-items:center; justify-content:center; gap:7px; padding:0 12px; border:1px solid #326ee6; border-radius:7px; background:var(--blue); color:#fff; box-shadow:0 3px 8px #3978f62a; font-size:10px; font-weight:680; }.primary svg { width:13px; height:13px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; }
        .stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:11px; margin-bottom:16px; }.stat { position:relative; min-height:83px; overflow:hidden; padding:12px; border-radius:7px; color:#fff; box-shadow:0 3px 9px #18283914; }.stat.blue { background:#1671f8; }.stat.green { background:#198754; }.stat.yellow { background:#ffbd08; }.stat.red { background:#dc3545; }.stat-label { display:block; color:#ffffffd3; font-size:9px; font-weight:650; }.stat strong { display:block; margin-top:7px; font-size:21px; line-height:1; }.stat small { display:block; margin-top:4px; color:#ffffffc4; font-size:8px; }.stat svg { position:absolute; top:21px; right:13px; width:29px; height:29px; fill:#ffffff72; stroke:#ffffff72; stroke-width:1.5; }
        .section-heading { display:flex; align-items:center; justify-content:space-between; gap:10px; margin:0 2px 7px; }.section-heading h2 { display:flex; align-items:center; gap:8px; margin:0; font-size:11px; font-weight:680; }.section-heading h2 svg { width:14px; height:14px; fill:none; stroke:#66809d; stroke-width:1.8; }.section-heading span { color:#94a0ad; font-size:8px; }
        .list-card { overflow:hidden; border:1px solid #e1e6ec; border-radius:7px; background:#fff; box-shadow:0 3px 12px #17253608; }.list-tools { display:grid; grid-template-columns:minmax(200px,1fr) auto auto; gap:9px; align-items:center; padding:9px; border-bottom:1px solid #e5eaf0; }.search { display:flex; height:31px; align-items:center; gap:7px; padding:0 8px; border:1px solid #dce3eb; border-radius:5px; color:#8794a3; }.search svg { width:13px; height:13px; }.search input { width:100%; border:0; outline:0; color:#455970; font-size:9px; }.search input::placeholder { color:#97a2af; }.select-control { height:31px; padding:0 8px; border:1px solid #dce3eb; border-radius:5px; background:#fff; color:#627286; font-size:9px; }.show-count { display:flex; align-items:center; gap:6px; color:#8491a0; font-size:9px; }.show-count select { height:29px; border:1px solid #dce3eb; border-radius:5px; background:#fff; color:#627286; }
        .bulk-bar { display:flex; min-height:38px; align-items:center; gap:7px; padding:5px 9px; border-bottom:1px solid #e5eaf0; color:#8390a0; font-size:9px; }.bulk-bar strong { margin-right:2px; color:#67788d; font-size:9px; font-weight:650; }.bulk-button { min-height:24px; padding:0 8px; border:0; border-radius:4px; color:white; font-size:8px; font-weight:700; }.bulk-button.activate { background:#1b9b6e; }.bulk-button.deactivate { background:#657487; }.bulk-button:disabled { opacity:.45; cursor:not-allowed; }
        .table-wrap { overflow-x:auto; }table { width:100%; min-width:1050px; border-collapse:collapse; text-align:left; }th { height:34px; padding:0 9px; color:#34465b; background:#f7f8fa; border-bottom:1px solid #e2e7ed; font-size:8px; font-weight:700; white-space:nowrap; }td { height:43px; padding:6px 9px; border-bottom:1px solid #e9edf2; color:#52647a; font-size:8px; white-space:nowrap; }tbody tr:nth-child(odd) { background:#f8f8f8; }tbody tr:hover { background:#f1f6ff; }.row-check { width:13px; height:13px; accent-color:#3978f6; }.package-name { display:block; color:#24384f; font-size:9px; font-weight:700; }.package-desc { display:block; margin-top:3px; color:#92a0af; font-size:8px; }.speed { color:#3582bb; font-weight:600; }.price { color:#198754; font-weight:700; }.price small { display:block; margin-top:3px; color:#91a0ae; font-size:7px; font-weight:500; }.subscriber-count { display:inline-flex; align-items:center; gap:5px; padding:4px 6px; border-radius:4px; background:#e7f6fb; color:#168db1; font-size:8px; font-weight:700; }.subscriber-count svg { width:11px; height:11px; fill:none; stroke:currentColor; stroke-width:1.8; }.status { display:inline-flex; align-items:center; gap:6px; color:#16865f; font-size:8px; font-weight:750; }.status i { width:17px; height:9px; border-radius:8px; background:#3982f8; }.status i::after { display:block; width:7px; height:7px; margin:1px 1px 1px auto; border-radius:50%; background:#fff; content:""; }.status.inactive { color:#7f8b98; }.status.inactive i { background:#b6c0cb; }.status.inactive i::after { margin-right:9px; }.created { color:#596d82; font-size:8px; }.created small { display:block; margin-top:3px; color:#9aa5b1; font-size:7px; }.updated { color:#8491a0; font-size:8px; }.actions { display:flex; gap:4px; }.row-action { display:grid; width:23px; height:23px; place-items:center; border:1px solid #dfe6ed; border-radius:4px; background:#fff; color:#4775bd; }.row-action:hover { background:#eef5ff; }.row-action svg { width:12px; height:12px; fill:none; stroke:currentColor; stroke-width:1.7; }.table-footer { display:flex; min-height:37px; align-items:center; justify-content:space-between; padding:0 10px; color:#8794a2; font-size:8px; }.pagination { display:flex; gap:4px; }.pagination button { width:24px; height:23px; border:1px solid #e1e7ee; border-radius:4px; background:#fff; color:#65758a; font-size:8px; }.pagination button.active { border-color:#3978f6; background:#3978f6; color:#fff; }.demo-note { margin:10px 2px 0; color:#9aa5b1; font-size:8px; text-align:right; }
        .dialog { width:min(530px,calc(100% - 28px)); max-height:90vh; padding:0; overflow:auto; border:1px solid #e2e8ef; border-radius:13px; background:#fff; color:var(--ink); box-shadow:0 24px 70px #101d2b3d; }.dialog::backdrop { background:#0d1828a6; backdrop-filter:blur(3px); }.dialog-head { display:flex; justify-content:space-between; padding:18px 20px 14px; border-bottom:1px solid #edf0f4; }.dialog-head h2 { margin:0; font-size:15px; }.dialog-head p { margin:5px 0 0; color:#8491a0; font-size:9px; }.close-button { display:grid; width:28px; height:28px; place-items:center; border:1px solid #e5eaf0; border-radius:7px; background:#fff; color:#68788c; }.close-button svg { width:14px; height:14px; }.form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; padding:17px 20px; }.field { display:grid; gap:5px; }.field.full,.form-note { grid-column:1/-1; }.field label { color:#53657a; font-size:9px; font-weight:650; }.field input,.field select { width:100%; height:35px; padding:0 9px; border:1px solid #e1e7ee; border-radius:6px; outline:0; background:white; color:#34465b; font-size:10px; }.form-note { margin:0; padding:9px; border-radius:6px; background:#f5f8fd; color:#7b8999; font-size:8px; line-height:1.5; }.dialog-actions { display:flex; justify-content:flex-end; gap:8px; padding:12px 20px 17px; border-top:1px solid #edf0f4; }.secondary { min-height:33px; padding:0 11px; border:1px solid #e0e6ed; border-radius:6px; background:white; color:#5d6d80; font-size:9px; font-weight:650; }
        @media(max-width:1050px) { .stats { grid-template-columns:repeat(2,minmax(0,1fr)); }.list-tools { grid-template-columns:1fr auto; }.search { grid-column:1/-1; } }
        @media(max-width:650px) { .topbar { height:55px; padding:0 12px; }.user { display:none; }.content { padding:15px 9px 28px; }.page-heading { align-items:flex-start; flex-direction:column; }.heading-actions { width:100%; justify-content:space-between; }.list-tools { grid-template-columns:1fr 1fr; }.search { grid-column:1/-1; }.bulk-bar { flex-wrap:wrap; }.table-footer { align-items:flex-start; flex-direction:column; justify-content:center; gap:7px; padding:8px 10px; } }
        @media(max-width:420px) { .form-grid { grid-template-columns:1fr; }.field.full,.form-note { grid-column:auto; }.stats { gap:7px; }.stat { min-height:76px; padding:9px; }.stat svg { right:8px; width:24px; height:24px; } }
            .menu-toggle { border: 1px solid #aebcd0 !important; background: #fff !important; color: #263b54 !important; box-shadow: 0 2px 7px rgb(22 36 54 / 10%); }
        .menu-toggle svg { stroke-width: 2.2 !important; }
        .header-signout { display: inline-flex; min-height: 34px; align-items: center; justify-content: center; gap: 7px; padding: 0 10px; border: 1px solid #f0d8dc; border-radius: 8px; background: #fff; color: #c24d5d; font-size: 10px; font-weight: 650; white-space: nowrap; }
        .header-signout:hover { border-color: #e8bcc3; background: #fff8f9; color: #a93243; }
        .header-signout svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        @media (max-width: 680px) { .header-signout { width: 34px; padding: 0; font-size: 0; } .header-signout svg { width: 16px; height: 16px; } }
            .account-control { position:relative; display:flex; align-items:center; }
        .account-trigger { display:grid; width:28px; height:34px; place-items:center; border:0; border-radius:7px; background:transparent; color:#8190a2; cursor:pointer; }
        .account-trigger:hover,.account-trigger[aria-expanded="true"] { background:#eef3fa; color:#2c4666; }
        .account-trigger svg { width:15px; height:15px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
        .account-menu { position:absolute; top:calc(100% + 12px); right:0; z-index:40; display:grid; width:min(278px,calc(100vw - 24px)); gap:5px; padding:9px; border:1px solid #e4e9f0; border-radius:12px; background:#fff; color:#25364b; box-shadow:0 18px 45px rgb(20 34 52 / 18%); }
        .account-menu[hidden] { display:none; }
        .account-menu-heading { padding:8px 9px 5px; color:#8693a3; font-size:9px; font-weight:700; letter-spacing:.09em; text-transform:uppercase; }
        .account-menu button,.account-menu a { display:flex; width:100%; min-height:39px; align-items:center; gap:10px; padding:0 10px; border:0; border-radius:8px; background:transparent; color:inherit; font:inherit; font-size:11px; text-align:left; text-decoration:none; cursor:pointer; }
        .account-menu button:hover,.account-menu a:hover { background:#f3f6fa; }
        .account-menu svg { width:16px; height:16px; flex:0 0 16px; fill:none; stroke:currentColor; stroke-width:1.7; stroke-linecap:round; stroke-linejoin:round; color:#71839a; }
        .account-menu .menu-divider { height:1px; margin:4px 2px; background:#e9edf2; }
        .account-menu .menu-state { margin-left:auto; color:#8794a4; font-size:9px; }
        .account-menu .text-size-row { display:flex; gap:5px; padding:2px 8px 8px 35px; }
        .account-menu .text-size-row button { min-height:29px; justify-content:center; padding:0 8px; border:1px solid #e5eaf0; font-size:10px; }
        .account-menu .text-size-row button[aria-pressed="true"] { border-color:#9ab8fb; background:#eef4ff; color:#3267cf; }
        .account-menu form.menu-signout { margin:0; }
        .account-menu .menu-signout .signout-submit { display:flex; width:100%; min-height:39px; align-items:center; gap:10px; padding:0 10px; border:0; border-radius:8px; background:transparent; color:#bd4353; font:inherit; font-size:11px; text-align:left; cursor:pointer; }
        .account-menu .menu-signout .signout-submit:hover { background:#f3f6fa; }
        .account-menu .menu-signout { color:#bd4353; }
        .account-menu .menu-signout svg { color:currentColor; }
        .profile-dialog { width:min(420px,calc(100% - 28px)); padding:0; border:1px solid #e1e7ef; border-radius:14px; background:#fff; color:#25364b; box-shadow:0 24px 70px rgb(16 29 43 / 28%); }
        .profile-dialog::backdrop { background:rgb(15 23 35 / 48%); backdrop-filter:blur(3px); }
        .profile-dialog-head { display:flex; align-items:center; justify-content:space-between; padding:18px 20px; border-bottom:1px solid #edf0f4; }
        .profile-dialog-head h2 { margin:0; font-size:16px; }
        .profile-dialog-close { display:grid; width:30px; height:30px; place-items:center; border:1px solid #e1e7ef; border-radius:8px; background:#fff; color:#52657b; cursor:pointer; }
        .profile-info { display:grid; gap:13px; padding:20px; }
        .profile-info div { display:grid; gap:4px; }
        .profile-info span { color:#8794a3; font-size:10px; }
        .profile-info strong { color:#283b52; font-size:12px; }
        body.dark-mode { --ink:#e7edf6; --muted:#9eacbd; --line:#334154; --surface:#182332; --canvas:#101824; --nav:#0b1220; background:#101824 !important; color:#e7edf6 !important; color-scheme:dark; }
        body.dark-mode .topbar,body.dark-mode .card,body.dark-mode .stat-card,body.dark-mode .filter-card,body.dark-mode .list-card,body.dark-mode .map-card,body.dark-mode .account-menu,body.dark-mode .profile-dialog,body.dark-mode .panel,body.dark-mode .content-card { border-color:#334154 !important; background:#182332 !important; color:#e7edf6 !important; }
        body.dark-mode .stat-card,body.dark-mode .status,body.dark-mode .field-control,body.dark-mode input,body.dark-mode select,body.dark-mode textarea,body.dark-mode .search,body.dark-mode .top-search,body.dark-mode .flow-step { border-color:#334154 !important; background:#131d2a !important; color:#dce5f1 !important; }
        body.dark-mode .card-head,body.dark-mode .section-title,body.dark-mode td,body.dark-mode th,body.dark-mode .profile-dialog-head { border-color:#334154 !important; color:#e7edf6 !important; }
        body.dark-mode tbody tr,body.dark-mode .empty-state,body.dark-mode .account-menu button,body.dark-mode .account-menu a { background:#182332 !important; color:#e7edf6 !important; }
        body.dark-mode .account-menu button:hover,body.dark-mode .account-menu a:hover { background:#243247 !important; }
        body.dark-mode .account-menu-heading,body.dark-mode .profile-info span,body.dark-mode .page-heading p,body.dark-mode .sidebar-status { color:#a8b5c5 !important; }
        body.dark-mode .account-menu .menu-divider { background:#334154; }
        body.dark-mode .profile-info strong,body.dark-mode h1,body.dark-mode h2,body.dark-mode h3,body.dark-mode .card-title { color:#e7edf6 !important; }
        body.text-size-small { font-size:12px; }
        body.text-size-large { font-size:15px; }
        @media(max-width:680px) { .account-trigger { width:25px; } .account-menu { top:calc(100% + 8px); } }
            .settings-controls { display:grid; gap:3px; margin:0 2px; padding:4px 0; border-radius:9px; background:#f8fafc; }
        .settings-controls[hidden] { display:none; }
        body.dark-mode .settings-controls { background:#131d2a; }
            .sidebar { position:fixed !important; inset:0 auto 0 0 !important; z-index:10 !important; display:flex !important; width:250px !important; height:100vh !important; height:100dvh !important; min-height:0 !important; flex-direction:column !important; align-items:stretch !important; justify-content:flex-start !important; padding:24px 15px 18px !important; overflow-x:hidden !important; overflow-y:auto !important; overscroll-behavior:contain; }
        .sidebar .brand { justify-content:flex-start !important; padding:0 10px 25px !important; }
        .sidebar .brand-copy,.sidebar .brand-text { display:block !important; }
        .sidebar .workspace { display:flex !important; }
        .sidebar .nav-label,.sidebar .nav-separator { display:block !important; }
        .sidebar .nav { display:grid !important; width:100% !important; }
        .sidebar .nav a { display:flex !important; width:auto !important; justify-content:flex-start !important; }
        .sidebar .nav a span,.sidebar .sidebar-status,.sidebar .logout span { display:initial !important; }
        .sidebar .sidebar-spacer { min-height:24px; }
    
/* Keep navigation anchored to the viewport at any browser zoom level. */
.sidebar { position: fixed !important; inset: 0 auto 0 0 !important; width: min(250px, 86vw) !important; height: 100vh !important; height: 100dvh !important; max-height: 100dvh !important; overflow-x: hidden !important; overflow-y: auto !important; overscroll-behavior: contain; }
.sidebar .sidebar-spacer { min-height: 20px; }
body { overflow-x: hidden; }
.main { min-width: 0; width: 100%; }
body.text-size-small { zoom: 1; font-size: 12px; }
body.text-size-large { zoom: 1; font-size: 15px; }
@media (max-width: 420px) { .sidebar { width: min(280px, 88vw) !important; } .content { padding-inline: 12px; } .topbar { gap: 8px; } }
        /* Bring package management in line with the shared workspace cards and readable table scale. */
        .content { width: min(1700px, 100%); padding: 28px clamp(16px, 2.3vw, 36px) 48px; }
        .page-heading { margin-bottom: 20px; }
        .page-heading h1 { font-size: 26px; letter-spacing: -.035em; }
        .page-heading p { font-size: 13px; }
        .stats { gap: 14px; margin-bottom: 22px; }
        .stat { min-height: 112px; padding: 18px; border: 1px solid #e3e9f1; border-radius: 14px; background: #fff !important; box-shadow: 0 5px 18px rgb(22 36 54 / 4%); color: #172536; }
        .stat-label { color: #75859a; font-size: 12px; font-weight: 550; }
        .stat strong { margin-top: 10px; color: #172536; font-size: 27px; }
        .stat small { color: #8493a6; font-size: 10px; }
        .stat svg { top: 20px; right: 18px; width: 34px; height: 34px; fill: #eaf1ff; stroke: #3978f6; }
        .stat.green svg { fill: #e8f7f1; stroke: #1ca980; }
        .stat.yellow svg { fill: #fff5e7; stroke: #e3a23b; }
        .stat.red svg { fill: #fff0f1; stroke: #df5f6b; }
        .section-heading { margin: 0 0 10px; }
        .section-heading h2 { font-size: 15px; }
        .section-heading h2 svg { width: 17px; height: 17px; }
        .section-heading span { font-size: 11px; }
        .list-card { border-radius: 13px; box-shadow: 0 5px 18px rgb(22 36 54 / 4%); }
        .list-tools { padding: 12px; gap: 11px; }
        .search, .select-control { min-height: 38px; border-radius: 8px; }
        .search input, .select-control, .show-count { font-size: 11px; }
        .bulk-bar { min-height: 44px; padding: 7px 12px; font-size: 11px; }
        table { min-width: 1100px; }
        th { height: 42px; padding-inline: 12px; font-size: 10px; }
        td { height: 54px; padding: 8px 12px; font-size: 10px; }
        .package-name { font-size: 11px; }
        .package-desc, .price small, .created, .updated { font-size: 9px; }
        .subscriber-count, .status { font-size: 10px; }
        .table-footer { min-height: 44px; padding-inline: 13px; font-size: 10px; }
        body.dark-mode .stat { border-color: #334154; background: #182332 !important; color: #e7edf6; }
        body.dark-mode .stat strong { color: #e7edf6; }
        body.dark-mode .stat-label, body.dark-mode .stat small { color: #a8b5c5; }
        body.dark-mode .package-name { color: #e7edf6; }
        @media (max-width: 650px) {
            .content { padding: 20px 12px 34px; }
            .page-heading h1 { font-size: 22px; }
            .stats { gap: 9px; }
            .stat { min-height: 96px; padding: 12px; }
            .stat strong { font-size: 22px; }
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"><svg viewBox="0 0 24 24" fill="none"><path d="M4 18V6l8 8V6m0 12V6l8 8V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="brand-copy">NAP Monitoring<small>Network operations</small></span></a>
    <div class="workspace"><span class="workspace-avatar">NM</span><span class="workspace-copy"><strong>Network workspace</strong><small>Demo environment</small></span></div><div class="nav-label">Workspace</div>
    <nav class="nav" aria-label="Workspace navigation">
        <a href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="8" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="15" width="7" height="6" rx="1.5"/></svg><span>Dashboard</span></a>
        <a href="{{ route('network-map') }}"><svg viewBox="0 0 24 24"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Z"/><path d="M9 3v15m6-12v15"/></svg><span>Network map</span></a>
        <a href="{{ route('olts.index') }}"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="7" rx="1.5"/><rect x="3" y="14" width="18" height="7" rx="1.5"/><path d="M7 7.5h.01M7 17.5h.01m4-10h6m-6 10h6"/></svg><span>OLT management</span></a>
        <a href="{{ route('lcps.index') }}"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="6" rx="1"/><rect x="14" y="15" width="7" height="6" rx="1"/><path d="M10 6h4a2 2 0 0 1 2 2v7m-6 3H8a2 2 0 0 1-2-2V9"/></svg><span>LCP management</span></a>
        <a href="{{ route('naps.index') }}"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>NAP management</span></a>
        <a href="{{ route('subscribers.index') }}"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 3v1"/></svg><span>Subscribers</span></a>
        <a class="active" href="{{ route('packages.index') }}"><svg viewBox="0 0 24 24"><rect x="4" y="7" width="16" height="13" rx="2"/><path d="M8 7V5a4 4 0 0 1 8 0v2m-4 5v3"/></svg><span>Packages</span></a>
    </nav><div class="nav-separator"></div><div class="nav-label">Management</div><nav class="nav"><a href="{{ route('reports.index') }}"><svg viewBox="0 0 24 24"><path d="M4 19V5m0 14h17M7 15l4-4 3 2 6-7"/></svg><span>Reports &amp; activity</span></a></nav><div class="sidebar-spacer"></div><div class="sidebar-status"><span class="online-dot"></span>All systems operational</div>
</aside>
<button class="sidebar-backdrop" type="button" aria-label="Close navigation"></button>

<main class="main">
    <header class="topbar"><div class="crumb"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 20 20"><path d="M3 5h14M3 10h14M3 15h14"/></svg></button><svg viewBox="0 0 20 20" fill="none"><path d="M3 5h2m3 0h9M3 10h2m3 0h9M3 15h2m3 0h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>Packages Management</div><div class="top-right"><button class="icon-button" type="button" aria-label="Notifications"><svg viewBox="0 0 24 24"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/></svg></button><button class="billing" type="button"><svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 8h8m-8 4h8m-8 4h4"/></svg>BillingâŒ„</button><span class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">NO</span>{{ auth()->user()->name }}</span><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button class="signout-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h8a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-8"/></svg><span>Sign out</span></button></form></div></header>
    <div class="content">
        <section class="page-heading"><div><h1>Packages</h1><p>Manage internet plans, speeds, and subscriber assignments.</p></div><div class="heading-actions"><button class="primary" id="open-package" type="button"><svg viewBox="0 0 20 20"><path d="M10 4v12m-6-6h12"/></svg>Add new package</button></div></section>
        <section class="stats" aria-label="Package totals">
            <article class="stat blue"><span class="stat-label">Total packages</span><strong id="total-packages">{{ $totalPackages }}</strong><small>Active &amp; inactive</small><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="15" rx="2"/><path d="M8 5V3m8 2V3"/></svg></article>
            <article class="stat green"><span class="stat-label">Active</span><strong id="active-packages">{{ $activePackages }}</strong><small>Published</small><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></article>
            <article class="stat yellow"><span class="stat-label">Inactive</span><strong id="inactive-packages">{{ $inactivePackages }}</strong><small>Unpublished</small><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v5m0 3h.01"/></svg></article>
            <article class="stat red"><span class="stat-label">Deleted</span><strong>{{ $deletedPackages }}</strong><small>In trash</small><svg viewBox="0 0 24 24"><path d="M4 7h16m-10 0V4h4v3m-8 0 1 14h10l1-14"/></svg></article>
        </section>
        <div class="section-heading"><h2><svg viewBox="0 0 20 20"><rect x="3" y="4" width="14" height="13" rx="2"/><path d="M6 4V3m8 1V3m-8 5h8"/></svg>Internet Packages</h2><span>Package catalog Â· illustrative demo data</span></div>
        <section class="list-card">
            <div class="list-tools"><label class="search"><svg viewBox="0 0 20 20" fill="none"><circle cx="8.7" cy="8.7" r="5.7" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input id="package-search" placeholder="Search by name, speed, price, or description..." aria-label="Search packages"></label><select class="select-control" id="status-filter"><option value="all">All Status</option><option value="Active">Active</option><option value="Inactive">Inactive</option></select><label class="show-count">Show <select id="page-size"><option>10</option><option>25</option><option>50</option></select></label></div>
            <div class="bulk-bar"><strong>Bulk actions:</strong><button class="bulk-button activate" id="bulk-activate" type="button" disabled>Activate</button><button class="bulk-button deactivate" id="bulk-deactivate" type="button" disabled>Deactivate</button><span><b id="selected-count">0</b> selected</span></div>
            <div class="table-wrap"><table><thead><tr><th><input class="row-check" id="select-all" type="checkbox" aria-label="Select all packages"></th><th>Package name</th><th>Speed</th><th>Price (PHP)</th><th>Subscribers</th><th>Status</th><th>Created by</th><th>Updated by</th><th>Actions</th></tr></thead><tbody id="package-rows">
            @forelse ($packages as $package)
                <tr data-id="{{ $package->getKey() }}" data-name="{{ $package->name }}" data-desc="{{ $package->description }}" data-speed="{{ $package->speed }}" data-price="{{ $package->price }}" data-subscribers="{{ $package->subscribers_count }}" data-status="{{ $package->status ? 'Active' : 'Inactive' }}"><td><input class="row-check" type="checkbox" value="{{ $package->getKey() }}" aria-label="Select {{ $package->name }}"></td><td><span class="package-name">{{ $package->name }}</span><span class="package-desc">{{ $package->description }}</span></td><td class="speed">{{ $package->speed }}</td><td class="price">?{{ number_format((float) $package->price, 2) }}<small>per month</small></td><td><span class="subscriber-count">{{ $package->subscribers_count }}</span></td><td><span class="status {{ $package->status ? '' : 'inactive' }}"><i></i>{{ $package->status ? 'ACTIVE' : 'INACTIVE' }}</span></td><td><span class="created">{{ $package->created_at?->format('Y-m-d H:i') ?? '?' }}</span></td><td><span class="updated">{{ $package->updated_by ? 'Updated' : 'Never updated' }}</span></td><td><div class="actions"><button class="row-action edit-package" type="button" title="Edit package" aria-label="Edit package">Edit</button><form method="POST" action="{{ route('packages.destroy', $package) }}" onsubmit="return confirm('Move this package to trash?')">@csrf @method('DELETE')<button class="row-action" type="submit" aria-label="Delete package">Delete</button></form></div></td></tr>
            @empty
                <tr><td colspan="9">No packages have been created yet.</td></tr>
            @endforelse
            </tbody></table></div>
            <div class="table-footer"><span id="table-summary">Showing 1 to 10 of 10 demo packages</span><div class="pagination"><button class="active" type="button">1</button></div></div>
        </section>
        <p class="demo-note">Package records and subscriber counts are loaded from the connected database.</p>
    </div>
</main>
<dialog class="dialog" id="package-dialog"><form id="package-form" method="POST" action="{{ route('packages.store') }}" data-update-url="{{ route('packages.update', ['package' => '__ID__']) }}">@csrf<input type="hidden" name="_method" value="POST"><div class="dialog-head"><div><h2 id="package-dialog-title">Add package</h2><p>Configure an internet package for subscribers.</p></div><button class="close-button" id="close-package" type="button" aria-label="Close"><svg viewBox="0 0 20 20"><path d="m5 5 10 10M15 5 5 15"/></svg></button></div><div class="form-grid">
    <div class="field"><label for="package-name">Package name</label><input id="package-name" name="name" required maxlength="80" placeholder="e.g. 150 MBPS_FTTH"></div><div class="field"><label for="package-speed">Speed / plan</label><input id="package-speed" name="speed" required maxlength="60" placeholder="e.g. 150 Mbps"></div>
    <div class="field"><label for="package-price">Monthly price (PHP)</label><input id="package-price" name="price" type="number" min="0" step="0.01" required placeholder="0.00"></div><div class="field"><label for="package-status">Status</label><select id="package-status" name="status"><option>Active</option><option>Inactive</option></select></div>
    <div class="field full"><label for="package-description">Description</label><input id="package-description" name="description" maxlength="160" placeholder="Short plan description"></div><p class="form-note">Package changes are saved to the connected database.</p>
</div><div class="dialog-actions"><button class="secondary" id="cancel-package" type="button">Cancel</button><button class="primary" type="submit">Save package</button></div></form></dialog>

<script>
    document.addEventListener('submit', (event) => { if (event.target?.id === 'package-form') event.stopImmediatePropagation(); }, true);
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const body = document.body;
        const menuButton = document.querySelector('.menu-toggle');
        const closeMenu = () => { body.classList.remove('sidebar-open'); menuButton.setAttribute('aria-expanded', 'false'); };
        menuButton.addEventListener('click', () => { const open = body.classList.toggle('sidebar-open'); menuButton.setAttribute('aria-expanded', String(open)); });
        document.querySelector('.sidebar-backdrop').addEventListener('click', closeMenu);
        document.querySelectorAll('.sidebar .nav a').forEach((link) => link.addEventListener('click', closeMenu));
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });

        const rows = document.getElementById('package-rows');
        const search = document.getElementById('package-search');
        const statusFilter = document.getElementById('status-filter');
        const dialog = document.getElementById('package-dialog');
        const form = document.getElementById('package-form');
        let editingRow = null;

        function refreshFilter() {
            let visible = 0;
            const query = search.value.trim().toLowerCase();
            rows.querySelectorAll('tr').forEach((row) => {
                const text = [row.dataset.name,row.dataset.desc,row.dataset.speed].join(' ').toLowerCase();
                const match = text.includes(query) && (statusFilter.value === 'all' || row.dataset.status === statusFilter.value);
                row.hidden = !match; if (match) visible++;
            });
            document.getElementById('table-summary').textContent = 'Showing ' + (visible ? '1 to ' + visible : '0') + ' of ' + visible + ' demo packages';
        }
        function updateBulkState() {
            const selected = rows.querySelectorAll('.row-check:checked').length;
            document.getElementById('selected-count').textContent = String(selected);
            document.getElementById('bulk-activate').disabled = selected === 0;
            document.getElementById('bulk-deactivate').disabled = selected === 0;
        }
        function openPackage(row = null) {
            editingRow = row;
            form.action = row ? form.dataset.updateUrl.replace('__ID__', row.dataset.id) : @js(route('packages.store'));
            form.elements.namedItem('_method').value = row ? 'PUT' : 'POST';
            document.getElementById('package-dialog-title').textContent = row ? 'Edit package' : 'Add package';
            form.elements.name.value = row?.dataset.name ?? '';
            form.elements.speed.value = row?.dataset.speed ?? '';
            form.elements.price.value = row?.dataset.price ?? '';
            form.elements.description.value = row?.dataset.desc ?? '';
            form.elements.status.value = row?.dataset.status ?? 'Active';
            dialog.showModal();
        }
        function setRowStatus(row, status) {
            row.dataset.status = status;
            const statusCell = row.cells[5];
            statusCell.innerHTML = '<span class="status ' + (status === 'Inactive' ? 'inactive' : '') + '"><i></i>' + status.toUpperCase() + '</span>';
        }
        function makeRow(data) {
            const row = document.createElement('tr');
            row.dataset.name = data.name; row.dataset.desc = data.description; row.dataset.speed = data.speed; row.dataset.price = data.price; row.dataset.subscribers = '0'; row.dataset.status = data.status;
            row.innerHTML = '<td><input class="row-check" type="checkbox" aria-label="Select package"></td><td><span class="package-name"></span><span class="package-desc"></span></td><td class="speed"></td><td class="price"></td><td><span class="subscriber-count">â™Ÿ 0</span></td><td></td><td><span class="created">Demo user<small>Just now</small></span></td><td><span class="updated">Never updated</span></td><td><div class="actions"><button class="row-action edit-package" type="button" title="Edit package" aria-label="Edit package"><svg viewBox="0 0 20 20"><path d="m12 4 4 4M3 17l3.5-.7L16 6.8 13.2 4 3.7 13.5 3 17Z"/></svg></button></div></td>';
            row.querySelector('.package-name').textContent = data.name;
            row.querySelector('.package-desc').textContent = data.description;
            row.querySelector('.speed').textContent = data.speed;
            row.querySelector('.price').textContent = 'â‚±' + Number(data.price).toFixed(2);
            setRowStatus(row, data.status);
            return row;
        }
        document.getElementById('open-package').addEventListener('click', () => openPackage());
        document.getElementById('close-package').addEventListener('click', () => dialog.close());
        document.getElementById('cancel-package').addEventListener('click', () => dialog.close());
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const data = { name:form.elements.name.value.trim(), speed:form.elements.speed.value.trim(), price:form.elements.price.value, description:form.elements.description.value.trim(), status:form.elements.status.value };
            if (editingRow) {
                const updated = makeRow(data); updated.dataset.subscribers = editingRow.dataset.subscribers; updated.cells[4].innerHTML = editingRow.cells[4].innerHTML; editingRow.replaceWith(updated);
            } else rows.prepend(makeRow(data));
            dialog.close(); refreshFilter(); updateBulkState();
        });
        rows.addEventListener('change', (event) => { if (event.target.matches('.row-check')) updateBulkState(); });
        rows.addEventListener('click', (event) => { const button = event.target.closest('.edit-package'); if (button) openPackage(button.closest('tr')); });
        document.getElementById('select-all').addEventListener('change', (event) => { rows.querySelectorAll('.row-check').forEach((checkbox) => { checkbox.checked = event.currentTarget.checked; }); updateBulkState(); });
        function bulkSet(status) { rows.querySelectorAll('.row-check:checked').forEach((checkbox) => setRowStatus(checkbox.closest('tr'), status)); updateBulkState(); }
        document.getElementById('bulk-activate').addEventListener('click', () => bulkSet('Active'));
        document.getElementById('bulk-deactivate').addEventListener('click', () => bulkSet('Inactive'));
        search.addEventListener('input', refreshFilter); statusFilter.addEventListener('change', refreshFilter);
        refreshFilter(); updateBulkState();
    });
</script>
@include('components.account-menu')

@include('components.view-controls')
</body>
</html>
