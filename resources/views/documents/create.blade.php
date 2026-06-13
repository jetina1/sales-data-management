@extends('layouts.app')
@section('title', 'Upload Document')
@section('content')
<h4 class="mb-4">Upload Document</h4>
<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">@csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">File *</label><input type="file" name="file" class="form-control" required accept=".pdf,.doc,.docx,.xlsx,.jpg,.jpeg,.png"></div>
                <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                <div class="col-md-4">
                    <label class="form-label">Region</label>
                    <select name="region_id" id="region_id" class="form-select"><option value="">None</option>
                        @foreach($regions as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label">Zone</label><select id="zone_id" class="form-select" disabled><option value="">-</option></select></div>
                <div class="col-md-4">
                    <label class="form-label">District</label>
                    <select name="district_id" id="district_id" class="form-select"><option value="">None</option></select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Upload</button>
        </form>
    </div>
</div>
@endsection
