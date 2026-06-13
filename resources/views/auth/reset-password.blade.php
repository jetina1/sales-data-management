@extends('layouts.guest')
@section('title', 'Reset Password')
@section('content')
<div class="card auth-card">
    <div class="card-body p-4">
        <h5 class="mb-3">Set New Password</h5>
        @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e){{ $e }}@endforeach</div>@endif
        <form method="POST" action="{{ route('password.update') }}">@csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $email }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
        </form>
    </div>
</div>
@endsection
