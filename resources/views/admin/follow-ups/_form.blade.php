@csrf
@if ($followUp->exists ?? false) @method('PUT') @endif

@php $v = fn($field, $default = '') => old($field, $followUp->{$field} ?? $default); @endphp

<div class="row">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Customer <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select ts-select @error('customer_id') is-invalid @enderror" data-placeholder="Search customers..." required>
                            <option value="">Select customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ $v('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                        @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Related Quotation</label>
                        <select name="quotation_id" class="form-select ts-select" data-placeholder="Search quotations...">
                            <option value="">None</option>
                            @foreach ($quotations as $quotation)
                                <option value="{{ $quotation->id }}" {{ $v('quotation_id') == $quotation->id ? 'selected' : '' }}>{{ $quotation->quotation_number }} — {{ $quotation->customer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Follow-up Date <span class="text-danger">*</span></label>
                        <input type="date" name="follow_up_date" value="{{ $v('follow_up_date', now()->addDay()->format('Y-m-d')) }}" class="form-control @error('follow_up_date') is-invalid @enderror" required>
                        @error('follow_up_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Reminder Date</label>
                        <input type="date" name="reminder_date" value="{{ $v('reminder_date') }}" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Assigned To</label>
                        <select name="assigned_to" class="form-select">
                            <option value="">Unassigned</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ $v('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select">
                            @foreach (['pending', 'completed', 'cancelled'] as $status)
                                <option value="{{ $status }}" {{ $v('status', 'pending') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-1">
                    <label class="form-label fw-semibold">Notes</label>
                    <textarea name="notes" rows="3" class="form-control">{{ $v('notes') }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>{{ ($followUp->exists ?? false) ? 'Update Follow-up' : 'Create Follow-up' }}
        </button>
        <a href="{{ route('admin.follow-ups.index') }}" class="btn btn-light border">Cancel</a>
    </div>
</div>
