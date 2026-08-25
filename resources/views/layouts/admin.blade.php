<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ versioned_asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        @include('layouts.partials.sidebar')

        <div class="app-content">
            @include('layouts.partials.topbar')

            <main class="app-main">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please fix the following:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @include('layouts.partials.toasts')

    <div class="modal fade" id="confirm-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-4">
                    <div class="d-flex align-items-start gap-3">
                        <div class="empty-icon text-danger bg-danger-subtle" style="width:48px;height:48px;font-size:1.25rem;">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Please confirm</h5>
                            <p class="text-secondary mb-0" data-confirm-message>Are you sure?</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" data-confirm-accept>Yes, continue</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ versioned_asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
