@csrf
@if ($expenseCategory->exists ?? false) @method('PUT') @endif

<div class="row">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Category Details</h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $expenseCategory->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Rent" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ old('status', $expenseCategory->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>{{ ($expenseCategory->exists ?? false) ? 'Update Category' : 'Create Category' }}
        </button>
        <a href="{{ route('admin.expense-categories.index') }}" class="btn btn-light border">Cancel</a>
    </div>
</div>
