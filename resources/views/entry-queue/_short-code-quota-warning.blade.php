@php
    /** @var array{min:int,max:int,total:int,used:int,available:int,low_quota:bool,threshold:int,range_label:string} $shortCodeQuota */
@endphp
<div class="alert alert-warning py-2 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>CBE short code quota warning:</strong>
            {{ $shortCodeQuota['available'] }} of {{ $shortCodeQuota['total'] }} available
            (range {{ $shortCodeQuota['range_label'] }})
        </div>
        <span class="small fw-semibold">
            Fewer than {{ $shortCodeQuota['threshold'] }} codes left — request a new quota from CBE.
        </span>
    </div>
</div>
