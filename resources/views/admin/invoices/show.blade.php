@extends('layouts.admin')

@section('title', $invoice->invoice_number)
@section('page-title', 'Invoice')

@section('content')
    @php
        $paymentIcons = [
            'cash' => 'cash-stack', 'upi' => 'phone', 'card' => 'credit-card',
            'bank_transfer' => 'bank', 'cheque' => 'receipt', 'other' => 'three-dots',
        ];
        $balanceDue = $invoice->balanceDue();
        $isPaid = $invoice->status === 'paid' || $balanceDue <= 0;
        $source = $invoice->quotation ? 'From Quotation '.$invoice->quotation->quotation_number
            : ($invoice->salesOrder ? 'From Sales Order '.$invoice->salesOrder->sales_order_number : 'Direct / POS Sale');
    @endphp

    <div class="page-hero mb-4">
        <div class="hero-content d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="quick-action-chip" style="cursor:default;">
                        <i class="bi bi-{{ $isPaid ? 'check-circle-fill' : ($invoice->isOverdue() ? 'exclamation-triangle-fill' : 'clock-history') }}"></i>
                        {{ ucfirst(str_replace('_', ' ', $invoice->displayStatus())) }}
                    </span>
                    <span class="opacity-75 small">{{ $source }}</span>
                </div>
                <h3 class="fw-bold mb-1"><i class="bi bi-file-earmark-spreadsheet me-1"></i>{{ $invoice->invoice_number }}</h3>
                <p class="mb-0 opacity-90">
                    <i class="bi bi-person me-1"></i>{{ $invoice->customer->name }}
                    <span class="opacity-75 mx-1">&middot;</span>
                    <i class="bi bi-calendar3 me-1"></i>{{ $invoice->invoice_date->format('d M Y') }}
                    @if ($invoice->due_date)
                        <span class="opacity-75 mx-1">&middot;</span>Due {{ $invoice->due_date->format('d M Y') }}
                    @endif
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3">
                <div class="pos-hero-stat text-center">
                    <div class="fs-5 fw-bold tnum lh-1">₹{{ number_format($invoice->grand_total, 2) }}</div>
                    <div class="small opacity-75">Grand Total</div>
                </div>
                <div class="pos-hero-stat text-center">
                    <div class="fs-5 fw-bold tnum lh-1">{{ $isPaid ? 'Paid in Full' : '₹'.number_format($balanceDue, 2) }}</div>
                    <div class="small opacity-75">{{ $isPaid ? 'Status' : 'Balance Due' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="list-toolbar mb-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <x-status-badge :status="$invoice->displayStatus()" />
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.invoices.pdf', $invoice) }}" class="btn btn-light border"><i class="bi bi-download me-1"></i>Download PDF</a>
            <div class="dropdown">
                <button class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-printer me-1"></i>Print</button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><a class="dropdown-item" href="{{ route('admin.invoices.print-a4', $invoice) }}" target="_blank"><i class="bi bi-file-earmark-text me-2"></i>Print A4 Invoice</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.invoices.print-pos', $invoice) }}" target="_blank"><i class="bi bi-receipt me-2"></i>Print POS Receipt</a></li>
                </ul>
            </div>
            @can('invoice.edit')
                @if (! in_array($invoice->status, ['paid', 'cancelled']))
                    <div class="dropdown">
                        <button class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown">Update Status</button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            @foreach (['draft', 'sent', 'cancelled'] as $status)
                                @if ($status !== $invoice->status)
                                    <li>
                                        <form action="{{ route('admin.invoices.status', $invoice) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button class="dropdown-item text-capitalize">Mark as {{ $status }}</button>
                                        </form>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endcan
            @can('payment.create')
                @if ($balanceDue > 0 && $invoice->status !== 'cancelled')
                    <a href="{{ route('admin.payments.create', $invoice) }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Record Payment</a>
                @endif
            @endcan
            @can('invoice.delete')
                @if ($invoice->status === 'draft')
                    <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" data-confirm="Delete this invoice?">
                        @csrf @method('DELETE')
                        <button class="btn btn-light border text-danger"><i class="bi bi-trash"></i></button>
                    </form>
                @endif
            @endcan
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header bg-transparent"><h6 class="fw-bold mb-0"><i class="bi bi-box-seam me-1 text-primary"></i>Items</h6></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Item</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Tax</th>
                                    <th class="text-end pe-4">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($invoice->items as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold">{{ $item->name }}</div>
                                            @if ($item->description)<div class="text-secondary small">{{ $item->description }}</div>@endif
                                        </td>
                                        <td class="text-end tnum">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} {{ $item->unit }}</td>
                                        <td class="text-end tnum">₹{{ number_format($item->unit_price, 2) }}</td>
                                        <td class="text-end tnum">{{ number_format($item->tax_rate_snapshot, 2) }}%</td>
                                        <td class="text-end pe-4 fw-semibold tnum">₹{{ number_format($item->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-transparent"><h6 class="fw-bold mb-0"><i class="bi bi-credit-card me-1 text-primary"></i>Payment History</h6></div>
                <div class="card-body p-0">
                    @if ($invoice->payments->isEmpty())
                        <x-empty-state icon="credit-card" title="No payments recorded yet" description="Payments recorded against this invoice will show up here." />
                    @else
                        <div class="table-responsive">
                            <table class="table table-modern align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Date</th>
                                        <th>Method</th>
                                        <th>Transaction ID</th>
                                        <th>Receipt</th>
                                        <th class="text-end pe-4">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice->payments as $payment)
                                        <tr>
                                            <td class="ps-4">{{ $payment->payment_date->format('d M Y') }}</td>
                                            <td>
                                                <span class="d-inline-flex align-items-center gap-2">
                                                    <i class="bi bi-{{ $paymentIcons[$payment->payment_method] ?? 'wallet2' }} text-primary"></i>
                                                    <span class="text-capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</span>
                                                </span>
                                            </td>
                                            <td>{{ $payment->transaction_id ?? '—' }}</td>
                                            <td>
                                                @if ($payment->receipt)
                                                    <a href="{{ route('admin.receipts.show', $payment->receipt) }}" class="text-decoration-none">{{ $payment->receipt->receipt_number }}</a>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4 fw-semibold tnum text-success">+ ₹{{ number_format($payment->amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3 sticky-sidebar">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-receipt-cutoff me-1 text-primary"></i>Summary</h6>
                    <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Customer</span><span class="fw-semibold">{{ $invoice->customer->name }}</span></div>
                    @if ($invoice->salesOrder)
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Sales Order</span><a href="{{ route('admin.sales-orders.show', $invoice->salesOrder) }}">{{ $invoice->salesOrder->sales_order_number }}</a></div>
                    @endif
                    <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Invoice Date</span><span>{{ $invoice->invoice_date->format('d M Y') }}</span></div>
                    <div class="d-flex justify-content-between small mb-3"><span class="text-secondary">Due Date</span><span>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</span></div>

                    <hr>

                    <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Subtotal</span><span class="tnum">₹{{ number_format($invoice->subtotal, 2) }}</span></div>
                    <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Discount</span><span class="tnum text-danger">- ₹{{ number_format($invoice->discount_amount, 2) }}</span></div>
                    <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Tax</span><span class="tnum">₹{{ number_format($invoice->tax_total, 2) }}</span></div>
                    @if ($invoice->shipping > 0)
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Shipping</span><span class="tnum">₹{{ number_format($invoice->shipping, 2) }}</span></div>
                    @endif

                    <div class="total-highlight d-flex justify-content-between align-items-center mt-3 mb-2">
                        <span class="fw-semibold opacity-90">Grand Total</span>
                        <span class="fs-5 fw-bold tnum">₹{{ number_format($invoice->grand_total, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between small mb-2 mt-3"><span class="text-secondary">Paid</span><span class="fw-semibold text-success tnum">₹{{ number_format($invoice->paid_amount, 2) }}</span></div>

                    <div class="total-highlight {{ $isPaid ? 'is-success' : 'is-danger' }} d-flex justify-content-between align-items-center">
                        <span class="fw-semibold opacity-90"><i class="bi bi-{{ $isPaid ? 'check-circle' : 'exclamation-circle' }} me-1"></i>{{ $isPaid ? 'Fully Paid' : 'Balance Due' }}</span>
                        <span class="fs-5 fw-bold tnum">{{ $isPaid ? '₹0.00' : '₹'.number_format($balanceDue, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
