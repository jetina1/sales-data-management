<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full Name *</label>
        <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $record->full_name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone Number *</label>
        <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $record->phone_number ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Gender *</label>
        <select name="gender" class="form-select" required>
            @foreach(\App\Enums\Gender::cases() as $g)
            <option value="{{ $g->value }}" @selected(old('gender', isset($record) ? $record->gender?->value : '') == $g->value)>{{ $g->label() }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Category *</label>
        <input type="text" name="category" class="form-control" value="{{ old('category', $record->category ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Attachments</label>
        <input type="file" name="attachments[]" class="form-control" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
    </div>
    <div class="col-12">
        <label class="form-label">Address *</label>
        <textarea name="address" class="form-control" rows="2" required>{{ old('address', $record->address ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $record->notes ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Region *</label>
        <select name="region_id" id="region_id" class="form-select" required>
            <option value="">Select Region</option>
            @foreach($regions as $r)
            <option value="{{ $r->id }}" @selected(old('region_id', $record->region_id ?? '') == $r->id)>{{ $r->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Zone *</label>
        <select name="zone_id" id="zone_id" class="form-select" required>
            <option value="">Select Zone</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">District (Woreda) *</label>
        <select name="district_id" id="district_id" class="form-select" required>
            <option value="">Select District</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Kebele (Optional)</label>
        <select name="kebele_id" id="kebele_id" class="form-select">
            <option value="">Select Kebele</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Latitude</label>
        <input type="number" step="any" name="latitude" class="form-control" value="{{ old('latitude', $record->latitude ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Longitude</label>
        <input type="number" step="any" name="longitude" class="form-control" value="{{ old('longitude', $record->longitude ?? '') }}">
    </div>
</div>
