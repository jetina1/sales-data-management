@extends('layouts.guest')
@section('title', 'Login')
@section('container_width', '560px')
@section('content')
<div class="card auth-card">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <i class="bi bi-geo-alt-fill text-primary fs-1"></i>
            <h4 class="mt-2">Arcane</h4>
            <p class="text-muted small">Merchant Registration System</p>
        </div>
        @if($errors->any())
        <div class="alert alert-danger py-2">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif
        @if(session('status'))<div class="alert alert-success py-2">{{ session('status') }}</div>@endif
        <form method="POST" action="{{ route('login') }}" id="login-form">@csrf
            <div class="mb-3">
                <label class="form-label">Username or phone</label>
                <input type="text" name="login" id="login-identifier" class="form-control" value="{{ old('login') }}" required autofocus placeholder="Username or phone number">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="login-password" class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary" id="login-password-toggle" aria-label="Show password" title="Show password">
                        <i class="bi bi-eye" id="login-password-toggle-icon"></i>
                    </button>
                </div>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign In</button>
        </form>

        @if(!empty($demoAccounts))
        <div class="mt-4 pt-3 border-top">
            <p class="text-muted small text-center mb-2">Use demo account</p>
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                @foreach($demoAccounts as $demo)
                <button type="button" class="btn btn-sm btn-outline-secondary demo-login-btn" data-login="{{ $demo['login'] }}" data-password="{{ $demo['password'] }}">
                    {{ $demo['label'] }}
                </button>
                @endforeach
            </div>
        </div>
        @endif

        <div class="text-center mt-3">
            <a href="{{ route('password.request') }}" class="small text-muted">Forgot password?</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const loginPassword = document.getElementById('login-password');
const loginPasswordToggle = document.getElementById('login-password-toggle');
const loginPasswordToggleIcon = document.getElementById('login-password-toggle-icon');

loginPasswordToggle?.addEventListener('click', () => {
    const show = loginPassword.type === 'password';
    loginPassword.type = show ? 'text' : 'password';
    loginPasswordToggleIcon.classList.toggle('bi-eye', !show);
    loginPasswordToggleIcon.classList.toggle('bi-eye-slash', show);
    loginPasswordToggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    loginPasswordToggle.setAttribute('title', show ? 'Hide password' : 'Show password');
});

document.querySelectorAll('.demo-login-btn').forEach((button) => {
    button.addEventListener('click', () => {
        document.getElementById('login-identifier').value = button.dataset.login;
        loginPassword.value = button.dataset.password;
        document.getElementById('login-form').requestSubmit();
    });
});
</script>
@endpush
