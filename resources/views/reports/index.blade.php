@extends('layouts.app')
@section('title', 'Reports')
@section('content')
<h4 class="mb-4">Export Reports</h4>
<div class="card stat-card">
    <div class="card-body">
        <form id="exportForm">
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Date From</label><input type="date" name="date_from" id="date_from" class="form-control"></div>
                <div class="col-md-3"><label class="form-label">Date To</label><input type="date" name="date_to" id="date_to" class="form-control"></div>
                <div class="col-md-3">
                    <label class="form-label">Region</label>
                    <select name="region_id" id="region_id" class="form-select">
                        <option value="">All</option>
                        @foreach($regions as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        @foreach(\App\Enums\RecordStatus::cases() as $s)
                        <option value="{{ $s->value }}">{{ $s->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="#" onclick="exportReport('excel')" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                <a href="#" onclick="exportReport('csv')" class="btn btn-info text-white"><i class="bi bi-filetype-csv"></i> CSV</a>
                <a href="#" onclick="exportReport('pdf')" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
function exportReport(format) {
    const form = document.getElementById('exportForm');
    const params = new URLSearchParams(new FormData(form));
    window.location = `{{ url('reports/export') }}/${format}?` + params.toString();
}
</script>
@endpush
