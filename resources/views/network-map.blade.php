<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d2b">
    <title>{{ config('app.name', 'NAP Monitoring') }} - Network Map</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
    <style>
        :root { --ink: #172536; --muted: #8290a1; --line: #e5eaf0; --nav: #101d2b; --blue: #3978f6; --green: #1ca980; }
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
        .workspace-copy { min-width: 0; flex: 1; }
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
        .topbar { position: sticky; top: 0; z-index: 8; display: flex; height: 68px; align-items: center; justify-content: space-between; padding: 0 28px; border-bottom: 1px solid var(--line); background: #ffffffed; backdrop-filter: blur(12px); }
        .breadcrumb { display: flex; align-items: center; gap: 9px; color: var(--muted); font-size: 11px; }
        .breadcrumb svg { width: 15px; height: 15px; color: #52657b; }
        .breadcrumb strong { color: #34465a; font-weight: 650; }
        .top-actions { display: flex; align-items: center; gap: 8px; }
        .icon-button, .billing { display: inline-flex; height: 32px; align-items: center; justify-content: center; gap: 6px; padding: 0 9px; border: 1px solid #e2e8ef; border-radius: 8px; background: #fff; color: #5b6d81; font-size: 10px; }
        .icon-button { position: relative; width: 33px; padding: 0; }
        .icon-button svg, .billing svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .billing { color: #198754; }
        .user { display: flex; align-items: center; gap: 8px; margin-left: 7px; color: #516276; font-size: 10px; }
        .user-avatar { display: grid; width: 30px; height: 30px; place-items: center; border-radius: 50%; background: #e9efff; color: #5378c8; font-size: 9px; font-weight: 750; }
        .page { width: 100%; padding: 22px 12px 25px; }
        .map-card { width: 100%; overflow: hidden; border: 1px solid #e2e7ee; border-radius: 11px; background: #fff; box-shadow: 0 5px 18px rgb(22 36 54 / 4%); }
        .map-heading { display: flex; min-height: 55px; align-items: center; justify-content: space-between; padding: 0 16px; border-bottom: 1px solid #edf0f4; }
        .map-heading h1 { margin: 0; font-size: 14px; font-weight: 700; letter-spacing: -.02em; }
        .demo-tag { display: inline-flex; align-items: center; gap: 6px; padding: 5px 8px; border: 1px solid #f2e4c4; border-radius: 20px; background: #fff9ec; color: #9a7130; font-size: 9px; font-weight: 650; }
        .demo-tag i { width: 6px; height: 6px; border-radius: 50%; background: #e8aa3d; }
        .toolbar { display: flex; min-height: 51px; align-items: center; justify-content: space-between; gap: 12px; padding: 8px 13px; border-bottom: 1px solid #edf0f4; }
        .toolgroup { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .tool-button { display: inline-flex; min-height: 30px; align-items: center; justify-content: center; gap: 6px; padding: 0 9px; border: 1px solid #e2e8ef; border-radius: 7px; background: white; color: #627186; font-size: 9px; font-weight: 620; transition: .15s ease; }
        .tool-button:hover { border-color: #aebfdb; background: #f8faff; }
        .tool-button.primary { border-color: #3978f6; background: #3978f6; color: white; }
        .tool-button.teal { border-color: #12afae; background: #12afae; color: white; }
        .tool-button.selected { border-color: #a8c1fa; background: #f0f5ff; color: #356ed5; }
        .tool-button svg { width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .tool-button:disabled { cursor: not-allowed; opacity: .55; }
        .filterbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 8px 14px; border-bottom: 1px solid #edf0f4; }
        .filters, .legend { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
        .filter { display: inline-flex; align-items: center; gap: 5px; color: #627186; font-size: 9px; white-space: nowrap; }
        .filter input { width: 12px; height: 12px; margin: 0; accent-color: #3978f6; }
        .filter b { color: #8794a2; font-size: 8px; font-weight: 600; }
        .legend-label { color: #8995a4; font-size: 8px; }
        .legend-item { display: inline-flex; align-items: center; gap: 4px; color: #718093; font-size: 8px; }
        .legend-dot { width: 6px; height: 6px; border-radius: 50%; background: #21a778; }
        .legend-dot.nap { background: #3978f6; }
        .legend-dot.olt { background: #7556c8; }
        .map-tools { position: relative; z-index: 600; display: flex; min-height: 52px; align-items: center; justify-content: flex-end; gap: 11px; padding: 8px 12px; border-bottom: 1px solid #edf0f4; background: #fff; }
        .basemaps { display: flex; align-items: center; gap: 3px; padding: 3px; border: 1px solid #e7ebf0; border-radius: 8px; background: #f6f8fb; }
        .basemap { min-height: 26px; padding: 0 9px; border: 0; border-radius: 5px; background: transparent; color: #78879a; font-size: 9px; font-weight: 620; }
        .basemap:hover { color: #344b68; }
        .basemap.active { background: #fff; color: #356ed5; box-shadow: 0 1px 4px #17253616; }
        .map-option { display: inline-flex; align-items: center; gap: 7px; color: #67778a; font-size: 9px; }
        .map-option select { height: 29px; padding: 0 23px 0 8px; border: 1px solid #e1e7ee; border-radius: 7px; background: #fff; color: #52647a; font-size: 9px; }
        .location-picker { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; padding: 10px 13px; border-bottom: 1px solid #edf0f4; background: #fbfcfe; }
        .location-picker label { color: #51647b; font-size: 10px; font-weight: 700; }
        .location-picker input { width: min(430px,100%); height: 34px; padding: 0 10px; border: 1px solid #dce4ed; border-radius: 7px; background: #fff; color: #34465b; font-size: 10px; }
        .location-picker button { min-height: 34px; padding: 0 12px; border: 1px solid #3978f6; border-radius: 7px; background: #3978f6; color: #fff; font-size: 10px; font-weight: 650; }
        .location-picker small { flex-basis: 100%; color: #8290a1; font-size: 9px; }
        .map-canvas { position: relative; height: min(66vh, 690px); min-height: 460px; background: #d8e4e6; }
        #network-map { width: 100%; height: 100%; background: #d8e4e6; }
        .map-search-wrap { position: absolute; right: 13px; bottom: 14px; left: 13px; z-index: 500; display: flex; pointer-events: none; }
        .map-search { display: flex; width: min(360px, 100%); min-height: 39px; align-items: center; gap: 9px; padding: 0 11px; border: 1px solid #dfe5ec; border-radius: 8px; background: #ffffffed; box-shadow: 0 3px 12px #1725361a; pointer-events: auto; }
        .map-search svg { width: 15px; height: 15px; flex: 0 0 15px; color: #7c8b9b; }
        .map-search input { width: 100%; border: 0; outline: 0; background: transparent; color: #41536a; font-size: 10px; }
        .map-search input::placeholder { color: #96a1ae; }
        .map-message { position: absolute; top: 13px; left: 13px; z-index: 500; display: none; max-width: calc(100% - 26px); padding: 9px 12px; border: 1px solid #e1e7ee; border-radius: 8px; background: #ffffffed; color: #40536a; box-shadow: 0 3px 12px #1725361a; font-size: 10px; }
        .map-message.visible { display: block; }
        .map-footer { display: flex; min-height: 38px; align-items: center; justify-content: space-between; gap: 12px; padding: 0 13px; color: #929eab; font-size: 9px; }
        .map-footer strong { color: #66778a; font-weight: 600; }
        .leaflet-container { font-family: inherit; }
        .leaflet-control-zoom { overflow: hidden; border: 1px solid #dce3eb !important; border-radius: 8px !important; box-shadow: 0 2px 9px #17253619 !important; }
        .leaflet-control-zoom a { width: 30px !important; height: 30px !important; color: #40536a !important; }
        .leaflet-control-attribution { padding: 3px 6px !important; border-radius: 5px 0 0 !important; background: #ffffffdc !important; font-size: 9px !important; }
        .leaflet-div-icon { border: 0; background: transparent; }
        .marker { position: relative; display: grid; width: 27px; height: 27px; place-items: center; border: 2px solid white; border-radius: 50% 50% 50% 4px; background: #3978f6; box-shadow: 0 2px 7px #183c7955; color: white; transform: rotate(-45deg); }
        .marker svg { width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; transform: rotate(45deg); }
        .marker.lcp { background: #1ca980; }
        .marker.olt { background: #7556c8; }
        .popup-title { margin-bottom: 5px; color: #24364b; font-size: 12px; font-weight: 700; }
        .popup-detail { color: #738296; font-size: 10px; line-height: 1.6; white-space: pre-line; }
        .location-results { padding: 15px; border-bottom: 1px solid #e7ebf0; background: #f8fafc; }
        .location-results[hidden] { display: none; }
        .location-results-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 12px; }
        .location-results-head h2 { margin: 0; font-size: 12px; }
        .location-results-head span { color: #6f8094; font-size: 10px; }
        .location-summary { display: flex; flex-wrap: wrap; gap: 7px; margin-bottom: 12px; }
        .location-summary span { padding: 5px 8px; border: 1px solid #dce5f0; border-radius: 20px; background: #fff; color: #415873; font-size: 9px; font-weight: 650; }
        .location-columns { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 10px; }
        .location-group { min-width: 0; overflow: hidden; border: 1px solid #e1e7ef; border-radius: 9px; background: #fff; }
        .location-group-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 10px 11px; border-bottom: 1px solid #e9edf3; }
        .location-group-head h3 { margin: 0; font-size: 10px; }
        .location-group-head span { color: #718198; font-size: 9px; }
        .location-list { display: grid; max-height: 350px; gap: 8px; overflow: auto; padding: 9px; }
        .location-record { padding: 9px; border: 1px solid #edf0f4; border-radius: 7px; background: #fbfcfe; }
        .location-record h4 { margin: 0 0 6px; color: #24384f; font-size: 10px; }
        .location-record p { margin: 3px 0; color: #65758b; font-size: 9px; line-height: 1.45; overflow-wrap: anywhere; }
        .location-record .record-status { color: #11835f; font-weight: 700; text-transform: capitalize; }
        .location-record .record-status.inactive { color: #be5964; }
        .location-empty { padding: 16px 8px; color: #8794a3; font-size: 9px; text-align: center; }
        body.dark-mode .location-picker,body.dark-mode .location-results { border-color:#334154; background:#131d2a; }
        body.dark-mode .location-picker label,body.dark-mode .location-results-head h2 { color:#e7edf6; }
        body.dark-mode .location-picker input { border-color:#334154; background:#182332; color:#e7edf6; }
        body.dark-mode .location-results-head span,body.dark-mode .location-record p,body.dark-mode .location-empty { color:#a8b5c5; }
        body.dark-mode .location-summary span { border-color:#405671; background:#26384f; color:#f1f6fd; }
        body.dark-mode .location-group,body.dark-mode .location-record { border-color:#334154; background:#182332; }
        body.dark-mode .location-group-head { border-color:#334154; }
        body.dark-mode .location-group-head h3,body.dark-mode .location-record h4 { color:#e7edf6; }
        .leaflet-popup-content-wrapper { border-radius: 9px !important; }
        .leaflet-popup-content { width: 320px !important; max-width: calc(100vw - 72px) !important; margin: 13px 15px !important; }
        .network-marker-tooltip { width: 320px !important; max-width: calc(100vw - 48px) !important; box-sizing: border-box; padding: 12px 14px !important; border: 1px solid #dce5f0 !important; border-radius: 8px !important; background: #fff !important; color: #24364b !important; box-shadow: 0 8px 24px rgb(20 34 52 / 18%) !important; white-space: normal !important; }
        .network-marker-tooltip::before { border-top-color: #fff !important; }
        .network-marker-tooltip strong { display: block; margin-bottom: 7px; color: #1e3a5f; font-size: 14px; line-height: 1.35; overflow-wrap: anywhere; }
        .network-marker-tooltip div { color: #65768b; font-size: 12px; line-height: 1.65; white-space: pre-line; overflow-wrap: anywhere; }
        body.dark-mode .network-marker-tooltip { border-color: #334154 !important; background: #182332 !important; color: #e7edf6 !important; }
        body.dark-mode .network-marker-tooltip::before { border-top-color: #182332 !important; }
        body.dark-mode .network-marker-tooltip strong { color: #e7edf6; }
        body.dark-mode .network-marker-tooltip div { color: #a8b5c5; }
        @media (max-width: 1020px) {
            .sidebar { width: 70px; align-items: center; padding: 16px 8px; }
            .brand { padding: 0 0 22px; }
            .brand-copy, .workspace, .nav-label, .nav-separator, .nav a span, .sidebar-status, .logout span { display: none; }
            .nav { width: 100%; }
            .nav a { justify-content: center; padding: 0; }
            .nav a svg { width: 18px; height: 18px; }
            .logout { justify-content: center; width: 100%; padding: 0; }
            .main { margin-left: 70px; }
            .topbar { padding: 0 17px; }
            .page { padding: 17px 10px; }
            .toolbar { align-items: flex-start; flex-direction: column; }
            .location-picker input { flex: 1 1 220px; }
            .filterbar { align-items: flex-start; flex-direction: column; }
            .map-canvas { height: 62vh; }
        }
        @media (max-width: 600px) {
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
            .page { padding: 11px 7px; }
            .map-heading { min-height: 47px; padding: 0 12px; }
            .toolbar { gap: 8px; padding: 8px; }
            .toolgroup { gap: 4px; }
            .tool-button { min-height: 29px; padding: 0 7px; font-size: 8px; }
            .filterbar { gap: 8px; padding: 8px; }
            .filters, .legend { gap: 9px; }
            .map-tools { align-items: flex-start; flex-direction: column; gap: 8px; padding: 9px; }
            .location-picker { align-items: stretch; }
            .location-picker label,.location-picker input,.location-picker button { width: 100%; }
            .location-columns { grid-template-columns: 1fr; }
            .basemaps { width: 100%; }
            .basemap { flex: 1; padding: 0 5px; }
            .map-canvas { height: 65vh; min-height: 410px; }
            .map-footer { align-items: flex-start; flex-direction: column; justify-content: center; gap: 4px; padding: 8px 10px; }
        }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
        .sidebar { z-index: 1200 !important; transform: translateX(-100%); transition: transform .22s ease; }
        body.sidebar-open .sidebar { transform: translateX(0); }
        .sidebar-backdrop { position: fixed; inset: 0; z-index: 1190; display: none; border: 0; background: #0b17266b; }
        body.sidebar-open .sidebar-backdrop { display: block; }
        .main { margin-left: 0 !important; }
        .menu-toggle { display: grid; width: 32px; height: 32px; flex: 0 0 32px; place-items: center; border: 1px solid #e2e8ef; border-radius: 8px; background: #fff; color: #53657a; cursor: pointer; }
        .menu-toggle svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; }
        @media (max-width: 650px) {
            .sidebar { position: fixed !important; inset: 0 auto 0 0 !important; z-index: 1200 !important; width: 250px !important; height: 100vh !important; flex-direction: column !important; align-items: stretch !important; justify-content: flex-start !important; padding: 24px 15px 18px !important; overflow-y: auto !important; }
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
            .sidebar { position:fixed !important; inset:0 auto 0 0 !important; z-index:1200 !important; display:flex !important; width:250px !important; height:100vh !important; height:100dvh !important; min-height:0 !important; flex-direction:column !important; align-items:stretch !important; justify-content:flex-start !important; padding:24px 15px 18px !important; overflow-x:hidden !important; overflow-y:auto !important; overscroll-behavior:contain; }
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
    <header class="topbar">
        <div class="breadcrumb"><button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><svg viewBox="0 0 24 24" fill="none"><path d="M4 6h2m3 0h11M4 12h2m3 0h11M4 18h2m3 0h11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>@if (auth()->user()->role === 'ADMIN')<a href="{{ route('dashboard') }}">Workspace</a>@endif<span>/</span><strong>Network map</strong></div>
        <div class="top-actions"><button class="icon-button" id="reload-map" type="button" aria-label="Reload map"><svg viewBox="0 0 24 24"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.5 9a7 7 0 0 1 12-2L20 12M4 12l2.5 5a7 7 0 0 0 12-2"/></svg></button><span class="user" data-email="{{ auth()->user()->email }}" data-role="{{ auth()->user()->role_label }}"><span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>{{ auth()->user()->name }}</span><form class="header-signout" method="POST" action="{{ route('logout') }}">@csrf<button class="signout-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h8a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-8"/></svg><span>Sign out</span></button></form></div>
    </header>

    <div class="page">
        <section class="map-card" aria-labelledby="map-title">
            <div class="map-heading"><h1 id="map-title">Network Map</h1><span class="demo-tag"><i></i>Database locations</span></div>
            <div class="toolbar">
                <div class="toolgroup">
                    <button class="tool-button selected" id="place-marker" type="button" aria-pressed="false"><svg viewBox="0 0 20 20"><path d="M10 18s6-5 6-10a6 6 0 1 0-12 0c0 5 6 10 6 10Z"/><circle cx="10" cy="8" r="2"/></svg>Click on map</button>
                    <button class="tool-button" id="measure-distance" type="button" aria-pressed="false"><svg viewBox="0 0 20 20"><path d="m4 14 10-10 3 3L7 17H4v-3ZM11 7l3 3m-6-1 3 3"/></svg>Measure</button>
                    <button class="tool-button" id="my-location" type="button"><svg viewBox="0 0 20 20"><circle cx="10" cy="10" r="6"/><circle cx="10" cy="10" r="2"/><path d="M10 1v3m0 12v3M1 10h3m12 0h3"/></svg>My location</button>
                    <button class="tool-button" id="reset-map" type="button"><svg viewBox="0 0 20 20"><path d="M3 10a7 7 0 1 0 2-5L3 7m0-4v4h4"/></svg>Reset view</button>
                </div>
                <div class="toolgroup"><span class="map-option">Nearby radius <select id="radius-select" aria-label="Nearby radius"><option value="200">200 m</option><option value="500">500 m</option><option value="1000">1 km</option></select></span></div>
            </div>
            <form class="location-picker" id="location-form">
                <label for="location-query">Pinpoint a location or coordinates</label>
                <input id="location-query" type="search" placeholder="6.904565, 122.076419 or City Hall, Zamboanga City" autocomplete="off" required>
                <button type="submit">Locate and inspect</button>
                <small>Enter latitude, longitude; search a place; or enable “Click on map” and choose a point. Click an OLT, LCP, or NAP marker to show its connected records.</small>
            </form>
            <div class="filterbar">
                <div class="filters" aria-label="Map layers">
                    <label class="filter"><input type="checkbox" data-layer="olt" checked><span>OLTs</span><b>{{ number_format($mapCounts['olts']) }}</b></label>
                    <label class="filter"><input type="checkbox" data-layer="lcp" checked><span>LCPs</span><b>{{ number_format($mapCounts['lcps']) }}</b></label>
                    <label class="filter"><input type="checkbox" data-layer="nap" checked><span>NAPs</span><b>{{ number_format($mapCounts['naps']) }}</b></label>
                    <label class="filter"><input type="checkbox" id="nearby-toggle" checked><span>Nearby coverage</span></label>
                </div>
                <div class="legend"><span class="legend-label">Layers</span><span class="legend-item"><i class="legend-dot olt"></i>OLT</span><span class="legend-item"><i class="legend-dot"></i>LCP</span><span class="legend-item"><i class="legend-dot nap"></i>NAP</span></div>
            </div>
            <div class="map-tools">
                <div class="basemaps" role="group" aria-label="Map style">
                    <button class="basemap active" type="button" data-basemap="street" aria-pressed="true">Street</button>
                    <button class="basemap" type="button" data-basemap="satellite" aria-pressed="false">Satellite</button>
                    <button class="basemap" type="button" data-basemap="dark" aria-pressed="false">Dark</button>
                    <button class="basemap" type="button" data-basemap="outdoor" aria-pressed="false">Outdoor</button>
                </div>
                <label class="map-option"><input type="checkbox" id="nearby-naps" checked> NAPs</label>
            </div>
            <div class="map-canvas">
                <div id="network-map" role="region" aria-label="Interactive network map of database OLT, LCP, and NAP locations"></div>
                <div class="map-message" id="map-message" role="status" aria-live="polite"></div>
                <div class="map-search-wrap"><label class="map-search"><svg viewBox="0 0 20 20" fill="none"><circle cx="8.7" cy="8.7" r="5.7" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input id="map-search" type="search" placeholder="Find an OLT, LCP, or NAP..." autocomplete="off" aria-label="Search network equipment"></label></div>
            </div>
            <section class="location-results" id="location-results" aria-live="polite" hidden>
                <div class="location-results-head"><h2>Network within selected location</h2><span id="selected-location-text"></span></div>
                <div class="location-summary" id="location-summary"></div>
                <div class="location-columns">
                    <section class="location-group"><div class="location-group-head"><h3>OLTs</h3><span id="olt-result-count">0</span></div><div class="location-list" id="olt-results"></div></section>
                    <section class="location-group"><div class="location-group-head"><h3>LCPs</h3><span id="lcp-result-count">0</span></div><div class="location-list" id="lcp-results"></div></section>
                    <section class="location-group"><div class="location-group-head"><h3>NAPs</h3><span id="nap-result-count">0</span></div><div class="location-list" id="nap-results"></div></section>
                </div>
            </section>
            <div class="map-footer"><span>Markers use saved coordinates. OLT map positions are estimated from their geolocated LCPs.</span><span>Map data &copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer"><strong>OpenStreetMap contributors</strong></a></span></div>
        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mapElement = document.getElementById('network-map');
        const messageElement = document.getElementById('map-message');

        if (!window.L || !mapElement) {
            messageElement.textContent = 'The map library could not load. Check your internet connection and refresh.';
            messageElement.classList.add('visible');
            return;
        }

        const defaultCenter = [6.9045647, 122.0764194];
        const defaultZoom = 12;
        const map = L.map(mapElement, { zoomControl: false, preferCanvas: true }).setView(defaultCenter, defaultZoom);
        L.control.zoom({ position: 'topleft' }).addTo(map);

        const baseMaps = {
            street: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>',
            }),
            satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 18,
                attribution: 'Tiles &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community',
            }),
            dark: L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                subdomains: 'abcd',
                maxZoom: 20,
                attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
            }),
            outdoor: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                subdomains: 'abc',
                maxZoom: 17,
                attribution: 'Map data: &copy; OpenStreetMap contributors, SRTM | Map style: &copy; OpenTopoMap',
            }),
        };

        let activeBaseMap = baseMaps.street.addTo(map);
        const layerGroups = {
            olt: L.layerGroup().addTo(map),
            lcp: L.layerGroup().addTo(map),
            nap: L.layerGroup().addTo(map),
        };
        const connectionLayer = L.layerGroup().addTo(map);
        const mapOlts = @js($mapOlts);
        const mapLcps = @js($mapLcps);
        const mapNaps = @js($mapNaps);
        const lcpsById = new Map(mapLcps.map((lcp) => [lcp.id, lcp]));
        const oltsById = new Map(mapOlts.map((olt) => [olt.id, olt]));
        const markers = [];
        const markerCoordinates = new Map();

        function recordCoordinates(record) {
            return Number.isFinite(record.lat) && Number.isFinite(record.lng) ? [record.lat, record.lng] : null;
        }

        function averageCoordinates(points) {
            if (points.length === 0) return null;

            return [
                points.reduce((total, coordinates) => total + coordinates[0], 0) / points.length,
                points.reduce((total, coordinates) => total + coordinates[1], 0) / points.length,
            ];
        }

        function connectionPin(record, parentCoordinates, index, total, radiusMeters) {
            const coordinates = recordCoordinates(record);
            const isDistinctCoordinate = coordinates && distanceMeters(parentCoordinates, coordinates) > 4;

            if (isDistinctCoordinate) return { coordinates, approximate: false };

            const angle = (2 * Math.PI * index) / Math.max(total, 1) - (Math.PI / 2);
            const latitudeOffset = (Math.cos(angle) * radiusMeters) / 111320;
            const longitudeScale = Math.max(Math.cos(parentCoordinates[0] * Math.PI / 180), 0.2);
            const longitudeOffset = (Math.sin(angle) * radiusMeters) / (111320 * longitudeScale);

            return {
                coordinates: [parentCoordinates[0] + latitudeOffset, parentCoordinates[1] + longitudeOffset],
                approximate: true,
            };
        }

        function oltMapLocation(olt) {
            const coordinates = recordCoordinates(olt);
            if (coordinates) return { coordinates, inherited: false };

            const descendantCoordinates = [
                ...mapLcps.filter((lcp) => lcp.oltId === olt.id).map(recordCoordinates),
                ...mapNaps.filter((nap) => nap.oltId === olt.id).map(recordCoordinates),
            ].filter(Boolean);

            return { coordinates: averageCoordinates(descendantCoordinates), inherited: true };
        }

        function lcpMapLocation(lcp) {
            const coordinates = recordCoordinates(lcp);
            if (coordinates) return { coordinates, inherited: false };

            const parentOlt = oltsById.get(lcp.oltId);
            return parentOlt ? { ...oltMapLocation(parentOlt), inherited: true } : { coordinates: null, inherited: true };
        }

        function napMapLocation(nap) {
            const coordinates = recordCoordinates(nap);
            if (coordinates) return { coordinates, inherited: false };

            const parentLcp = lcpsById.get(nap.lcpId);
            return parentLcp ? { ...lcpMapLocation(parentLcp), inherited: true } : { coordinates: null, inherited: true };
        }

        function displayStatus(status) {
            return status ? status.charAt(0).toUpperCase() + status.slice(1) : 'Unknown';
        }

        function makeMarker(record, type, coordinates, details) {
            if (!coordinates) return null;
            const iconMarkup = '<span class="marker ' + type + '"><svg viewBox="0 0 20 20"><path d="M10 18s6-5 6-10a6 6 0 1 0-12 0c0 5 6 10 6 10Z"/><circle cx="10" cy="8" r="2"/></svg></span>';
            const marker = L.marker(coordinates, {
                icon: L.divIcon({ className: '', html: iconMarkup, iconSize: [27, 27], iconAnchor: [13, 25] }),
                title: record.name,
            });
            const popup = document.createElement('div');
            const title = document.createElement('div');
            title.className = 'popup-title';
            title.textContent = record.name;
            const detail = document.createElement('div');
            detail.className = 'popup-detail';
            detail.textContent = details;
            popup.append(title, detail);
            marker.bindPopup(popup, { maxWidth: 360, minWidth: 280, autoPan: true }).addTo(layerGroups[type]);
            const tooltip = document.createElement('div');
            const tooltipTitle = document.createElement('strong');
            tooltipTitle.textContent = record.name;
            const tooltipDetails = document.createElement('div');
            tooltipDetails.textContent = details;
            tooltip.append(tooltipTitle, tooltipDetails);
            marker.bindTooltip(tooltip, { direction: 'top', sticky: true, opacity: 0.97, className: 'network-marker-tooltip' });
            const point = { record, type, coords: coordinates, detail: details, name: record.name, marker };
            markerCoordinates.set(type + ':' + record.id, coordinates);
            marker.on('click', () => {
                selectLocation(coordinates, record.name);
                showConnections(record, type, coordinates);
            });
            markers.push(point);
            return point;
        }

        mapOlts.forEach((olt) => {
            const location = oltMapLocation(olt);
            if (!location.coordinates) return;
            makeMarker(olt, 'olt', location.coordinates, [
                location.inherited ? 'Approximate position derived from connected LCP / NAP locations' : 'Coordinates: ' + location.coordinates.map((value) => value.toFixed(6)).join(', '),
                'IP: ' + (olt.ip || 'Not set'),
                'Location: ' + (olt.location || 'Not set'),
                'Model: ' + (olt.deviceModel || 'Not set'),
                'Capacity: ' + olt.totalPorts + ' ports',
                'Connected LCPs / NAPs: ' + olt.lcpCount + ' / ' + olt.napCount,
                'Connected subscribers: ' + olt.subscriberCount,
                'Status: ' + displayStatus(olt.status),
            ].join('\n'));
        });
        mapLcps.forEach((lcp) => {
            const parent = oltsById.get(lcp.oltId);
            const parentCoordinates = parent ? oltMapLocation(parent).coordinates : null;
            if (!parentCoordinates) return;
            const location = connectionPin(lcp, parentCoordinates, mapLcps.filter((item) => item.oltId === lcp.oltId).indexOf(lcp), mapLcps.filter((item) => item.oltId === lcp.oltId).length, 35);
            makeMarker(lcp, 'lcp', location.coordinates, [
            'OLT: ' + (lcp.oltName || 'Unassigned'),
            'Slot / OLT port: ' + [lcp.slot, lcp.port].join(' / '),
            'NAPs: ' + lcp.napCount + ' / ' + lcp.maxNaps,
            'Subscribers: ' + lcp.subscriberCount,
            'Status: ' + displayStatus(lcp.status),
            location.approximate ? 'Approximate connection pin; no separate coordinates are recorded' : 'Coordinates: ' + location.coordinates.map((value) => value.toFixed(6)).join(', '),
            lcp.address || '',
            ].filter(Boolean).join('\n'));
        });
        mapNaps.forEach((nap) => {
            const parent = lcpsById.get(nap.lcpId);
            const parentCoordinates = markerCoordinates.get('lcp:' + nap.lcpId);
            if (!parent || !parentCoordinates) return;
            const siblings = mapNaps.filter((item) => item.lcpId === nap.lcpId);
            const location = connectionPin(nap, parentCoordinates, siblings.indexOf(nap), siblings.length, 18);
            makeMarker(nap, 'nap', location.coordinates, [
            'LCP: ' + (nap.lcpName || 'Unassigned'),
            'OLT: ' + (nap.oltName || 'Unassigned'),
            'LCP port: ' + nap.lcpPort,
            'Subscribers: ' + nap.subscriberCount + ' / ' + nap.capacity,
            'Status: ' + displayStatus(nap.status),
            location.approximate ? 'Approximate connection pin; no separate coordinates are recorded' : 'Coordinates: ' + location.coordinates.map((value) => value.toFixed(6)).join(', '),
            nap.address || '',
            ].filter(Boolean).join('\n'));
        });

        function showConnections(record, type, parentCoordinates) {
            connectionLayer.clearLayers();
            let children = [];
            let lineColor = '#3978f6';

            if (type === 'olt') {
                children = mapLcps.filter((lcp) => lcp.oltId === record.id).map((lcp) => ({
                    name: lcp.name,
                    coordinates: markerCoordinates.get('lcp:' + lcp.id),
                }));
            } else if (type === 'lcp') {
                lineColor = '#13a67b';
                children = mapNaps.filter((nap) => nap.lcpId === record.id).map((nap) => ({
                    name: nap.name,
                    coordinates: markerCoordinates.get('nap:' + nap.id),
                }));
            } else if (type === 'nap') {
                lineColor = '#e49a27';
                children = (record.subscribers || []).map((subscriber, index, subscribers) => {
                    const pin = connectionPin(subscriber, parentCoordinates, index, subscribers.length, 9);

                    return {
                        name: subscriber.name,
                        port: subscriber.port,
                        status: subscriber.status,
                        coordinates: pin.coordinates,
                        approximate: pin.approximate,
                    };
                });
            }

            children.filter((child) => child.coordinates).forEach((child) => {
                L.polyline([parentCoordinates, child.coordinates], {
                    color: lineColor,
                    weight: 2.5,
                    opacity: 0.85,
                    dashArray: child.approximate ? '5 5' : null,
                }).addTo(connectionLayer);

                if (type === 'nap') {
                    L.circleMarker(child.coordinates, {
                        radius: 6,
                        color: lineColor,
                        weight: 2,
                        fillColor: '#fff',
                        fillOpacity: 1,
                    }).addTo(connectionLayer).bindTooltip(
                        child.name + ' · Port ' + (child.port ?? 'unassigned') + (child.approximate ? ' · Approximate connection pin' : ''),
                        { direction: 'top', sticky: true },
                    );
                }
            });

            connectionLayer.bringToFront();
            showMessage(children.length ? `${children.length} connected ${type === 'olt' ? 'LCPs' : type === 'lcp' ? 'NAPs' : 'subscribers'} shown` : `No connected records for ${record.name}`);
        }
        let selectedCoordinates = defaultCenter;
        let selectedLocationLabel = 'Zamboanga City';
        let selectedLocationMarker = null;
        const nearbyCircle = L.circle(defaultCenter, { radius: 200, color: '#d59b31', weight: 1.5, dashArray: '5 5', fillColor: '#efc86d', fillOpacity: 0.12 }).addTo(map);
        let clickMode = false;
        let measureMode = false;
        let measurePoints = [];
        let measurement = null;
        let messageTimer;

        function showMessage(message) {
            messageElement.textContent = message;
            messageElement.classList.add('visible');
            window.clearTimeout(messageTimer);
            messageTimer = window.setTimeout(() => messageElement.classList.remove('visible'), 3200);
        }

        function distanceMeters(from, to) {
            const radians = (degrees) => degrees * Math.PI / 180;
            const earthRadius = 6371000;
            const latitudeDelta = radians(to[0] - from[0]);
            const longitudeDelta = radians(to[1] - from[1]);
            const a = Math.sin(latitudeDelta / 2) ** 2
                + Math.cos(radians(from[0])) * Math.cos(radians(to[0])) * Math.sin(longitudeDelta / 2) ** 2;

            return earthRadius * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }

        function addLocationRecord(container, name, rows) {
            const article = document.createElement('article');
            article.className = 'location-record';
            const title = document.createElement('h4');
            title.textContent = name;
            article.append(title);

            rows.forEach(([label, value, status = false]) => {
                if (value === null || value === undefined || value === '') return;
                const row = document.createElement('p');
                if (status) row.className = 'record-status' + (value.toLowerCase() === 'inactive' ? ' inactive' : '');
                row.textContent = label + ': ' + value;
                article.append(row);
            });

            container.append(article);
        }

        function renderLocationGroup(containerId, countId, records, renderRecord, emptyMessage) {
            const container = document.getElementById(containerId);
            container.replaceChildren();
            document.getElementById(countId).textContent = String(records.length);

            if (records.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'location-empty';
                empty.textContent = emptyMessage;
                container.append(empty);
                return;
            }

            records.forEach((record) => renderRecord(container, record));
        }

        function renderLocationResults(coordinates, locationLabel) {
            const radius = Number(radiusSelect.value);
            const nearbyLcps = mapLcps
                .map((lcp) => ({ record: lcp, coords: lcpMapLocation(lcp).coordinates }))
                .filter((item) => item.coords && distanceMeters(coordinates, item.coords) <= radius)
                .map((item) => ({ ...item, distance: Math.round(distanceMeters(coordinates, item.coords)), relation: 'Within radius' }));
            const nearbyNaps = mapNaps
                .map((nap) => ({ record: nap, coords: napMapLocation(nap).coordinates }))
                .filter((item) => item.coords && distanceMeters(coordinates, item.coords) <= radius)
                .map((item) => ({ ...item, distance: Math.round(distanceMeters(coordinates, item.coords)) }));

            const lcpResults = new Map(nearbyLcps.map((item) => [item.record.id, item]));
            nearbyNaps.forEach((item) => {
                const parentLcp = lcpsById.get(item.record.lcpId);
                if (!parentLcp || lcpResults.has(parentLcp.id)) return;
                const parentCoordinates = lcpMapLocation(parentLcp).coordinates;
                lcpResults.set(parentLcp.id, {
                    record: parentLcp,
                    coords: parentCoordinates,
                    distance: parentCoordinates ? Math.round(distanceMeters(coordinates, parentCoordinates)) : null,
                    relation: 'Parent of a nearby NAP',
                });
            });

            const oltReasons = new Map();
            nearbyLcps.forEach((item) => oltReasons.set(item.record.oltId, 'Connected to a nearby LCP'));
            nearbyNaps.forEach((item) => oltReasons.set(item.record.oltId, 'Connected to a nearby NAP'));
            const nearbyOltIds = new Set(oltReasons.keys());
            mapOlts.forEach((olt) => {
                const oltCoordinates = oltMapLocation(olt).coordinates;
                if (oltCoordinates && distanceMeters(coordinates, oltCoordinates) <= radius) {
                    nearbyOltIds.add(olt.id);
                    oltReasons.set(olt.id, 'Estimated position within radius');
                }
            });
            const oltResults = mapOlts.filter((olt) => nearbyOltIds.has(olt.id));
            const lcpResultItems = Array.from(lcpResults.values());
            const summary = document.getElementById('location-summary');
            summary.replaceChildren();
            [
                `${nearbyLcps.length} LCP${nearbyLcps.length === 1 ? '' : 's'} within ${radius} m`,
                `${nearbyNaps.length} NAP${nearbyNaps.length === 1 ? '' : 's'} within ${radius} m`,
                `${oltResults.length} connected OLT${oltResults.length === 1 ? '' : 's'}`,
            ].forEach((text) => {
                const badge = document.createElement('span');
                badge.textContent = text;
                summary.append(badge);
            });

            document.getElementById('selected-location-text').textContent = `${locationLabel} · ${coordinates[0].toFixed(6)}, ${coordinates[1].toFixed(6)} · ${radius} m radius`;
            renderLocationGroup('olt-results', 'olt-result-count', oltResults, (container, olt) => {
                const derivedCoordinates = oltMapLocation(olt).coordinates;
                const distance = derivedCoordinates ? Math.round(distanceMeters(coordinates, derivedCoordinates)) + ' m from estimated position' : oltReasons.get(olt.id);
                addLocationRecord(container, olt.name, [
                    ['Relationship', oltReasons.get(olt.id)],
                    ['Distance', distance],
                    ['IP address', olt.ip || 'Not set'],
                    ['Location', olt.location || 'Not set'],
                    ['Device', [olt.manufacturer, olt.deviceModel].filter(Boolean).join(' ') || 'Custom configuration'],
                    ['Hardware', `${olt.frames} frame(s) · ${olt.slotsPerFrame} slot(s)/frame · ${olt.portsPerSlot} port(s)/slot`],
                    ['Total ports', olt.totalPorts],
                    ['Connected LCPs / NAPs', `${olt.lcpCount} / ${olt.napCount}`],
                    ['Status', displayStatus(olt.status), true],
                ]);
            }, 'No OLT is associated with network points in this radius.');
            renderLocationGroup('lcp-results', 'lcp-result-count', lcpResultItems, (container, item) => {
                const lcp = item.record;
                addLocationRecord(container, lcp.name, [
                    ['Relationship', item.relation],
                    ['Distance', item.distance === null ? 'Coordinates not recorded' : `${item.distance} m`],
                    ['Parent OLT', lcp.oltName || 'Unassigned'],
                    ['OLT IP / location', [lcp.oltIp, lcp.oltLocation].filter(Boolean).join(' · ') || 'Not recorded'],
                    ['Slot / OLT port', `${lcp.slot} / ${lcp.port}`],
                    ['Address', lcp.address || 'Not recorded'],
                    ['Coordinates', item.coords ? `${item.coords[0].toFixed(6)}, ${item.coords[1].toFixed(6)}` : 'Not recorded'],
                    ['NAPs / maximum', `${lcp.napCount} / ${lcp.maxNaps}`],
                    ['Status', displayStatus(lcp.status), true],
                ]);
            }, 'No geolocated LCPs are in this radius.');
            renderLocationGroup('nap-results', 'nap-result-count', nearbyNaps, (container, item) => {
                const nap = item.record;
                addLocationRecord(container, nap.name, [
                    ['Distance', `${item.distance} m`],
                    ['NAP number / LCP port', `${nap.number} / ${nap.lcpPort}`],
                    ['Parent LCP', nap.lcpName || 'Unassigned'],
                    ['Parent OLT', nap.oltName || 'Unassigned'],
                    ['OLT IP / location', [nap.oltIp, nap.oltLocation].filter(Boolean).join(' · ') || 'Not recorded'],
                    ['Address', nap.address || 'Not recorded'],
                    ['Coordinates', `${item.coords[0].toFixed(6)}, ${item.coords[1].toFixed(6)}`],
                    ['Subscribers / capacity', `${nap.subscriberCount} / ${nap.capacity}`],
                    ['Status', displayStatus(nap.status), true],
                ]);
            }, 'No geolocated NAPs are in this radius.');

            const results = document.getElementById('location-results');
            results.hidden = false;
            selectedCoordinates = coordinates;
            nearbyCircle.setLatLng(coordinates);
            nearbyCircle.setRadius(radius);
            if (nearbyToggle.checked && nearbyNaps.checked) nearbyCircle.addTo(map);
            else map.removeLayer(nearbyCircle);
        }

        function selectLocation(coordinates, locationLabel = 'Selected map point') {
            connectionLayer.clearLayers();
            selectedCoordinates = coordinates;
            selectedLocationLabel = locationLabel;
            if (selectedLocationMarker) map.removeLayer(selectedLocationMarker);
            selectedLocationMarker = L.marker(coordinates, { zIndexOffset: 1000 }).addTo(map).bindPopup('Selected location').openPopup();
            document.getElementById('location-query').value = `${coordinates[0].toFixed(6)}, ${coordinates[1].toFixed(6)}`;
            renderLocationResults(coordinates, locationLabel);
        }

        document.querySelectorAll('[data-basemap]').forEach((button) => {
            button.addEventListener('click', () => {
                const newBaseMap = baseMaps[button.dataset.basemap];
                if (!newBaseMap || newBaseMap === activeBaseMap) return;
                map.removeLayer(activeBaseMap);
                activeBaseMap = newBaseMap.addTo(map);
                document.querySelectorAll('[data-basemap]').forEach((item) => {
                    const isActive = item === button;
                    item.classList.toggle('active', isActive);
                    item.setAttribute('aria-pressed', String(isActive));
                });
            });
        });

        document.querySelectorAll('[data-layer]').forEach((checkbox) => {
            checkbox.addEventListener('change', () => {
                const layer = layerGroups[checkbox.dataset.layer];
                if (checkbox.checked) layer.addTo(map);
                else map.removeLayer(layer);
            });
        });

        const nearbyToggle = document.getElementById('nearby-toggle');
        const nearbyNaps = document.getElementById('nearby-naps');
        const radiusSelect = document.getElementById('radius-select');
        const updateNearby = () => {
            const showNearby = nearbyToggle.checked && nearbyNaps.checked;
            if (showNearby) nearbyCircle.addTo(map);
            else map.removeLayer(nearbyCircle);
            nearbyCircle.setLatLng(selectedCoordinates);
            nearbyCircle.setRadius(Number(radiusSelect.value));
            if (!document.getElementById('location-results').hidden) renderLocationResults(selectedCoordinates, selectedLocationLabel);
        };
        nearbyToggle.addEventListener('change', updateNearby);
        nearbyNaps.addEventListener('change', updateNearby);
        radiusSelect.addEventListener('change', updateNearby);

        document.getElementById('place-marker').addEventListener('click', (event) => {
            clickMode = !clickMode;
            measureMode = false;
            document.getElementById('measure-distance').classList.remove('selected');
            document.getElementById('measure-distance').setAttribute('aria-pressed', 'false');
            event.currentTarget.classList.toggle('selected', clickMode);
            event.currentTarget.setAttribute('aria-pressed', String(clickMode));
            map.getContainer().style.cursor = clickMode ? 'crosshair' : '';
            showMessage(clickMode ? 'Click the map to inspect OLT, LCP, and NAP records around that point.' : 'Map click mode turned off.');
        });

        document.getElementById('measure-distance').addEventListener('click', (event) => {
            measureMode = !measureMode;
            clickMode = false;
            document.getElementById('place-marker').classList.remove('selected');
            document.getElementById('place-marker').setAttribute('aria-pressed', 'false');
            event.currentTarget.classList.toggle('selected', measureMode);
            event.currentTarget.setAttribute('aria-pressed', String(measureMode));
            measurePoints = [];
            if (measurement) map.removeLayer(measurement);
            measurement = null;
            map.getContainer().style.cursor = measureMode ? 'crosshair' : '';
            showMessage(measureMode ? 'Select two points on the map to measure distance.' : 'Measure mode turned off.');
        });

        map.on('click', (event) => {
            if (clickMode) {
                const coordinates = [event.latlng.lat, event.latlng.lng];
                selectLocation(coordinates);
                showMessage('Nearby network records updated for the selected point.');
            }
            if (measureMode) {
                measurePoints.push(event.latlng);
                if (measurePoints.length === 2) {
                    measurement = L.polyline(measurePoints, { color: '#3978f6', weight: 3, dashArray: '6 5' }).addTo(map);
                    const meters = map.distance(measurePoints[0], measurePoints[1]);
                    showMessage(meters >= 1000 ? 'Distance: ' + (meters / 1000).toFixed(2) + ' km' : 'Distance: ' + Math.round(meters) + ' m');
                    measurePoints = [];
                }
            }
        });

        document.getElementById('my-location').addEventListener('click', () => {
            if (!navigator.geolocation) {
                showMessage('Location is not available in this browser.');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (position) => map.setView([position.coords.latitude, position.coords.longitude], 13),
                () => showMessage('Could not access your location. Allow location access and try again.'),
                { enableHighAccuracy: true, timeout: 8000 },
            );
        });

        document.getElementById('reset-map').addEventListener('click', () => {
            clickMode = false;
            document.getElementById('place-marker').classList.remove('selected');
            document.getElementById('place-marker').setAttribute('aria-pressed', 'false');
            map.getContainer().style.cursor = '';
            map.setView(defaultCenter, defaultZoom);
            selectedCoordinates = defaultCenter;
            selectedLocationLabel = 'Zamboanga City';
            nearbyCircle.setLatLng(defaultCenter);
            nearbyCircle.setRadius(Number(radiusSelect.value));
            if (selectedLocationMarker) map.removeLayer(selectedLocationMarker);
            selectedLocationMarker = null;
            document.getElementById('location-results').hidden = true;
            document.getElementById('location-query').value = '';
        });
        document.getElementById('reload-map').addEventListener('click', () => {
            map.invalidateSize();
            showMessage('Map view refreshed.');
        });

        document.getElementById('location-form').addEventListener('submit', async (event) => {
            event.preventDefault();
            const input = document.getElementById('location-query');
            const query = input.value.trim();
            const coordinatesMatch = query.match(/^\s*(-?\d+(?:\.\d+)?)\s*[,;]\s*(-?\d+(?:\.\d+)?)\s*$/);

            if (coordinatesMatch) {
                const coordinates = [Number(coordinatesMatch[1]), Number(coordinatesMatch[2])];
                if (coordinates[0] < -90 || coordinates[0] > 90 || coordinates[1] < -180 || coordinates[1] > 180) {
                    showMessage('Enter a latitude from -90 to 90 and longitude from -180 to 180.');
                    return;
                }
                map.setView(coordinates, 15);
                selectLocation(coordinates, 'Coordinates');
                return;
            }

            const submitButton = event.currentTarget.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            showMessage('Searching for that place…');

            try {
                const searchUrl = new URL('https://photon.komoot.io/api/');
                searchUrl.searchParams.set('q', query);
                searchUrl.searchParams.set('limit', '1');
                searchUrl.searchParams.set('lat', String(map.getCenter().lat));
                searchUrl.searchParams.set('lon', String(map.getCenter().lng));
                const response = await fetch(searchUrl, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Place search is unavailable.');
                const result = (await response.json()).features?.[0];
                if (!result) {
                    showMessage('No matching place was found. Try coordinates or click directly on the map.');
                    return;
                }
                const [longitude, latitude] = result.geometry.coordinates;
                const coordinates = [latitude, longitude];
                const placeName = [result.properties.name, result.properties.city, result.properties.state, result.properties.country].filter(Boolean).join(', ');
                map.setView(coordinates, 15);
                selectLocation(coordinates, placeName || 'Searched place');
            } catch (error) {
                showMessage(error.message || 'Place search failed. Use coordinates or click directly on the map.');
            } finally {
                submitButton.disabled = false;
            }
        });

        document.getElementById('map-search').addEventListener('keydown', (event) => {
            if (event.key !== 'Enter') return;
            const query = event.currentTarget.value.trim().toLowerCase();
            if (!query) return;
            const result = markers.find((point) => point.name.toLowerCase().includes(query) || point.detail.toLowerCase().includes(query));
            if (!result) {
                showMessage('No geolocated OLT, LCP, or NAP matches that search.');
                return;
            }
            map.setView(result.coords, 15);
            selectLocation(result.coords, result.record.name);
            result.marker.openPopup();
        });

        const refreshMapSize = () => window.setTimeout(() => map.invalidateSize({ pan: false }), 260);
        window.addEventListener('resize', refreshMapSize);
        if ('ResizeObserver' in window) {
            new ResizeObserver(refreshMapSize).observe(mapElement.parentElement);
        }
        document.querySelector('.sidebar')?.addEventListener('transitionend', refreshMapSize);
        window.setTimeout(() => map.invalidateSize({ pan: false }), 100);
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
        window.setTimeout(() => window.dispatchEvent(new Event('resize')), 260);
    });
    backdrop.addEventListener('click', () => {
        closeMenu();
        window.setTimeout(() => window.dispatchEvent(new Event('resize')), 260);
    });
    document.querySelectorAll('.sidebar .nav a').forEach((link) => link.addEventListener('click', () => {
        closeMenu();
        window.setTimeout(() => window.dispatchEvent(new Event('resize')), 260);
    }));
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });
});
</script>
@include('components.account-menu')

@include('components.view-controls')
</body>
</html>
