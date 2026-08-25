@extends('layouts.admin')

@section('title', 'Record Payment')
@section('page-title', 'Record Payment')

@section('content')
    <x-form-header icon="credit-card" title="Record Payment" :description="'Against invoice '.$invoice->invoice_number" :back="route('admin.invoices.show', $invoice)" color="success" />

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Invoice {{ $invoice->invoice_number }}</h6>
                        <span class="text-secondary small">Balance Due: <strong class="text-danger">₹{{ number_format($invoice->balanceDue(), 2) }}</strong></span>
                    </div>

                    <form method="POST" action="{{ route('admin.payments.store', $invoice) }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="amount" value="{{ old('amount', $invoice->balanceDue()) }}" class="form-control @error('amount') is-invalid @enderror" required>
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Payment Date <span class="text-danger">*</span></label>
                                <input type="date" name="payment_date" value="{{ old('payment_date', now()->format('Y-m-d')) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" class="form-select">
                                    @foreach (\App\Models\Payment::METHODS as $method)
                                        <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $method)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Transaction ID</label>
                            <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" class="form-control">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Record Payment</button>
                        <a href="{{ route('admin.invoices.show', $invoice) }}" class="btn btn-light border">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
