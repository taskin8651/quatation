@csrf
@if ($taxRate->exists ?? false) @method('PUT') @endif

<div class="row">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Tax Rate Details</h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $taxRate->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. GST 18%" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" value="{{ old('code', $taxRate->code ?? '') }}" class="form-control @error('code') is-invalid @enderror" required>
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select">
                            @foreach (['gst', 'cgst', 'sgst', 'igst', 'other'] as $type)
                                <option value="{{ $type }}" {{ old('type', $taxRate->type ?? 'gst') === $type ? 'selected' : '' }}>{{ strtoupper($type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Rate (%) <span class="text-danger">*</span></label>
                        <input type="number" step="0.001" name="rate" value="{{ old('rate', $taxRate->rate ?? '') }}" class="form-control @error('rate') is-invalid @enderror" required>
                        @error('rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ old('status', $taxRate->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>{{ ($taxRate->exists ?? false) ? 'Update Tax Rate' : 'Create Tax Rate' }}
        </button>
        <a href="{{ route('admin.tax-rates.index') }}" class="btn btn-light border">Cancel</a>
    </div>
</div>
