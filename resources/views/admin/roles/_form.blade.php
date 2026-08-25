@csrf
@if ($role->exists ?? false) @method('PUT') @endif

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <label class="form-label fw-semibold">Role Name <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name', $role->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Permissions</h6>
                @foreach ($groupedPermissions as $module => $permissions)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold text-capitalize">{{ str_replace('-', ' ', $module) }}</span>
                            <div class="form-check form-switch mb-0">
                                <input type="checkbox" class="form-check-input module-toggle" data-module="{{ $module }}">
                                <label class="form-check-label small text-secondary">Select all</label>
                            </div>
                        </div>
                        <div class="row">
                            @foreach ($permissions as $permission)
                                <div class="col-md-3 col-6">
                                    <div class="form-check mb-1">
                                        <input class="form-check-input perm-checkbox" type="checkbox" data-module="{{ $module }}" name="permissions[]" value="{{ $permission->name }}" id="perm{{ $permission->id }}"
                                            {{ in_array($permission->name, old('permissions', $assignedPermissions)) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="perm{{ $permission->id }}">{{ \Illuminate\Support\Str::after($permission->name, '.') }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>{{ ($role->exists ?? false) ? 'Update Role' : 'Create Role' }}
        </button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-light border">Cancel</a>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.module-toggle').forEach((toggle) => {
        const module = toggle.dataset.module;
        const checkboxes = document.querySelectorAll(`.perm-checkbox[data-module="${module}"]`);
        toggle.checked = Array.from(checkboxes).every((c) => c.checked);
        toggle.addEventListener('change', () => checkboxes.forEach((c) => { c.checked = toggle.checked; }));
    });
</script>
@endpush
