@extends('layouts.auth')

@section('title', 'Create your account')

@section('content')
    <div class="auth-card">
        <span class="auth-badge"><i class="bi bi-rocket-takeoff"></i> Get started free</span>
        <h2 class="fw-bold mb-1">Create your company</h2>
        <p class="text-secondary mb-4">Set up your workspace and start quoting in minutes.</p>

        <form method="POST" action="{{ route('register.attempt') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="company_name" class="form-label fw-semibold">Company name</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-building"></i></span>
                    <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}"
                           class="form-control @error('company_name') is-invalid @enderror"
                           placeholder="Acme IT Solutions" required autofocus>
                    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Your name</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Jane Doe" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email address</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="you@company.com" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="At least 8 characters" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold">Confirm password</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control" placeholder="Re-enter password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">
                Create account <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>

        <p class="text-secondary small text-center mt-4 mb-0">
            Already have an account? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Sign in</a>
        </p>
    </div>

    <p class="auth-footer-note text-center mt-4 mb-0">
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </p>
@endsection
