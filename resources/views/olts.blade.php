<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d2b">
    <title>{{ config('app.name', 'NAP Monitoring') }} - OLT Management</title>
    <style>
        :root { --ink: #172536; --muted: #8290a1; --line: #e5eaf0; --blue: #3978f6; --nav: #101d2b; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f5f7fa; color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; font-size: 13px; -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }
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
        .content { width: min(1600px, 100%); margin: 0 auto; padding: 29px 28px 40px; }
        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 22px; }
        .eyebrow { display: flex; align-items: center; gap: 7px; color: #77879a; font-size: 9px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .eyebrow svg { width: 13px; height: 13px; color: var(--blue); }
        h1 { margin: 9px 0 5px; font-size: 24px; font-weight: 700; letter-spacing: -.05em; }
        .page-heading p { margin: 0; color: var(--muted); font-size: 11px; }
        .heading-actions { display: flex; align-items: center; gap: 9px; }
        .sample-tag { padding: 7px 9px; border: 1px solid #f1e4c8; border-radius: 20px; background: #fff9ed; color: #997332; font-size: 9px; font-weight: 650; }
        .primary-button { display: inline-flex; min-height: 36px; align-items: center; justify-content: center; gap: 8px; padding: 0 13px; border: 1px solid #326ee6; border-radius: 8px; background: var(--blue); color: #fff; box-shadow: 0 3px 8px #3978f62a; font-size: 10px; font-weight: 680; transition: .16s ease; }
        .primary-button:hover { transform: translateY(-1px); background: #2869e5; }
        .primary-button svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
        .card { overflow: hidden; border: 1px solid #e3e8ef; border-radius: 11px; background: #fff; box-shadow: 0 5px 18px rgb(22 36 54 / 4%); }
        .card-head { display: flex; min-height: 60px; align-items: center; justify-content: space-between; gap: 14px; padding: 10px 15px; border-bottom: 1px solid #edf0f4; }
        .card-title { display: flex; align-items: center; gap: 9px; margin: 0; font-size: 11px; font-weight: 680; }
        .card-icon { display: grid; width: 27px; height: 27px; place-items: center; border-radius: 8px; background: #edf3ff; color: #3978f6; }
        .card-icon svg { width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .card-subtitle { margin: 4px 0 0 36px; color: #8996a5; font-size: 9px; }
        .table-tools { display: flex; align-items: center; gap: 8px; }
        .search { display: flex; width: 220px; height: 34px; align-items: center; gap: 8px; padding: 0 10px; border: 1px solid #e1e7ee; border-radius: 7px; background: #fff; color: #8c98a7; }
        .search svg { width: 14px; height: 14px; flex: 0 0 14px; }
        .search input { width: 100%; border: 0; outline: 0; background: transparent; color: #42546a; font-size: 9px; }
        .search input::placeholder { color: #9aa5b2; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; min-width: 1380px; border-collapse: separate; border-spacing: 0; text-align: left; }
        thead { background: #202a36; color: #fff; }
        th { height: 39px; padding: 0 11px; font-size: 8px; font-weight: 650; letter-spacing: .025em; white-space: nowrap; }
        th:first-child { padding-left: 15px; }
        tbody tr { background: #fff; transition: background .15s ease; }
        tbody tr:hover { background: #f7f9fc; }
        td { height: 59px; padding: 8px 11px; border-bottom: 1px solid #edf0f4; color: #506176; font-size: 9px; white-space: nowrap; }
        td:first-child { padding-left: 15px; color: #8895a4; }
        .olt-name { color: #263a50; font-size: 10px; font-weight: 700; }
        .ip-address { color: #df5f79; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 9px; }
        .location { display: inline-flex; align-items: center; gap: 5px; }
        .location svg { width: 12px; height: 12px; color: #e45f70; fill: none; stroke: currentColor; stroke-width: 1.8; }
        .config-badge { display: inline-flex; align-items: center; gap: 5px; padding: 5px 7px; border: 1px solid #95e8f0; border-radius: 5px; background: #effcff; color: #128d9d; font-size: 8px; font-weight: 650; }
        .config-badge svg { width: 11px; height: 11px; fill: none; stroke: currentColor; stroke-width: 1.8; }
        .port-badge { display: inline-block; min-width: 23px; padding: 4px 6px; border-radius: 4px; background: #edf1f5; color: #55677b; font-size: 8px; font-weight: 700; text-align: center; }
        .port-badge.used { background: #fff2c8; color: #9e710c; }
        .port-badge.available { background: #e4f5ed; color: #17845f; }
        .utilization { display: flex; min-width: 98px; align-items: center; gap: 7px; }
        .util-track { width: 54px; height: 7px; overflow: hidden; border-radius: 5px; background: #e9eef3; }
        .util-track span { display: block; height: 100%; border-radius: inherit; background: #20a779; }
        .utilization b { color: #17865f; font-size: 8px; }
        .status { display: inline-flex; align-items: center; gap: 7px; }
        .switch { position: relative; width: 25px; height: 14px; border-radius: 9px; background: #3e82f7; }
        .switch.inactive { background: #aab4c0; }
        .switch::after { position: absolute; top: 2px; right: 2px; width: 10px; height: 10px; border-radius: 50%; background: #fff; content: ""; }
        .switch.inactive::after { right: auto; left: 2px; }
        .status-label { padding: 4px 7px; border-radius: 4px; background: #e5f7ef; color: #16865f; font-size: 8px; font-weight: 750; text-transform: uppercase; }
        .status-label.inactive { background: #eef0f3; color: #657286; }
        .status-form { margin: 0; }
        .status-toggle { display: inline-flex; align-items: center; gap: 6px; padding: 0; border: 0; background: transparent; }
        .created-by { color: #53677d; font-size: 9px; }
        .created-by small { display: block; margin-top: 4px; color: #97a2af; font-size: 8px; }
        .actions { display: flex; align-items: center; gap: 4px; }
        .row-action { display: grid; width: 23px; height: 23px; place-items: center; border: 1px solid #e3e8ee; border-radius: 5px; background: #fff; color: #61748b; }
        .row-action:hover { border-color: #b9cbe9; background: #f3f7ff; color: #356ed5; }
        .row-action.add-lcp { color: #16865f; }
        .row-action.archive { color: #b43e4e; }
        .row-action svg { width: 12px; height: 12px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .empty-state { display: none; padding: 40px 15px; color: #8693a2; font-size: 11px; text-align: center; }
        .card-foot { display: flex; min-height: 45px; align-items: center; justify-content: space-between; gap: 10px; padding: 0 15px; color: #8895a4; font-size: 9px; }
        .pagination { display: flex; align-items: center; gap: 10px; margin-left: auto; }
        .pagination a, .pagination span { padding: 6px 9px; border: 1px solid #e3e8ef; border-radius: 6px; background: #fff; color: #5b6d81; }
        .pagination span { border-color: transparent; background: transparent; }
        .pagination a[aria-disabled="true"] { color: #aab4c0; pointer-events: none; }
        .foot-legend { display: flex; align-items: center; gap: 7px; }
        .foot-legend i { width: 6px; height: 6px; border-radius: 50%; background: #20a779; }
        .dialog { width: min(520px, calc(100% - 28px)); max-height: min(90vh, 760px); padding: 0; overflow: auto; border: 1px solid #e2e8ef; border-radius: 14px; background: #fff; color: var(--ink); box-shadow: 0 24px 70px #101d2b3d; }
        .dialog::backdrop { background: #0d1828a6; backdrop-filter: blur(3px); }
        .dialog-head { display: flex; align-items: flex-start; justify-content: space-between; padding: 19px 20px 15px; border-bottom: 1px solid #edf0f4; }
        .dialog-head h2 { margin: 0; font-size: 16px; letter-spacing: -.03em; }
        .dialog-head p { margin: 6px 0 0; color: #8491a0; font-size: 10px; }
        .close-button { display: grid; width: 29px; height: 29px; place-items: center; border: 1px solid #e5eaf0; border-radius: 7px; background: #fff; color: #68788c; }
        .close-button svg { width: 14px; height: 14px; }
        .dialog-body { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; padding: 18px 20px; }
        .field { display: grid; gap: 6px; }
        .field.full { grid-column: 1 / -1; }
        .field label { color: #53657a; font-size: 9px; font-weight: 650; }
        .field input { width: 100%; height: 36px; padding: 0 10px; border: 1px solid #e1e7ee; border-radius: 7px; outline: 0; color: #34465b; font-size: 10px; }
        .field input:focus { border-color: #82a8f5; box-shadow: 0 0 0 3px #3978f618; }
        .form-note { grid-column: 1 / -1; margin: 0; padding: 10px; border-radius: 7px; background: #f5f8fd; color: #7b8999; font-size: 9px; line-height: 1.55; }
        .dialog-actions { display: flex; justify-content: flex-end; gap: 8px; padding: 13px 20px 18px; border-top: 1px solid #edf0f4; }
        .secondary-button { min-height: 35px; padding: 0 12px; border: 1px solid #e0e6ed; border-radius: 7px; background: white; color: #5d6d80; font-size: 10px; font-weight: 650; }
        .detail-list { display: grid; grid-template-columns: 1fr 1fr; gap: 13px; padding: 19px 20px; }
        .detail-item small { display: block; color: #8693a2; font-size: 9px; }
        .detail-item strong { display: block; margin-top: 5px; color: #34465b; font-size: 11px; font-weight: 650; }
        @media (max-width: 1100px) {
            .sidebar { width: 70px; align-items: center; padding: 16px 8px; }
            .brand { padding: 0 0 22px; }
            .brand-copy, .workspace, .nav-label, .nav-separator, .nav a span, .sidebar-status, .logout span { display: none; }
            .nav { width: 100%; }
            .nav a { justify-content: center; padding: 0; }
            .nav a svg { width: 18px; height: 18px; }
            .logout { justify-content: center; width: 100%; padding: 0; }
            .main { margin-left: 70px; }
            .content { padding: 22px 16px 32px; }
            .topbar { padding: 0 17px; }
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
            .card-head { align-items: flex-start; flex-direction: column; }
            .table-tools { width: 100%; }
            .search { width: 100%; }
            .card-foot { align-items: flex-start; flex-direction: column; justify-content: center; padding: 9px 12px; }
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
@include('components.workspace-sidebar')


<main class="main">
    <header class="topbar"><div class="breadcrumb"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><svg viewBox="0 0 24 24" fill="none"><path d="M4 6h2m3 0h11M4 12h2m3 0h11M4 18h2m3 0h11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>@if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">Workspace</a>@endif<span>/</span><strong>OLT management</strong></div><div class="top-actions"><button class="icon-button" type="button" aria-label="Refresh page" onclick="window.location.reload()"><svg viewBox="0 0 24 24"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.5 9a7 7 0 0 1 12-2L20 12M4 12l2.5 5a7 7 0 0 0 12-2"/></svg></button><span class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>{{ auth()->user()->name }}</span><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button class="signout-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h8a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-8"/></svg><span>Sign out</span></button></form></div></header>

    <div class="content">
        <section class="page-heading"><div><div class="eyebrow"><svg viewBox="0 0 20 20" fill="none"><rect x="3" y="3" width="14" height="6" rx="1"/><rect x="3" y="11" width="14" height="6" rx="1"/><path d="M6 6h.01M6 14h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>Network equipment</div><h1>Optical Line Terminal (OLT) Devices</h1><p>Manage OLT devices, assigned ports, and network status.</p></div><div class="heading-actions">@if (auth()->user()->role === 'ADMIN')<a class="secondary-button" href="{{ route('archive.index', ['type' => 'olts']) }}">Archived</a>@endif<button class="primary-button" id="open-create" type="button"><svg viewBox="0 0 20 20"><path d="M10 4v12m-6-6h12"/></svg>Add new OLT</button></div></section>

        @if (session('success'))<div class="form-note" role="status">{{ session('success') }}</div>@endif

        <section class="card" aria-labelledby="olt-list-title">
            <div class="card-head"><div><h2 class="card-title" id="olt-list-title"><span class="card-icon"><svg viewBox="0 0 20 20"><rect x="3" y="3" width="14" height="6" rx="1"/><rect x="3" y="11" width="14" height="6" rx="1"/><path d="M6 6h.01M6 14h.01"/></svg></span>OLT devices list</h2><p class="card-subtitle">{{ $olts->total() }} devices</p></div><form class="table-tools" method="GET" action="{{ route('olts.index') }}"><label class="search"><svg viewBox="0 0 20 20" fill="none"><circle cx="8.7" cy="8.7" r="5.7" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input type="search" name="search" value="{{ $search }}" placeholder="Search OLT..." aria-label="Search OLTs"></label><button class="secondary-button" type="submit">Search</button></form></div>
            <div class="table-wrap"><table>
                <thead><tr><th>#</th><th>OLT name</th><th>IP address</th><th>Location</th><th>Configuration</th><th>Total ports</th><th>Used ports</th><th>Available</th><th>Utilization</th><th>Status</th><th>Created by</th><th>Updated by</th><th>Actions</th></tr></thead>
                <tbody id="olt-rows">
                    @forelse ($olts as $index => $olt)
                    @php
                        $usedPorts = (int) $olt->lcps_count;
                        $utilization = $olt->total_ports > 0 ? min(100, (int) round($usedPorts / $olt->total_ports * 100)) : 0;
                    @endphp
                    <tr data-id="{{ $olt->getKey() }}" data-name="{{ $olt->olt_name }}" data-ip="{{ $olt->olt_ip }}" data-location="{{ $olt->location }}" data-latitude="{{ $olt->latitude }}" data-longitude="{{ $olt->longitude }}" data-version="{{ $olt->device?->device_model }}" data-frames="{{ $olt->total_frames }}" data-slots="{{ $olt->slots_per_frame }}" data-ports="{{ $olt->ports_per_slot }}" data-config="{{ $olt->total_frames }}F / {{ $olt->slots_per_frame }}S / {{ $olt->ports_per_slot }}P" data-total="{{ $olt->total_ports }}" data-used="{{ $usedPorts }}" data-created="{{ $olt->creator?->name ?? '-' }}" data-date="{{ $olt->created_at?->format('Y-m-d H:i') }}" data-status="{{ strtolower($olt->status) }}">
                        <td class="row-number">{{ $olts->firstItem() + $index }}</td><td><button class="entity-link" type="button" data-detail-url="{{ route('olts.details', $olt) }}">{{ $olt->olt_name }}</button></td><td><span class="ip-address">{{ $olt->olt_ip ?? '-' }}</span></td><td><span class="location">{{ $olt->location ?? '-' }}</span></td><td><span class="config-badge">{{ $olt->device?->device_model ?? 'OLT' }} · {{ $olt->slots_per_frame }} slots (numbered 1 to {{ $olt->slots_per_frame }}) with ports 0 to 15</span></td><td><span class="port-badge total">{{ $olt->total_ports }}</span></td><td><span class="port-badge used">{{ $usedPorts }}</span></td><td><span class="port-badge available">{{ max(0, $olt->total_ports - $usedPorts) }}</span></td><td><span class="utilization"><span class="util-track"><span style="width:{{ $utilization }}%"></span></span><b>{{ $utilization }}%</b></span></td><td><form class="status-form" method="POST" action="{{ route('olts.status', $olt) }}">@csrf @method('PATCH')<button class="status-toggle" type="submit" aria-label="Set OLT {{ $olt->olt_name }} {{ $olt->status === 'ACTIVE' ? 'inactive' : 'active' }}"><i class="switch {{ $olt->status === 'ACTIVE' ? '' : 'inactive' }}"></i><span class="status-label {{ $olt->status === 'ACTIVE' ? '' : 'inactive' }}">{{ ucfirst(strtolower($olt->status)) }}</span></button></form></td><td><span class="created-by">{{ $olt->creator?->name ?? '-' }}<small>{{ $olt->created_at?->format('Y-m-d H:i') }}</small></span></td><td>{{ $olt->updater?->name ?? 'Never updated' }}</td><td><div class="actions"><button class="row-action" type="button" title="View OLT and connected LCPs" aria-label="View OLT and connected LCPs" data-detail-url="{{ route('olts.details', $olt) }}"><svg viewBox="0 0 20 20"><path d="M2 10s3-5 8-5 8 5 8 5-3 5-8 5-8-5-8-5Z"/><circle cx="10" cy="10" r="2"/></svg></button><button class="row-action edit-olt" type="button" title="Edit OLT" aria-label="Edit OLT"><svg viewBox="0 0 20 20"><path d="m12 4 4 4M3 17l4-.8L16.5 6.7a2.1 2.1 0 0 0-3-3L4 13.2 3 17Z"/></svg></button><form method="POST" action="{{ route('olts.destroy', $olt) }}" onsubmit="return confirm('Move this OLT to archive?')">@csrf @method('DELETE')<button class="row-action archive" type="submit" title="Archive OLT" aria-label="Archive OLT"><svg viewBox="0 0 20 20"><path d="M3 5h14v3H3zM5 8v9h10V8m-7 3h4"/></svg></button></form>@if (auth()->user()->hasPermission('lcps'))<a class="row-action add-lcp" href="{{ route('lcps.index', ['add_olt' => $olt->getKey()]) }}" title="Add LCP to this OLT" aria-label="Add LCP to this OLT"><svg viewBox="0 0 20 20"><path d="M10 4v12m-6-6h12"/></svg></a>@endif</div></td>
                    </tr>
                    @empty
                    <tr><td colspan="13" class="empty-state-row">{{ $search !== '' ? 'No OLT devices match your search.' : 'No OLT devices have been added yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table></div>
            <div class="card-foot"><span>Showing {{ $olts->firstItem() ?? 0 }}–{{ $olts->lastItem() ?? 0 }} of {{ $olts->total() }} OLTs</span><span class="foot-legend"><i></i>Active device</span><nav class="pagination" aria-label="OLT pages">@if ($olts->onFirstPage())<span aria-disabled="true">Previous</span>@else<a href="{{ $olts->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $olts->currentPage() }} of {{ $olts->lastPage() }}</span>@if ($olts->hasMorePages())<a href="{{ $olts->nextPageUrl() }}">Next</a>@else<span aria-disabled="true">Next</span>@endif</nav></div>
        </section>
    </div>
</main>

<dialog class="dialog" id="olt-dialog" aria-labelledby="dialog-title">
    <form id="olt-form" method="POST" action="{{ route('olts.store') }}" data-update-url="{{ route('olts.update', ['olt' => '__ID__']) }}">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="dialog-head"><div><h2 id="dialog-title">Add new OLT</h2><p>Enter the equipment and location details.</p></div><button class="close-button" id="close-dialog" type="button" aria-label="Close"><svg viewBox="0 0 20 20" fill="none"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></button></div>
        <div class="dialog-body">
            <div class="field"><label for="olt-name-input">OLT name</label><input id="olt-name-input" name="name" required maxlength="80" placeholder="e.g. GIN OLT"></div>
            <div class="field"><label for="olt-ip-input">IP address</label><input id="olt-ip-input" name="ip" required maxlength="45" placeholder="e.g. 10.0.0.1"></div>
            <div class="field"><label for="olt-location-input">Location / branch</label><input id="olt-location-input" name="location" required maxlength="100" placeholder="e.g. Ginggog"></div>
            <div class="field"><label for="olt-latitude-input">Latitude *</label><input id="olt-latitude-input" name="latitude" type="number" min="-90" max="90" step="any" required placeholder="e.g. 6.921234"></div>
            <div class="field"><label for="olt-longitude-input">Longitude *</label><input id="olt-longitude-input" name="longitude" type="number" min="-180" max="180" step="any" required placeholder="e.g. 122.079876"></div>
            <p class="form-note">Coordinates place this OLT on the network map. Use the GPS coordinates for the equipment site.</p>
            <div class="field full"><label for="olt-device-input">OLT version *</label><select id="olt-device-input" name="version" required><option value="" disabled selected>Select an OLT version</option><option value="X7" data-slots="7" data-capacity="112">X7 — 7 slots, 112 ports</option><option value="X2" data-slots="2" data-capacity="32">X2 - 2 slots, 32 ports</option></select><small>Each OLT has one frame with 7 slots. Every slot has 16 ports numbered 0–15.</small></div>
            <div class="field full"><span class="form-note" id="olt-capacity-preview" aria-live="polite">Select a version to see its total port capacity. Each frame has 7 slots with ports 0–15.</span></div>
            <div class="field"><label for="olt-status-input">Status</label><select id="olt-status-input" name="status"><option value="ACTIVE">Active</option><option value="INACTIVE">Inactive</option></select></div>
        </div>
        <div class="dialog-actions"><button class="secondary-button" id="cancel-dialog" type="button">Cancel</button><button class="primary-button" type="submit">Add OLT</button></div>
    </form>
</dialog>

@include('components.network-detail-modal')

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const createDialog = document.getElementById('olt-dialog');
        const form = document.getElementById('olt-form');
        const device = document.getElementById('olt-device-input');
        const capacityPreview = document.getElementById('olt-capacity-preview');
        function updateCapacityPreview() {
            const selectedModel = device.selectedOptions[0];
            const slots = selectedModel?.dataset.slots;
            const capacity = selectedModel?.dataset.capacity;
            capacityPreview.textContent = slots && capacity
                ? `${slots} slots × 16 ports = ${capacity} total OLT ports. Ports are numbered 0–15 in each slot.`
                : 'Select a version to see its total port capacity. Each frame has 7 slots with ports 0–15.';
        }

        function setDialogMode(row = null) {
            form.reset();
            form.action = row ? form.dataset.updateUrl.replace('__ID__', row.dataset.id) : @js(route('olts.store'));
            form.elements.namedItem('_method').value = row ? 'PUT' : 'POST';
            document.getElementById('dialog-title').textContent = row ? 'Edit OLT' : 'Add new OLT';
            form.querySelector('[type="submit"]').textContent = row ? 'Save changes' : 'Add OLT';
            form.elements.namedItem('name').value = row?.dataset.name ?? @js(old('name', ''));
            form.elements.namedItem('ip').value = row?.dataset.ip ?? @js(old('ip', ''));
            form.elements.namedItem('location').value = row?.dataset.location ?? @js(old('location', ''));
            form.elements.namedItem('latitude').value = row?.dataset.latitude ?? @js(old('latitude', ''));
            form.elements.namedItem('longitude').value = row?.dataset.longitude ?? @js(old('longitude', ''));
            device.value = row?.dataset.version ?? @js(old('version', ''));
            updateCapacityPreview();
            form.elements.namedItem('status').value = row?.dataset.status ? (row.dataset.status === 'inactive' ? 'INACTIVE' : 'ACTIVE') : @js(old('status', 'ACTIVE'));
            createDialog.showModal();
            form.elements.namedItem('name').focus();
        }

        document.getElementById('open-create').addEventListener('click', () => setDialogMode());
        document.getElementById('close-dialog').addEventListener('click', () => createDialog.close());
        document.getElementById('cancel-dialog').addEventListener('click', () => createDialog.close());
        device.addEventListener('change', updateCapacityPreview);
        document.getElementById('olt-rows').addEventListener('click', (event) => {
            const button = event.target.closest('.row-action');
            if (!button) return;
            const row = button.closest('tr');
            if (button.classList.contains('edit-olt')) setDialogMode(row);
        });
        @if ($errors->any())
            setDialogMode();
        @endif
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
