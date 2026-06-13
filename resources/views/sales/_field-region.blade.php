<div class="col-md-6">
    <label class="form-label">Region *</label>
    <select name="region" class="form-select" required>
        <option value="">Please select</option>
        @foreach($regions as $region)
        <option value="{{ $region }}" @selected($field('region') === $region)>{{ $region }}</option>
        @endforeach
    </select>
</div>
