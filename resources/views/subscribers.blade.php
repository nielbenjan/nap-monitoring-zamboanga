<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d2b">
    <title>{{ config('app.name', 'NAP Monitoring') }} - Subscribers</title>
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
        .brand-copy { font-size:15px; font-weight:750; letter-spacing:-.04em; }
        .brand-copy small { display:block; margin-top:3px; color:#9aa9b9; font-size:10px; font-weight:500; }
        .workspace { display:flex; align-items:center; gap:10px; margin:1px 0 22px; padding:11px; border:1px solid #ffffff10; border-radius:10px; background:#ffffff08; }
        .workspace-avatar { display:grid; width:33px; height:33px; flex:0 0 33px; place-items:center; border-radius:9px; background:#354968; color:#dbe7f5; font-size:11px; font-weight:750; }
        .workspace-copy strong,.workspace-copy small { display:block; }
        .workspace-copy strong { font-size:11px; font-weight:650; }
        .workspace-copy small { margin-top:4px; color:#9aa9b9; font-size:9px; }
        .nav-label { padding:0 11px 8px; color:#708196; font-size:9px; font-weight:750; letter-spacing:.12em; text-transform:uppercase; }
        .nav { display:grid; gap:4px; }
        .nav a { display:flex; min-height:40px; align-items:center; gap:11px; padding:0 11px; border:1px solid transparent; border-radius:8px; color:#9aa9b9; font-size:11px; font-weight:560; }
        .nav a:hover { background:#ffffff0c; color:white; }
        .nav a.active { border-color:#ffffff0d; background:#ffffff12; color:white; box-shadow:inset 2px 0 #5c98ff; }
        .nav a.active svg { color:#80aaff; }
        .nav svg { width:16px; height:16px; flex:0 0 16px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
        .nav-separator { height:1px; margin:17px 8px; background:#ffffff12; }
        .sidebar-spacer { flex:1; }
        .sidebar-status { display:flex; align-items:center; gap:9px; margin:0 8px 14px; padding:11px 9px; border:1px solid #ffffff10; border-radius:9px; background:#ffffff07; color:#c5d2df; font-size:10px; }
        .online-dot { width:7px; height:7px; border-radius:50%; background:#52d4a1; box-shadow:0 0 0 4px #52d4a11c; }
        .logout { display:flex; min-height:39px; align-items:center; gap:11px; padding:0 11px; border-top:1px solid #ffffff12; color:#bac5d0; font-size:11px; }
        .logout svg { width:16px; height:16px; fill:none; stroke:currentColor; stroke-width:1.8; }
        .main { min-height:100vh; margin-left:0; }
        .topbar { position:sticky; top:0; z-index:5; display:flex; height:68px; align-items:center; justify-content:space-between; padding:0 34px; border-bottom:1px solid var(--line); background:#ffffffed; backdrop-filter:blur(12px); }
        .crumb { display:flex; align-items:center; gap:9px; color:var(--muted); font-size:11px; }
        .crumb > svg { width:14px; height:14px; color:#596b7e; }
        .crumb strong { color:#34465a; font-weight:650; }
        .menu-toggle,.icon-button { position:relative; display:grid; width:32px; height:32px; place-items:center; border:1px solid #e2e8ef; border-radius:8px; background:#fff; color:#5b6d81; }
        .menu-toggle svg,.icon-button svg { width:15px; height:15px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
        .menu-toggle { width:40px; height:40px; border-radius:11px; }
        .menu-toggle svg { width:16px; height:16px; }
        .top-right { display:flex; align-items:center; gap:8px; }
        .top-right { gap:15px; }
        .top-search { display:flex; width:205px; height:34px; align-items:center; gap:8px; padding:0 10px; border:1px solid var(--line); border-radius:8px; background:#fafbfd; color:#98a4b2; }
        .top-search svg { width:14px; height:14px; flex:0 0 14px; }
        .top-search span { font-size:10px; }
        .top-search kbd { margin-left:auto; padding:2px 5px; border:1px solid #e6eaf0; border-radius:4px; background:#fff; color:#8a97a7; font:inherit; font-size:9px; }
        .icon-button { position:relative; width:34px; height:34px; border-radius:9px; }
        .notification-dot { position:absolute; top:7px; right:7px; width:5px; height:5px; border:1px solid #fff; border-radius:50%; background:#ef6b72; }
        .user-menu { display:flex; align-items:center; gap:9px; padding-left:3px; }
        .user-menu-copy strong,.user-menu-copy small { display:block; }
        .user-menu-copy strong { font-size:10px; font-weight:680; }
        .user-menu-copy small { margin-top:3px; color:#909bab; font-size:9px; }
        .user-menu > svg { width:12px; height:12px; margin-left:3px; color:#8e9aaa; }
        .billing { display:inline-flex; height:32px; align-items:center; gap:6px; padding:0 9px; border:1px solid #cde8d9; border-radius:7px; background:#fff; color:#198754; font-size:10px; }
        .billing svg { width:14px; height:14px; fill:none; stroke:currentColor; stroke-width:1.7; }
        .user { display:flex; align-items:center; gap:8px; margin-left:5px; color:#516276; font-size:10px; }
        .user-avatar { display:grid; width:32px; height:32px; place-items:center; border-radius:50%; background:#e9efff; color:#5378c8; font-size:10px; font-weight:750; }
        .content { width:min(1530px,100%); margin:0 auto; padding:31px 34px 38px; }
        .page-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:18px; margin-bottom:24px; }
        .eyebrow { display:flex; align-items:center; gap:7px; color:#77879a; font-size:9px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; }
        .eyebrow svg { width:13px; height:13px; color:var(--blue); }
        h1 { margin:9px 0 5px; font-size:25px; font-weight:700; letter-spacing:-.055em; }
        .page-heading p { margin:0; color:var(--muted); font-size:11px; }
        .heading-actions { display:flex; align-items:center; gap:9px; }
        .demo-tag { padding:6px 9px; border:1px solid #f1e4c8; border-radius:20px; background:#fff9ed; color:#997332; font-size:9px; font-weight:650; }
        .primary { display:inline-flex; min-height:34px; align-items:center; justify-content:center; gap:7px; padding:0 12px; border:1px solid #326ee6; border-radius:7px; background:var(--blue); color:#fff; box-shadow:0 3px 8px #3978f62a; font-size:10px; font-weight:680; }
        .primary svg { width:13px; height:13px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; }
        .stats { display:grid; grid-template-columns:repeat(6,minmax(0,1fr)); gap:13px; margin-bottom:20px; }
        .stat { position:relative; min-height:126px; overflow:hidden; padding:16px; border:1px solid #e5eaf0; border-radius:11px; background:#fff; color:var(--ink); box-shadow:0 5px 18px rgb(22 36 54 / 4%); }
        .stat.blue,.stat.green,.stat.red,.stat.yellow,.stat.gray,.stat.cyan { background:#fff; }
        .stat-label { display:block; color:#778699; font-size:10px; font-weight:600; }
        .stat strong { display:block; margin-top:12px; font-size:25px; font-weight:710; letter-spacing:-.055em; line-height:1; }
        .stat small { display:block; margin-top:10px; color:#8794a3; font-size:9px; }
        .stat svg { position:absolute; top:19px; right:16px; width:39px; height:39px; padding:10px; border-radius:10px; background:#edf3ff; fill:none; stroke:#4c7dec; stroke-width:1.7; }
        .stat.green svg { background:#e9f7f1; stroke:#28a67b; }.stat.red svg { background:#fff0f1; stroke:#dc6875; }.stat.yellow svg { background:#fff4e7; stroke:#e8a447; }.stat.gray svg { background:#f0f3f7; stroke:#8b98a7; }.stat.cyan svg { background:#e8f8fa; stroke:#32a6b6; }
        .filter-card,.list-card { overflow:hidden; border:1px solid #e5eaf0; border-radius:11px; background:#fff; box-shadow:0 5px 18px rgb(22 36 54 / 4%); }
        .filter-card { margin-bottom:13px; padding:13px; }
        .filter-grid { display:grid; grid-template-columns:1.45fr 1fr 1.35fr 1fr 1fr; gap:7px; }
        .filter-grid + .filter-grid { margin-top:7px; }
        .field-control { display:flex; min-width:0; height:32px; align-items:center; gap:7px; padding:0 8px; border:1px solid #dce3eb; border-radius:5px; background:#fff; color:#6f7e90; }
        .field-control svg { width:12px; height:12px; flex:0 0 12px; }
        .field-control input,.field-control select { width:100%; min-width:0; height:100%; border:0; outline:0; background:transparent; color:#54667b; font-size:9px; }
        .field-control input::placeholder { color:#8d99a7; }
        .filter-action { display:inline-flex; height:32px; align-items:center; justify-content:center; gap:7px; border:1px solid #1c70ea; border-radius:5px; background:#1671f8; color:white; font-size:9px; font-weight:700; }
        .filter-action.reset { border-color:#7b8794; background:#7b8794; }
        .filter-action svg { width:12px; height:12px; fill:none; stroke:currentColor; stroke-width:2; }
        .list-toolbar { display:flex; align-items:center; justify-content:space-between; gap:10px; padding:9px; }
        .trash-button,.show-trash { display:inline-flex; min-height:29px; align-items:center; gap:6px; padding:0 9px; border:1px solid #dce3eb; border-radius:5px; background:#fff; color:#65768b; font-size:9px; font-weight:650; }
        .trash-button { border-color:#d93d50; background:#dc3545; color:white; }
        .trash-button svg,.show-trash svg { width:12px; height:12px; fill:none; stroke:currentColor; stroke-width:1.8; }
        .show-trash { border-color:#b7dcf4; color:#1986bd; }
        .section-title { display:flex; min-height:54px; align-items:center; gap:9px; padding:0 16px; border-bottom:1px solid #edf0f4; color:#172536; font-size:11px; font-weight:680; }
        .section-title svg { width:25px; height:25px; padding:5px; border-radius:7px; background:#eff4ff; color:#4c7dec; }
        .empty-state { display:grid; min-height:225px; place-items:center; align-content:center; padding:20px; text-align:center; }
        .empty-icon { display:grid; width:48px; height:48px; margin-bottom:9px; place-items:center; border-radius:14px; background:#edf3ff; color:#75869b; }
        .empty-icon svg { width:27px; height:27px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
        .empty-state h2 { margin:0; font-size:12px; font-weight:700; }
        .empty-state p { margin:6px 0 11px; color:#8b97a5; font-size:9px; }
        .empty-state .primary { min-height:29px; font-size:9px; }
        .subscriber-table-wrap { display:none; overflow:auto; }
        .subscriber-save-notice { margin:0 0 16px; padding:11px 14px; border:1px solid #b8ebd6; border-radius:9px; background:#effbf5; color:#16805d; font-size:11px; }
        body.dark-mode .subscriber-save-notice { border-color:#27644f; background:#142c27; color:#8ee0bd; }
        table { width:100%; min-width:850px; border-collapse:collapse; text-align:left; }
        th { height:35px; padding:0 10px; background:#202a36; color:#fff; font-size:8px; white-space:nowrap; }
        td { height:47px; padding:7px 10px; border-bottom:1px solid #edf0f4; color:#5b6d81; font-size:9px; white-space:nowrap; }
        .name-cell strong { display:block; color:#2b4058; font-size:9px; }
        .name-cell small { display:block; margin-top:3px; color:#96a1ae; font-size:8px; }
        .status-pill { padding:4px 7px; border-radius:12px; background:#e7f6ee; color:#17865f; font-size:8px; font-weight:700; }
        .status-pill.inactive { background:#f0f2f5; color:#718093; }.status-pill.suspended { background:#fff4dc; color:#a87519; }.status-pill.disconnected { background:#edf0f4; color:#718093; }
        .trash-row { display:none; padding:12px; border-top:1px solid #e7ebf0; background:#fff8f8; color:#826a6d; font-size:9px; }
        .dialog { width:min(560px,calc(100% - 28px)); max-height:90vh; padding:0; overflow:auto; border:1px solid #e2e8ef; border-radius:13px; background:#fff; color:var(--ink); box-shadow:0 24px 70px #101d2b3d; }
        .dialog::backdrop { background:#0d1828a6; backdrop-filter:blur(3px); }
        .dialog-head { display:flex; align-items:flex-start; justify-content:space-between; padding:18px 20px 14px; border-bottom:1px solid #edf0f4; }
        .dialog-head h2 { margin:0; font-size:15px; }.dialog-head p { margin:5px 0 0; color:#8491a0; font-size:9px; }
        .close-button { display:grid; width:28px; height:28px; place-items:center; border:1px solid #e5eaf0; border-radius:7px; background:white; color:#68788c; }
        .close-button svg { width:14px; height:14px; }
        .form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; padding:17px 20px; }
        .field { display:grid; gap:5px; }.field.full { grid-column:1/-1; }
        .field label { color:#53657a; font-size:9px; font-weight:650; }
        .field input,.field select { width:100%; height:35px; padding:0 9px; border:1px solid #e1e7ee; border-radius:6px; outline:0; background:white; color:#34465b; font-size:10px; }
        .field input:focus,.field select:focus { border-color:#82a8f5; box-shadow:0 0 0 3px #3978f618; }
        .assignment-dropdown { position:relative; }
        .assignment-dropdown summary { display:flex; min-height:35px; align-items:center; justify-content:space-between; gap:8px; padding:0 9px; overflow:hidden; border:1px solid #e1e7ee; border-radius:6px; background:#fff; color:#34465b; font-size:10px; cursor:pointer; list-style:none; }
        .assignment-dropdown summary::-webkit-details-marker { display:none; }
        .assignment-dropdown summary::after { content:'▾'; color:#7d8ba0; }
        .assignment-dropdown[open] summary { border-color:#82a8f5; box-shadow:0 0 0 3px #3978f618; }
        .assignment-options { position:absolute; top:calc(100% + 4px); left:0; right:0; z-index:20; display:grid; max-height:190px; overflow:auto; padding:5px; border:1px solid #dce4ee; border-radius:7px; background:#fff; box-shadow:0 10px 24px #1b2d431f; }
        .assignment-options label { display:flex; align-items:center; gap:7px; padding:7px 6px; border-radius:4px; color:#34465b; font-size:10px; cursor:pointer; }
        .assignment-options label:hover { background:#f2f6fc; }
        .assignment-options input { width:13px; height:13px; margin:0; accent-color:#3978f6; }
        .service-assignment-list { display:grid; gap:8px; }
        .service-summary { max-width:250px; }
        .service-summary strong { display:block; color:#34465b; font-size:9px; font-weight:700; }
        .service-summary small { display:block; max-width:250px; margin-top:4px; overflow:hidden; color:#718198; font-size:9px; text-overflow:ellipsis; white-space:nowrap; }
        .service-assignment-row { display:grid; grid-template-columns:1fr 1fr auto; align-items:end; gap:8px; padding:10px; border:1px solid #e1e7ee; border-radius:7px; background:#f9fbfe; }
        .service-assignment-row .field { margin:0; }
        .service-assignment-row select { height:35px; }
        .service-package-field[hidden] { display:none; }
        .remove-service { width:30px; height:35px; border:1px solid #e1e7ee; border-radius:6px; background:#fff; color:#a4434e; cursor:pointer; }
        .add-service { justify-self:start; padding:7px 10px; border:1px solid #cbd8ea; border-radius:6px; background:#fff; color:#315b9a; font-size:10px; font-weight:650; cursor:pointer; }
        @media(max-width:560px) { .service-assignment-row { grid-template-columns:1fr auto; }.service-assignment-row .field { grid-column:1; }.service-assignment-row .remove-service { grid-column:2; grid-row:1/3; } }
        body.dark-mode .assignment-dropdown summary,body.dark-mode .assignment-options { border-color:#334154; background:#131d2a; color:#dce5f1; }
        body.dark-mode .assignment-options label { color:#dce5f1; }
        body.dark-mode .service-summary strong { color:#dce5f1; }
        body.dark-mode .service-summary small { color:#a8b5c5; }
        .form-note { grid-column:1/-1; margin:0; padding:9px; border-radius:6px; background:#f5f8fd; color:#7b8999; font-size:8px; line-height:1.5; }
        .dialog-actions { display:flex; justify-content:flex-end; gap:8px; padding:12px 20px 17px; border-top:1px solid #edf0f4; }
        .secondary { min-height:33px; padding:0 11px; border:1px solid #e0e6ed; border-radius:6px; background:white; color:#5d6d80; font-size:9px; font-weight:650; }
        @media(max-width:1120px) { .stats { grid-template-columns:repeat(3,minmax(0,1fr)); } .filter-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } }
        @media(max-width:680px) { .topbar { height:55px; padding:0 12px; }.user-menu-copy,.user-menu > svg,.top-search { display:none; }.content { padding:20px 12px 25px; }.page-heading { align-items:flex-start; flex-direction:column; }.heading-actions { width:100%; justify-content:space-between; }.stats { grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; }.stat { min-height:100px; }.filter-grid { grid-template-columns:1fr 1fr; }.filter-grid > *:first-child { grid-column:1/-1; }.filter-grid + .filter-grid > *:last-child { grid-column:1/-1; }.list-toolbar { flex-wrap:wrap; } }
        @media(max-width:420px) { .form-grid { grid-template-columns:1fr; }.field.full,.form-note { grid-column:auto; }.filter-grid { grid-template-columns:1fr; }.filter-grid > *:first-child,.filter-grid + .filter-grid > *:last-child { grid-column:auto; } }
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
    <header class="topbar"><div class="crumb"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 20 20"><path d="M3 5h14M3 10h14M3 15h14"/></svg></button><svg viewBox="0 0 20 20" fill="none"><path d="M3 5h2m3 0h9M3 10h2m3 0h9M3 15h2m3 0h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg><span>Workspace</span><span>/</span><strong>Subscribers</strong></div><div class="top-right"><div class="user-menu" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span><span class="user-menu-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role_label }}</small></span><svg viewBox="0 0 20 20" fill="none"><path d="m6 8 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button class="signout-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h8a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-8"/></svg><span>Sign out</span></button></form></div></header>
    <div class="content">
        @if (session('success'))<div class="subscriber-save-notice" role="status">{{ session('success') }}</div>@endif
        <section class="page-heading"><div><div class="eyebrow"><svg viewBox="0 0 20 20" fill="none"><circle cx="7" cy="7" r="3"/><path d="M2 18v-1a5 5 0 0 1 10 0v1m3-8a3 3 0 1 0 0-6m1 10a4 4 0 0 1 2 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>Customer management</div><h1>Subscribers</h1><p>Manage subscriber accounts, service status, and network assignments.</p></div><div class="heading-actions"><button class="primary" id="open-add" type="button"><svg viewBox="0 0 20 20"><path d="M10 4v12m-6-6h12"/></svg>Add subscriber</button></div></section>
        <section class="stats" aria-label="Subscriber totals">
            <article class="stat blue"><span class="stat-label">Total</span><strong id="stat-total">{{ number_format($subscriberTotals['total']) }}</strong><small>All records</small><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 3v1"/></svg></article>
            <article class="stat green"><span class="stat-label">Active</span><strong id="stat-active">{{ number_format($subscriberTotals['active']) }}</strong><small>All records</small><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m4-13v6m-3-3h6"/></svg></article>
            <article class="stat red"><span class="stat-label">Inactive</span><strong id="stat-inactive">{{ number_format($subscriberTotals['inactive']) }}</strong><small>All records</small><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-12 5 5m0-5-5 5"/></svg></article>
            <article class="stat yellow"><span class="stat-label">Suspended</span><strong id="stat-suspended">{{ number_format($subscriberTotals['suspended']) }}</strong><small>All records</small><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m5.5 5.5 13 13"/></svg></article>
            <article class="stat gray"><span class="stat-label">Disconnected</span><strong id="stat-disconnected">{{ number_format($subscriberTotals['disconnected']) }}</strong><small>All records</small><svg viewBox="0 0 24 24"><path d="M8 3v6m8-6v6M5 9h14v3a7 7 0 0 1-14 0V9Zm7 10v3"/></svg></article>
            <article class="stat cyan"><span class="stat-label">Filtered</span><strong id="stat-filtered">{{ number_format($filteredTotal) }}</strong><small>With active filters</small><svg viewBox="0 0 24 24"><path d="M4 5h16l-6 7v6l-4 2v-8L4 5Z"/></svg></article>
        </section>
        <form class="filter-card" method="GET" action="{{ route('subscribers.index') }}" aria-label="Subscriber filters">
            <div class="filter-grid"><label class="field-control"><input name="search" value="{{ request('search') }}" placeholder="Search by name, phone, email, or account..." aria-label="Search subscribers"></label><label class="field-control"><select name="status"><option value="all">All statuses</option>@foreach (['ACTIVE' => 'Active', 'INACTIVE' => 'Inactive', 'SUSPENDED' => 'Suspended', 'DISCONNECTED' => 'Disconnected'] as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select></label><label class="field-control"><select name="nap_id"><option value="">All NAPs</option>@foreach ($naps as $nap)<option value="{{ $nap->getKey() }}" @selected(request('nap_id') === $nap->getKey())>{{ $nap->nap_name }}</option>@endforeach</select></label><label class="field-control"><select name="billing_frequency"><option value="all">All frequencies</option>@foreach (['monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'semi_annual' => 'Semi-annual', 'annual' => 'Annual'] as $value => $label)<option value="{{ $value }}" @selected(request('billing_frequency') === $value)>{{ $label }}</option>@endforeach</select></label><button class="filter-action" type="submit">Filter</button></div>
            <div class="filter-grid"><label class="field-control"><input name="date_from" type="date" value="{{ request('date_from') }}" aria-label="From date"></label><label class="field-control"><input name="date_to" type="date" value="{{ request('date_to') }}" aria-label="To date"></label><label class="field-control"><select name="per_page"><option value="25" @selected(request('per_page', 25) == 25)>25 per page</option><option value="50" @selected(request('per_page') == 50)>50 per page</option><option value="100" @selected(request('per_page') == 100)>100 per page</option></select></label>@if (auth()->user()->hasPermission('subscribers'))<a class="filter-action reset" href="{{ route('subscribers.index') }}">Clear</a>@endif</div>
        </form>
        <div class="list-toolbar"><div><button class="trash-button" id="trash-button" type="button"><svg viewBox="0 0 20 20"><path d="M3 5h14M8 5V3h4v2m-7 0 1 12h8l1-12m-6 3v6m3-6v6"/></svg>Trash ({{ $subscriberTotals['trash'] }})</button><a class="show-trash" id="show-trash" href="{{ route('subscribers.index', ['trash' => ! $showTrash]) }}"><svg viewBox="0 0 20 20"><path d="m4 7 6 6 6-6"/></svg>{{ $showTrash ? 'Show live records' : 'Show trash' }}</a></div><span class="demo-tag">{{ $showTrash ? 'Trash' : 'Live records' }}</span></div>
        <section class="list-card">
            <div class="section-title"><svg viewBox="0 0 20 20" fill="none"><path d="M3 5h2m3 0h9M3 10h2m3 0h9M3 15h2m3 0h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>Subscriber List <span id="list-count" style="margin-left:auto;color:#8a97a6;font-size:8px;font-weight:500">{{ $subscribers->total() }} records</span></div>
            @if ($subscribers->isEmpty())
                <div class="empty-state" id="empty-state"><span class="empty-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 3v1"/></svg></span><h2>No Subscribers Found</h2><p>Use Add Subscriber to create your first subscriber.</p><button class="primary" type="button" id="add-first"><svg viewBox="0 0 20 20"><path d="M10 4v12m-6-6h12"/></svg>Add First Subscriber</button></div>
            @endif
            <div class="subscriber-table-wrap" id="subscriber-table-wrap" @if ($subscribers->isNotEmpty()) style="display:block" @endif><table><thead><tr><th>Subscriber</th><th>Account</th><th>Phone</th><th>NAP</th><th>Services</th><th>Frequency</th><th>Status</th><th>Actions</th></tr></thead><tbody id="subscriber-rows">
                @forelse ($subscribers as $subscriber)
                @php
                    $servicePairs = $subscriber->packageAssignments->map(fn ($assignment) => ['modem_id' => $assignment->modem_id, 'package_id' => $assignment->package_id])->values()->all();
                    $serviceLabels = $subscriber->packageAssignments->map(fn ($assignment) => ($assignment->modem?->serial_number ?? 'Package only').' → '.($assignment->package?->name ?? 'Unavailable package'))->all();
                    $pairedModemIds = collect($servicePairs)->pluck('modem_id')->filter()->all();
                    foreach ($subscriber->modemAssignments->whereNull('released_at') as $modemAssignment) {
                        if (! in_array($modemAssignment->modem_id, $pairedModemIds, true)) {
                            $servicePairs[] = ['modem_id' => $modemAssignment->modem_id, 'package_id' => null];
                            $serviceLabels[] = ($modemAssignment->modem?->serial_number ?? 'Unavailable modem').' → No package assigned';
                        }
                    }
                    if ($servicePairs === [] && ($subscriber->package_id || $subscriber->modem_id)) {
                        $servicePairs[] = ['modem_id' => $subscriber->modem_id, 'package_id' => $subscriber->package_id];
                        $serviceLabels[] = ($subscriber->modem?->serial_number ?? 'Package only').' → '.($subscriber->package?->name ?? 'No package assigned');
                    }
                    $serviceCount = count($serviceLabels);
                @endphp
                <tr data-id="{{ $subscriber->getKey() }}" data-name="{{ $subscriber->subscriber_name }}" data-account="{{ $subscriber->account_no }}" data-phone="{{ $subscriber->subscriber_phone }}" data-email="{{ $subscriber->subscriber_email }}" data-nap="{{ $subscriber->nap?->nap_name }}" data-nap-id="{{ $subscriber->nap_id }}" data-nap-port="{{ $subscriber->nap_port }}" data-services='@json($servicePairs)' data-frequency="{{ ucfirst(str_replace('_', ' ', $subscriber->billing_frequency)) }}" data-frequency-value="{{ $subscriber->billing_frequency }}" data-status="{{ ucfirst(strtolower($subscriber->status)) }}" data-status-value="{{ $subscriber->status }}" data-serial="{{ $subscriber->serial_no }}" data-address="{{ $subscriber->subscriber_address }}" data-activation="{{ $subscriber->activation_date?->format('Y-m-d') }}" data-latitude="{{ $subscriber->latitude }}" data-longitude="{{ $subscriber->longitude }}" data-terms="{{ $subscriber->payment_terms }}">
                    <td class="name-cell"><strong>@if (! $showTrash)<button class="entity-link" type="button" data-detail-url="{{ route('subscribers.details', $subscriber) }}">{{ $subscriber->subscriber_name }}</button>@else{{ $subscriber->subscriber_name }}@endif</strong><small>{{ $subscriber->subscriber_email ?? 'No email' }}</small></td><td>{{ $subscriber->account_no ?? '-' }}</td><td>{{ $subscriber->subscriber_phone ?? '-' }}</td><td>{{ $subscriber->nap?->nap_name ?? '-' }}</td><td>@if ($serviceCount > 0)<div class="service-summary" title="{{ implode(' | ', $serviceLabels) }}"><strong>{{ $serviceCount }} {{ $serviceCount === 1 ? 'service' : 'services' }}</strong><small>{{ $serviceLabels[0] }}@if ($serviceCount > 1) · +{{ $serviceCount - 1 }} more @endif</small></div>@else-@endif</td><td>{{ ucfirst(str_replace('_', ' ', $subscriber->billing_frequency)) }}</td><td><span class="status-pill">{{ ucfirst(strtolower($subscriber->status)) }}</span></td><td>
                    @if ($showTrash)
                        <form method="POST" action="{{ route('subscribers.restore', $subscriber->getKey()) }}">@csrf<button class="row-action" type="submit">Restore</button></form>
                    @else
                        <button class="row-action edit-subscriber" type="button">Edit</button><form method="POST" action="{{ route('subscribers.destroy', $subscriber) }}" onsubmit="return confirm('Move this subscriber to archive?')">@csrf @method('DELETE')<button class="row-action" type="submit">Archive</button></form>
                    @endif
                    </td>
                </tr>
                @empty
                @endforelse
            </tbody></table></div>
        </section>
        <p class="page-note">Subscriber records and totals are loaded from the connected database.</p>
    </div>
</main>

@include('components.network-detail-modal')
<dialog class="dialog" id="subscriber-dialog"><form id="subscriber-form" method="POST" action="{{ route('subscribers.store') }}" data-update-url="{{ route('subscribers.update', ['subscriber' => '__ID__']) }}">@csrf<input type="hidden" name="_method" value="POST"><div class="dialog-head"><div><h2 id="subscriber-dialog-title">Add subscriber</h2><p>Assign the subscriber to an available NAP port, package, and modem.</p></div><button class="close-button" id="close-dialog" type="button" aria-label="Close"><svg viewBox="0 0 20 20"><path d="m5 5 10 10M15 5 5 15"/></svg></button></div><div class="form-grid">
    <div class="field"><label for="subscriber-name">Full name *</label><input id="subscriber-name" name="subscriber_name" required maxlength="100" placeholder="Subscriber name"></div><div class="field"><label for="subscriber-account">Account number</label><input id="subscriber-account" name="account_no" maxlength="6" placeholder="6 character account ID"></div>
    <div class="field"><label for="subscriber-phone">Phone</label><input id="subscriber-phone" name="subscriber_phone" maxlength="20" placeholder="Phone number"></div><div class="field"><label for="subscriber-email">Email</label><input id="subscriber-email" name="subscriber_email" type="email" maxlength="100" placeholder="Email address"></div>
    <div class="field"><label for="subscriber-nap">NAP</label><select id="subscriber-nap" name="nap_id"><option value="">Unassigned</option>@foreach ($naps as $nap)<option value="{{ $nap->getKey() }}" data-capacity="{{ $nap->max_subscribers }}" data-ports="{{ $nap->subscribers->filter(fn ($subscriber) => $subscriber->nap_port !== null)->map(fn ($subscriber) => $subscriber->nap_port.':'.$subscriber->getKey())->implode(';') }}">{{ $nap->nap_name }} Â· {{ $nap->lcp?->lcp_name }}</option>@endforeach</select></div>
    <div class="field"><label for="subscriber-nap-port">Subscriber port</label><select id="subscriber-nap-port" name="nap_port"><option value="">Auto-assign first available</option></select><small>Port numbers start at 0.</small></div>
    <div class="field full"><label>Modem and package assignments</label><div class="service-assignment-list" id="service-assignment-list"></div><button type="button" class="add-service" id="add-service">＋ Add modem/package</button><small>Choose a modem to see its package options. Add a row for every modem/package pair.</small></div>
    <div class="field"><label for="subscriber-serial">Serial number</label><input id="subscriber-serial" name="serial_no" maxlength="50" placeholder="Optional if a modem is selected"></div>
    <div class="field"><label for="subscriber-frequency">Billing frequency *</label><select id="subscriber-frequency" name="billing_frequency" required><option value="monthly">Monthly</option><option value="quarterly">Quarterly</option><option value="semi_annual">Semi-annual</option><option value="annual">Annual</option></select></div>
    <div class="field"><label for="subscriber-status">Status *</label><select id="subscriber-status" name="status" required><option value="ACTIVE">Active</option><option value="INACTIVE">Inactive</option><option value="SUSPENDED">Suspended</option><option value="DISCONNECTED">Disconnected</option></select></div>
    <div class="field"><label for="payment-terms">Payment terms *</label><select id="payment-terms" name="payment_terms" required><option value="postpaid">Postpaid</option><option value="prepaid">Prepaid</option></select></div>
    <div class="field"><label for="subscriber-activation">Activation date</label><input id="subscriber-activation" name="activation_date" type="date"></div>
    <div class="field full"><label for="subscriber-address">Service address</label><input id="subscriber-address" name="subscriber_address" maxlength="255" placeholder="Street, barangay, city"></div>
    <div class="field"><label for="subscriber-latitude">Latitude</label><input id="subscriber-latitude" name="latitude" type="number" min="-90" max="90" step="any"></div><div class="field"><label for="subscriber-longitude">Longitude</label><input id="subscriber-longitude" name="longitude" type="number" min="-180" max="180" step="any"></div>
</div><div class="dialog-actions"><button class="secondary" id="cancel-dialog" type="button">Cancel</button><button class="primary" type="submit">Save subscriber</button></div></form></dialog>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const body = document.body;
        const menuButton = document.querySelector('.menu-toggle');
        const closeMenu = () => { body.classList.remove('sidebar-open'); menuButton.setAttribute('aria-expanded', 'false'); };
        menuButton.addEventListener('click', () => { const open = body.classList.toggle('sidebar-open'); menuButton.setAttribute('aria-expanded', String(open)); });
        document.querySelector('.sidebar-backdrop').addEventListener('click', closeMenu);
        document.querySelectorAll('.sidebar .nav a').forEach((link) => link.addEventListener('click', closeMenu));
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });

        const dialog = document.getElementById('subscriber-dialog');
        const form = document.getElementById('subscriber-form');
        const napSelect = form.elements.namedItem('nap_id');
        const portSelect = form.elements.namedItem('nap_port');
        const allNapOptions = Array.from(napSelect.options).map((option) => option.cloneNode(true));
        const serviceList = document.getElementById('service-assignment-list');
        const packageChoices = @js($packages->map(fn ($package) => ['id' => $package->getKey(), 'label' => $package->name.' · '.$package->speed.' · ₱'.number_format((float) $package->price, 2)])->values());
        const modemChoices = @js($modems->map(fn ($modem) => ['id' => $modem->getKey(), 'label' => $modem->serial_number.' · '.$modem->model, 'status' => $modem->status, 'packageIds' => $modem->packages->pluck('package_id')->values()])->values());
        let nextServiceIndex = 0;
        let editingSubscriberId = null;

        function napAssignments(nap, subscriberId = null) {
            return (nap.dataset.ports || '')
                .split(';')
                .filter(Boolean)
                .map((assignment) => assignment.split(':'))
                .filter(([, assignedSubscriberId]) => assignedSubscriberId !== String(subscriberId ?? ''));
        }

        function refreshNapOptions(currentNapId = null, subscriberId = null) {
            const options = allNapOptions.filter((option) => {
                if (!option.value) return true;
                return Number(option.dataset.capacity) > napAssignments(option, subscriberId).length;
            });
            napSelect.replaceChildren(...options.map((option) => option.cloneNode(true)));
            if (options.some((option) => option.value === String(currentNapId))) napSelect.value = String(currentNapId);
        }

        function refreshServiceRows() {
            const selectedModemIds = Array.from(serviceList.querySelectorAll('.service-modem'))
                .map((select) => select.value)
                .filter((id) => id && id !== '__choose__');

            serviceList.querySelectorAll('.service-assignment-row').forEach((row) => {
                const modemSelect = row.querySelector('.service-modem');
                const packageField = row.querySelector('.service-package-field');
                const packageSelect = row.querySelector('.service-package');
                const selectedModemId = modemSelect.value;
                const selectedElsewhere = selectedModemIds.filter((id) => id !== selectedModemId);
                const selectedPackageId = packageSelect.value;

                Array.from(modemSelect.options).forEach((option) => {
                    if (!option.value || option.value === '__choose__' || option.value === selectedModemId) {
                        option.hidden = false;
                        option.disabled = false;
                        return;
                    }

                    const modem = modemChoices.find((choice) => choice.id === option.value);
                    const unavailable = modem?.status !== 'Available' || modem.packageIds.length === 0;
                    const usedElsewhere = selectedElsewhere.includes(option.value);
                    option.hidden = unavailable || usedElsewhere;
                    option.disabled = unavailable || usedElsewhere;
                });

                const selectedModem = modemChoices.find((choice) => choice.id === selectedModemId);
                const compatiblePackages = selectedModem
                    ? packageChoices.filter((packageChoice) => selectedModem.packageIds.includes(packageChoice.id))
                    : packageChoices;
                packageSelect.replaceChildren(new Option('Choose package', ''));
                compatiblePackages.forEach((packageChoice) => packageSelect.add(new Option(packageChoice.label, packageChoice.id)));
                packageSelect.value = compatiblePackages.some((packageChoice) => packageChoice.id === selectedPackageId)
                    ? selectedPackageId
                    : (selectedModem && compatiblePackages.length === 1 ? compatiblePackages[0].id : '');
                packageField.hidden = selectedModemId === '__choose__' && !packageSelect.value;
                packageSelect.required = Boolean(selectedModemId && selectedModemId !== '__choose__');
            });
        }

        function addServiceRow(service = {}) {
            const index = nextServiceIndex++;
            const row = document.createElement('div');
            row.className = 'service-assignment-row';

            const modemField = document.createElement('div');
            modemField.className = 'field';
            const modemLabel = document.createElement('label');
            modemLabel.textContent = 'Modem';
            const modemSelect = document.createElement('select');
            modemSelect.className = 'service-modem';
            modemSelect.name = `services[${index}][modem_id]`;
            modemSelect.add(new Option('Select modem or package only', '__choose__'));
            modemSelect.add(new Option('Package only (no modem)', ''));
            modemChoices.forEach((modem) => modemSelect.add(new Option(`${modem.label} · ${modem.status}`, modem.id)));
            modemSelect.value = service.modem_id ?? (service.package_id ? '' : '__choose__');
            modemField.append(modemLabel, modemSelect);

            const packageField = document.createElement('div');
            packageField.className = 'field service-package-field';
            const packageLabel = document.createElement('label');
            packageLabel.textContent = 'Package';
            const packageSelect = document.createElement('select');
            packageSelect.className = 'service-package';
            packageSelect.name = `services[${index}][package_id]`;
            packageSelect.add(new Option('Choose package', ''));
            packageChoices.forEach((packageChoice) => packageSelect.add(new Option(packageChoice.label, packageChoice.id)));
            packageSelect.value = service.package_id ?? '';
            packageField.append(packageLabel, packageSelect);

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'remove-service';
            removeButton.setAttribute('aria-label', 'Remove modem and package assignment');
            removeButton.textContent = '×';
            removeButton.addEventListener('click', () => {
                row.remove();
                refreshServiceRows();
            });

            modemSelect.addEventListener('change', refreshServiceRows);
            row.append(modemField, packageField, removeButton);
            serviceList.append(row);
            refreshServiceRows();
        }
        function fillSubscriberPorts(selected = null) {
            const nap = Array.from(napSelect.options).find((option) => option.value === napSelect.value);
            portSelect.replaceChildren();
            const automatic = document.createElement('option');
            automatic.value = '';
            automatic.textContent = 'Auto-assign first available';
            portSelect.append(automatic);
            if (!nap?.value) return;
            const occupied = new Set(napAssignments(nap, editingSubscriberId).map(([port]) => Number(port)));
            for (let port = 0; port < Number(nap.dataset.capacity); port++) {
                const keepCurrentPort = selected !== null && selected !== '' && port === Number(selected);
                if (occupied.has(port) && !keepCurrentPort) continue;
                const option = document.createElement('option');
                option.value = String(port);
                option.textContent = `Port ${port}`;
                portSelect.append(option);
            }
            if (selected !== null && selected !== '') portSelect.value = String(selected);
        }
        function openDialog(row = null) {
            form.reset();
            serviceList.replaceChildren();
            nextServiceIndex = 0;
            form.action = row ? form.dataset.updateUrl.replace('__ID__', row.dataset.id) : @js(route('subscribers.store'));
            form.elements.namedItem('_method').value = row ? 'PUT' : 'POST';
            document.getElementById('subscriber-dialog-title').textContent = row ? 'Edit subscriber' : 'Add subscriber';
            editingSubscriberId = row?.dataset.id ?? null;
            refreshNapOptions(row?.dataset.napPort ? row.dataset.napId : null, editingSubscriberId);
            const services = row?.dataset.services ? JSON.parse(row.dataset.services) : [];
            services.forEach((service) => addServiceRow(service));
            if (row) {
                form.elements.namedItem('subscriber_name').value = row.dataset.name;
                form.elements.namedItem('account_no').value = row.dataset.account;
                form.elements.namedItem('subscriber_phone').value = row.dataset.phone;
                form.elements.namedItem('subscriber_email').value = row.dataset.email;
                form.elements.namedItem('nap_id').value = row.dataset.napId;
                form.elements.namedItem('billing_frequency').value = row.dataset.frequencyValue;
                form.elements.namedItem('status').value = row.dataset.statusValue;
                form.elements.namedItem('serial_no').value = row.dataset.serial;
                form.elements.namedItem('subscriber_address').value = row.dataset.address;
                form.elements.namedItem('activation_date').value = row.dataset.activation;
                form.elements.namedItem('latitude').value = row.dataset.latitude;
                form.elements.namedItem('longitude').value = row.dataset.longitude;
                form.elements.namedItem('payment_terms').value = row.dataset.terms;
            }
            fillSubscriberPorts(row?.dataset.napPort ?? null);
            dialog.showModal();
            form.elements.namedItem('subscriber_name').focus();
        }
        document.getElementById('open-add').addEventListener('click', () => openDialog());
        document.getElementById('add-service').addEventListener('click', () => addServiceRow());
        form.addEventListener('submit', () => {
            serviceList.querySelectorAll('.service-modem').forEach((select) => {
                if (select.value === '__choose__') {
                    select.value = '';
                }
            });
        });
        napSelect.addEventListener('change', () => fillSubscriberPorts());
        document.getElementById('add-first')?.addEventListener('click', () => openDialog());
        document.querySelectorAll('.edit-subscriber').forEach((button) => button.addEventListener('click', () => openDialog(button.closest('tr'))));
        document.getElementById('close-dialog').addEventListener('click', () => dialog.close());
        document.getElementById('cancel-dialog').addEventListener('click', () => dialog.close());
    });
</script>
@include('components.account-menu')

@include('components.view-controls')
</body>
</html>
