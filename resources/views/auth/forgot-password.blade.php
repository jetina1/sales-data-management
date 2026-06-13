@extends('layouts.guest')
@section('title', 'Forgot Password')
@section('content')
<div class="card auth-card">
    <div class="card-body p-4">
        <h5 class="mb-3">Reset Password</h5>
        @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e){{ $e }}@endforeach</div>@endif
        <form method="POST" action="{{ route('password.email') }}">@csrf
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
        </form>
        <div class="text-center mt-3"><a href="{{ route('login') }}">Back to login</a></div>
    </div>
</div>
@endsection
