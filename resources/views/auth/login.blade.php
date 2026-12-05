@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
    <header class="auth-form-heading">
        <h1>Welcome back</h1>
        <p>Sign in to manage your quotations.</p>
    </header>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" novalidate class="auth-form">
        @csrf

        <x-auth-field name="email" label="Email address" icon="envelope" type="email"
                      autocomplete="username" placeholder="you@company.com" />

        <x-auth-field name="password" label="Password" icon="lock" type="password"
                      autocomplete="current-password" placeholder="Enter password">
            <x-slot:aside>
                <a href="{{ route('password.request') }}">Forgot password?</a>
            </x-slot:aside>
        </x-auth-field>

        <div class="form-check auth-remember">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
            <label class="form-check-label" for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn auth-submit">
            Sign in <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <p class="auth-switch">
        New to Softlix? <a href="{{ route('register') }}">Create an account</a>
    </p>
@endsection
