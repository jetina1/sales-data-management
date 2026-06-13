@php
    /** @var \App\Models\DataEntryQueueItem $item */
    $defaultShortCode = $item->defaultSubmittedShortCode();
@endphp
<div class="modal fade" id="submitModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('entry-queue.status', $item) }}"
              class="modal-content" data-item-id="{{ $item->id }}"
              onsubmit="return confirmEntrySubmit(this)">@csrf
            <input type="hidden" name="status" value="submitted">
            <div class="modal-header">
                <h5 class="modal-title">Mark submitted</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">{{ $item->title }}</p>
                <div class="mb-3">
                    <label class="form-label">Agent short code *</label>
                    <input name="external_reference" class="form-control" required
                           value="{{ old('external_reference', $defaultShortCode) }}"
                           placeholder="e.g. {{ config('fdcms.subagent_short_code', '405900') }}">
                    <div class="form-text">
                        Enter the short code used when registering this agent on the CBE form.
                        @if($defaultShortCode)
                        Pre-filled from registration: <strong>{{ $defaultShortCode }}</strong>
                        @endif
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ $item->notes }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Confirm</button>
            </div>
        </form>
    </div>
</div>
