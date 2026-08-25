@extends('layouts.auth')

@section('title', 'Forgot password')

@section('content')
    <h2 class="fw-bold mb-1">Forgot your password?</h2>
    <p class="text-secondary mb-4">Enter your email and we'll send you a reset link.</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                   placeholder="you@company.com" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Send reset link</button>
        <a href="{{ route('login') }}" class="btn btn-light btn-lg w-100">Back to sign in</a>
    </form>
@endsection
