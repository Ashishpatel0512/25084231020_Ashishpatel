@extends('layouts.app')
@section('content')
<div class="auth-card-box">
    <div class="text-center mb-4">
        <div class="auth-icon"><i class="fas fa-user-plus fa-2x text-white"></i></div>
        <h4 class="fw-bold">Create Account</h4>
        <p class="text-muted">Register to access Inventory Manager</p>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Your full name" autofocus>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Your email">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 8 characters">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password">
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary py-2 fw-semibold"><i class="fas fa-user-plus me-2"></i>Register</button>
                </div>
            </form>
        </div>
    </div>
    <p class="text-center mt-3 text-muted">Already have an account? <a href="{{ route('login') }}" class="fw-semibold text-success">Login here</a></p>
</div>
@endsection
