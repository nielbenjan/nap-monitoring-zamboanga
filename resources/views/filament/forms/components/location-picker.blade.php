@assets
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endassets

@php
    $locationPickerStatePrefix = str($field->getStatePath())->beforeLast('.');
@endphp

<div
    class="nap-location-picker"
    data-location-picker
    data-search-url="{{ route('location-lookup.search') }}"
    data-reverse-url="{{ route('location-lookup.reverse') }}"
    data-address-path="{{ $locationPickerStatePrefix }}.{{ $locationPickerAddressField }}"
    data-latitude-path="{{ $locationPickerStatePrefix }}.latitude"
    data-longitude-path="{{ $locationPickerStatePrefix }}.longitude"
    data-address="{{ $locationPickerAddress ?? '' }}"
    data-latitude="{{ $locationPickerLatitude ?? '' }}"
    data-longitude="{{ $locationPickerLongitude ?? '' }}"
>
    <div class="nap-location-picker-controls">
        <label class="nap-location-picker-search-label" for="{{ $field->getId() }}-search">Search address</label>
        <div class="nap-location-picker-search-row">
            <input id="{{ $field->getId() }}-search" type="search" maxlength="160" placeholder="Enter an address, then select Search" value="{{ $locationPickerAddress ?? '' }}" data-location-search-input>
            <button type="button" data-location-search-button>Search</button>
        </div>
        <div class="nap-location-picker-results" data-location-search-results aria-live="polite"></div>
        <p class="nap-location-picker-status" data-location-status>Search for an address or click the map to set this location.</p>
    </div>
    <div class="nap-location-picker-map" data-location-map aria-label="Choose a network location on the map"></div>
    <p class="nap-location-picker-attribution">Map data © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noreferrer">OpenStreetMap contributors</a>.</p>
</div>

