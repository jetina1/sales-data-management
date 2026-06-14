@extends('layouts.app')
@section('title', 'Data Entry Queue')

@push('styles')
<style>
    .entry-column {
        min-height: 280px;
        max-height: 65vh;
        overflow-y: auto;
        transition: background-color .15s ease;
    }
    .entry-column--over {
        background: rgba(37, 99, 235, .06);
        outline: 2px dashed rgba(37, 99, 235, .35);
        outline-offset: -4px;
        border-radius: .5rem;
    }
    .entry-card {
        cursor: grab;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .05);
    }
    .entry-card:active { cursor: grabbing; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Data Entry Workbench</h4>
        <p class="text-muted small mb-0">
            All assigned agents in the list table. Open the form, copy fields into CBE, then update status.
        </p>
    </div>
</div>

@include('entry-queue._short-code-quota', ['shortCodeQuota' => $shortCodeQuota])

<div class="row g-3 mb-4">
    @foreach([
        ['label'=>'To Do','value'=>$stats['todo'],'color'=>'secondary'],
        ['label'=>'In Progress','value'=>$stats['doing'],'color'=>'warning'],
        ['label'=>'Submitted (all)','value'=>$stats['submitted'],'color'=>'success'],
        ['label'=>'Submitted today','value'=>$stats['submitted_today'],'color'=>'primary'],
        ['label'=>'This week','value'=>$stats['submitted_this_week'],'color'=>'info'],
    ] as $card)
    <div class="col-6 col-md">
        <div class="card stat-card h-100">
            <div class="card-body py-3">
                <div class="text-muted small">{{ $card['label'] }}</div>
                <div class="fs-4 fw-bold text-{{ $card['color'] }}">{{ number_format($card['value']) }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@php
    $allItems = $todo->concat($doing)->concat($submitted)->sortByDesc('created_at');
@endphp

<div class="card stat-card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Agents list</strong>
        <span class="badge bg-primary">{{ $allItems->count() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Queue ref</th>
                    <th>Registration</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Short code</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allItems as $item)
                @php $reg = $item->salesRegistration; @endphp
                <tr>
                    <td class="font-monospace small">{{ $item->reference_code }}</td>
                    <td class="font-monospace small text-muted">{{ $reg?->reference_code ?? '—' }}</td>
                    <td>
                        @if($reg)
                        {{ $reg->agent_name ?: $reg->organization_name }}
                        <div class="small text-muted">{{ $reg->organization_name }}</div>
                        @else
                        {{ $item->title }}
                        @endif
                    </td>
                    <td>
                        @if($reg)
                        <span class="badge bg-info">{{ $reg->type->label() }}</span>
                        @else
                        <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="font-monospace small">
                        {{ $item->external_reference ?? $reg?->displayShortCode() ?? '—' }}
                    </td>
                    <td><span class="badge {{ $item->status->badgeClass() }}">{{ $item->status->label() }}</span></td>
                    <td class="small text-muted">{{ $item->submitted_at?->format('M d, Y') ?? '—' }}</td>
                    <td>@include('entry-queue._item-actions', ['item' => $item])</td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-5">No agents assigned to you yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex align-items-center justify-content-between mb-2">
    <h6 class="mb-0 text-muted">Workflow board <span class="fw-normal">(drag between columns)</span></h6>
</div>

<div class="row g-3" id="entry-board">
    @foreach([
        ['label' => 'To Do', 'key' => 'todo', 'items' => $todo],
        ['label' => 'In Progress', 'key' => 'doing', 'items' => $doing],
        ['label' => 'Submitted', 'key' => 'submitted', 'items' => $submitted],
    ] as $col)
    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-header bg-white d-flex justify-content-between">
                <strong>{{ $col['label'] }}</strong>
                <span class="badge bg-secondary">{{ $col['items']->count() }}</span>
            </div>
            <div class="card-body entry-column p-2" data-status="{{ $col['key'] }}">
                @forelse($col['items'] as $item)
                @php $reg = $item->salesRegistration; @endphp
                <div class="entry-card border rounded p-3 mb-2 bg-white"
                     draggable="true"
                     data-item-id="{{ $item->id }}"
                     data-status="{{ $item->status->value }}">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="font-monospace small text-primary">{{ $item->reference_code }}</span>
                        <span class="badge {{ $item->status->badgeClass() }}">{{ $item->status->label() }}</span>
                    </div>
                    @if($reg)
                    <div class="fw-semibold small mb-1">{{ $reg->agent_name ?: $reg->organization_name }}</div>
                    <div class="text-muted small mb-2">{{ $reg->type->label() }}</div>
                    @else
                    <div class="fw-semibold small mb-2">{{ $item->title }}</div>
                    @endif
                    @if($item->external_reference)
                    <div class="small text-success mb-2">Short code: {{ $item->external_reference }}</div>
                    @endif
                    @include('entry-queue._item-actions', ['item' => $item])
                </div>
                @empty
                <p class="text-muted small text-center py-4 mb-0">Drop agents here</p>
                @endforelse
            </div>
        </div>
    </div>
    @endforeach
</div>

@foreach($doing as $item)
@include('entry-queue._submit-modal', ['item' => $item, 'shortCodeQuota' => $shortCodeQuota])
@include('entry-queue._invalid-modal', ['item' => $item])
@endforeach
@endsection

@push('scripts')
<script src="{{ asset('js/data-entry-workbench.js') }}"></script>
@endpush
