document.addEventListener('DOMContentLoaded', () => {
    const regionSelect = document.getElementById('region_id');
    const zoneSelect = document.getElementById('zone_id');
    const districtSelect = document.getElementById('district_id');
    const kebeleSelect = document.getElementById('kebele_id');

    if (!regionSelect) return;

    async function fetchJson(url) {
        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
        return res.json();
    }

    function populate(select, items, placeholder, selectedId = '') {
        select.innerHTML = `<option value="">${placeholder}</option>`;
        items.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.name;
            if (selectedId && String(item.id) === String(selectedId)) {
                opt.selected = true;
            }
            select.appendChild(opt);
        });
    }

    async function loadZones(selectedZoneId = '') {
        if (!zoneSelect) return;
        zoneSelect.innerHTML = '<option value="">Select Zone</option>';
        if (districtSelect) districtSelect.innerHTML = '<option value="">Select District</option>';
        if (kebeleSelect) kebeleSelect.innerHTML = '<option value="">Select Kebele</option>';
        if (!regionSelect.value) return;
        const zones = await fetchJson(`/geography/regions/${regionSelect.value}/zones`);
        const zoneId = selectedZoneId || zoneSelect.dataset.selected || '';
        populate(zoneSelect, zones, 'Select Zone', zoneId);
    }

    async function loadDistricts(selectedDistrictId = '') {
        if (!districtSelect || !zoneSelect) return;
        districtSelect.innerHTML = '<option value="">Select District</option>';
        if (kebeleSelect) kebeleSelect.innerHTML = '<option value="">Select Kebele</option>';
        if (!zoneSelect.value) return;
        const districts = await fetchJson(`/geography/zones/${zoneSelect.value}/districts`);
        const districtId = selectedDistrictId || districtSelect.dataset.selected || '';
        populate(districtSelect, districts, 'Select District', districtId);
    }

    async function loadKebeles() {
        if (!kebeleSelect || !districtSelect?.value) return;
        const kebeles = await fetchJson(`/geography/districts/${districtSelect.value}/kebeles`);
        populate(kebeleSelect, kebeles, 'Select Kebele (Optional)', kebeleSelect.dataset.selected || '');
    }

    regionSelect.addEventListener('change', async () => {
        if (zoneSelect) zoneSelect.dataset.selected = '';
        if (districtSelect) districtSelect.dataset.selected = '';
        await loadZones();
    });

    zoneSelect?.addEventListener('change', async () => {
        if (districtSelect) districtSelect.dataset.selected = '';
        await loadDistricts();
    });

    districtSelect?.addEventListener('change', loadKebeles);

    (async () => {
        if (regionSelect.value) {
            await loadZones();
            if (zoneSelect?.value) {
                await loadDistricts();
                if (districtSelect?.value) {
                    await loadKebeles();
                }
            }
        }
    })();
});
