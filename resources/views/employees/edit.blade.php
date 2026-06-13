@extends('layouts.app')
@section('title', 'Edit Employee')
@section('content')
<h4 class="mb-4">Edit Employee</h4>
<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="{{ route('employees.update', $employee) }}">@csrf @method('PUT')
            @include('employees._form', ['employee' => $employee])
            <button type="submit" class="btn btn-primary mt-3">Update</button>
            <a href="{{ route('employees.show', $employee) }}" class="btn btn-light mt-3">Cancel</a>
        </form>
    </div>
</div>
@endsection
