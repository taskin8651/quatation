@csrf
@if ($customer->exists ?? false) @method('PUT') @endif

@php $c = fn($field, $default = '') => old($field, $customer->{$field} ?? $default); @endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Customer Details</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Customer Type <span class="text-danger">*</span></label>
                        <select name="customer_type" class="form-select">
                            @foreach (['individual', 'business', 'company', 'government'] as $type)
                                <option value="{{ $type }}" {{ $c('customer_type', 'individual') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ $c('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Company Name</label>
                        <input type="text" name="company_name" value="{{ $c('company_name') }}" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ $c('email') }}" class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" value="{{ $c('phone') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Alternate Phone</label>
                        <input type="text" name="alternate_phone" value="{{ $c('alternate_phone') }}" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">GSTIN</label>
                        <input type="text" name="gstin" value="{{ $c('gstin') }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">PAN</label>
                        <input type="text" name="pan" value="{{ $c('pan') }}" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Website</label>
                    <input type="url" name="website" value="{{ $c('website') }}" class="form-control" placeholder="https://">
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Address</h6>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Billing Address</label>
                    <textarea name="billing_address" rows="2" class="form-control">{{ $c('billing_address') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Shipping Address</label>
                    <textarea name="shipping_address" rows="2" class="form-control">{{ $c('shipping_address') }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">City</label>
                        <input type="text" name="city" value="{{ $c('city') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">State</label>
                        <input type="text" name="state" value="{{ $c('state') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Pincode</label>
                        <input type="text" name="pincode" value="{{ $c('pincode') }}" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Country</label>
                    <input type="text" name="country" value="{{ $c('country', 'India') }}" class="form-control">
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Notes</h6>
                <textarea name="notes" rows="3" class="form-control" placeholder="Internal notes about this customer">{{ $c('notes') }}</textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-4 sticky-sidebar" style="align-self:flex-start;">
        <div class="card mb-4">
            <div class="card-body">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ $c('status', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-2">
            <i class="bi bi-check-lg me-1"></i>{{ ($customer->exists ?? false) ? 'Update Customer' : 'Create Customer' }}
        </button>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-light border w-100">Cancel</a>
    </div>
</div>
