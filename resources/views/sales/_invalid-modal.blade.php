@php
    /** @var \App\Models\SalesRegistration $registration */
@endphp
<div class="modal fade" id="invalidModal{{ $registration->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('sales.registrations.mark-invalid', $registration) }}"
              class="modal-content"
              onsubmit="return confirm('Mark this registration invalid and notify the sales rep?')">@csrf
            <div class="modal-header">
                <h5 class="modal-title">Mark as invalid</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-1 font-monospace">{{ $registration->reference_code }}</p>
                <p class="small text-muted">{{ $registration->organization_name }}</p>
                <p class="small">Created by <strong>{{ $registration->salesRep->name }}</strong></p>
                <div class="mb-0">
                    <label class="form-label">Reason *</label>
                    <textarea name="invalid_reason" class="form-control @error('invalid_reason') is-invalid @enderror" rows="4" required
                              placeholder="Explain what is wrong (e.g. blurry ID photo, wrong TIN number, missing trade licence page)">{{ old('invalid_reason') }}</textarea>
                    @error('invalid_reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">The sales rep will be notified to fix and resubmit.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Mark invalid</button>
            </div>
        </form>
    </div>
</div>
