<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d2b">
    <title>{{ config('app.name', 'NAP Monitoring') }} â€” NAP Management</title>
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
        .icon-button, .billing { display: inline-flex; width: 33px; height: 32px; align-items: center; justify-content: center; padding: 0; border: 1px solid #e2e8ef; border-radius: 8px; background: #fff; color: #5b6d81; }
        .billing { width: auto; gap: 6px; padding: 0 9px; color: #198754; font-size: 10px; }
        .icon-button svg, .billing svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .user { display: flex; align-items: center; gap: 8px; margin-left: 7px; color: #516276; font-size: 10px; }
        .user-avatar { display: grid; width: 30px; height: 30px; place-items: center; border-radius: 50%; background: #e9efff; color: #5378c8; font-size: 9px; font-weight: 750; }
        .content { width: min(1600px, 100%); margin: 0 auto; padding: 27px 25px 40px; }
        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 20px; }
        .eyebrow { display: flex; align-items: center; gap: 7px; color: #77879a; font-size: 9px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .eyebrow svg { width: 14px; height: 14px; color: var(--blue); fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        h1 { margin: 9px 0 5px; font-size: 24px; font-weight: 700; letter-spacing: -.05em; }
        .page-heading p { margin: 0; color: var(--muted); font-size: 11px; }
        .heading-actions { display: flex; align-items: center; gap: 9px; }
        .sample-tag { padding: 7px 9px; border: 1px solid #f1e4c8; border-radius: 20px; background: #fff9ed; color: #997332; font-size: 9px; font-weight: 650; }
        .primary-button { display: inline-flex; min-height: 36px; align-items: center; justify-content: center; gap: 8px; padding: 0 13px; border: 1px solid #326ee6; border-radius: 8px; background: var(--blue); color: #fff; box-shadow: 0 3px 8px #3978f62a; font-size: 10px; font-weight: 680; transition: .16s ease; }
        .primary-button:hover { transform: translateY(-1px); background: #2869e5; }
        .primary-button svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
        .filter-card, .hierarchy { overflow: hidden; border: 1px solid #e3e8ef; border-radius: 10px; background: #fff; box-shadow: 0 5px 18px rgb(22 36 54 / 4%); }
        .filter-card { display: grid; grid-template-columns: repeat(2, minmax(190px, 1fr)) minmax(220px, 1fr) auto; gap: 10px; align-items: center; margin-bottom: 14px; padding: 12px; }
        .select-wrap { position: relative; }
        .select-wrap select { width: 100%; height: 37px; padding: 0 32px 0 10px; appearance: none; border: 1px solid #e0e6ed; border-radius: 7px; outline: 0; background: #fff; color: #53657a; font-size: 10px; }
        .select-wrap svg { position: absolute; top: 11px; right: 9px; width: 14px; height: 14px; pointer-events: none; fill: none; stroke: #8491a0; stroke-width: 1.8; }
        .search { display: flex; height: 37px; align-items: center; gap: 8px; padding: 0 10px; border: 1px solid #e0e6ed; border-radius: 7px; color: #8c98a7; }
        .search svg { width: 14px; height: 14px; flex: 0 0 14px; }
        .search input { width: 100%; border: 0; outline: 0; background: transparent; color: #42546a; font-size: 10px; }
        .search input::placeholder { color: #9aa5b2; }
        .result-count { color: #8996a5; font-size: 9px; white-space: nowrap; }
        .hierarchy { overflow: visible; border: 0; background: transparent; box-shadow: none; }
        .tree-list { display: grid; gap: 11px; }
        .tree-group { overflow: hidden; border: 1px solid #e0e6ed; border-radius: 8px; background: #fff; box-shadow: 0 3px 12px rgb(22 36 54 / 4%); }
        .tree-group[hidden], .tree-children[hidden], .nap-content[hidden] { display: none; }
        .tree-toggle { display: flex; width: 100%; min-height: 53px; align-items: center; gap: 10px; padding: 0 15px; border: 0; color: #fff; text-align: left; }
        .tree-toggle.olt-toggle { background: #68727c; }
        .tree-toggle.olt-toggle:hover { background: #5e6873; }
        .tree-toggle.lcp-toggle { min-height: 46px; border: 1px solid #dce8fa; border-radius: 7px; background: #eaf2ff; color: #356ed5; }
        .tree-toggle.lcp-toggle:hover { background: #e2edff; }
        .tree-icon { display: grid; width: 25px; height: 25px; flex: 0 0 25px; place-items: center; border-radius: 6px; background: #ffffff22; }
        .lcp-toggle .tree-icon { background: #dce9ff; }
        .tree-icon svg { width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .tree-name { flex: 1; font-size: 11px; font-weight: 700; }
        .tree-location { margin-left: 9px; font-size: 9px; font-weight: 500; opacity: .8; }
        .tree-count { padding: 5px 8px; border: 1px solid #ffffff35; border-radius: 20px; color: inherit; font-size: 8px; font-weight: 650; opacity: .9; }
        .lcp-toggle .tree-count { border-color: #d9e5f6; background: #fff; color: #6880a0; }
        .tree-chevron { width: 15px; height: 15px; margin-left: 5px; fill: none; stroke: currentColor; stroke-width: 1.8; transition: transform .18s ease; }
        .tree-toggle[aria-expanded="true"] .tree-chevron { transform: rotate(180deg); }
        .tree-children { display: grid; gap: 8px; padding: 10px 11px 11px 26px; border-top: 1px solid #e8edf3; background: #fbfcfe; }
        .nap-content { overflow-x: auto; border: 1px solid #e8edf2; border-top: 0; border-radius: 0 0 7px 7px; background: #fff; }
        table { width: 100%; min-width: 880px; border-collapse: collapse; text-align: left; }
        thead { background: #202a36; color: #fff; }
        th { height: 34px; padding: 0 11px; font-size: 8px; font-weight: 650; white-space: nowrap; }
        th:first-child, td:first-child { padding-left: 13px; }
        td { height: 48px; padding: 7px 11px; border-bottom: 1px solid #edf0f4; color: #53667b; font-size: 9px; white-space: nowrap; }
        .nap-name { color: #2c4058; font-size: 10px; font-weight: 700; }
        .nap-code { color: #7890ad; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 9px; }
        .capacity { display: inline-flex; gap: 5px; align-items: center; }
        .capacity strong { color: #34485e; }
        .status-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 8px; border-radius: 20px; background: #e8f7f0; color: #16865f; font-size: 8px; font-weight: 700; }
        .status-pill i { width: 6px; height: 6px; border-radius: 50%; background: #1ca879; }
        .status-pill.full { background: #fff3df; color: #a56e13; }
        .status-pill.full i { background: #e5a239; }
        .status-pill.inactive { background: #f2f3f5; color: #7a8794; }
        .status-pill.inactive i { background: #98a3af; }
        .row-actions { display: flex; gap: 5px; }
        .row-action { display: grid; width: 25px; height: 25px; place-items: center; border: 1px solid #e3e8ee; border-radius: 6px; background: #fff; color: #60748a; }
        .row-action:hover { border-color: #b9cbe9; background: #f3f7ff; color: #356ed5; }
        .row-action svg { width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .empty-state { display: none; padding: 24px 12px; color: #8b97a5; font-size: 10px; text-align: center; }
        .no-results { display: none; padding: 22px 13px; border: 1px dashed #dce3eb; border-radius: 8px; background: #fff; color: #8491a0; font-size: 10px; text-align: center; }
        .page-note { margin: 12px 3px 0; color: #9aa5b1; font-size: 9px; text-align: right; }
        .dialog { width: min(520px, calc(100% - 28px)); max-height: 90vh; padding: 0; overflow: auto; border: 1px solid #e2e8ef; border-radius: 14px; background: #fff; color: var(--ink); box-shadow: 0 24px 70px #101d2b3d; }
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
            .content { padding-right: 15px; padding-left: 15px; }
            .filter-card { grid-template-columns: repeat(2, minmax(170px, 1fr)); }
            .result-count { grid-column: 1 / -1; }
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
            .content { padding: 17px 10px 25px; }
            .page-heading { align-items: flex-start; flex-direction: column; gap: 13px; }
            .heading-actions { width: 100%; justify-content: space-between; }
            .filter-card { grid-template-columns: 1fr; gap: 8px; padding: 10px; }
            .result-count { grid-column: auto; }
            .tree-toggle { padding: 0 9px; }
            .tree-location { display: none; }
            .tree-count { font-size: 7px; }
            .tree-children { padding: 8px; }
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
        <a href="{{ route('lcps.index') }}"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="6" rx="1"/><rect x="14" y="15" width="7" height="6" rx="1"/><path d="M10 6h4a2 2 0 0 1 2 2v7m-6 3H8a2 2 0 0 1-2-2V9"/></svg><span>LCP management</span></a>
        <a class="active" href="{{ route('naps.index') }}" aria-current="page"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>NAP management</span></a>
        <a href="{{ route('subscribers.index') }}"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 3v1"/></svg><span>Subscribers</span></a>
        <a href="{{ route('packages.index') }}"><svg viewBox="0 0 24 24"><rect x="4" y="7" width="16" height="13" rx="2"/><path d="M8 7V5a4 4 0 0 1 8 0v2m-4 5v3"/></svg><span>Packages</span></a>
    </nav>
    <div class="nav-separator"></div><div class="nav-label">Management</div>
    <nav class="nav" aria-label="Management navigation"><a href="{{ route('reports.index') }}"><svg viewBox="0 0 24 24"><path d="M4 19V5m0 14h17M7 15l4-4 3 2 6-7"/></svg><span>Reports &amp; activity</span></a></nav>
    <div class="sidebar-spacer"></div><div class="sidebar-status"><span class="online-dot"></span>All systems operational</div>
</aside>
<button class="sidebar-backdrop" type="button" aria-label="Close navigation"></button>

<main class="main" id="top">
    <header class="topbar"><div class="breadcrumb"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><svg viewBox="0 0 24 24" fill="none"><path d="M4 6h2m3 0h11M4 12h2m3 0h11M4 18h2m3 0h11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg><a href="{{ route('dashboard') }}">Workspace</a><span>/</span><strong>NAP management</strong></div><div class="top-actions"><button class="icon-button" type="button" aria-label="Notifications"><svg viewBox="0 0 24 24"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/></svg></button><button class="billing" type="button"><svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 8h8m-8 4h8m-8 4h4"/></svg>BillingâŒ„</button><span class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">NO</span>{{ auth()->user()->name }}</span><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button class="signout-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h8a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-8"/></svg><span>Sign out</span></button></form></div></header>

    <div class="content">
        <section class="page-heading"><div><div class="eyebrow"><svg viewBox="0 0 20 20"><path d="M16 8c0 5-6 10-6 10S4 13 4 8a6 6 0 1 1 12 0Z"/><circle cx="10" cy="8" r="2"/></svg>Network access layer</div><h1>Network Access Points (NAP)</h1><p>Hierarchical view Â· OLT â†’ LCP â†’ NAP</p></div><div class="heading-actions"><span class="sample-tag">Demo data</span><button class="primary-button" id="open-create" type="button"><svg viewBox="0 0 20 20"><path d="M10 4v12m-6-6h12"/></svg>Add new NAP</button></div></section>

        <section class="filter-card" aria-label="Filter network access points">
            <label class="select-wrap"><select id="olt-filter" aria-label="Filter by OLT"><option value="all">All OLTs</option><option value="gin">GIN OLT</option></select><svg viewBox="0 0 20 20"><path d="m5 7 5 5 5-5"/></svg></label>
            <label class="select-wrap"><select id="status-filter" aria-label="Filter by status"><option value="all">All Status</option><option value="active">Active</option><option value="full">Full</option><option value="inactive">Inactive</option></select><svg viewBox="0 0 20 20"><path d="m5 7 5 5 5-5"/></svg></label>
            <label class="search"><svg viewBox="0 0 20 20" fill="none"><circle cx="8.7" cy="8.7" r="5.7" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input id="nap-search" type="search" placeholder="Search NAPs, codes, or locations..." aria-label="Search NAPs"></label>
            <span class="result-count"><span id="nap-count">2</span> NAPs shown</span>
        </section>

        <section class="hierarchy" id="hierarchy" aria-label="NAP hierarchy">
            <div class="tree-list">
                <article class="tree-group olt-group" data-olt="gin">
                    <button class="tree-toggle olt-toggle" type="button" aria-expanded="false" aria-controls="gin-lcps"><span class="tree-icon"><svg viewBox="0 0 20 20"><rect x="2" y="3" width="16" height="5" rx="1"/><rect x="2" y="12" width="16" height="5" rx="1"/><path d="M5 5.5h.01M5 14.5h.01m4-9h6m-6 9h6"/></svg></span><span class="tree-name">GIN OLT <span class="tree-location">Â· Ginggog</span></span><span class="tree-count"><span class="olt-nap-count">2</span> NAPs</span><svg class="tree-chevron" viewBox="0 0 20 20"><path d="m5 7 5 5 5-5"/></svg></button>
                    <div class="tree-children olt-children" id="gin-lcps" hidden>
                        <article class="lcp-group" data-lcp="gin-lcp-01">
                            <button class="tree-toggle lcp-toggle" type="button" aria-expanded="false" aria-controls="gin-lcp-01-naps"><span class="tree-icon"><svg viewBox="0 0 20 20"><rect x="2" y="2" width="6" height="5" rx="1"/><rect x="12" y="13" width="6" height="5" rx="1"/><path d="M8 4.5h4a2 2 0 0 1 2 2V13m-6 2.5H8a2 2 0 0 1-2-2V7"/></svg></span><span class="tree-name">GIN LCP 01 <span class="tree-location">Â· Ginggog</span></span><span class="tree-count"><span class="lcp-nap-count">2</span> NAPs</span><svg class="tree-chevron" viewBox="0 0 20 20"><path d="m5 7 5 5 5-5"/></svg></button>
                            <div class="nap-content" id="gin-lcp-01-naps" hidden>
                                <div class="table-wrap"><table><thead><tr><th>#</th><th>NAP name</th><th>Code</th><th>Location</th><th>Capacity</th><th>Used</th><th>Available</th><th>Status</th><th>Actions</th></tr></thead><tbody class="nap-rows">
                                    <tr data-name="GIN NAP 01" data-code="GIN-NAP-01" data-location="Ginggog North" data-capacity="16" data-used="12" data-status="active"><td class="row-number">1</td><td><span class="nap-name">GIN NAP 01</span></td><td><span class="nap-code">GIN-NAP-01</span></td><td>Ginggog North</td><td><span class="capacity"><strong>16</strong> ports</span></td><td>12</td><td>4</td><td><span class="status-pill"><i></i>Active</span></td><td><div class="row-actions"><button class="row-action view-nap" type="button" aria-label="View NAP" title="View NAP"><svg viewBox="0 0 20 20"><path d="M2 10s3-5 8-5 8 5 8 5-3 5-8 5-8-5-8-5Z"/><circle cx="10" cy="10" r="2"/></svg></button><button class="row-action edit-nap" type="button" aria-label="Edit NAP" title="Edit NAP"><svg viewBox="0 0 20 20"><path d="m12 4 4 4M3 17l3.5-.7L16 6.8 13.2 4 3.7 13.5 3 17Z"/></svg></button></div></td></tr>
                                    <tr data-name="GIN NAP 02" data-code="GIN-NAP-02" data-location="Ginggog South" data-capacity="8" data-used="8" data-status="full"><td class="row-number">2</td><td><span class="nap-name">GIN NAP 02</span></td><td><span class="nap-code">GIN-NAP-02</span></td><td>Ginggog South</td><td><span class="capacity"><strong>8</strong> ports</span></td><td>8</td><td>0</td><td><span class="status-pill full"><i></i>Full</span></td><td><div class="row-actions"><button class="row-action view-nap" type="button" aria-label="View NAP" title="View NAP"><svg viewBox="0 0 20 20"><path d="M2 10s3-5 8-5 8 5 8 5-3 5-8 5-8-5-8-5Z"/><circle cx="10" cy="10" r="2"/></svg></button><button class="row-action edit-nap" type="button" aria-label="Edit NAP" title="Edit NAP"><svg viewBox="0 0 20 20"><path d="m12 4 4 4M3 17l3.5-.7L16 6.8 13.2 4 3.7 13.5 3 17Z"/></svg></button></div></td></tr>
                                </tbody></table><div class="empty-state">No NAPs match these filters under this LCP.</div></div>
                            </div>
                        </article>
                    </div>
                </article>
            </div>
        </section>
        <div class="no-results" id="no-results" role="status">No NAPs match these filters.</div>
        <p class="page-note">NAP hierarchy and port counts are illustrative demo data.</p>
    </div>
</main>

<dialog class="dialog" id="nap-dialog" aria-labelledby="dialog-title"><form id="nap-form">
    <div class="dialog-head"><div><h2 id="dialog-title">Add new NAP</h2><p>Place this access point in the network hierarchy.</p></div><button class="close-button" id="close-dialog" type="button" aria-label="Close"><svg viewBox="0 0 20 20" fill="none"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></button></div>
    <div class="form-grid">
        <div class="field full"><label for="parent-lcp">Parent LCP</label><select id="parent-lcp" name="parentLcp" required><option value="gin-lcp-01">GIN LCP 01 â€” GIN OLT</option></select></div>
        <div class="field"><label for="nap-name">NAP name</label><input id="nap-name" name="name" required maxlength="80" placeholder="e.g. GIN NAP 03"></div>
        <div class="field"><label for="nap-code">NAP code</label><input id="nap-code" name="code" required maxlength="40" placeholder="e.g. GIN-NAP-03"></div>
        <div class="field"><label for="nap-location">Location</label><input id="nap-location" name="location" required maxlength="100" placeholder="Street or area"></div>
        <div class="field"><label for="nap-capacity">Port capacity</label><input id="nap-capacity" name="capacity" type="number" min="1" max="10000" required placeholder="16"></div>
        <div class="field"><label for="nap-used">Used ports</label><input id="nap-used" name="used" type="number" min="0" max="10000" value="0" required></div>
        <div class="field"><label for="nap-status">Status</label><select id="nap-status" name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
        <p class="form-note">This is a front-end preview. Added NAPs appear in the selected LCP until refresh; database saving will be added with the NAP backend.</p>
    </div>
    <div class="dialog-actions"><button class="secondary-button" id="cancel-dialog" type="button">Cancel</button><button class="primary-button" type="submit">Add NAP</button></div>
</form></dialog>

<dialog class="dialog" id="view-dialog" aria-labelledby="view-title"><div class="dialog-head"><div><h2 id="view-title">NAP details</h2><p>Access point information from this preview.</p></div><button class="close-button close-view" type="button" aria-label="Close"><svg viewBox="0 0 20 20" fill="none"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></button></div><div class="form-grid" id="view-details"></div><div class="dialog-actions"><button class="secondary-button close-view" type="button">Close</button></div></dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const napDialog = document.getElementById('nap-dialog');
        const viewDialog = document.getElementById('view-dialog');
        const form = document.getElementById('nap-form');
        const search = document.getElementById('nap-search');
        const statusFilter = document.getElementById('status-filter');
        const oltFilter = document.getElementById('olt-filter');
        let editingRow = null;

        const oltGroups = Array.from(document.querySelectorAll('.olt-group'));
        const lcpGroups = Array.from(document.querySelectorAll('.lcp-group'));

        function setOltExpanded(oltGroup, expanded) {
            const body = oltGroup.querySelector('.olt-children');
            const button = oltGroup.querySelector('.olt-toggle');
            body.hidden = !expanded;
            button.setAttribute('aria-expanded', String(expanded));
        }

        function setLcpExpanded(lcpGroup, expanded) {
            const body = lcpGroup.querySelector('.nap-content');
            const button = lcpGroup.querySelector('.lcp-toggle');
            body.hidden = !expanded;
            button.setAttribute('aria-expanded', String(expanded));
        }

        document.querySelectorAll('.olt-toggle').forEach((button) => button.addEventListener('click', () => {
            const group = button.closest('.olt-group');
            setOltExpanded(group, button.getAttribute('aria-expanded') !== 'true');
        }));
        document.querySelectorAll('.lcp-toggle').forEach((button) => button.addEventListener('click', () => {
            const group = button.closest('.lcp-group');
            setLcpExpanded(group, button.getAttribute('aria-expanded') !== 'true');
        }));

        function applyFilters() {
            const query = search.value.trim().toLowerCase();
            let visibleNaps = 0;
            oltGroups.forEach((oltGroup) => {
                let groupVisibleNaps = 0;
                oltGroup.querySelectorAll('.lcp-group').forEach((lcpGroup) => {
                    let lcpVisibleNaps = 0;
                    lcpGroup.querySelectorAll('tbody tr').forEach((row) => {
                        const text = [row.dataset.name, row.dataset.code, row.dataset.location].join(' ').toLowerCase();
                        const matchesQuery = text.includes(query);
                        const matchesStatus = statusFilter.value === 'all' || row.dataset.status === statusFilter.value;
                        row.hidden = !(matchesQuery && matchesStatus);
                        if (!row.hidden) lcpVisibleNaps++;
                    });
                    const emptyState = lcpGroup.querySelector('.empty-state');
                    emptyState.style.display = lcpVisibleNaps === 0 ? 'block' : 'none';
                    groupVisibleNaps += lcpVisibleNaps;
                });
                const matchesOlt = oltFilter.value === 'all' || oltGroup.dataset.olt === oltFilter.value;
                oltGroup.hidden = !matchesOlt;
                visibleNaps += matchesOlt ? groupVisibleNaps : 0;
                const count = oltGroup.querySelector('.olt-nap-count');
                if (count) count.textContent = String(groupVisibleNaps);
            });
            document.getElementById('nap-count').textContent = String(visibleNaps);
            document.getElementById('no-results').style.display = visibleNaps === 0 ? 'block' : 'none';
        }

        function configureForm(row = null) {
            editingRow = row;
            document.getElementById('dialog-title').textContent = row ? 'Edit NAP' : 'Add new NAP';
            form.elements.namedItem('name').value = row?.dataset.name ?? '';
            form.elements.namedItem('code').value = row?.dataset.code ?? '';
            form.elements.namedItem('location').value = row?.dataset.location ?? '';
            form.elements.namedItem('capacity').value = row?.dataset.capacity ?? '';
            form.elements.namedItem('used').value = row?.dataset.used ?? '0';
            form.elements.namedItem('status').value = row?.dataset.status === 'inactive' ? 'inactive' : 'active';
            napDialog.showModal();
            form.elements.namedItem('name').focus();
        }

        function actionButton(label, className, icon) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'row-action ' + className;
            button.title = label;
            button.setAttribute('aria-label', label);
            button.innerHTML = icon;
            return button;
        }

        function renderNap(data) {
            const row = document.createElement('tr');
            Object.entries(data).forEach(([key, value]) => { row.dataset[key] = String(value); });
            const values = ['', data.name, data.code, data.location, data.capacity + ' ports', String(data.used), String(data.capacity - data.used)];
            values.forEach((value, index) => {
                const cell = row.insertCell();
                cell.textContent = value;
                if (index === 0) cell.className = 'row-number';
                if (index === 1) {
                    const label = document.createElement('span');
                    label.className = 'nap-name';
                    label.textContent = value;
                    cell.replaceChildren(label);
                }
                if (index === 2) cell.className = 'nap-code';
                if (index === 4) {
                    const capacity = document.createElement('span');
                    capacity.className = 'capacity';
                    const amount = document.createElement('strong');
                    amount.textContent = String(data.capacity);
                    capacity.append(amount, document.createTextNode(' ports'));
                    cell.replaceChildren(capacity);
                }
            });
            const statusCell = row.insertCell();
            const status = document.createElement('span');
            status.className = 'status-pill' + (data.status === 'full' ? ' full' : data.status === 'inactive' ? ' inactive' : '');
            status.innerHTML = '<i></i>' + (data.status === 'full' ? 'Full' : data.status === 'inactive' ? 'Inactive' : 'Active');
            statusCell.append(status);
            const actionsCell = row.insertCell();
            const actions = document.createElement('div');
            actions.className = 'row-actions';
            actions.append(
                actionButton('View NAP', 'view-nap', '<svg viewBox="0 0 20 20"><path d="M2 10s3-5 8-5 8 5 8 5-3 5-8 5-8-5-8-5Z"/><circle cx="10" cy="10" r="2"/></svg>'),
                actionButton('Edit NAP', 'edit-nap', '<svg viewBox="0 0 20 20"><path d="m12 4 4 4M3 17l3.5-.7L16 6.8 13.2 4 3.7 13.5 3 17Z"/></svg>'),
            );
            actionsCell.append(actions);
            return row;
        }

        function updateRow(row, data) {
            const newRow = renderNap(data);
            row.replaceWith(newRow);
            return newRow;
        }

        function saveNap(event) {
            event.preventDefault();
            const capacity = Number(form.elements.namedItem('capacity').value);
            const used = Number(form.elements.namedItem('used').value);
            if (used > capacity) {
                const usedInput = form.elements.namedItem('used');
                usedInput.setCustomValidity('Used ports cannot exceed total capacity.');
                usedInput.reportValidity();
                usedInput.setCustomValidity('');
                return;
            }
            let status = form.elements.namedItem('status').value;
            if (status === 'active' && used === capacity) status = 'full';
            const data = {
                name: form.elements.namedItem('name').value.trim(),
                code: form.elements.namedItem('code').value.trim(),
                location: form.elements.namedItem('location').value.trim(),
                capacity,
                used,
                status,
            };
            if (editingRow) updateRow(editingRow, data);
            else {
                const lcpGroup = document.querySelector('.lcp-group[data-lcp="' + form.elements.namedItem('parentLcp').value + '"]');
                lcpGroup.querySelector('tbody').append(renderNap(data));
                lcpGroup.querySelector('.lcp-nap-count').textContent = String(lcpGroup.querySelectorAll('tbody tr').length);
            }
            napDialog.close();
            form.reset();
            editingRow = null;
            document.querySelectorAll('.nap-rows').forEach((tbody) => tbody.querySelectorAll('tr').forEach((row, index) => { row.querySelector('.row-number').textContent = String(index + 1); }));
            applyFilters();
            document.querySelectorAll('.olt-group').forEach((oltGroup) => setOltExpanded(oltGroup, true));
            document.querySelectorAll('.lcp-group').forEach((lcpGroup) => setLcpExpanded(lcpGroup, true));
        }

        function showDetails(row) {
            const details = [
                ['NAP name', row.dataset.name], ['Code', row.dataset.code], ['Location', row.dataset.location],
                ['Capacity', row.dataset.capacity + ' ports'], ['Used ports', row.dataset.used],
                ['Available ports', String(Number(row.dataset.capacity) - Number(row.dataset.used))], ['Status', row.dataset.status],
            ];
            const container = document.getElementById('view-details');
            container.replaceChildren();
            details.forEach(([label, value]) => {
                const field = document.createElement('div');
                field.className = 'field';
                const caption = document.createElement('label');
                caption.textContent = label;
                const content = document.createElement('div');
                content.textContent = value;
                content.style.color = '#34465b';
                content.style.fontSize = '11px';
                field.append(caption, content);
                container.append(field);
            });
            viewDialog.showModal();
        }

        function setExpansion(mode) {
            oltGroups.forEach((oltGroup) => setOltExpanded(oltGroup, mode !== 'collapse'));
            lcpGroups.forEach((lcpGroup) => setLcpExpanded(lcpGroup, mode === 'all' || mode === 'lcps'));
        }

        document.getElementById('open-create').addEventListener('click', () => configureForm());
        document.getElementById('close-dialog').addEventListener('click', () => napDialog.close());
        document.getElementById('cancel-dialog').addEventListener('click', () => napDialog.close());
        document.querySelectorAll('.close-view').forEach((button) => button.addEventListener('click', () => viewDialog.close()));
        form.addEventListener('submit', saveNap);
        search.addEventListener('input', applyFilters);
        statusFilter.addEventListener('change', applyFilters);
        oltFilter.addEventListener('change', applyFilters);
        document.querySelectorAll('.nap-rows').forEach((tbody) => tbody.addEventListener('click', (event) => {
            const button = event.target.closest('.row-action');
            if (!button) return;
            const row = button.closest('tr');
            if (button.classList.contains('edit-nap')) configureForm(row);
            else showDetails(row);
        }));

        applyFilters();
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
