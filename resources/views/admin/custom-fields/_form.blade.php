@csrf
@if ($customField->exists ?? false) @method('PUT') @endif

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Field Details</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Label <span class="text-danger">*</span></label>
                        <input type="text" name="label" value="{{ old('label', $customField->label ?? '') }}" class="form-control @error('label') is-invalid @enderror" required>
                        @error('label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Key <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $customField->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. number_of_screens" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Field Type <span class="text-danger">*</span></label>
                    <select name="field_type" id="field_type" class="form-select @error('field_type') is-invalid @enderror" required>
                        @foreach (['text', 'number', 'decimal', 'textarea', 'select', 'multiselect', 'radio', 'checkbox', 'date', 'file', 'boolean'] as $type)
                            <option value="{{ $type }}" {{ old('field_type', $customField->field_type ?? 'text') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                    @error('field_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Default Value</label>
                        <input type="text" name="default_value" value="{{ old('default_value', $customField->default_value ?? '') }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Help Text</label>
                        <input type="text" name="help_text" value="{{ old('help_text', $customField->help_text ?? '') }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4" id="options-card" style="display:none;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Options</h6>
                    <button type="button" class="btn btn-sm btn-light border" id="add-option"><i class="bi bi-plus-lg me-1"></i>Add Option</button>
                </div>
                <div id="options-wrapper">
                    @foreach (old('options', $customField->options ?? []) as $i => $option)
                        <div class="row g-2 mb-2 option-row">
                            <div class="col-6">
                                <input type="text" name="options[{{ $i }}][label]" value="{{ is_array($option) ? $option['label'] : $option->label }}" class="form-control" placeholder="Label">
                            </div>
                            <div class="col-5">
                                <input type="text" name="options[{{ $i }}][value]" value="{{ is_array($option) ? $option['value'] : $option->value }}" class="form-control" placeholder="Value">
                            </div>
                            <div class="col-1">
                                <button type="button" class="btn btn-light border remove-option"><i class="bi bi-x"></i></button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_required" id="is_required" value="1" {{ old('is_required', $customField->is_required ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_required">Required</label>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $customField->sort_order ?? 0) }}" class="form-control">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ old('status', $customField->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-2">
            <i class="bi bi-check-lg me-1"></i>{{ ($customField->exists ?? false) ? 'Update Field' : 'Create Field' }}
        </button>
        <a href="{{ route('admin.custom-fields.index') }}" class="btn btn-light border w-100">Cancel</a>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const typesWithOptions = ['select', 'multiselect', 'radio', 'checkbox'];
    const typeSelect = document.getElementById('field_type');
    const optionsCard = document.getElementById('options-card');
    const wrapper = document.getElementById('options-wrapper');

    function toggleOptions() {
        optionsCard.style.display = typesWithOptions.includes(typeSelect.value) ? 'block' : 'none';
    }

    typeSelect.addEventListener('change', toggleOptions);
    toggleOptions();

    document.getElementById('add-option').addEventListener('click', function () {
        const index = wrapper.querySelectorAll('.option-row').length;
        const row = document.createElement('div');
        row.className = 'row g-2 mb-2 option-row';
        row.innerHTML = `
            <div class="col-6"><input type="text" name="options[${index}][label]" class="form-control" placeholder="Label"></div>
            <div class="col-5"><input type="text" name="options[${index}][value]" class="form-control" placeholder="Value"></div>
            <div class="col-1"><button type="button" class="btn btn-light border remove-option"><i class="bi bi-x"></i></button></div>`;
        wrapper.appendChild(row);
    });

    wrapper.addEventListener('click', function (e) {
        if (e.target.closest('.remove-option')) {
            e.target.closest('.option-row').remove();
        }
    });
})();
</script>
@endpush
