@extends('layouts.app')
@section('title', 'New Record')
@section('content')
<h4 class="mb-4">Submit Field Record</h4>
<div class="card stat-card">
    <div class="card-body">
        @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
        <form method="POST" action="{{ route('records.store') }}" enctype="multipart/form-data">@csrf
            @include('partials.record-form')
            <button type="submit" class="btn btn-primary mt-3">Submit Record</button>
        </form>
    </div>
</div>
@endsection
