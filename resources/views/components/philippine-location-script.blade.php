@once
    <script>
        (() => {
            const provincesByRegion = @json(config('ph_locations'));

            document.querySelectorAll('[data-ph-location-fields]').forEach((fields) => {
                const region = fields.querySelector('[data-ph-region]');
                const province = fields.querySelector('[data-ph-province]');

                if (!region || !province) {
                    return;
                }

                const renderProvinces = (selectedProvince = '') => {
                    const provinces = provincesByRegion[region.value] || [];
                    province.replaceChildren(new Option(provinces.length ? 'Select a province' : 'No provinces available', ''));
                    provinces.forEach((name) => province.add(new Option(name, name)));
                    province.disabled = provinces.length === 0 || region.disabled;
                    province.value = provinces.includes(selectedProvince) ? selectedProvince : '';
                };

                const selectedProvince = province.dataset.selectedProvince || province.value;
                renderProvinces(selectedProvince);
                region.addEventListener('change', () => renderProvinces());
            });
        })();
    </script>
@endonce
