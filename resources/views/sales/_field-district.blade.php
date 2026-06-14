<div class="col-md-6">
    <label class="form-label">District *</label>
    <select name="district" class="form-select" required>
        <option value="">Please select</option>
        @foreach($districts as $district)
        <option value="{{ $district }}" @selected($field('district') === $district)>{{ $district }}</option>
        @endforeach
    </select>
</div>
