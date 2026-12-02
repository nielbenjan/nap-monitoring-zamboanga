<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d2b">
    <title>{{ config('app.name', 'NAP Monitoring') }} - Dashboard</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #172536;
            --muted: #8290a1;
            --line: #e7ebf0;
            --surface: #fff;
            --canvas: #f5f7fa;
            --nav: #101d2b;
            --nav-muted: #9aa9b9;
            --accent: #3978f6;
            --mint: #1ca980;
            --shadow: 0 5px 18px rgb(22 36 54 / 4%);
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--canvas); color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; font-size: 13px; -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        svg { display: block; }
        .app { min-height: 100vh; }
        .sidebar { position: fixed; inset: 0 auto 0 0; z-index: 10; display: flex; width: 250px; flex-direction: column; padding: 24px 15px 18px; background: var(--nav); color: #fff; }
        .brand { display: flex; align-items: center; gap: 11px; padding: 0 10px 25px; }
        .brand-mark { display: grid; width: 37px; height: 37px; place-items: center; border: 1px solid #7ad9ba58; border-radius: 12px; background: #1ca98021; color: #7bdabb; }
        .brand-mark svg { width: 21px; height: 21px; }
        .brand-text { font-size: 15px; font-weight: 750; letter-spacing: -.04em; }
        .brand-text small { display: block; margin-top: 3px; color: var(--nav-muted); font-size: 10px; font-weight: 500; letter-spacing: .01em; }
        .workspace { display: flex; align-items: center; gap: 10px; margin: 1px 0 22px; padding: 11px; border: 1px solid #ffffff10; border-radius: 10px; background: #ffffff08; }
        .workspace-avatar { display: grid; width: 33px; height: 33px; flex: 0 0 33px; place-items: center; border-radius: 9px; background: #354968; color: #dbe7f5; font-size: 11px; font-weight: 750; }
        .workspace-copy { min-width: 0; flex: 1; }
        .workspace-copy strong { display: block; overflow: hidden; font-size: 11px; font-weight: 650; text-overflow: ellipsis; white-space: nowrap; }
        .workspace-copy small { display: block; margin-top: 4px; color: var(--nav-muted); font-size: 9px; }
        .workspace > svg { width: 14px; height: 14px; color: var(--nav-muted); }
        .nav-label { padding: 0 11px 8px; color: #708196; font-size: 9px; font-weight: 750; letter-spacing: .12em; text-transform: uppercase; }
        .nav { display: grid; gap: 4px; }
        .nav a { display: flex; min-height: 40px; align-items: center; gap: 11px; padding: 0 11px; border: 1px solid transparent; border-radius: 8px; color: var(--nav-muted); font-size: 11px; font-weight: 560; transition: .18s ease; }
        .nav a:hover { background: #ffffff0c; color: #fff; }
        .nav a.active { border-color: #ffffff0d; background: #ffffff12; color: #fff; box-shadow: inset 2px 0 #5c98ff; }
        .nav a.active svg { color: #80aaff; }
        .nav svg { width: 16px; height: 16px; flex: 0 0 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .nav-separator { height: 1px; margin: 17px 8px; background: #ffffff12; }
        .sidebar-spacer { flex: 1; }
        .sidebar-status { display: flex; align-items: center; gap: 9px; margin: 0 8px 14px; padding: 11px 9px; border: 1px solid #ffffff10; border-radius: 9px; background: #ffffff07; }
        .online-dot { width: 7px; height: 7px; border-radius: 50%; background: #52d4a1; box-shadow: 0 0 0 4px #52d4a11c; }
        .sidebar-status span:last-child { color: #c5d2df; font-size: 10px; }
        .logout { display: flex; min-height: 39px; align-items: center; gap: 11px; padding: 0 11px; border-top: 1px solid #ffffff12; color: #bac5d0; font-size: 11px; }
        .logout svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

        .main { min-height: 100vh; margin-left: 250px; }
        .topbar { position: sticky; top: 0; z-index: 5; display: flex; height: 68px; align-items: center; justify-content: space-between; padding: 0 34px; border-bottom: 1px solid var(--line); background: #ffffffed; backdrop-filter: blur(12px); }
        .breadcrumbs { display: flex; align-items: center; gap: 9px; color: var(--muted); font-size: 11px; }
        .breadcrumbs svg { width: 14px; height: 14px; color: #596b7e; }
        .breadcrumbs strong { color: #34465a; font-weight: 650; }
        .top-right { display: flex; align-items: center; gap: 15px; }
        .search { display: flex; width: 205px; height: 34px; align-items: center; gap: 8px; padding: 0 10px; border: 1px solid var(--line); border-radius: 8px; background: #fafbfd; color: #98a4b2; }
        .search svg { width: 14px; height: 14px; flex: 0 0 14px; }
        .search span { font-size: 10px; }
        .search kbd { margin-left: auto; padding: 2px 5px; border: 1px solid #e6eaf0; border-radius: 4px; background: #fff; color: #8a97a7; font: inherit; font-size: 9px; }
        .top-icon { position: relative; display: grid; width: 34px; height: 34px; place-items: center; border: 1px solid var(--line); border-radius: 9px; background: white; color: #607185; }
        .top-icon svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .top-icon .ping { position: absolute; top: 7px; right: 7px; width: 5px; height: 5px; border: 1px solid #fff; border-radius: 50%; background: #ef6b72; }
        .user-menu { display: flex; align-items: center; gap: 9px; padding-left: 3px; }
        .user-avatar { display: grid; width: 32px; height: 32px; place-items: center; border-radius: 50%; background: #e9efff; color: #5378c8; font-size: 10px; font-weight: 750; }
        .user-menu strong { display: block; font-size: 10px; font-weight: 680; }
        .user-menu small { display: block; margin-top: 3px; color: #909bab; font-size: 9px; }
        .user-menu > svg { width: 12px; height: 12px; margin-left: 3px; color: #8e9aaa; }

        .content { width: min(1530px, 100%); margin: 0 auto; padding: 31px 34px 38px; }
        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 18px; margin-bottom: 24px; }
        .eyebrow { display: flex; align-items: center; gap: 7px; color: #77879a; font-size: 9px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .eyebrow svg { width: 13px; height: 13px; color: var(--accent); }
        h1 { margin: 9px 0 5px; font-size: 25px; font-weight: 700; letter-spacing: -.055em; }
        .page-heading p { margin: 0; color: var(--muted); font-size: 11px; }
        .heading-actions { display: flex; align-items: center; gap: 9px; }
        .updated { display: flex; align-items: center; gap: 7px; padding-right: 8px; color: #8794a3; font-size: 9px; }
        .updated .online-dot { width: 6px; height: 6px; box-shadow: none; }
        .button { display: inline-flex; min-height: 34px; align-items: center; justify-content: center; gap: 7px; padding: 0 11px; border: 1px solid #e1e7ee; border-radius: 8px; background: #fff; color: #52657a; font-size: 10px; font-weight: 650; transition: .18s ease; }
        .button:hover { border-color: #b9c9e4; background: #f8faff; }
        .button svg { width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

        .stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 13px; margin-bottom: 20px; }
        .stat-card { position: relative; min-height: 126px; overflow: hidden; padding: 16px; border: 1px solid #e5eaf0; border-radius: 11px; background: var(--surface); box-shadow: var(--shadow); }
        .stat-top { display: flex; align-items: center; justify-content: space-between; }
        .stat-label { color: #778699; font-size: 10px; font-weight: 600; }
        .stat-icon { display: grid; width: 31px; height: 31px; place-items: center; border-radius: 9px; background: #edf3ff; color: #4c7dec; }
        .stat-icon.green { background: #e9f7f1; color: #28a67b; }
        .stat-icon.orange { background: #fff4e7; color: #e8a447; }
        .stat-icon.cyan { background: #e8f8fa; color: #32a6b6; }
        .stat-icon svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .stat-number { display: block; margin-top: 9px; font-size: 25px; font-weight: 710; letter-spacing: -.055em; line-height: 1; }
        .stat-foot { display: flex; align-items: center; gap: 5px; margin-top: 9px; color: #8794a3; font-size: 9px; }
        .stat-foot b { color: #1e9b74; font-weight: 650; }
        .stat-foot svg { width: 11px; height: 11px; color: #1eaa7c; }

        .dashboard-grid { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(300px, .85fr); gap: 16px; align-items: start; }
        .column { display: grid; gap: 16px; }
        .card { overflow: hidden; border: 1px solid #e5eaf0; border-radius: 11px; background: var(--surface); box-shadow: var(--shadow); }
        .card-head { display: flex; min-height: 54px; align-items: center; justify-content: space-between; gap: 10px; padding: 0 16px; border-bottom: 1px solid #edf0f4; }
        .card-title { display: flex; align-items: center; gap: 9px; font-size: 11px; font-weight: 680; letter-spacing: -.01em; }
        .card-title-icon { display: grid; width: 25px; height: 25px; place-items: center; border-radius: 7px; background: #eff4ff; color: var(--accent); }
        .card-title-icon.green { background: #eaf7f1; color: #20a076; }
        .card-title-icon.gold { background: #fff6e7; color: #d9992d; }
        .card-title-icon svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .card-link { display: flex; align-items: center; gap: 5px; color: #6c8ed1; font-size: 9px; font-weight: 600; }
        .card-link svg { width: 12px; height: 12px; }
        .card-content { padding: 15px 16px; }
        .status-list { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 9px; }
        .status { padding: 12px 11px; border: 1px solid #ebeff3; border-radius: 9px; background: #fbfcfd; }
        .status-top { display: flex; align-items: center; justify-content: space-between; color: #66778b; font-size: 9px; }
        .status-dot { width: 7px; height: 7px; border-radius: 50%; background: #21a778; }
        .status-dot.red { background: #e36c78; }
        .status-dot.amber { background: #e9ae43; }
        .status-dot.gray { background: #9aa7b5; }
        .status-number { display: block; margin-top: 10px; font-size: 18px; font-weight: 700; letter-spacing: -.04em; }
        .status-note { display: block; margin-top: 4px; color: #94a0ad; font-size: 8px; }

        .package-list { display: grid; gap: 15px; }
        .package-row { display: grid; grid-template-columns: minmax(110px, 1fr) 2fr auto; align-items: center; gap: 12px; }
        .package-name { overflow: hidden; color: #526378; font-size: 9px; font-weight: 600; text-overflow: ellipsis; white-space: nowrap; }
        .bar-track { height: 6px; overflow: hidden; border-radius: 10px; background: #edf1f6; }
        .bar { height: 100%; border-radius: inherit; background: linear-gradient(90deg, #4f85f6, #82a8ff); }
        .package-count { min-width: 75px; color: #8391a1; font-size: 9px; text-align: right; }
        .package-count strong { color: #455970; font-weight: 700; }

        .health-status { display: flex; align-items: center; gap: 9px; padding: 11px; border: 1px solid #dcefe6; border-radius: 9px; background: #f3fbf7; }
        .health-check { display: grid; width: 28px; height: 28px; flex: 0 0 28px; place-items: center; border-radius: 8px; background: #daf3e7; color: #1c9e70; }
        .health-check svg { width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .health-copy strong { display: block; color: #287c61; font-size: 10px; font-weight: 700; }
        .health-copy small { display: block; margin-top: 4px; color: #78988c; font-size: 8px; }
        .health-pulse { width: 7px; height: 7px; margin-left: auto; border-radius: 50%; background: #26ad7b; box-shadow: 0 0 0 4px #26ad7b1c; }
        .health-metrics { display: grid; grid-template-columns: repeat(2, 1fr); gap: 9px; margin-top: 11px; }
        .health-metric { padding: 10px; border: 1px solid #edf0f4; border-radius: 8px; }
        .health-metric span { display: block; color: #8491a0; font-size: 8px; }
        .health-metric strong { display: block; margin-top: 6px; font-size: 12px; font-weight: 700; }
        .health-metric strong.green { color: #16966b; }

        .actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; }
        .action { display: flex; min-height: 42px; align-items: center; gap: 8px; padding: 0 9px; border: 1px solid #e8edf3; border-radius: 8px; background: #fff; color: #52647a; font-size: 9px; font-weight: 620; transition: .16s ease; }
        .action:hover { transform: translateY(-1px); border-color: #cbd9f2; background: #f9fbff; }
        .action-icon { display: grid; width: 24px; height: 24px; flex: 0 0 24px; place-items: center; border-radius: 7px; background: #edf3ff; color: #4b7ce3; }
        .action:nth-child(2) .action-icon { background: #eaf7f1; color: #229e75; }
        .action:nth-child(3) .action-icon { background: #fff5e8; color: #d99a36; }
        .action:nth-child(4) .action-icon { background: #eaf8fa; color: #2897a8; }
        .action-icon svg { width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .action > svg { width: 12px; height: 12px; margin-left: auto; color: #a6b0bd; }

        .network-flow { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
        .flow-step { position: relative; padding: 11px 9px; border: 1px solid #e9edf2; border-radius: 8px; background: #fbfcfe; }
        .flow-step:not(:last-child)::after { position: absolute; top: 50%; right: -9px; z-index: 1; width: 9px; height: 1px; background: #cbd6e2; content: ""; }
        .flow-step small { display: block; color: #8996a5; font-size: 8px; }
        .flow-step strong { display: block; margin-top: 6px; font-size: 11px; }

        .chart-grid { display:grid; grid-template-columns:minmax(0,1.3fr) minmax(280px,.9fr); gap:16px; margin-top:16px; }
        .chart-card { min-width:0; }
        .chart-caption { margin:5px 0 0 36px; color:var(--muted); font-size:10px; }
        .chart-body { position:relative; height:265px; padding:14px 18px 12px; }
        .chart-body-short { height:210px; }
        .chart-body canvas { display:block; width:100%; height:100%; }
        .chart-legend { display:flex; flex-wrap:wrap; gap:8px 16px; padding:0 18px 16px; color:#68788d; font-size:10px; }
        .chart-legend span { display:inline-flex; align-items:center; gap:6px; }
        .chart-legend i { width:8px; height:8px; border-radius:50%; }
        @media(max-width:900px) { .chart-grid { grid-template-columns:1fr; } }
        .demo-note { margin: 15px 2px 0; color: #9aa5b1; font-size: 9px; text-align: right; }

        @media (max-width: 1250px) {
            .sidebar { width: 220px; }
            .main { margin-left: 220px; }
            .content { padding-right: 22px; padding-left: 22px; }
            .topbar { padding-right: 22px; padding-left: 22px; }
            .stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .dashboard-grid { grid-template-columns: minmax(0, 1.2fr) minmax(280px, .8fr); }
        }
        @media (max-width: 920px) {
            .sidebar { width: 70px; align-items: center; padding: 16px 8px; }
            .brand { padding: 0 0 22px; }
            .brand-text, .workspace, .nav-label, .nav-separator, .nav a span, .sidebar-status, .logout span { display: none; }
            .nav { width: 100%; }
            .nav a { justify-content: center; padding: 0; }
            .nav svg { width: 18px; height: 18px; }
            .logout { justify-content: center; width: 100%; padding: 0; }
            .main { margin-left: 70px; }
            .dashboard-grid { grid-template-columns: 1fr; }
            .right-column { grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: start; }
        }
        @media (max-width: 650px) {
            .topbar { height: 58px; padding: 0 14px; }
            .search, .user-menu strong, .user-menu small, .user-menu > svg { display: none; }
            .top-right { gap: 8px; }
            .content { padding: 22px 14px 30px; }
            .page-heading { align-items: flex-start; flex-direction: column; margin-bottom: 17px; }
            .heading-actions { width: 100%; justify-content: space-between; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; }
            .stat-card { min-height: 112px; padding: 12px; }
            .stat-number { font-size: 22px; }
            .status-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .right-column { grid-template-columns: 1fr; }
            .package-row { grid-template-columns: minmax(95px, .9fr) 1.3fr auto; gap: 8px; }
            .package-count { min-width: 65px; }
        }
        @media (max-width: 420px) {
            .sidebar { position: sticky; inset: 0 0 auto; width: 100%; height: auto; flex-direction: row; align-items: center; justify-content: space-between; padding: 8px 12px; }
            .brand { padding: 0; }
            .brand-mark { width: 34px; height: 34px; }
            .nav { display: flex; width: auto; gap: 4px; }
            .nav a { width: 37px; min-height: 37px; }
            .nav a:not(.active) { display: none; }
            .logout { width: 37px; min-height: 37px; border: 0; }
            .main { margin: 0; }
            .topbar { position: static; }
            .status-list { gap: 7px; }
            .network-flow { grid-template-columns: repeat(2, 1fr); }
            .flow-step::after { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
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
<div class="app">
    <aside class="sidebar">
        <a class="brand" href="#dashboard" aria-label="NAP Monitoring dashboard">
            <span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 18V6l8 8V6m0 12V6l8 8V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <span class="brand-text">NAP Monitoring<small>Network operations</small></span>
        </a>
        <div class="workspace">
            <span class="workspace-avatar">NM</span>
            <span class="workspace-copy"><strong>Network workspace</strong><small>Demo environment</small></span>
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m6 8 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div class="nav-label">Workspace</div>
        <nav class="nav" aria-label="Workspace navigation">
            <a class="active" href="#dashboard" aria-current="page"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="8" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="15" width="7" height="6" rx="1.5"/></svg><span>Dashboard</span></a>
            @if (auth()->user()->role === 'ADMIN')<a href="{{ route('network-map') }}"><svg viewBox="0 0 24 24"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Z"/><path d="M9 3v15m6-12v15"/></svg><span>Network map</span></a>@endif
            @if (auth()->user()->hasPermission('olts'))<a href="{{ route('olts.index') }}"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="7" rx="1.5"/><rect x="3" y="14" width="18" height="7" rx="1.5"/><path d="M7 7.5h.01M7 17.5h.01m4-10h6m-6 10h6"/></svg><span>OLT management</span></a>@endif
            @if (auth()->user()->hasPermission('lcps'))<a href="{{ route('lcps.index') }}"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>LCP management</span></a>@endif
            @if (auth()->user()->hasPermission('naps'))<a href="{{ route('naps.index') }}"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>NAP management</span></a>@endif
            @if (auth()->user()->hasPermission('subscribers'))<a href="{{ route('subscribers.index') }}"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 3v1"/></svg><span>Subscribers</span></a>@endif
            @if (auth()->user()->role === 'ADMIN')<a href="{{ route('packages.index') }}"><svg viewBox="0 0 24 24"><rect x="4" y="7" width="16" height="13" rx="2"/><path d="M8 7V5a4 4 0 0 1 8 0v2m-4 5v3"/></svg><span>Packages</span></a>@endif
        </nav>
        <div class="nav-separator"></div>
        <div class="nav-label">Management</div>
        <nav class="nav" aria-label="Management navigation">
            <a href="#activity"><svg viewBox="0 0 24 24"><path d="M4 19V5m0 14h17M7 15l4-4 3 2 6-7"/></svg><span>Reports &amp; activity</span></a>
            @if (auth()->user()->role === 'ADMIN')<a href="{{ route('roles.index') }}"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 3v1"/></svg><span>Roles</span></a>@endif
            @if (auth()->user()->role === 'ADMIN')<a href="{{ route('users.index') }}">Users</a>@endif
        </nav>
        <div class="sidebar-spacer"></div>
        <div class="sidebar-status"><span class="online-dot"></span><span>All systems operational</span></div>
        
    </aside>
<button class="sidebar-backdrop" type="button" aria-label="Close navigation"></button>

    <main class="main" id="dashboard">
        <header class="topbar">
            <div class="breadcrumbs"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h2m3 0h11M4 12h2m3 0h11M4 18h2m3 0h11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg><span>Workspace</span><span>/</span><strong>Dashboard</strong></div>
            <div class="top-right">
                <div class="search" aria-label="Search preview"><svg viewBox="0 0 20 20" fill="none"><circle cx="8.7" cy="8.7" r="5.7" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><span>Search network...</span><kbd>˜ K</kbd></div>
                <button class="top-icon" type="button" aria-label="Notifications"><svg viewBox="0 0 24 24"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/></svg><span class="ping"></span></button>
                <div class="user-menu" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">NO</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role_label }}</small></span><svg viewBox="0 0 20 20" fill="none"><path d="m6 8 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
            <form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button class="signout-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h8a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-8"/></svg><span>Sign out</span></button></form></div>
        </header>

        <div class="content">
            <section class="page-heading">
                <div>
                    <div class="eyebrow"><svg viewBox="0 0 20 20" fill="none"><path d="M3 10h4l2-5 3 10 2-5h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Network overview</div>
                    <h1>Dashboard</h1>
                    <p>Monitor your network, equipment, and subscriber connections.</p>
                </div>
                <div class="heading-actions"><span class="updated"><span class="online-dot" style="{{ $dashboardTotals['activeOlts'] === 0 ? 'background:#a0adbd;box-shadow:none' : '' }}"></span>{{ $dashboardTotals['activeOlts'] > 0 ? 'Network online' : 'No active OLTs' }} · Updated just now</span><button class="button" type="button" onclick="window.location.reload()"><svg viewBox="0 0 20 20"><path d="M16 8a6 6 0 0 0-10-3L4 7m0-4v4h4m-4 5a6 6 0 0 0 10 3l2-2m0 4v-4h-4"/></svg>Refresh</button></div>
            </section>

            <section class="stats" aria-label="Network summary">
                <article class="stat-card"><div class="stat-top"><span class="stat-label">Total modems</span><span class="stat-icon"><svg viewBox="0 0 24 24"><path d="M2 9a15 15 0 0 1 20 0M5 12a10 10 0 0 1 14 0m-11 3a5 5 0 0 1 8 0m-4 4h.01"/></svg></span></div><strong class="stat-number">{{ number_format($dashboardTotals['modems']) }}</strong><div class="stat-foot"><b>{{ number_format($dashboardTotals['availableModems']) }} available</b><span>·</span><span>in inventory</span></div></article>
                <article class="stat-card"><div class="stat-top"><span class="stat-label">OLTs</span><span class="stat-icon green"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="7" rx="1.5"/><rect x="3" y="14" width="18" height="7" rx="1.5"/><path d="M7 7.5h.01M7 17.5h.01m4-10h6m-6 10h6"/></svg></span></div><strong class="stat-number">{{ number_format($dashboardTotals['olts']) }}</strong><div class="stat-foot"><b>{{ number_format($dashboardTotals['activeOlts']) }} active</b><span>·</span><span>core device</span></div></article>
                <article class="stat-card"><div class="stat-top"><span class="stat-label">LCPs</span><span class="stat-icon green"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="15" width="6" height="6" rx="1"/><path d="M9 6h4a2 2 0 0 1 2 2v7m-6 3H7a2 2 0 0 1-2-2V9"/></svg></span></div><strong class="stat-number">{{ number_format($dashboardTotals['lcps']) }}</strong><div class="stat-foot"><b>{{ number_format($dashboardTotals['activeLcps']) }} active</b><span>·</span><span>locations</span></div></article>
                <article class="stat-card"><div class="stat-top"><span class="stat-label">NAPs</span><span class="stat-icon orange"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span></div><strong class="stat-number">{{ number_format($dashboardTotals['naps']) }}</strong><div class="stat-foot"><b>{{ number_format($dashboardTotals['activeNaps']) }} active</b><span>·</span><span>access points</span></div></article>
                <article class="stat-card"><div class="stat-top"><span class="stat-label">Subscribers</span><span class="stat-icon cyan"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m3-11a3 3 0 1 1 0 6m1 3a4 4 0 0 1 2 3v1"/></svg></span></div><strong class="stat-number">{{ number_format($dashboardTotals['subscribers']) }}</strong><div class="stat-foot"><b>{{ number_format($dashboardTotals['activeSubscribers']) }} active</b><span>·</span><span>{{ number_format($dashboardTotals['trashedSubscribers']) }} in trash</span></div></article>
            </section>

            <section class="chart-grid" aria-label="Network charts">
                <article class="card chart-card"><div class="card-head"><div><h2 class="card-title">Subscriber registrations</h2><p class="chart-caption">New subscribers over the last 14 days</p></div><a class="card-link" href="{{ route('reports.index', ['period' => 'weekly']) }}">View reports ?</a></div><div class="chart-body"><canvas id="subscriber-trend-chart" role="img" aria-label="Bar chart of new subscribers over the last 14 days">Subscriber registration chart</canvas></div></article>
                <article class="card chart-card"><div class="card-head"><div><h2 class="card-title">Subscriber status</h2><p class="chart-caption">Current subscriber distribution</p></div>@if (auth()->user()->hasPermission('subscribers'))<a class="card-link" href="{{ route('subscribers.index') }}">View subscribers ?</a>@endif</div><div class="chart-body chart-body-short"><canvas id="subscriber-status-chart" role="img" aria-label="Doughnut chart of subscriber statuses">Subscriber status chart</canvas></div><div class="chart-legend" id="subscriber-status-legend"></div></article>
                <article class="card chart-card"><div class="card-head"><div><h2 class="card-title">Equipment inventory</h2><p class="chart-caption">Registered devices and access points</p></div></div><div class="chart-body"><canvas id="equipment-chart" role="img" aria-label="Horizontal bar chart of equipment counts">Equipment inventory chart</canvas></div></article>
                <article class="card chart-card"><div class="card-head"><div><h2 class="card-title">Package adoption</h2><p class="chart-caption">Subscribers per active package</p></div>@if (auth()->user()->role === 'ADMIN')<a class="card-link" href="{{ route('packages.index') }}">All packages ?</a>@endif</div><div class="chart-body"><canvas id="package-chart" role="img" aria-label="Horizontal bar chart of subscribers by package">Package adoption chart</canvas></div></article>
            </section>
            <p class="demo-note">Charts use live records from the connected database.</p>
        </div>
    </main>
</div>
<script>
const dashboardChartData = @js($dashboardCharts);
function drawDashboardCharts() {
    const colors = ['#3978f6', '#18a77a', '#ed6474', '#e7a63b', '#a0adbd'];
    const drawBars = (canvas, labels, values, color = colors[0]) => {
        if (!canvas) return;
        const rect = canvas.getBoundingClientRect();
        const ratio = window.devicePixelRatio || 1;
        canvas.width = Math.max(1, Math.floor(rect.width * ratio));
        canvas.height = Math.max(1, Math.floor(rect.height * ratio));
        const ctx = canvas.getContext('2d'); ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        const width = rect.width; const height = rect.height; const left = 105; const right = 18; const top = 12; const bottom = 30;
        const plotWidth = Math.max(20, width - left - right); const plotHeight = height - top - bottom;
        const max = Math.max(1, ...values); const rowHeight = plotHeight / Math.max(1, labels.length);
        ctx.clearRect(0, 0, width, height); ctx.font = '10px system-ui'; ctx.textBaseline = 'middle';
        labels.forEach((label, index) => {
            const y = top + index * rowHeight + rowHeight * .2; const barHeight = Math.min(18, rowHeight * .55); const barWidth = (values[index] / max) * plotWidth;
            ctx.fillStyle = '#708198'; ctx.textAlign = 'right'; ctx.fillText(String(label).slice(0, 17), left - 10, y + barHeight / 2);
            ctx.fillStyle = '#edf1f6'; ctx.fillRect(left, y, plotWidth, barHeight);
            ctx.fillStyle = color; ctx.fillRect(left, y, Math.max(values[index] ? 3 : 0, barWidth), barHeight);
            ctx.fillStyle = '#31445b'; ctx.textAlign = 'left'; ctx.fillText(String(values[index]), left + Math.min(barWidth + 7, plotWidth - 5), y + barHeight / 2);
        });
    };
    const trend = dashboardChartData.subscriberTrend;
    drawBars(document.getElementById('subscriber-trend-chart'), trend.map(row => row.label), trend.map(row => row.value));
    const equipment = Object.entries(dashboardChartData.equipment);
    drawBars(document.getElementById('equipment-chart'), equipment.map(row => row[0]), equipment.map(row => row[1]), '#18a77a');
    const packages = dashboardChartData.packages;
    drawBars(document.getElementById('package-chart'), packages.map(row => row.name), packages.map(row => row.subscribers), '#e7a63b');
    const canvas = document.getElementById('subscriber-status-chart');
    if (canvas) {
        const rect = canvas.getBoundingClientRect(); const ratio = window.devicePixelRatio || 1;
        canvas.width = Math.max(1, Math.floor(rect.width * ratio)); canvas.height = Math.max(1, Math.floor(rect.height * ratio));
        const ctx = canvas.getContext('2d'); ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        const statuses = Object.entries(dashboardChartData.subscriberStatuses); const total = statuses.reduce((sum, row) => sum + row[1], 0);
        const radius = Math.min(rect.height / 2 - 8, rect.width / 3); let angle = -Math.PI / 2;
        statuses.forEach((row, index) => { const portion = total ? row[1] / total : .25; ctx.beginPath(); ctx.arc(rect.width / 2, rect.height / 2, radius, angle, angle + portion * Math.PI * 2); ctx.strokeStyle = total ? colors[index] : '#e9eef4'; ctx.lineWidth = 24; ctx.stroke(); angle += portion * Math.PI * 2; });
        ctx.fillStyle = '#18283d'; ctx.font = '700 20px system-ui'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillText(String(total), rect.width / 2, rect.height / 2 - 5);
        ctx.fillStyle = '#8290a1'; ctx.font = '10px system-ui'; ctx.fillText('subscribers', rect.width / 2, rect.height / 2 + 14);
        const legend = document.getElementById('subscriber-status-legend'); legend.replaceChildren();
        statuses.forEach((row, index) => { const item = document.createElement('span'); const dot = document.createElement('i'); dot.style.backgroundColor = colors[index]; const label = document.createTextNode(`${row[0]} ? ${row[1]}`); item.append(dot, label); legend.append(item); });
    }
}
document.addEventListener('DOMContentLoaded', () => { drawDashboardCharts(); window.addEventListener('resize', drawDashboardCharts); });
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
