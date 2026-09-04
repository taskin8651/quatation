@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
    <div class="auth-card">
        <span class="auth-badge"><i class="bi bi-shield-check"></i> Secure sign in</span>
        <h2 class="fw-bold mb-1">Welcome back</h2>
        <p class="text-secondary mb-4">Sign in to manage your quotations.</p>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email address</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="you@company.com" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot password?</a>
                </div>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">
                Sign in <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>

        <p class="text-secondary small text-center mt-4 mb-0">
            New here? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Create an account</a>
        </p>
    </div>

    <p class="auth-footer-note text-center mt-4 mb-0">
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </p>
@endsection
