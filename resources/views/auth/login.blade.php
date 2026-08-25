@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
    <h2 class="fw-bold mb-1">Welcome back</h2>
    <p class="text-secondary mb-4">Sign in to manage your quotations.</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                   placeholder="you@company.com" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between">
                <label for="password" class="form-label fw-semibold">Password</label>
                <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot password?</a>
            </div>
            <input type="password" name="password" id="password"
                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                   placeholder="••••••••" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100">Sign in</button>
    </form>

    <p class="text-secondary small mt-4 mb-0">
        Demo credentials: <code>superadmin@example.com</code> / <code>password</code>
    </p>
@endsection
