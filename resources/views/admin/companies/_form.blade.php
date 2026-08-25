@csrf
@if ($company->exists ?? false) @method('PUT') @endif

@php $c = fn($field, $default = '') => old($field, $company->{$field} ?? $default); @endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Basic Information</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ $c('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Legal Name</label>
                        <input type="text" name="legal_name" value="{{ $c('legal_name') }}" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ $c('email') }}" class="form-control">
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
                        <label class="form-label fw-semibold">Website</label>
                        <input type="url" name="website" value="{{ $c('website') }}" class="form-control" placeholder="https://">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Currency <span class="text-danger">*</span></label>
                        <input type="text" name="currency" value="{{ $c('currency', 'INR') }}" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Address</label>
                    <textarea name="address" rows="2" class="form-control">{{ $c('address') }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">City</label>
                        <input type="text" name="city" value="{{ $c('city') }}" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">State</label>
                        <input type="text" name="state" value="{{ $c('state') }}" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">Country</label>
                        <input type="text" name="country" value="{{ $c('country', 'India') }}" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">Pincode</label>
                        <input type="text" name="pincode" value="{{ $c('pincode') }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Legal &amp; Tax Details</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">GSTIN</label>
                        <input type="text" name="gstin" value="{{ $c('gstin') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">PAN</label>
                        <input type="text" name="pan" value="{{ $c('pan') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">CIN</label>
                        <input type="text" name="cin" value="{{ $c('cin') }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Bank Details</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Bank Name</label>
                        <input type="text" name="bank_name" value="{{ $c('bank_name') }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Account Holder</label>
                        <input type="text" name="account_holder" value="{{ $c('account_holder') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Account Number</label>
                        <input type="text" name="account_number" value="{{ $c('account_number') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">IFSC</label>
                        <input type="text" name="ifsc" value="{{ $c('ifsc') }}" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Branch</label>
                        <input type="text" name="branch" value="{{ $c('branch') }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">UPI ID</label>
                        <input type="text" name="upi" value="{{ $c('upi') }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Authorized Signatory &amp; Terms</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Authorized Person</label>
                        <input type="text" name="authorized_person" value="{{ $c('authorized_person') }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Designation</label>
                        <input type="text" name="designation" value="{{ $c('designation') }}" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Default Terms</label>
                    <textarea name="terms" rows="4" class="form-control">{{ $c('terms') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 sticky-sidebar" style="align-self:flex-start;">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Branding</h6>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Logo</label>
                    <input type="file" name="logo" class="form-control" accept="image/*">
                    @if (!empty($company->logo))
                        <img src="{{ asset('storage/'.$company->logo) }}" class="mt-2 rounded-3 border" style="height:60px;">
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Favicon</label>
                    <input type="file" name="favicon" class="form-control" accept="image/*">
                </div>
                <div class="mb-1">
                    <label class="form-label fw-semibold">Signature</label>
                    <input type="file" name="signature" class="form-control" accept="image/*">
                    @if (!empty($company->signature))
                        <img src="{{ asset('storage/'.$company->signature) }}" class="mt-2 rounded-3 border" style="height:50px;">
                    @endif
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Quotation Numbering</h6>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Prefix</label>
                    <input type="text" name="quotation_prefix" value="{{ $c('quotation_prefix', 'QT') }}" class="form-control @error('quotation_prefix') is-invalid @enderror" required>
                    @error('quotation_prefix')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Number Format</label>
                    <input type="text" name="quotation_number_format" value="{{ $c('quotation_number_format', '{PREFIX}-{YEAR}-{NUMBER}') }}" class="form-control @error('quotation_number_format') is-invalid @enderror" required>
                    <div class="form-text">Placeholders: {PREFIX}, {YEAR}, {NUMBER}</div>
                    @error('quotation_number_format')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-1">
                    <label class="form-label fw-semibold">Number Padding</label>
                    <input type="number" name="quotation_number_padding" value="{{ $c('quotation_number_padding', 4) }}" min="1" max="10" class="form-control">
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ $c('status', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-2">
            <i class="bi bi-check-lg me-1"></i>{{ ($company->exists ?? false) ? 'Update Company' : 'Create Company' }}
        </button>
        @if (auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.companies.index') }}" class="btn btn-light border w-100">Cancel</a>
        @endif
    </div>
</div>
