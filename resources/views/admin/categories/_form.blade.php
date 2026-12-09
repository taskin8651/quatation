@csrf
@if ($category->exists ?? false) @method('PUT') @endif

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Category Details</h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $category->slug ?? '') }}" class="form-control @error('slug') is-invalid @enderror" placeholder="auto-generated if left blank">
                        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Icon <span class="text-secondary fw-normal">(Bootstrap Icons name)</span></label>
                        <input type="text" name="icon" value="{{ old('icon', $category->icon ?? '') }}" class="form-control" placeholder="e.g. globe, cpu, server">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Image</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if (!empty($category->image))
                        <img src="{{ route('admin.assets.category', $category) }}" class="mt-2 rounded-3" style="height:60px;">
                    @endif
                </div>
            </div>
        </div>

        @if ($customFields->isNotEmpty())
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-1">Custom Fields</h6>
                    <p class="text-secondary small mb-3">Fields selected here will appear automatically on every item in this category.</p>
                    <div class="row">
                        @foreach ($customFields as $field)
                            <div class="col-md-6">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="custom_field_ids[]" value="{{ $field->id }}" id="cf{{ $field->id }}"
                                        {{ in_array($field->id, old('custom_field_ids', $assignedFieldIds ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="cf{{ $field->id }}">{{ $field->label }} <span class="text-secondary small">({{ $field->field_type }})</span></label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Organize</h6>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="form-control">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ old('status', $category->status ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-2">
            <i class="bi bi-check-lg me-1"></i>{{ ($category->exists ?? false) ? 'Update Category' : 'Create Category' }}
        </button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light border w-100">Cancel</a>
    </div>
</div>
