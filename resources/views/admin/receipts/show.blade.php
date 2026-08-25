@extends('layouts.admin')

@section('title', $receipt->receipt_number)
@section('page-title', 'Receipt')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">{{ $receipt->receipt_number }}</h5>
        <a href="{{ route('admin.receipts.pdf', $receipt) }}" class="btn btn-light border"><i class="bi bi-download me-1"></i>Download PDF</a>
    </div>

    <div class="card" style="max-width:520px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <div class="text-secondary small">Amount Received</div>
                <div class="display-6 fw-bold text-success">₹{{ number_format($receipt->payment->amount, 2) }}</div>
            </div>
            <dl class="row small mb-0">
                <dt class="col-5 text-secondary">Received From</dt><dd class="col-7">{{ $receipt->customer->name }}</dd>
                <dt class="col-5 text-secondary">Against Invoice</dt><dd class="col-7"><a href="{{ route('admin.invoices.show', $receipt->invoice) }}">{{ $receipt->invoice->invoice_number }}</a></dd>
                <dt class="col-5 text-secondary">Payment Date</dt><dd class="col-7">{{ $receipt->payment->payment_date->format('d M Y') }}</dd>
                <dt class="col-5 text-secondary">Method</dt><dd class="col-7 text-capitalize">{{ str_replace('_', ' ', $receipt->payment->payment_method) }}</dd>
                @if ($receipt->payment->transaction_id)
                    <dt class="col-5 text-secondary">Transaction ID</dt><dd class="col-7">{{ $receipt->payment->transaction_id }}</dd>
                @endif
                <dt class="col-5 text-secondary">Issued On</dt><dd class="col-7">{{ $receipt->issued_date->format('d M Y') }}</dd>
            </dl>
        </div>
    </div>
@endsection
