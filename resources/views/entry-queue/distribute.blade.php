@extends('layouts.app')
@section('title', 'Distribute Documents')

@push('styles')
<style>
    .distribute-card {
        cursor: grab;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .05);
    }
    .distribute-card:active { cursor: grabbing; }
    .collected-column, .officer-drop-zone {
        min-height: 320px;
        max-height: 70vh;
        overflow-y: auto;
        transition: background-color .15s ease;
    }
    .officer-drop-zone--over {
        background: rgba(37, 99, 235, .06);
        outline: 2px dashed rgba(37, 99, 235, .35);
        outline-offset: -4px;
        border-radius: .5rem;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Distribute Collected Agents</h4>
        <p class="text-muted small mb-0">All collected agents appear on the left. Drag each one into a data entry officer's <strong>To Do</strong> list.</p>
    </div>
    @if($pending->isNotEmpty())
    <form method="POST" action="{{ route('entry-queue.distribute.run') }}">@csrf
        <button type="submit" class="btn btn-primary btn-sm">Auto-distribute all ({{ $pending->count() }})</button>
    </form>
    @endif
</div>

@include('entry-queue._short-code-quota', ['shortCodeQuota' => $shortCodeQuota])

<div class="row g-3" id="distribute-board">
    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-header bg-white d-flex justify-content-between">
                <strong>Collected Agents</strong>
                <span class="badge bg-warning text-dark">{{ $pending->count() }}</span>
            </div>
            <div class="card-body collected-column p-2" data-collect-drop="1">
                @forelse($pending as $item)
                @php $reg = $item->salesRegistration; @endphp
                <div class="distribute-card border rounded p-3 mb-2 bg-white"
                     draggable="true"
                     data-item-id="{{ $item->id }}"
                     data-assigned="0">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="font-monospace small text-primary mb-1">{{ $item->reference_code }}</div>
                            @if($reg)
                            <div class="fw-semibold small">{{ $reg->agent_name ?: $reg->organization_name }}</div>
                            @if($reg->agent_code)
                            <div class="text-muted small">Agent code: {{ $reg->agent_code }}</div>
                            @endif
                            <div class="text-muted small">{{ $reg->type->label() }} — {{ $reg->organization_name }}</div>
                            @else
                            <div class="fw-semibold small">{{ $item->title }}</div>
                            @endif
                        </div>
                        <div class="btn-group" role="group">
                            <a href="{{ route('entry-queue.form', $item) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            @if($reg)
                                @can('update', $reg)
                                    <a href="{{ route('sales.registrations.edit', $reg) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                @endcan
                            @endif
                        </div>
                    </div>
                    <div class="text-muted small mt-1"><i class="bi bi-person me-1"></i>{{ $item->collector?->name }}</div>
                </div>
                @empty
                <p class="text-muted small text-center py-4 mb-0">No agents awaiting assignment.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="row g-3">
            @foreach($officers as $officer)
            @php $todos = $officerTodos[$officer->id] ?? collect(); @endphp
            <div class="col-md-6">
                <div class="card stat-card h-100">
                    <div class="card-header bg-white d-flex justify-content-between">
                        <strong>{{ $officer->name }}</strong>
                        <span class="badge bg-secondary">{{ $todos->count() }} to do</span>
                    </div>
                    <div class="card-body officer-drop-zone p-2" data-officer-id="{{ $officer->id }}">
                        <p class="text-muted small px-1 mb-2">Drop collected agents here. Distributed documents can be returned by dragging them back or clicking the return button.</p>
                        @forelse($todos as $item)
                        @php $reg = $item->salesRegistration; @endphp
                        <div class="distribute-card border rounded p-2 mb-2 bg-light small"
                             draggable="true"
                             data-item-id="{{ $item->id }}"
                             data-assigned="1">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="font-monospace text-primary">{{ $item->reference_code }}</div>
                                    @if($reg)
                                    <div class="fw-semibold">{{ $reg->agent_name ?: $reg->organization_name }}</div>
                                    @else
                                    <div>{{ $item->title }}</div>
                                    @endif
                                </div>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('entry-queue.form', $item) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    @if($reg)
                                        @can('update', $reg)
                                            <a href="{{ route('sales.registrations.edit', $reg) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        @endcan
                                    @endif
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-unassign data-item-id="{{ $item->id }}" title="Return to collected agents">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        @endforelse
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @if($officers->isEmpty())
        <div class="alert alert-warning">No active data entry officers. Add an officer before distributing.</div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/data-entry-distribute.js') }}"></script>
@endpush
