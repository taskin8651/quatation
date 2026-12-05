@extends('layouts.auth')

@section('title', 'Create your account')

@section('content')
    <header class="auth-form-heading">
        <h1>Create your account</h1>
        <p>Set up your company workspace and start sending quotations.</p>
    </header>

    <form method="POST" action="{{ route('register.attempt') }}" novalidate class="auth-form">
        @csrf

        <x-auth-field name="company_name" label="Company name" icon="building"
                      autocomplete="organization" placeholder="Acme IT Solutions" />

        <x-auth-field name="name" label="Your name" icon="person"
                      autocomplete="name" placeholder="Jane Doe" />

        <x-auth-field name="email" label="Work email" icon="envelope" type="email"
                      autocomplete="email" placeholder="you@company.com" />

        <x-auth-field name="password" label="Password" icon="lock" type="password"
                      autocomplete="new-password" placeholder="At least 8 characters" minlength="8" />

        <x-auth-field name="password_confirmation" label="Confirm password" icon="lock" type="password"
                      autocomplete="new-password" placeholder="Re-enter password" />

        <button type="submit" class="btn auth-submit">
            Create account <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <p class="auth-switch">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </p>
@endsection
