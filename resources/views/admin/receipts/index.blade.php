@extends('layouts.admin')

@section('title', 'Receipts')
@section('page-title', 'Receipts')

@section('content')
    <x-page-header icon="receipt-cutoff" title="Receipts" description="Auto-generated whenever a payment is recorded against an invoice." :count="$receipts->total()" color="teal" />

    <div class="card">
        <div class="card-body p-0">
            @if ($receipts->isEmpty())
                <x-empty-state icon="receipt-cutoff" title="No receipts yet" description="A receipt is generated automatically whenever a payment is recorded." />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Receipt #</th>
                                <th>Customer</th>
                                <th>Invoice</th>
                                <th>Date</th>
                                <th class="text-end pe-4">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($receipts as $receipt)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-success-subtle text-success"><i class="bi bi-receipt-cutoff"></i></span>
                                            <a href="{{ route('admin.receipts.show', $receipt) }}" class="text-decoration-none fw-semibold text-dark">{{ $receipt->receipt_number }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $receipt->customer->name }}</td>
                                    <td><a href="{{ route('admin.invoices.show', $receipt->invoice) }}" class="text-decoration-none">{{ $receipt->invoice->invoice_number }}</a></td>
                                    <td>{{ $receipt->issued_date->format('d M Y') }}</td>
                                    <td class="text-end pe-4 fw-semibold tnum">₹{{ number_format($receipt->payment->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($receipts->hasPages())
        <div class="mt-3">{{ $receipts->links() }}</div>
    @endif
@endsection
