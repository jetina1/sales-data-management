@extends('layouts.app')
@section('title', 'Edit Record')
@section('content')
<h4 class="mb-4">Edit Record</h4>
<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="{{ route('records.update', $record) }}" enctype="multipart/form-data">@csrf @method('PUT')
            @include('partials.record-form', ['record' => $record])
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>
@endsection
