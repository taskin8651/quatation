@csrf
@if ($termsCondition->exists ?? false) @method('PUT') @endif

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $termsCondition->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select">
                            @foreach (['general', 'payment', 'software', 'hardware', 'warranty', 'amc', 'delivery', 'hosting', 'custom'] as $type)
                                <option value="{{ $type }}" {{ old('type', $termsCondition->type ?? 'general') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Content <span class="text-danger">*</span></label>
                    <textarea name="content" rows="8" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $termsCondition->content ?? '') }}</textarea>
                    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ old('status', $termsCondition->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>{{ ($termsCondition->exists ?? false) ? 'Update Terms' : 'Create Terms' }}
        </button>
        <a href="{{ route('admin.terms-conditions.index') }}" class="btn btn-light border">Cancel</a>
    </div>
</div>
