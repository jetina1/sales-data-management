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
                @if($shortCodeQuota['low_quota'] ?? false)
                <div class="alert alert-warning py-2 small mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Only {{ $shortCodeQuota['available'] }} short codes left. Request a new quota from CBE if needed.
                </div>
                @endif
                <div class="mb-3">
                    <label class="form-label">Operator ID *</label>
                    <input name="external_reference" class="form-control @error('external_reference') is-invalid @enderror" required
                           value="{{ old('external_reference') }}"
                           placeholder="e.g. {{ config('fdcms.short_code.min') }}">
                    @error('external_reference')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        Enter the unique operator ID assigned on the CBE form (range {{ config('fdcms.short_code.min') }}–{{ config('fdcms.short_code.max') }}).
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
