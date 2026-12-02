<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d2b">
    <title>{{ config('app.name', 'NAP Monitoring') }} â€” LCP Management</title>
    <style>
        :root { --ink: #172536; --muted: #8290a1; --line: #e5eaf0; --blue: #3978f6; --nav: #101d2b; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f5f7fa; color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; font-size: 13px; -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }
        button, input, select { font: inherit; }
        button { cursor: pointer; }
        .sidebar { position: fixed; inset: 0 auto 0 0; z-index: 10; display: flex; width: 250px; flex-direction: column; padding: 24px 15px 18px; background: var(--nav); color: #fff; }
        .brand { display: flex; align-items: center; gap: 11px; padding: 0 10px 25px; }
        .brand-mark { display: grid; width: 37px; height: 37px; place-items: center; border: 1px solid #7ad9ba58; border-radius: 12px; background: #1ca98021; color: #7bdabb; }
        .brand-mark svg { width: 21px; height: 21px; }
        .brand-copy { font-size: 15px; font-weight: 750; letter-spacing: -.04em; }
        .brand-copy small { display: block; margin-top: 3px; color: #9aa9b9; font-size: 10px; font-weight: 500; letter-spacing: .01em; }
        .workspace { display: flex; align-items: center; gap: 10px; margin: 1px 0 22px; padding: 11px; border: 1px solid #ffffff10; border-radius: 10px; background: #ffffff08; }
        .workspace-avatar { display: grid; width: 33px; height: 33px; flex: 0 0 33px; place-items: center; border-radius: 9px; background: #354968; color: #dbe7f5; font-size: 11px; font-weight: 750; }
        .workspace-copy strong { display: block; font-size: 11px; font-weight: 650; }
        .workspace-copy small { display: block; margin-top: 4px; color: #9aa9b9; font-size: 9px; }
        .nav-label { padding: 0 11px 8px; color: #708196; font-size: 9px; font-weight: 750; letter-spacing: .12em; text-transform: uppercase; }
        .nav { display: grid; gap: 4px; }
        .nav a { display: flex; min-height: 40px; align-items: center; gap: 11px; padding: 0 11px; border: 1px solid transparent; border-radius: 8px; color: #9aa9b9; font-size: 11px; font-weight: 560; transition: .18s ease; }
        .nav a:hover { background: #ffffff0c; color: #fff; }
        .nav a.active { border-color: #ffffff0d; background: #ffffff12; color: #fff; box-shadow: inset 2px 0 #5c98ff; }
        .nav a.active svg { color: #80aaff; }
        .nav svg { width: 16px; height: 16px; flex: 0 0 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .nav-separator { height: 1px; margin: 17px 8px; background: #ffffff12; }
        .sidebar-spacer { flex: 1; }
        .sidebar-status { display: flex; align-items: center; gap: 9px; margin: 0 8px 14px; padding: 11px 9px; border: 1px solid #ffffff10; border-radius: 9px; background: #ffffff07; color: #c5d2df; font-size: 10px; }
        .online-dot { width: 7px; height: 7px; border-radius: 50%; background: #52d4a1; box-shadow: 0 0 0 4px #52d4a11c; }
        .logout { display: flex; min-height: 39px; align-items: center; gap: 11px; padding: 0 11px; border-top: 1px solid #ffffff12; color: #bac5d0; font-size: 11px; }
        .logout svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; }
        .main { min-height: 100vh; margin-left: 250px; }
        .topbar { position: sticky; top: 0; z-index: 5; display: flex; height: 68px; align-items: center; justify-content: space-between; padding: 0 28px; border-bottom: 1px solid var(--line); background: #ffffffed; backdrop-filter: blur(12px); }
        .breadcrumb { display: flex; align-items: center; gap: 9px; color: var(--muted); font-size: 11px; }
        .breadcrumb svg { width: 15px; height: 15px; color: #52657b; }
        .breadcrumb strong { color: #34465a; font-weight: 650; }
        .top-actions { display: flex; align-items: center; gap: 8px; }
        .icon-button, .billing { display: inline-flex; height: 32px; align-items: center; justify-content: center; gap: 6px; padding: 0 9px; border: 1px solid #e2e8ef; border-radius: 8px; background: #fff; color: #5b6d81; font-size: 10px; }
        .icon-button { width: 33px; padding: 0; }
        .icon-button svg, .billing svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .billing { color: #198754; }
        .user { display: flex; align-items: center; gap: 8px; margin-left: 7px; color: #516276; font-size: 10px; }
        .user-avatar { display: grid; width: 30px; height: 30px; place-items: center; border-radius: 50%; background: #e9efff; color: #5378c8; font-size: 9px; font-weight: 750; }
        .content { width: min(1550px, 100%); margin: 0 auto; padding: 28px 26px 40px; }
        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 21px; }
        .eyebrow { display: flex; align-items: center; gap: 7px; color: #77879a; font-size: 9px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .eyebrow svg { width: 14px; height: 14px; color: var(--blue); fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        h1 { margin: 9px 0 5px; font-size: 24px; font-weight: 700; letter-spacing: -.05em; }
        .page-heading p { margin: 0; color: var(--muted); font-size: 11px; }
        .heading-actions { display: flex; align-items: center; gap: 9px; }
        .sample-tag { padding: 7px 9px; border: 1px solid #f1e4c8; border-radius: 20px; background: #fff9ed; color: #997332; font-size: 9px; font-weight: 650; }
        .primary-button { display: inline-flex; min-height: 36px; align-items: center; justify-content: center; gap: 8px; padding: 0 13px; border: 1px solid #326ee6; border-radius: 8px; background: var(--blue); color: #fff; box-shadow: 0 3px 8px #3978f62a; font-size: 10px; font-weight: 680; transition: .16s ease; }
        .primary-button:hover { transform: translateY(-1px); background: #2869e5; }
        .primary-button svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
        .filter-card, .olt-group { overflow: hidden; border: 1px solid #e3e8ef; border-radius: 10px; background: #fff; box-shadow: 0 5px 18px rgb(22 36 54 / 4%); }
        .filter-card { display: grid; grid-template-columns: repeat(2, minmax(220px, 1fr)) minmax(220px, 1fr) auto; gap: 11px; align-items: center; margin-bottom: 16px; padding: 13px; }
        .select-wrap { position: relative; }
        .select-wrap select { width: 100%; height: 38px; padding: 0 32px 0 11px; appearance: none; border: 1px solid #e0e6ed; border-radius: 7px; outline: 0; background: #fff; color: #53657a; font-size: 10px; }
        .select-wrap select:focus { border-color: #8caef0; box-shadow: 0 0 0 3px #3978f616; }
        .select-wrap svg { position: absolute; top: 12px; right: 10px; width: 14px; height: 14px; pointer-events: none; fill: none; stroke: #8491a0; stroke-width: 1.8; }
        .search { display: flex; height: 38px; align-items: center; gap: 8px; padding: 0 10px; border: 1px solid #e0e6ed; border-radius: 7px; color: #8c98a7; }
        .search svg { width: 14px; height: 14px; flex: 0 0 14px; }
        .search input { width: 100%; border: 0; outline: 0; background: transparent; color: #42546a; font-size: 10px; }
        .search input::placeholder { color: #9aa5b2; }
        .filter-count { color: #8996a5; font-size: 9px; white-space: nowrap; }
        .groups { display: grid; gap: 12px; }
        .olt-group[hidden] { display: none; }
        .group-heading { display: flex; width: 100%; min-height: 55px; align-items: center; gap: 11px; padding: 0 16px; border: 0; background: #eef5ff; color: #356ed5; text-align: left; }
        .group-heading:hover { background: #e7f0ff; }
        .group-icon { display: grid; width: 29px; height: 29px; place-items: center; border-radius: 8px; background: #dceaff; color: #3978f6; }
        .group-icon svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .group-title { display: flex; align-items: center; gap: 10px; flex: 1; font-size: 12px; font-weight: 700; }
        .group-location { display: inline-flex; align-items: center; gap: 5px; color: #718198; font-size: 10px; font-weight: 500; }
        .group-location svg { width: 13px; height: 13px; fill: none; stroke: #718198; stroke-width: 1.8; }
        .group-count { padding: 5px 8px; border: 1px solid #dce7f8; border-radius: 20px; background: #fff; color: #647a9d; font-size: 8px; font-weight: 650; }
        .chevron { width: 15px; height: 15px; margin-left: 5px; fill: none; stroke: #7387a4; stroke-width: 1.8; transition: transform .18s ease; }
        .group-heading[aria-expanded="true"] .chevron { transform: rotate(180deg); }
        .group-body { border-top: 1px solid #e8edf4; }
        .group-body[hidden] { display: none; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; min-width: 900px; border-collapse: collapse; text-align: left; }
        thead { background: #202a36; color: #fff; }
        th { height: 36px; padding: 0 12px; font-size: 8px; font-weight: 650; letter-spacing: .025em; white-space: nowrap; }
        th:first-child, td:first-child { padding-left: 16px; }
        td { height: 52px; padding: 8px 12px; border-bottom: 1px solid #edf0f4; color: #53667b; font-size: 9px; white-space: nowrap; }
        .lcp-name { color: #2c4058; font-size: 10px; font-weight: 700; }
        .code { color: #7890ad; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 9px; }
        .status-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 8px; border-radius: 20px; background: #e8f7f0; color: #16865f; font-size: 8px; font-weight: 700; }
        .status-pill i { width: 6px; height: 6px; border-radius: 50%; background: #1ca879; }
        .coords { color: #8795a5; font-size: 8px; }
        .coordinate-column.hidden { display: none; }
        .row-actions { display: flex; gap: 5px; }
        .row-action { display: grid; width: 25px; height: 25px; place-items: center; border: 1px solid #e3e8ee; border-radius: 6px; background: #fff; color: #60748a; }
        .row-action:hover { border-color: #b9cbe9; background: #f3f7ff; color: #356ed5; }
        .row-action svg { width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .group-empty { display: none; padding: 27px 15px; color: #8b97a5; font-size: 10px; text-align: center; }
        .page-note { margin: 13px 3px 0; color: #9aa5b1; font-size: 9px; text-align: right; }
        .dialog { width: min(500px, calc(100% - 28px)); max-height: 90vh; padding: 0; overflow: auto; border: 1px solid #e2e8ef; border-radius: 14px; background: #fff; color: var(--ink); box-shadow: 0 24px 70px #101d2b3d; }
        .dialog::backdrop { background: #0d1828a6; backdrop-filter: blur(3px); }
        .dialog-head { display: flex; align-items: flex-start; justify-content: space-between; padding: 19px 20px 15px; border-bottom: 1px solid #edf0f4; }
        .dialog-head h2 { margin: 0; font-size: 16px; letter-spacing: -.03em; }
        .dialog-head p { margin: 6px 0 0; color: #8491a0; font-size: 10px; }
        .close-button { display: grid; width: 29px; height: 29px; place-items: center; border: 1px solid #e5eaf0; border-radius: 7px; background: #fff; color: #68788c; }
        .close-button svg { width: 14px; height: 14px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; padding: 18px 20px; }
        .field { display: grid; gap: 6px; }
        .field.full { grid-column: 1 / -1; }
        .field label { color: #53657a; font-size: 9px; font-weight: 650; }
        .field input, .field select { width: 100%; height: 36px; padding: 0 10px; border: 1px solid #e1e7ee; border-radius: 7px; outline: 0; background: #fff; color: #34465b; font-size: 10px; }
        .field input:focus, .field select:focus { border-color: #82a8f5; box-shadow: 0 0 0 3px #3978f618; }
        .form-note { grid-column: 1 / -1; margin: 0; padding: 10px; border-radius: 7px; background: #f5f8fd; color: #7b8999; font-size: 9px; line-height: 1.55; }
        .dialog-actions { display: flex; justify-content: flex-end; gap: 8px; padding: 13px 20px 18px; border-top: 1px solid #edf0f4; }
        .secondary-button { min-height: 35px; padding: 0 12px; border: 1px solid #e0e6ed; border-radius: 7px; background: white; color: #5d6d80; font-size: 10px; font-weight: 650; }
        @media (max-width: 1050px) {
            .sidebar { width: 70px; align-items: center; padding: 16px 8px; }
            .brand { padding: 0 0 22px; }
            .brand-copy, .workspace, .nav-label, .nav-separator, .nav a span, .sidebar-status, .logout span { display: none; }
            .nav { width: 100%; }
            .nav a { justify-content: center; padding: 0; }
            .nav a svg { width: 18px; height: 18px; }
            .logout { justify-content: center; width: 100%; padding: 0; }
            .main { margin-left: 70px; }
            .filter-card { grid-template-columns: repeat(2, minmax(180px, 1fr)); }
            .filter-count { grid-column: 1 / -1; }
        }
        @media (max-width: 650px) {
            .sidebar { position: sticky; inset: 0 0 auto; width: 100%; height: 54px; flex-direction: row; align-items: center; justify-content: space-between; padding: 7px 12px; }
            .brand { padding: 0; }
            .brand-mark { width: 34px; height: 34px; }
            .nav { display: flex; width: auto; gap: 4px; }
            .nav a { display: none; width: 37px; min-height: 37px; }
            .nav a.active { display: flex; }
            .logout { width: 37px; min-height: 37px; border: 0; }
            .main { margin: 0; }
            .topbar { position: static; height: 55px; padding: 0 12px; }
            .user { display: none; }
            .content { padding: 18px 10px 25px; }
            .page-heading { align-items: flex-start; flex-direction: column; gap: 13px; }
            .heading-actions { width: 100%; justify-content: space-between; }
            .filter-card { grid-template-columns: 1fr; gap: 8px; padding: 10px; }
            .filter-count { grid-column: auto; }
            .group-heading { min-height: 54px; padding: 0 10px; }
            .group-title { flex-wrap: wrap; gap: 4px 8px; }
            .group-location { font-size: 9px; }
            .group-count { display: none; }
        }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
        .sidebar { transform: translateX(-100%); transition: transform .22s ease; }
        body.sidebar-open .sidebar { transform: translateX(0); }
        .sidebar-backdrop { position: fixed; inset: 0; z-index: 9; display: none; border: 0; background: #0b17266b; }
        body.sidebar-open .sidebar-backdrop { display: block; }
        .main { margin-left: 0 !important; }
        .menu-toggle { display: grid; width: 32px; height: 32px; flex: 0 0 32px; place-items: center; border: 1px solid #e2e8ef; border-radius: 8px; background: #fff; color: #53657a; cursor: pointer; }
        .menu-toggle svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; }
        @media (max-width: 650px) {
            .sidebar { position: fixed !important; inset: 0 auto 0 0 !important; z-index: 10 !important; width: 250px !important; height: 100vh !important; flex-direction: column !important; align-items: stretch !important; justify-content: flex-start !important; padding: 24px 15px 18px !important; overflow-y: auto !important; }
            .sidebar .brand { justify-content: flex-start !important; padding: 0 10px 25px !important; }
            .sidebar .brand-copy, .sidebar .brand-text { display: block !important; }
            .sidebar .workspace { display: flex !important; }
            .sidebar .nav-label, .sidebar .nav-separator { display: block !important; }
            .sidebar .nav { display: grid !important; width: 100% !important; }
            .sidebar .nav a { display: flex !important; width: auto !important; justify-content: flex-start !important; padding: 0 11px !important; }
            .sidebar .nav a span, .sidebar .sidebar-status, .sidebar .logout span { display: initial !important; }
        }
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
    </style>
</head>
<body>
<aside class="sidebar">
    <a class="brand" href="{{ route('dashboard') }}" aria-label="NAP Monitoring dashboard"><span class="brand-mark"><svg viewBox="0 0 24 24" fill="none"><path d="M4 18V6l8 8V6m0 12V6l8 8V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="brand-copy">NAP Monitoring<small>Network operations</small></span></a>
    <div class="workspace"><span class="workspace-avatar">NM</span><span class="workspace-copy"><strong>Network workspace</strong><small>Demo environment</small></span></div>
    <div class="nav-label">Workspace</div>
    <nav class="nav" aria-label="Workspace navigation">
        <a href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="8" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="15" width="7" height="6" rx="1.5"/></svg><span>Dashboard</span></a>
        <a href="{{ route('network-map') }}"><svg viewBox="0 0 24 24"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Z"/><path d="M9 3v15m6-12v15"/></svg><span>Network map</span></a>
        <a href="{{ route('olts.index') }}"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="7" rx="1.5"/><rect x="3" y="14" width="18" height="7" rx="1.5"/><path d="M7 7.5h.01M7 17.5h.01m4-10h6m-6 10h6"/></svg><span>OLT management</span></a>
        <a class="active" href="{{ route('lcps.index') }}" aria-current="page"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="6" rx="1"/><rect x="14" y="15" width="7" height="6" rx="1"/><path d="M10 6h4a2 2 0 0 1 2 2v7m-6 3H8a2 2 0 0 1-2-2V9"/></svg><span>LCP management</span></a>
        <a href="{{ route('naps.index') }}"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>NAP management</span></a>
        <a href="{{ route('subscribers.index') }}"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 3v1"/></svg><span>Subscribers</span></a>
        <a href="{{ route('packages.index') }}"><svg viewBox="0 0 24 24"><rect x="4" y="7" width="16" height="13" rx="2"/><path d="M8 7V5a4 4 0 0 1 8 0v2m-4 5v3"/></svg><span>Packages</span></a>
    </nav>
    <div class="nav-separator"></div><div class="nav-label">Management</div>
    <nav class="nav" aria-label="Management navigation"><a href="{{ route('reports.index') }}"><svg viewBox="0 0 24 24"><path d="M4 19V5m0 14h17M7 15l4-4 3 2 6-7"/></svg><span>Reports &amp; activity</span></a></nav>
    <div class="sidebar-spacer"></div><div class="sidebar-status"><span class="online-dot"></span>All systems operational</div>
</aside>
<button class="sidebar-backdrop" type="button" aria-label="Close navigation"></button>

<main class="main">
    <header class="topbar"><div class="breadcrumb"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><svg viewBox="0 0 24 24" fill="none"><path d="M4 6h2m3 0h11M4 12h2m3 0h11M4 18h2m3 0h11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg><a href="{{ route('dashboard') }}">Workspace</a><span>/</span><strong>LCP management</strong></div><div class="top-actions"><button class="icon-button" type="button" aria-label="Notifications"><svg viewBox="0 0 24 24"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/></svg></button><button class="billing" type="button"><svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 8h8m-8 4h8m-8 4h4"/></svg>BillingâŒ„</button><span class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">NO</span>{{ auth()->user()->name }}</span><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button class="signout-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h8a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-8"/></svg><span>Sign out</span></button></form></div></header>

    <div class="content">
        <section class="page-heading"><div><div class="eyebrow"><svg viewBox="0 0 20 20"><rect x="2" y="2" width="6" height="5" rx="1"/><rect x="12" y="13" width="6" height="5" rx="1"/><path d="M8 4.5h4a2 2 0 0 1 2 2v6.5M12 15.5H8a2 2 0 0 1-2-2V7"/></svg>Network distribution</div><h1>Local Connection Points</h1><p>Browse LCP devices grouped by their parent OLT.</p></div><div class="heading-actions"><span class="sample-tag">Demo data</span><button class="primary-button" id="open-create" type="button"><svg viewBox="0 0 20 20"><path d="M10 4v12m-6-6h12"/></svg>Add new LCP</button></div></section>

        <section class="filter-card" aria-label="Filter LCP devices">
            <label class="select-wrap"><select id="olt-filter" aria-label="Filter by OLT"><option value="all">All OLTs</option><option value="gin">GIN OLT</option></select><svg viewBox="0 0 20 20"><path d="m5 7 5 5 5-5"/></svg></label>
            <label class="select-wrap"><select id="status-filter" aria-label="Filter by status"><option value="all">All Status</option><option value="active">Active</option><option value="inactive">Inactive</option></select><svg viewBox="0 0 20 20"><path d="m5 7 5 5 5-5"/></svg></label>
            <label class="search"><svg viewBox="0 0 20 20" fill="none"><circle cx="8.7" cy="8.7" r="5.7" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input id="lcp-search" type="search" placeholder="Search LCPs..." aria-label="Search LCPs"></label>
            <span class="filter-count"><span id="lcp-count">1</span> LCP shown</span>
        </section>

        <section class="groups" id="olt-groups">
            <article class="olt-group" data-olt="gin">
                <button class="group-heading" type="button" aria-expanded="false" aria-controls="gin-lcp-list">
                    <span class="group-icon"><svg viewBox="0 0 20 20"><rect x="2" y="3" width="16" height="5" rx="1"/><rect x="2" y="12" width="16" height="5" rx="1"/><path d="M5 5.5h.01M5 14.5h.01m4-9h6m-6 9h6"/></svg></span>
                    <span class="group-title">GIN OLT <span class="group-location"><svg viewBox="0 0 20 20"><path d="M16 8c0 5-6 10-6 10S4 13 4 8a6 6 0 1 1 12 0Z"/><circle cx="10" cy="8" r="2"/></svg>Ginggog</span></span>
                    <span class="group-count"><span class="group-lcp-count">1</span> LCP</span>
                    <svg class="chevron" viewBox="0 0 20 20"><path d="m5 7 5 5 5-5"/></svg>
                </button>
                <div class="group-body" id="gin-lcp-list" hidden>
                    <div class="table-wrap"><table>
                        <thead><tr><th>#</th><th>LCP name</th><th>Code</th><th>Location</th><th>NAPs</th><th class="coordinate-column">Coordinates</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody class="lcp-rows">
                            <tr data-name="GIN LCP 01" data-code="GIN-LCP-01" data-location="Ginggog" data-naps="â€”" data-coordinates="8.8250, 124.7550" data-status="active"><td class="row-number">1</td><td><span class="lcp-name">GIN LCP 01</span></td><td><span class="code">GIN-LCP-01</span></td><td>Ginggog</td><td>â€”</td><td class="coords coordinate-column">8.8250, 124.7550</td><td><span class="status-pill"><i></i>Active</span></td><td><div class="row-actions"><button class="row-action view-lcp" type="button" aria-label="View LCP" title="View LCP"><svg viewBox="0 0 20 20"><path d="M2 10s3-5 8-5 8 5 8 5-3 5-8 5-8-5-8-5Z"/><circle cx="10" cy="10" r="2"/></svg></button><button class="row-action edit-lcp" type="button" aria-label="Edit LCP" title="Edit LCP"><svg viewBox="0 0 20 20"><path d="m12 4 4 4M3 17l3.5-.7L16 6.8 13.2 4 3.7 13.5 3 17Z"/></svg></button></div></td></tr>
                        </tbody>
                    </table><div class="group-empty">No LCPs match these filters for this OLT.</div></div>
                </div>
            </article>
        </section>
        <p class="page-note">LCP rows and coordinates are illustrative demo data.</p>
    </div>
</main>

<dialog class="dialog" id="lcp-dialog" aria-labelledby="dialog-title">
    <form id="lcp-form">
        <div class="dialog-head"><div><h2 id="dialog-title">Add new LCP</h2><p>Assign this connection point to its parent OLT.</p></div><button class="close-button" id="close-dialog" type="button" aria-label="Close"><svg viewBox="0 0 20 20" fill="none"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></button></div>
        <div class="form-grid">
            <div class="field full"><label for="lcp-olt">Parent OLT</label><select id="lcp-olt" name="olt" required><option value="gin">GIN OLT â€” Ginggog</option></select></div>
            <div class="field"><label for="lcp-name">LCP name</label><input id="lcp-name" name="name" required maxlength="80" placeholder="e.g. GIN LCP 02"></div>
            <div class="field"><label for="lcp-code">LCP code</label><input id="lcp-code" name="code" required maxlength="40" placeholder="e.g. GIN-LCP-02"></div>
            <div class="field"><label for="lcp-location">Location</label><input id="lcp-location" name="location" required maxlength="100" placeholder="Area or street"></div>
            <div class="field"><label for="lcp-naps">NAP count</label><input id="lcp-naps" name="naps" type="number" min="0" max="10000" value="0" required></div>
            <div class="field"><label for="lcp-latitude">Latitude</label><input id="lcp-latitude" name="latitude" type="number" min="-90" max="90" step="any" placeholder="Optional"></div>
            <div class="field"><label for="lcp-longitude">Longitude</label><input id="lcp-longitude" name="longitude" type="number" min="-180" max="180" step="any" placeholder="Optional"></div>
            <p class="form-note">This is a front-end preview. New LCPs appear in the selected OLT group until refresh; database saving will be added with the LCP backend.</p>
        </div>
        <div class="dialog-actions"><button class="secondary-button" id="cancel-dialog" type="button">Cancel</button><button class="primary-button" type="submit">Add LCP</button></div>
    </form>
</dialog>

<dialog class="dialog" id="view-dialog" aria-labelledby="view-title"><div class="dialog-head"><div><h2 id="view-title">LCP details</h2><p>Connection point information from this preview.</p></div><button class="close-button close-view" type="button" aria-label="Close"><svg viewBox="0 0 20 20" fill="none"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></button></div><div class="form-grid" id="view-details"></div><div class="dialog-actions"><button class="secondary-button close-view" type="button">Close</button></div></dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const createDialog = document.getElementById('lcp-dialog');
        const viewDialog = document.getElementById('view-dialog');
        const form = document.getElementById('lcp-form');
        const group = document.querySelector('.olt-group');
        const groupBody = group.querySelector('.group-body');
        const groupToggle = group.querySelector('.group-heading');
        const rows = group.querySelector('.lcp-rows');
        const queryInput = document.getElementById('lcp-search');
        const statusFilter = document.getElementById('status-filter');
        const oltFilter = document.getElementById('olt-filter');
        let editingRow = null;

        function setExpanded(expanded) {
            groupBody.hidden = !expanded;
            groupToggle.setAttribute('aria-expanded', String(expanded));
        }

        groupToggle.addEventListener('click', () => setExpanded(groupBody.hidden));

        function rowMatches(row) {
            const query = queryInput.value.trim().toLowerCase();
            const matchesQuery = [row.dataset.name, row.dataset.code, row.dataset.location].join(' ').toLowerCase().includes(query);
            const matchesStatus = statusFilter.value === 'all' || row.dataset.status === statusFilter.value;
            return matchesQuery && matchesStatus;
        }

        function updateFilters() {
            let visibleCount = 0;
            rows.querySelectorAll('tr').forEach((row) => {
                row.hidden = !rowMatches(row);
                if (!row.hidden) visibleCount++;
            });
            const groupVisible = oltFilter.value === 'all' || oltFilter.value === group.dataset.olt;
            group.hidden = !groupVisible;
            group.querySelector('.group-empty').style.display = groupVisible && visibleCount === 0 ? 'block' : 'none';
            document.getElementById('lcp-count').textContent = String(groupVisible ? visibleCount : 0);
            group.querySelector('.group-lcp-count').textContent = String(rows.querySelectorAll('tr').length);
            if (!groupVisible) setExpanded(false);
        }

        function configureDialog(row = null) {
            editingRow = row;
            document.getElementById('dialog-title').textContent = row ? 'Edit LCP' : 'Add new LCP';
            form.elements.namedItem('name').value = row?.dataset.name ?? '';
            form.elements.namedItem('code').value = row?.dataset.code ?? '';
            form.elements.namedItem('location').value = row?.dataset.location ?? '';
            form.elements.namedItem('naps').value = row?.dataset.naps === 'â€”' ? '0' : row?.dataset.naps ?? '0';
            form.elements.namedItem('latitude').value = row?.dataset.latitude ?? '';
            form.elements.namedItem('longitude').value = row?.dataset.longitude ?? '';
            createDialog.showModal();
            form.elements.namedItem('name').focus();
        }

        function appendCell(row, value, className = '') {
            const cell = row.insertCell();
            if (className) cell.className = className;
            cell.textContent = value;
            return cell;
        }

        function makeAction(label, type, icon) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'row-action ' + type;
            button.title = label;
            button.setAttribute('aria-label', label);
            button.innerHTML = icon;
            return button;
        }

        function renderRow(data) {
            const row = document.createElement('tr');
            row.dataset.name = data.name;
            row.dataset.code = data.code;
            row.dataset.location = data.location;
            row.dataset.naps = data.naps;
            row.dataset.latitude = data.latitude;
            row.dataset.longitude = data.longitude;
            row.dataset.coordinates = data.latitude && data.longitude ? data.latitude + ', ' + data.longitude : 'â€”';
            row.dataset.status = data.status ?? 'active';
            appendCell(row, '', 'row-number');
            const nameCell = row.insertCell();
            const name = document.createElement('span');
            name.className = 'lcp-name';
            name.textContent = data.name;
            nameCell.append(name);
            appendCell(row, data.code, 'code');
            appendCell(row, data.location);
            appendCell(row, data.naps ? data.naps + ' NAPs' : 'â€”');
            appendCell(row, row.dataset.coordinates, 'coords coordinate-column');
            const statusCell = row.insertCell();
            statusCell.innerHTML = '<span class="status-pill"><i></i>Active</span>';
            const actionsCell = row.insertCell();
            const actions = document.createElement('div');
            actions.className = 'row-actions';
            actions.append(
                makeAction('View LCP', 'view-lcp', '<svg viewBox="0 0 20 20"><path d="M2 10s3-5 8-5 8 5 8 5-3 5-8 5-8-5-8-5Z"/><circle cx="10" cy="10" r="2"/></svg>'),
                makeAction('Edit LCP', 'edit-lcp', '<svg viewBox="0 0 20 20"><path d="m12 4 4 4M3 17l3.5-.7L16 6.8 13.2 4 3.7 13.5 3 17Z"/></svg>'),
            );
            actionsCell.append(actions);
            return row;
        }

        function renumberRows() {
            rows.querySelectorAll('tr').forEach((row, index) => {
                row.querySelector('.row-number').textContent = String(index + 1);
            });
        }

        function saveLcp(event) {
            event.preventDefault();
            const latitude = form.elements.namedItem('latitude').value.trim();
            const longitude = form.elements.namedItem('longitude').value.trim();
            const data = {
                name: form.elements.namedItem('name').value.trim(),
                code: form.elements.namedItem('code').value.trim(),
                location: form.elements.namedItem('location').value.trim(),
                naps: Number(form.elements.namedItem('naps').value),
                latitude,
                longitude,
                status: 'active',
            };
            if ((latitude && !longitude) || (!latitude && longitude)) {
                form.elements.namedItem(latitude ? 'longitude' : 'latitude').setCustomValidity('Enter both coordinates, or leave both blank.');
                form.elements.namedItem(latitude ? 'longitude' : 'latitude').reportValidity();
                form.elements.namedItem(latitude ? 'longitude' : 'latitude').setCustomValidity('');
                return;
            }
            const nextRow = renderRow(data);
            if (editingRow) editingRow.replaceWith(nextRow);
            else rows.append(nextRow);
            createDialog.close();
            form.reset();
            editingRow = null;
            renumberRows();
            updateFilters();
            setExpanded(true);
        }

        function showDetails(row) {
            const values = [['LCP name', row.dataset.name], ['Code', row.dataset.code], ['Location', row.dataset.location], ['NAP count', row.dataset.naps], ['Coordinates', row.dataset.coordinates], ['Status', row.dataset.status === 'active' ? 'Active' : 'Inactive']];
            const details = document.getElementById('view-details');
            details.replaceChildren();
            values.forEach(([label, value]) => {
                const item = document.createElement('div');
                item.className = 'detail-item';
                const caption = document.createElement('small');
                caption.textContent = label;
                const content = document.createElement('strong');
                content.textContent = value;
                item.append(caption, content);
                details.append(item);
            });
            viewDialog.showModal();
        }

        document.getElementById('open-create').addEventListener('click', () => configureDialog());
        document.getElementById('close-dialog').addEventListener('click', () => createDialog.close());
        document.getElementById('cancel-dialog').addEventListener('click', () => createDialog.close());
        document.querySelectorAll('.close-view').forEach((button) => button.addEventListener('click', () => viewDialog.close()));
        form.addEventListener('submit', saveLcp);
        queryInput.addEventListener('input', updateFilters);
        statusFilter.addEventListener('change', updateFilters);
        oltFilter.addEventListener('change', updateFilters);
        rows.addEventListener('click', (event) => {
            const button = event.target.closest('.row-action');
            if (!button) return;
            const row = button.closest('tr');
            if (button.classList.contains('edit-lcp')) configureDialog(row);
            else showDetails(row);
        });

        renumberRows();
        updateFilters();
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const backdrop = document.querySelector('.sidebar-backdrop');
    if (!menuButton || !backdrop) return;
    const closeMenu = () => { document.body.classList.remove('sidebar-open'); menuButton.setAttribute('aria-expanded', 'false'); };
    menuButton.addEventListener('click', () => {
        const isOpen = document.body.classList.toggle('sidebar-open');
        menuButton.setAttribute('aria-expanded', String(isOpen));
    });
    backdrop.addEventListener('click', closeMenu);
    document.querySelectorAll('.sidebar .nav a').forEach((link) => link.addEventListener('click', closeMenu));
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });
});
</script>
@include('components.account-menu')

@include('components.view-controls')
</body>
</html>
