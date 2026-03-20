@extends('layouts.app')
@section('content')
<div class="auth-card-box">
    <div class="text-center mb-4">
        <div class="auth-icon"><i class="fas fa-boxes-stacked fa-2x text-white"></i></div>
        <h4 class="fw-bold">Welcome Back!</h4>
        <p class="text-muted">Sign in to Inventory Manager</p>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Enter your email" autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                    <label class="form-check-label text-muted" for="remember">Remember Me</label>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary py-2 fw-semibold"><i class="fas fa-sign-in-alt me-2"></i>Login</button>
                </div>
            </form>
        </div>
    </div>
    <p class="text-center mt-3 text-muted">Don't have an account? <a href="{{ route('register') }}" class="fw-semibold text-success">Register here</a></p>
</div>
@endsection
