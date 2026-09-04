<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign in') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ versioned_asset('css/app.css') }}">
</head>
<body>
    <div class="auth-shell">
        <div class="col-lg-5 d-none d-lg-flex auth-brand-panel">
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="brand-mark" style="width:40px;height:40px;border-radius:12px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;font-weight:800;">Q</div>
                <span class="fs-4 fw-bold">{{ config('app.name') }}</span>
            </div>
            <h1 class="display-6 fw-bold mb-3">Quotations that close deals faster.</h1>
            <p class="fs-5 opacity-75">Build, send and track professional IT quotations — services, hardware, packages and more — from one modern dashboard.</p>

            <ul class="auth-feature-list">
                <li><i class="bi bi-lightning-charge-fill"></i> Create branded quotations in minutes</li>
                <li><i class="bi bi-graph-up-arrow"></i> Track status from draft to paid</li>
                <li><i class="bi bi-shield-lock-fill"></i> Role-based access, fully audited</li>
            </ul>
        </div>
        <div class="col-lg-7 d-flex align-items-center justify-content-center p-4 auth-form-panel">
            <div style="width:100%;max-width:420px;">
                @yield('content')
            </div>
        </div>
    </div>
    <script src="{{ versioned_asset('js/app.js') }}"></script>
</body>
</html>
