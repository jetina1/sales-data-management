@extends('layouts.app')
@section('title', 'Add Employee')
@section('content')
<h4 class="mb-4">Add Employee</h4>
<div class="card stat-card">
    <div class="card-body">
        <form method="POST" action="{{ route('employees.store') }}">@csrf
            @include('employees._form')
            <button type="submit" class="btn btn-primary mt-3">Create Employee</button>
            <a href="{{ route('employees.index') }}" class="btn btn-light mt-3">Cancel</a>
        </form>
    </div>
</div>
@endsection
