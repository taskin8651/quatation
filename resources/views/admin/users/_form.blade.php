@csrf
@if ($user->exists ?? false) @method('PUT') @endif

@php $v = fn($field, $default = '') => old($field, $user->{$field} ?? $default); @endphp

<div class="row">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">User Details</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ $v('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ $v('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" value="{{ $v('phone') }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Avatar</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Password {{ ($user->exists ?? false) ? '' : '*' }}</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ ($user->exists ?? false) ? 'Leave blank to keep current password' : '' }}" {{ ($user->exists ?? false) ? '' : 'required' }}>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="">Select role</option>
                            @foreach ($roles as $roleName)
                                <option value="{{ $roleName }}" {{ old('role', $user->roles->first()->name ?? '') === $roleName ? 'selected' : '' }}>{{ $roleName }}</option>
                            @endforeach
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                @if (auth()->user()->isSuperAdmin())
                    <div class="mb-1">
                        <label class="form-label fw-semibold">Company</label>
                        <select name="company_id" class="form-select ts-select" data-placeholder="Search companies...">
                            <option value="">None (Super Admin / global)</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" {{ $v('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5 sticky-sidebar" style="align-self:flex-start;">
        <div class="card mb-4">
            <div class="card-body">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ $v('status', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-2">
            <i class="bi bi-check-lg me-1"></i>{{ ($user->exists ?? false) ? 'Update User' : 'Create User' }}
        </button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-light border w-100">Cancel</a>
    </div>
</div>