<style>
    .nap-location-picker { display: grid; gap: .65rem; }
    .nap-location-picker-controls { display: grid; gap: .45rem; }
    .nap-location-picker-search-label { color: #374151; font-size: .875rem; font-weight: 600; }
    .dark .nap-location-picker-search-label { color: #e5e7eb; }
    .nap-location-picker-search-row { display: flex; flex-wrap: wrap; gap: .5rem; }
    .nap-location-picker-search-row input { min-width: 14rem; flex: 1 1 18rem; border: 1px solid #d1d5db; border-radius: .5rem; background: #fff; padding: .625rem .75rem; color: #111827; }
    .dark .nap-location-picker-search-row input { border-color: #4b5563; background: #1f2937; color: #f9fafb; }
    .nap-location-picker-search-row button, .nap-location-picker-result { border: 1px solid #d1d5db; border-radius: .5rem; background: #f9fafb; padding: .55rem .8rem; color: #111827; font-size: .875rem; font-weight: 600; cursor: pointer; }
    .dark .nap-location-picker-search-row button, .dark .nap-location-picker-result { border-color: #4b5563; background: #272a31; color: #e5e7eb; }
    .nap-location-picker-search-row button:hover, .nap-location-picker-result:hover { border-color: #0ea5e9; }
    .nap-location-picker-results { display: grid; gap: .35rem; }
    .nap-location-picker-result { text-align: left; font-weight: 400; }
    .nap-location-picker-status, .nap-location-picker-attribution { margin: 0; color: #6b7280; font-size: .75rem; }
    .dark .nap-location-picker-status, .dark .nap-location-picker-attribution { color: #9ca3af; }
    .nap-location-picker-map { z-index: 0; width: 100%; height: 20rem; overflow: hidden; border: 1px solid #d1d5db; border-radius: .65rem; background: #e5e7eb; }
    .dark .nap-location-picker-map { border-color: #4b5563; }
</style>

@script
    <script>
        (() => {
            const initializeLocationPickers = (root = document) => {
                root.querySelectorAll('[data-location-picker]:not([data-initialized])').forEach((picker) => {
                    if (!window.L) {
                        window.setTimeout(() => initializeLocationPickers(picker), 250);
                        return;
                    }

                    picker.dataset.initialized = 'true';
                    const mapElement = picker.querySelector('[data-location-map]');
                    const status = picker.querySelector('[data-location-status]');
                    const searchInput = picker.querySelector('[data-location-search-input]');
                    const searchButton = picker.querySelector('[data-location-search-button]');
                    const resultsElement = picker.querySelector('[data-location-search-results]');
                    const componentRoot = picker.closest('[wire\\:id]');
                    const componentId = componentRoot?.getAttribute('wire:id');
                    const component = componentId ? window.Livewire?.find(componentId) : null;
                    const initialLatitude = Number.parseFloat(picker.dataset.latitude);
                    const initialLongitude = Number.parseFloat(picker.dataset.longitude);
                    const initialPoint = Number.isFinite(initialLatitude) && Number.isFinite(initialLongitude)
                        ? [initialLatitude, initialLongitude]
                        : [6.9214, 122.0790];
                    const map = L.map(mapElement, { scrollWheelZoom: true }).setView(initialPoint, Number.isFinite(initialLatitude) ? 16 : 12);
                    const markerLayer = L.layerGroup().addTo(map);
                    let lastLookupAt = 0;

                    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>',
                    }).addTo(map);

                    const setFormValue = (path, value) => component?.set(path, value, false);
                    const placeMarker = (latitude, longitude) => {
                        markerLayer.clearLayers();
                        L.marker([latitude, longitude]).addTo(markerLayer);
                    };
                    const setLocation = (latitude, longitude, address = null) => {
                        const roundedLatitude = Number(latitude).toFixed(8);
                        const roundedLongitude = Number(longitude).toFixed(8);
                        setFormValue(picker.dataset.latitudePath, roundedLatitude);
                        setFormValue(picker.dataset.longitudePath, roundedLongitude);
                        picker.dataset.latitude = roundedLatitude;
                        picker.dataset.longitude = roundedLongitude;
                        placeMarker(Number(roundedLatitude), Number(roundedLongitude));

                        if (address) {
                            setFormValue(picker.dataset.addressPath, address);
                            picker.dataset.address = address;
                            searchInput.value = address;
                        }
                    };
                    const requestLookup = async (url, parameters) => {
                        const waitForRateLimit = Math.max(0, 1100 - (Date.now() - lastLookupAt));

                        if (waitForRateLimit > 0) {
                            await new Promise((resolve) => window.setTimeout(resolve, waitForRateLimit));
                        }

                        lastLookupAt = Date.now();
                        const response = await fetch(`${url}?${new URLSearchParams(parameters)}`, {
                            headers: { Accept: 'application/json' },
                            credentials: 'same-origin',
                        });
                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(data.message ?? 'Address lookup failed.');
                        }

                        return data;
                    };

                    if (Number.isFinite(initialLatitude) && Number.isFinite(initialLongitude)) {
                        placeMarker(initialLatitude, initialLongitude);
                    }

                    map.on('click', async ({ latlng }) => {
                        setLocation(latlng.lat, latlng.lng);
                        status.textContent = 'Location selected. Looking up the nearest address…';

                        try {
                            const result = await requestLookup(picker.dataset.reverseUrl, {
                                latitude: latlng.lat,
                                longitude: latlng.lng,
                            });
                            setLocation(latlng.lat, latlng.lng, result.address);
                            status.textContent = 'Coordinates and address updated from the selected map point.';
                        } catch (error) {
                            status.textContent = `${error.message} Coordinates were saved; enter the address manually if needed.`;
                        }
                    });

                    searchButton.addEventListener('click', async () => {
                        const query = searchInput.value.trim();

                        if (query.length < 3) {
                            status.textContent = 'Enter at least 3 characters to search for an address.';
                            return;
                        }

                        resultsElement.replaceChildren();
                        status.textContent = 'Searching for the address…';

                        try {
                            const results = await requestLookup(picker.dataset.searchUrl, { query });

                            if (results.length === 0) {
                                status.textContent = 'No matching address was found.';
                                return;
                            }

                            results.forEach((result) => {
                                const button = document.createElement('button');
                                button.type = 'button';
                                button.className = 'nap-location-picker-result';
                                button.textContent = result.label;
                                button.addEventListener('click', () => {
                                    const latitude = Number(result.latitude);
                                    const longitude = Number(result.longitude);
                                    setLocation(latitude, longitude, result.label);
                                    map.setView([latitude, longitude], 16);
                                    status.textContent = 'Address selected and location updated.';
                                    resultsElement.replaceChildren();
                                });
                                resultsElement.append(button);
                            });

                            status.textContent = 'Select a result to update the address and map location.';
                        } catch (error) {
                            status.textContent = error.message;
                        }
                    });

                    searchInput.addEventListener('keydown', (event) => {
                        if (event.key === 'Enter') {
                            event.preventDefault();
                            searchButton.click();
                        }
                    });

                    window.setTimeout(() => map.invalidateSize(), 100);
                });
            };

            initializeLocationPickers();
            new MutationObserver(() => initializeLocationPickers()).observe(document.body, { childList: true, subtree: true });
        })();
    </script>
@endscript
