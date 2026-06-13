@extends('layouts.app')
@section('title', 'Bulk Import')
@section('content')
<h4 class="mb-4">Bulk Import Records</h4>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <form method="POST" action="{{ route('imports.store') }}" enctype="multipart/form-data">@csrf
                    <div class="mb-3">
                        <label class="form-label">Excel / CSV File *</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">Columns: full_name, phone_number, gender, address, category, notes, latitude, longitude</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Region *</label>
                        <select name="region_id" id="region_id" class="form-select" required>
                            <option value="">Select Region</option>
                            @foreach($regions as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Zone *</label>
                        <select name="zone_id" id="zone_id" class="form-select" required><option value="">Select Zone</option></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">District *</label>
                        <select name="district_id" id="district_id" class="form-select" required><option value="">Select District</option></select>
                    </div>
                    <button type="submit" class="btn btn-primary">Import Records</button>
                </form>
            </div>
        </div>
    </div>
    @if(session('import_batch'))
    @php $batch = session('import_batch') @endphp
    <div class="col-md-6">
        <div class="card stat-card border-success">
            <div class="card-header bg-success text-white">Import Results</div>
            <div class="card-body">
                <p><strong>Total Rows:</strong> {{ $batch->total_rows }}</p>
                <p class="text-success"><strong>Success:</strong> {{ $batch->success_count }}</p>
                <p class="text-danger"><strong>Failed:</strong> {{ $batch->failed_count }}</p>
                <p class="text-warning"><strong>Duplicates:</strong> {{ $batch->duplicate_count }}</p>
                @if($batch->failed_rows)
                <h6 class="mt-3">Failed Rows</h6>
                <div class="table-responsive" style="max-height:300px">
                    <table class="table table-sm">
                        <thead><tr><th>Row</th><th>Errors</th></tr></thead>
                        <tbody>
                            @foreach(array_slice($batch->failed_rows, 0, 20) as $row)
                            <tr><td>{{ $row['row'] }}</td><td>{{ implode(', ', $row['errors']) }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
