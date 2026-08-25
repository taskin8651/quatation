@extends('layouts.auth')

@section('title', 'Reset password')

@section('content')
    <h2 class="fw-bold mb-1">Set a new password</h2>
    <p class="text-secondary mb-4">Choose a strong password for your account.</p>

    <form method="POST" action="{{ route('password.store') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email address</label>
            <input type="email" name="email" id="email" value="{{ old('email', $email) }}"
                   class="form-control form-control-lg @error('email') is-invalid @enderror" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">New password</label>
            <input type="password" name="password" id="password"
                   class="form-control form-control-lg @error('password') is-invalid @enderror" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Confirm password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-lg" required>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100">Reset password</button>
    </form>
@endsection
