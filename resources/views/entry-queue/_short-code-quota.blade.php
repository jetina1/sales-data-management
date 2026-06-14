@php
    /** @var array{min:int,max:int,total:int,used:int,available:int,low_quota:bool,threshold:int,range_label:string} $shortCodeQuota */
@endphp
@if($shortCodeQuota['low_quota'])
    @include('entry-queue._short-code-quota-warning', ['shortCodeQuota' => $shortCodeQuota])
@else
<div class="alert alert-light border py-2 mb-4">
    <div>
        <strong>CBE short code quota:</strong>
        {{ $shortCodeQuota['available'] }} of {{ $shortCodeQuota['total'] }} available
        (range {{ $shortCodeQuota['range_label'] }})
    </div>
</div>
@endif
