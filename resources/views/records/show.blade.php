@extends('layouts.app')
@section('title', $record->full_name)
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h4>{{ $record->full_name }}</h4>
    <span class="badge {{ $record->status->badgeClass() }} fs-6">{{ $record->status->label() }}</span>
</div>
<div class="row g-4">
    <div class="col-md-8">
        <div class="card stat-card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6"><p><strong>Phone:</strong> {{ $record->phone_number }}</p></div>
                    <div class="col-md-6"><p><strong>Gender:</strong> {{ $record->gender->label() }}</p></div>
                    <div class="col-md-6"><p><strong>Category:</strong> {{ $record->category }}</p></div>
                    <div class="col-md-6"><p><strong>Collector:</strong> {{ $record->collector?->name }}</p></div>
                    <div class="col-12"><p><strong>Address:</strong> {{ $record->address }}</p></div>
                    @if($record->notes)<div class="col-12"><p><strong>Notes:</strong> {{ $record->notes }}</p></div>@endif
                    @if($record->latitude)<div class="col-12"><p><strong>GPS:</strong> {{ $record->latitude }}, {{ $record->longitude }}</p></div>@endif
                    <div class="col-md-4"><p><strong>Region:</strong> {{ $record->region?->name }}</p></div>
                    <div class="col-md-4"><p><strong>Zone:</strong> {{ $record->zone?->name }}</p></div>
                    <div class="col-md-4"><p><strong>District:</strong> {{ $record->district?->name }}</p></div>
                </div>
                @if($record->verification_comment)
                <div class="alert alert-info mt-3"><strong>Verification:</strong> {{ $record->verification_comment }}</div>
                @endif
            </div>
        </div>
        @can('verify', $record)
        @if(in_array($record->status->value, ['pending','under_review']))
        <div class="card stat-card mt-3">
            <div class="card-header bg-white"><strong>Verification Actions</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('records.verify', $record) }}">@csrf
                    <textarea name="verification_comment" class="form-control mb-2" placeholder="Comment (required for rejection)"></textarea>
                    <button name="action" value="approve" class="btn btn-success">Approve</button>
                    <button name="action" value="reject" class="btn btn-danger">Reject</button>
                </form>
            </div>
        </div>
        @endif
        @endcan
    </div>
    <div class="col-md-4">
        @if($record->attachments->count())
        <div class="card stat-card">
            <div class="card-header bg-white"><strong>Attachments</strong></div>
            <ul class="list-group list-group-flush">
                @foreach($record->attachments as $a)
                <li class="list-group-item">{{ $a->file_name }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div class="mt-3">
            @can('update', $record)<a href="{{ route('records.edit', $record) }}" class="btn btn-outline-primary btn-sm">Edit</a>@endcan
            <a href="{{ route('records.index') }}" class="btn btn-light btn-sm">Back</a>
        </div>
    </div>
</div>
@endsection
