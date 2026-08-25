@extends('layouts.admin')

@section('title', 'Payments')
@section('page-title', 'Payments')

@section('content')
    <x-page-header icon="credit-card" title="Payments" description="Every payment recorded against an invoice." :count="$payments->total()" color="success" />

    <div class="card">
        <div class="card-body p-0">
            @if ($payments->isEmpty())
                <x-empty-state icon="credit-card" title="No payments recorded yet" description="Payments are recorded against an invoice from its detail page." />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Customer</th>
                                <th>Invoice</th>
                                <th>Method</th>
                                <th class="text-end pe-4">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $methodIcons = ['cash' => 'cash', 'bank_transfer' => 'bank', 'upi' => 'phone', 'card' => 'credit-card', 'cheque' => 'postcard', 'other' => 'three-dots'];
                            @endphp
                            @foreach ($payments as $payment)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-success-subtle text-success"><i class="bi bi-{{ $methodIcons[$payment->payment_method] ?? 'cash-coin' }}"></i></span>
                                            {{ $payment->payment_date->format('d M Y') }}
                                        </div>
                                    </td>
                                    <td>{{ $payment->customer->name }}</td>
                                    <td><a href="{{ route('admin.invoices.show', $payment->invoice) }}" class="text-decoration-none">{{ $payment->invoice->invoice_number }}</a></td>
                                    <td class="text-capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                                    <td class="text-end pe-4 fw-semibold text-success tnum">+ ₹{{ number_format($payment->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($payments->hasPages())
        <div class="mt-3">{{ $payments->links() }}</div>
    @endif
@endsection
