@extends('layouts.admin')

@section('title', 'Edit Company')
@section('page-title', 'Edit Company')

@section('content')
    <x-form-header icon="building" :title="$company->name" description="Update branding, contact, GST and bank details." :back="auth()->user()->isSuperAdmin() ? route('admin.companies.index') : null" />

    <form method="POST" action="{{ route('admin.companies.update', $company) }}" enctype="multipart/form-data">
        @include('admin.companies._form')
    </form>

    @if (auth()->user()->isSuperAdmin())
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-1"><i class="bi bi-send me-1 text-primary"></i>Send Test Email</h6>
                        <p class="text-secondary small mb-3">Save this company's SMTP settings above first, then send a test email to confirm delivery works.</p>
                        <form method="POST" action="{{ route('admin.companies.smtp-test', $company) }}" class="d-flex flex-wrap gap-2">
                            @csrf
                            <input type="email" name="test_email" value="{{ auth()->user()->email }}" required class="form-control" style="max-width:280px;" placeholder="you@example.com">
                            <button type="submit" class="btn btn-light border"><i class="bi bi-send me-1"></i>Send Test</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
