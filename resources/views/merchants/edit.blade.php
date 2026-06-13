@extends('layouts.app')
@section('title', 'Edit Application')
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h4 class="mb-1">Continue Draft — {{ $merchant->application_id }}</h4>
        <p class="text-muted small mb-0">{{ $merchant->registered_trade_name }}</p>
    </div>
    <a href="{{ route('merchants.drafts') }}" class="btn btn-sm btn-outline-secondary">Back to Drafts</a>
</div>
<div class="card stat-card">
    <div class="card-body">
        @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
        <form method="POST" action="{{ route('merchants.update', $merchant) }}" enctype="multipart/form-data">@csrf @method('PUT')
            @include('merchants._form', ['merchant' => $merchant])
            <div class="d-flex gap-2 flex-wrap mt-3">
                <button type="submit" name="save_draft" value="1" class="btn btn-outline-secondary">Save Draft</button>
                <button type="submit" name="submit" value="1" class="btn btn-primary">Submit Application</button>
            </div>
        </form>
    </div>
</div>
@endsection
