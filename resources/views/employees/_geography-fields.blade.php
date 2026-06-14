@php
    $regionId = old('region_id', $employee?->region_id ?? ($filters['region_id'] ?? ''));
    $zoneId = old('zone_id', $employee?->zone_id ?? ($filters['zone_id'] ?? ''));
    $districtId = old('district_id', $employee?->district_id ?? ($filters['district_id'] ?? ''));
    $selectClass = ($small ?? false) ? 'form-select form-select-sm' : 'form-select';
    $regionLabel = $regionLabel ?? 'Region';
    $zoneLabel = $zoneLabel ?? 'Zone';
    $districtLabel = $districtLabel ?? 'Area';
    $required = $required ?? false;
@endphp
<div class="col-12 {{ ($showSalesManagerGeographyNote ?? true) ? '' : 'd-none' }}" id="geography-required-note">
    <div class="alert alert-light border py-2 mb-0 small">
        Area Sales Managers must have a <strong>region</strong>, <strong>zone</strong>, and <strong>area</strong> assigned. City is not required.
    </div>
</div>
<div class="{{ $colClass ?? 'col-md-4' }}">
    <label class="form-label">{{ $regionLabel }}{{ $required ? ' *' : '' }}</label>
    <select name="region_id" id="region_id" class="{{ $selectClass }}" {{ $required ? 'required' : '' }}>
        <option value="">{{ $regionPlaceholder ?? 'Select Region' }}</option>
        @foreach($regions as $r)
        <option value="{{ $r->id }}" @selected((string) $regionId === (string) $r->id)>{{ $r->name }}</option>
        @endforeach
    </select>
</div>
<div class="{{ $colClass ?? 'col-md-4' }}">
    <label class="form-label">{{ $zoneLabel }}</label>
    <select name="zone_id" id="zone_id" class="{{ $selectClass }}" data-selected="{{ $zoneId }}">
        <option value="">{{ $zonePlaceholder ?? 'Select Zone' }}</option>
    </select>
</div>
<div class="{{ $colClass ?? 'col-md-4' }}">
    <label class="form-label">{{ $districtLabel }}</label>
    <select name="district_id" id="district_id" class="{{ $selectClass }}" data-selected="{{ $districtId }}">
        <option value="">{{ $districtPlaceholder ?? 'Select Area' }}</option>
    </select>
</div>
@if($showGeographyRequiredScript ?? true)
<script>
(function () {
    const roleField = document.querySelector('[name="role"]');
    const note = document.getElementById('geography-required-note');
    const fields = ['region_id', 'zone_id', 'district_id'].map((id) => document.getElementById(id)).filter(Boolean);

    function syncGeographyRequired() {
        const required = roleField?.value === 'sales_manager';
        fields.forEach((field) => {
            field.required = required;
        });
        note?.classList.toggle('d-none', !required);
    }

    roleField?.addEventListener('change', syncGeographyRequired);
    syncGeographyRequired();
})();
</script>
@endif
