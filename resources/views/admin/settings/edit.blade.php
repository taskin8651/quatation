@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
    <x-page-header icon="gear" title="Settings" description="General preferences and default quotation behavior." color="secondary" />

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">General Settings</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Timezone</label>
                                <input type="text" name="general[timezone]" value="{{ old('general.timezone', $general['timezone']) }}" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Date Format</label>
                                <select name="general[date_format]" class="form-select">
                                    @foreach (['d M Y' => 'd M Y (19 Aug 2026)', 'd/m/Y' => 'd/m/Y (19/08/2026)', 'Y-m-d' => 'Y-m-d (2026-08-19)'] as $value => $label)
                                        <option value="{{ $value }}" {{ old('general.date_format', $general['date_format']) === $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <p class="text-secondary small mb-0">Company branding, currency, and quotation numbering are managed per-company under <a href="{{ route('admin.companies.index') }}">Companies</a>.</p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Quotation Settings</h6>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Default Validity (days)</label>
                            <input type="number" name="quotation[default_validity_days]" value="{{ old('quotation.default_validity_days', $quotation['default_validity_days']) }}" class="form-control" min="1" max="365">
                            <div class="form-text">Used to pre-fill "Valid Until" when creating a new quotation.</div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Settings</button>
            </div>
        </div>
    </form>
@endsection
