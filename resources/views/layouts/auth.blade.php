<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign in') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ versioned_asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ versioned_asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-screen">
        <aside class="auth-sidebar" aria-label="About Softlix">
            <a class="auth-wordmark" href="{{ route('home') }}" aria-label="Softlix IT Quotation Manager home">
                <span class="auth-mark" aria-hidden="true">Q</span>
                <span>Softlix<small>IT Quotation Manager</small></span>
            </a>

            <div class="auth-story">
                <p class="auth-story-title">From first quote to final payment.</p>
                <p class="auth-story-copy">Manage quotations for IT services, hardware and packages from a single workspace.</p>
                <ul class="auth-benefits">
                    <li><i class="bi bi-file-earmark-text" aria-hidden="true"></i> Create branded quotations</li>
                    <li><i class="bi bi-send" aria-hidden="true"></i> Send PDFs and track client responses</li>
                    <li><i class="bi bi-receipt" aria-hidden="true"></i> Turn accepted quotes into invoices</li>
                </ul>
            </div>
        </aside>
        <main class="auth-main">
            <div class="auth-surface">
                @yield('content')
            </div>
        </main>
    </div>
    <script src="{{ versioned_asset('js/app.js') }}"></script>
</body>
</html>
