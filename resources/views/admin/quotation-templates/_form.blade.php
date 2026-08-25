@csrf
@if ($template->exists ?? false) @method('PUT') @endif

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Template Details</h6>

                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $template->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label fw-semibold">Layout <span class="text-danger">*</span></label>
                        <select name="layout" class="form-select">
                            @foreach (['modern' => 'Modern', 'corporate' => 'Corporate', 'minimal' => 'Minimal', 'it-services' => 'IT Services', 'hardware' => 'Hardware'] as $value => $label)
                                <option value="{{ $value }}" {{ old('layout', $template->layout ?? 'modern') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Primary Color</label>
                        <input type="color" name="config[primary_color]" value="{{ old('config.primary_color', $template->config['primary_color'] ?? '#4f46e5') }}" class="form-control form-control-color w-100">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Font</label>
                        <input type="text" name="config[font]" value="{{ old('config.font', $template->config['font'] ?? 'Inter, sans-serif') }}" class="form-control">
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="config[show_bank_details]" id="show_bank_details" value="1" {{ old('config.show_bank_details', $template->config['show_bank_details'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="show_bank_details">Show Bank Details</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="config[show_signature]" id="show_signature" value="1" {{ old('config.show_signature', $template->config['show_signature'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="show_signature">Show Signature</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="config[show_notes]" id="show_notes" value="1" {{ old('config.show_notes', $template->config['show_notes'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="show_notes">Show Notes</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_default" id="is_default" value="1" {{ old('is_default', $template->is_default ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_default">Set as Default</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ old('status', $template->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-2">
            <i class="bi bi-check-lg me-1"></i>{{ ($template->exists ?? false) ? 'Update Template' : 'Create Template' }}
        </button>
        <a href="{{ route('admin.quotation-templates.index') }}" class="btn btn-light border w-100">Cancel</a>
    </div>
</div>
