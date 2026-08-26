<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quotation')</title>
    <link rel="stylesheet" href="{{ versioned_asset('css/app.css') }}">
    @stack('styles')
</head>
<body style="background: radial-gradient(circle at top, #eef0ff 0%, #f5f6fa 42%, #f5f6fa 100%); min-height: 100vh;">
    <div class="container py-4 py-md-5" style="max-width:900px;">
        @yield('content')
    </div>

    <div class="modal fade" id="reject-modal" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="{{ $rejectUrl ?? '#' }}">
                @csrf
                <div class="modal-body p-4">
                    <h5 class="fw-bold mb-3">Reject Quotation</h5>
                    <label class="form-label small fw-semibold">Please tell us why <span class="text-danger">*</span></label>
                    <textarea name="rejection_reason" rows="3" class="form-control" required placeholder="e.g. Budget constraints, chose another vendor..."></textarea>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>
    <script src="{{ versioned_asset('js/app.js') }}"></script>
</body>
</html>
