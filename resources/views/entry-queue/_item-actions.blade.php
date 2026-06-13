@php
    /** @var \App\Models\DataEntryQueueItem $item */
@endphp
<div class="d-flex flex-wrap gap-1 justify-content-end">
    <a href="{{ route('entry-queue.form', $item) }}" class="btn btn-sm btn-outline-primary">View form</a>
    @can('updateStatus', $item)
    @if($item->status === App\Enums\DataEntryQueueStatus::Todo)
    <form method="POST" action="{{ route('entry-queue.status', $item) }}" class="d-inline">@csrf
        <input type="hidden" name="status" value="doing">
        <button type="submit" class="btn btn-sm btn-primary">Start</button>
    </form>
    @endif
    @if($item->status === App\Enums\DataEntryQueueStatus::Doing)
    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#submitModal{{ $item->id }}">Submitted</button>
    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#invalidModal{{ $item->id }}">Invalid</button>
    @endif
    @endcan
    @if($item->status === App\Enums\DataEntryQueueStatus::Submitted && $item->salesRegistration)
        @can('createOperator', $item->salesRegistration)
        <a href="{{ route('operators.show', $item->salesRegistration) }}" class="btn btn-sm btn-success">
            {{ $item->salesRegistration->operators()->exists() ? 'Manage operators' : 'Create operator' }}
        </a>
        @endcan
    @endif
</div>
