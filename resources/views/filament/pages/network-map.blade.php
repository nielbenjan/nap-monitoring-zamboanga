<div class="network-map-page">
    @assets
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @endassets

    <style>
        .network-map-page { display: grid; gap: 1.25rem; padding-block: 1.25rem; }
        .network-map-heading h1 { margin: 0; color: #111827; font-size: 1.65rem; font-weight: 750; letter-spacing: -.025em; }
        .dark .network-map-heading h1 { color: #f9fafb; }
        .network-map-heading p { margin: .2rem 0 0; color: #6b7280; font-size: .9rem; }
        .dark .network-map-heading p { color: #9ca3af; }
        .network-map-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(155px, 1fr)); gap: .75rem; }
        .network-map-stat, .network-map-toolbar, .network-map-frame { border: 1px solid #e5e7eb; border-radius: .8rem; background: #fff; }
        .dark .network-map-stat, .dark .network-map-toolbar, .dark .network-map-frame { border-color: #343840; background: #1b1d22; }
        .network-map-stat { min-height: 5.15rem; padding: .8rem 1rem; }
        .network-map-stat-label { color: #6b7280; font-size: .8rem; font-weight: 600; }
        .dark .network-map-stat-label { color: #a1a1aa; }
        .network-map-stat-value { margin-top: .2rem; color: #111827; font-size: 1.35rem; font-weight: 750; }
        .dark .network-map-stat-value { color: #f3f4f6; }
        .network-map-toolbar { display: grid; gap: .8rem; padding: 1rem; }
        .network-map-controls, .network-map-filters, .network-map-statusline { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; }
        .network-map-toolbar input[type="search"] { min-width: 220px; flex: 1 1 280px; border: 1px solid #d1d5db; border-radius: .55rem; background: transparent; padding: .58rem .75rem; color: inherit; }
        .network-map-button { min-height: 2.55rem; border: 1px solid #d1d5db; border-radius: .55rem; background: #fff; padding: .5rem .8rem; color: #1f2937; font-size: .84rem; font-weight: 600; cursor: pointer; transition: background-color .15s, border-color .15s, transform .15s; }
        .dark .network-map-button { border-color: #454951; background: #24272d; color: #e5e7eb; }
        .network-map-button:hover, .network-map-button[aria-pressed="true"] { border-color: #38bdf8; background: #f0f9ff; color: #0369a1; }
        .dark .network-map-button:hover, .dark .network-map-button[aria-pressed="true"] { border-color: #0284c7; background: rgb(14 165 233 / 16%); color: #bae6fd; }
        .network-map-filter { display: inline-flex; align-items: center; gap: .4rem; border: 1px solid #e5e7eb; border-radius: .55rem; background: #f9fafb; padding: .45rem .65rem; font-size: .82rem; cursor: pointer; }
        .dark .network-map-filter { background: #272a31; }
        .dark .network-map-filter { border-color: #3b3f47; }
        .network-map-filter input { accent-color: #0284c7; }
        .network-map-button:hover { transform: translateY(-1px); }
        .network-map-statusline { justify-content: space-between; color: #6b7280; font-size: .8rem; }
        .dark .network-map-statusline { color: #a1a1aa; }
        .network-map-frame { position: relative; overflow: hidden; background: #e5e7eb; }
        #network-map-canvas { width: 100%; height: min(68vh, 760px); min-height: 430px; z-index: 0; }
        .network-map-legend { display: flex; flex-wrap: wrap; gap: .9rem; align-items: center; padding: .7rem .9rem; border-top: 1px solid #d1d5db; color: #374151; font-size: .78rem; }
        .dark .network-map-legend { border-color: #343840; color: #d1d5db; }
        .network-map-legend-item { display: inline-flex; align-items: center; gap: .4rem; white-space: nowrap; }
        .network-map-legend-icon { display: inline-flex; width: 1rem; height: 1rem; align-items: center; justify-content: center; flex: 0 0 1rem; }
        .network-map-legend-icon svg { display: block; width: 100%; height: 100%; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .network-map-marker { border: 0; background: transparent; }
        .network-map-marker-inner { display: grid; width: 2rem; height: 2rem; place-items: center; border: 2px solid var(--marker-color); border-radius: 50%; background: #fff; color: var(--marker-color); box-shadow: 0 1px 5px rgb(0 0 0 / 35%); }
        .network-map-marker-inner svg { display: block; width: 1.25rem; height: 1.25rem; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .network-map-empty { border: 1px solid #f3d28b; border-radius: .75rem; background: #fffbeb; padding: .8rem 1rem; color: #78350f; font-size: .88rem; }
        .dark .network-map-empty { border-color: #854d0e; background: #422006; color: #fde68a; }
        .network-map-popup { min-width: 190px; color: #111827; font: 13px/1.5 system-ui, sans-serif; }
        .network-map-popup-title { margin-bottom: .25rem; font-size: 15px; font-weight: 700; }
        .network-map-popup-type { display: inline-block; margin-bottom: .35rem; border-radius: 999px; background: #e5e7eb; padding: .1rem .5rem; font-size: 10px; font-weight: 700; }
        .network-map-popup-status { margin-top: .35rem; font-weight: 650; }
        @media (max-width: 640px) { #network-map-canvas { min-height: 360px; height: 58vh; } .network-map-toolbar input[type="search"] { min-width: 100%; } }
    </style>

    <div class="network-map-heading">
        <h1>Network Map</h1>
        <p>View mapped network assets and check nearby NAP coverage.</p>
    </div>

    <div class="network-map-summary">
        <div class="network-map-stat"><div class="network-map-stat-label">Mapped locations</div><div class="network-map-stat-value">{{ number_format($mappedLocationCount) }}</div></div>
        <div class="network-map-stat"><div class="network-map-stat-label">OLTs mapped</div><div class="network-map-stat-value">{{ number_format($oltCount - $unmappedOltCount) }} / {{ number_format($oltCount) }}</div></div>
        <div class="network-map-stat"><div class="network-map-stat-label">LCPs mapped</div><div class="network-map-stat-value">{{ number_format($lcpCount - $unmappedLcpCount) }} / {{ number_format($lcpCount) }}</div></div>
        <div class="network-map-stat"><div class="network-map-stat-label">NAPs mapped</div><div class="network-map-stat-value">{{ number_format($napCount - $unmappedNapCount) }} / {{ number_format($napCount) }}</div></div>
        <div class="network-map-stat"><div class="network-map-stat-label">Subscribers mapped</div><div class="network-map-stat-value">{{ number_format($subscriberCount - $unmappedSubscriberCount) }} / {{ number_format($subscriberCount) }}</div></div>
    </div>

    @if ($unmappedOltCount > 0 || $unmappedLcpCount > 0 || $unmappedNapCount > 0 || $unmappedSubscriberCount > 0)
        <div class="network-map-empty">{{ number_format($unmappedOltCount) }} OLT(s), {{ number_format($unmappedLcpCount) }} LCP(s), {{ number_format($unmappedNapCount) }} NAP(s), and {{ number_format($unmappedSubscriberCount) }} subscriber(s) have no coordinates. Add latitude and longitude in their edit forms to show them on the map.</div>
    @endif

    <div class="network-map-toolbar">
        <div class="network-map-controls">
            <input id="network-map-search" type="search" placeholder="Find an OLT, LCP, NAP, or subscriber" aria-label="Search mapped locations">
            <button class="network-map-button" id="network-map-find" type="button">Find</button>
            <button class="network-map-button" id="network-map-clear" type="button">Clear</button>
            <button class="network-map-button" id="network-map-pick" type="button" aria-pressed="false">Click on map</button>
            <button class="network-map-button" id="network-map-measure" type="button" aria-pressed="false">Measure</button>
            <button class="network-map-button" id="network-map-location" type="button">My Location</button>
            <button class="network-map-button" id="network-map-nearby" type="button" aria-pressed="false">Nearby · 200 m</button>
        </div>
        <div class="network-map-filters">
            <label class="network-map-filter"><input type="checkbox" data-map-filter="OLT" checked> OLTs ({{ number_format($oltCount) }})</label>
            <label class="network-map-filter"><input type="checkbox" data-map-filter="LCP" checked> LCPs ({{ number_format($lcpCount) }})</label>
            <label class="network-map-filter"><input type="checkbox" data-map-filter="NAP" checked> NAPs ({{ number_format($napCount) }})</label>
            <label class="network-map-filter"><input type="checkbox" data-map-filter="Subscriber" checked> Subscribers ({{ number_format($subscriberCount) }})</label>
        </div>
        <div class="network-map-statusline"><span id="network-map-message">Select a marker to view its details.</span><span id="network-map-measure-result"></span></div>
    </div>

    <div class="network-map-frame">
        <div id="network-map-canvas" aria-label="Map of network locations"></div>
        <div class="network-map-legend">
            <span class="network-map-legend-item">Status:</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#22c55e"><svg viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7.5"/><path d="m6.5 10 2.3 2.3 4.8-5"/></svg></span>Active</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#ef4444"><svg viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7.5"/><path d="m7 7 6 6m0-6-6 6"/></svg></span>Inactive</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#6b7280"><svg viewBox="0 0 20 20" fill="none"><path d="M7 3v5m6-5v5M5 8h10v2a5 5 0 0 1-5 5v2m0-2v2"/></svg></span>Disc</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#eab308"><svg viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7.5"/><path d="M8 7v6m4-6v6"/></svg></span>Sus</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#2563eb"><svg viewBox="0 0 20 20" fill="currentColor" stroke="none"><path d="M4 2.5 16.5 11l-5.8.8-3 5.2L4 2.5Z"/></svg></span>Click</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#06b6d4"><svg viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="7.5"/><circle cx="10" cy="10" r="3.5"/><circle cx="10" cy="10" r=".7" fill="currentColor"/></svg></span>200 m</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#f59e0b"><svg viewBox="0 0 20 20" fill="none"><path d="M16 8.2c0 4.2-6 9.3-6 9.3S4 12.4 4 8.2a6 6 0 1 1 12 0Z"/><circle cx="10" cy="8" r="2"/></svg></span>Nearby</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#168653"><svg viewBox="0 0 20 20" fill="none"><path d="M3 15.5h14M5 13V9m3 4V6m3 7V9m3 4V4m3 9v-2"/></svg></span>Measure</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#168653"><svg viewBox="0 0 20 20" fill="none"><path d="m4 10 4 4 8-8"/><circle cx="10" cy="10" r="8"/></svg></span>Available</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#eab308"><svg viewBox="0 0 20 20" fill="none"><path d="M3 15a7 7 0 1 1 14 0"/><path d="m10 11 3-4M5 15h10"/></svg></span>Almost Full</span>
            <span class="network-map-legend-item"><span class="network-map-legend-icon" style="color:#dc2626"><svg viewBox="0 0 20 20" fill="none"><rect x="2.5" y="2.5" width="15" height="15" rx="3"/><path d="m7 7 6 6m0-6-6 6"/></svg></span>FULL</span>
            <span>Street map © OpenStreetMap contributors.</span>
        </div>
    </div>

    @script
        <script>
            const mapElement = document.getElementById('network-map-canvas');
            const locations = @js($locations);

            if (mapElement && window.L && !mapElement.dataset.initialized) {
                mapElement.dataset.initialized = 'true';
                const map = L.map(mapElement, { scrollWheelZoom: true }).setView([6.9214, 122.0790], 12);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>',
                }).addTo(map);

                const layers = { OLT: L.layerGroup().addTo(map), LCP: L.layerGroup().addTo(map), NAP: L.layerGroup().addTo(map), Subscriber: L.layerGroup().addTo(map) };
                const connectionLayer = L.layerGroup().addTo(map);
                const markers = [];
                const selected = { pick: false, measure: false, nearby: false };
                let temporaryLayers = [];
                let measurePoints = [];
                let measureLine = null;

                const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[character]);
                const markerAppearances = {
                    ACTIVE: { color: '#22c55e', icon: '<circle cx="10" cy="10" r="7.5"/><path d="m6.5 10 2.3 2.3 4.8-5"/>' },
                    INACTIVE: { color: '#ef4444', icon: '<circle cx="10" cy="10" r="7.5"/><path d="m7 7 6 6m0-6-6 6"/>' },
                    DISCONNECTED: { color: '#6b7280', icon: '<path d="M7 3v5m6-5v5M5 8h10v2a5 5 0 0 1-5 5v2m0-2v2"/>' },
                    SUSPENDED: { color: '#eab308', icon: '<circle cx="10" cy="10" r="7.5"/><path d="M8 7v6m4-6v6"/>' },
                    AVAILABLE: { color: '#168653', icon: '<circle cx="10" cy="10" r="7.5"/><path d="m6.5 10 2.3 2.3 4.8-5"/>' },
                    ALMOST_FULL: { color: '#eab308', icon: '<path d="M3 15a7 7 0 1 1 14 0M10 11l3-4M5 15h10"/>' },
                    FULL: { color: '#dc2626', icon: '<rect x="2.5" y="2.5" width="15" height="15" rx="3"/><path d="m7 7 6 6m0-6-6 6"/>' },
                };
                const markerAppearance = (location) => {
                    if (location.type === 'NAP' && String(location.status).toUpperCase() === 'ACTIVE') {
                        return markerAppearances[location.capacityFull ? 'FULL' : location.capacityNearFull ? 'ALMOST_FULL' : 'AVAILABLE'];
                    }

                    return markerAppearances[String(location.status ?? '').toUpperCase()] ?? markerAppearances.DISCONNECTED;
                };
                const controls = {
                    search: document.getElementById('network-map-search'), message: document.getElementById('network-map-message'), result: document.getElementById('network-map-measure-result'),
                    pick: document.getElementById('network-map-pick'), measure: document.getElementById('network-map-measure'), nearby: document.getElementById('network-map-nearby'),
                };

                for (const location of locations) {
                    if (!Number.isFinite(location.latitude) || !Number.isFinite(location.longitude)) continue;

                    const appearance = markerAppearance(location);
                    const color = appearance.color;
                    const icon = L.divIcon({
                        className: 'network-map-marker',
                        html: `<span class="network-map-marker-inner" style="--marker-color:${color}"><svg viewBox="0 0 20 20" aria-hidden="true">${appearance.icon}</svg></span>`,
                        iconSize: [32, 32],
                        iconAnchor: [16, 16],
                        popupAnchor: [0, -16],
                    });
                    const marker = L.marker([location.latitude, location.longitude], { icon });
                    marker.locationData = location;
                    marker.bindPopup(`<div class="network-map-popup"><span class="network-map-popup-type">${escapeHtml(location.type)}</span><div class="network-map-popup-title">${escapeHtml(location.name)}</div><div><strong>Parent:</strong> ${escapeHtml(location.parent ?? 'Network root')}</div><div>${escapeHtml(location.detail)}</div><div><strong>Address:</strong> ${escapeHtml(location.address)}</div><div><strong>Capacity:</strong> ${escapeHtml(location.capacity)}</div><div><strong>Connected records:</strong> ${escapeHtml(location.connections)}</div><div class="network-map-popup-status" style="color:${color}">${escapeHtml(location.status)}</div><small>Click marker to show connected network links.</small></div>`);
                    marker.on('click', () => showConnections(marker));
                    marker.bindTooltip(escapeHtml(location.name));
                    layers[location.type].addLayer(marker);
                    markers.push(marker);
                }

                const markersById = new Map(markers.map((marker) => [marker.locationData.id, marker]));
                const locationsById = new Map(locations.map((location) => [location.id, location]));
                const showConnections = (rootMarker) => {
                    connectionLayer.clearLayers();
                    const queue = [rootMarker.locationData.id];
                    const visited = new Set(queue);
                    let connectedCount = 0;

                    while (queue.length) {
                        const parentId = queue.shift();
                        const parentLocation = locationsById.get(parentId);
                        const parentMarker = markersById.get(parentId);
                        const children = locations.filter((location) => location.parentId === parentId);

                        for (const childLocation of children) {
                            if (visited.has(childLocation.id)) continue;
                            visited.add(childLocation.id);
                            queue.push(childLocation.id);
                            connectedCount++;

                            const childMarker = markersById.get(childLocation.id);
                            if (!parentMarker || !childMarker) continue;

                            const color = childLocation.type === 'LCP' ? '#16a34a' : childLocation.type === 'NAP' ? '#d97706' : '#2563eb';
                            L.polyline([parentMarker.getLatLng(), childMarker.getLatLng()], { color, weight: 3, opacity: .85 })
                                .addTo(connectionLayer);
                        }
                    }

                    controls.message.textContent = connectedCount
                        ? `${rootMarker.locationData.name}: found ${connectedCount} connected record(s); lines appear where both ends have coordinates.`
                        : `${rootMarker.locationData.name}: no child records are connected.`;
                };
                const clearTemporary = () => { temporaryLayers.forEach((layer) => map.removeLayer(layer)); temporaryLayers = []; };
                const setMode = (mode) => {
                    if (mode !== 'pick') selected.pick = false;
                    if (mode !== 'measure') { selected.measure = false; measurePoints = []; measureLine = null; controls.result.textContent = ''; }
                    controls.pick.setAttribute('aria-pressed', String(selected.pick));
                    controls.measure.setAttribute('aria-pressed', String(selected.measure));
                };
                const findLocation = () => {
                    const term = controls.search.value.trim().toLocaleLowerCase();
                    if (!term) { controls.message.textContent = 'Enter a name or account number to search.'; return; }
                    const found = markers.find((marker) => Object.values(marker.locationData).some((value) => String(value ?? '').toLocaleLowerCase().includes(term)));
                    if (!found) { controls.message.textContent = 'No matching mapped location found.'; return; }
                    if (!map.hasLayer(layers[found.locationData.type])) document.querySelector(`[data-map-filter="${found.locationData.type}"]`).checked = true, map.addLayer(layers[found.locationData.type]);
                    map.setView(found.getLatLng(), Math.max(map.getZoom(), 16));
                    found.openPopup();
                    controls.message.textContent = `Found ${found.locationData.type}: ${found.locationData.name}`;
                };

                document.getElementById('network-map-find').addEventListener('click', findLocation);
                controls.search.addEventListener('keydown', (event) => { if (event.key === 'Enter') findLocation(); });
                document.getElementById('network-map-clear').addEventListener('click', () => {
                    controls.search.value = ''; controls.message.textContent = 'Select a marker to view its details.'; controls.result.textContent = '';
                    clearTemporary(); setMode(null); selected.nearby = false; controls.nearby.setAttribute('aria-pressed', 'false');
                });
                document.querySelectorAll('[data-map-filter]').forEach((checkbox) => checkbox.addEventListener('change', () => {
                    const layer = layers[checkbox.dataset.mapFilter];
                    checkbox.checked ? map.addLayer(layer) : map.removeLayer(layer);
                }));
                controls.pick.addEventListener('click', () => {
                    selected.nearby = false; controls.nearby.setAttribute('aria-pressed', 'false');
                    selected.pick = !selected.pick; setMode(selected.pick ? 'pick' : null);
                    controls.message.textContent = selected.pick ? 'Click the map to read coordinates.' : 'Coordinate picking stopped.';
                });
                controls.measure.addEventListener('click', () => {
                    selected.nearby = false; controls.nearby.setAttribute('aria-pressed', 'false');
                    selected.measure = !selected.measure; setMode(selected.measure ? 'measure' : null);
                    controls.message.textContent = selected.measure ? 'Click two points on the map to measure distance.' : 'Measurement stopped.';
                });
                controls.nearby.addEventListener('click', () => {
                    selected.pick = false; selected.measure = false; measurePoints = []; controls.result.textContent = '';
                    controls.pick.setAttribute('aria-pressed', 'false'); controls.measure.setAttribute('aria-pressed', 'false');
                    selected.nearby = !selected.nearby; controls.nearby.setAttribute('aria-pressed', String(selected.nearby));
                    controls.message.textContent = selected.nearby ? 'Click the map to check for NAPs within 200 m.' : 'Nearby check stopped.';
                });
                document.getElementById('network-map-location').addEventListener('click', () => {
                    if (!navigator.geolocation) { controls.message.textContent = 'This browser does not provide location access.'; return; }
                    controls.message.textContent = 'Getting your location…';
                    navigator.geolocation.getCurrentPosition(({ coords }) => {
                        const point = L.latLng(coords.latitude, coords.longitude);
                        map.setView(point, 16);
                        const marker = L.circleMarker(point, { radius: 8, color: '#fff', weight: 2, fillColor: '#06b6d4', fillOpacity: 1 }).bindPopup('Your current location').addTo(map).openPopup();
                        temporaryLayers.push(marker); controls.message.textContent = 'Showing your current browser location.';
                    }, () => { controls.message.textContent = 'Could not get your location. Check browser location permission.'; }, { enableHighAccuracy: true, timeout: 10000 });
                });

                map.on('click', async (event) => {
                    const point = event.latlng;
                    if (selected.pick) {
                        const text = `${point.lat.toFixed(7)}, ${point.lng.toFixed(7)}`;
                        const marker = L.marker(point).bindPopup(`Coordinates: ${escapeHtml(text)}<br><button type="button" class="map-copy-coordinates">Copy coordinates</button>`).addTo(map).openPopup();
                        marker.on('popupopen', () => marker.getPopup().getElement().querySelector('.map-copy-coordinates')?.addEventListener('click', async () => {
                            try { await navigator.clipboard.writeText(text); controls.message.textContent = `Copied coordinates: ${text}`; }
                            catch { controls.message.textContent = `Coordinates: ${text}`; }
                        }));
                        temporaryLayers.push(marker); controls.message.textContent = `Selected ${text}`;
                        return;
                    }
                    if (selected.measure) {
                        measurePoints.push(point);
                        const dot = L.circleMarker(point, { radius: 5, color: '#fff', fillColor: '#2563eb', fillOpacity: 1 }).addTo(map);
                        temporaryLayers.push(dot);
                        if (measurePoints.length === 2) {
                            measureLine = L.polyline(measurePoints, { color: '#168653', weight: 3, dashArray: '7 6' }).addTo(map);
                            temporaryLayers.push(measureLine);
                            const meters = measurePoints[0].distanceTo(measurePoints[1]);
                            controls.result.textContent = meters >= 1000 ? `${(meters / 1000).toFixed(2)} km` : `${Math.round(meters)} m`;
                            controls.message.textContent = 'Distance measured in a straight line.';
                        } else controls.message.textContent = 'First point selected; click the second point.';
                        return;
                    }
                    if (selected.nearby) {
                        clearTemporary();
                        const circle = L.circle(point, { radius: 200, color: '#06b6d4', fillColor: '#06b6d4', fillOpacity: .12 }).addTo(map);
                        temporaryLayers.push(circle);
                        const nearbyNaps = locations.filter((item) => item.type === 'NAP' && point.distanceTo(L.latLng(item.latitude, item.longitude)) <= 200);
                        controls.message.textContent = `${nearbyNaps.length} NAP(s) within 200 m.`;
                        return;
                    }
                });

                const visibleMarkers = markers.filter((marker) => map.hasLayer(layers[marker.locationData.type]));
                if (visibleMarkers.length === 1) map.setView(visibleMarkers[0].getLatLng(), 15);
                else if (visibleMarkers.length > 1) map.fitBounds(L.featureGroup(visibleMarkers).getBounds().pad(.15), { maxZoom: 15 });
                setTimeout(() => map.invalidateSize(), 100);
            }
        </script>
    @endscript
</div>
