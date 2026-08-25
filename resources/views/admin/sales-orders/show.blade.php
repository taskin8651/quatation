@extends('layouts.admin')

@section('title', $salesOrder->sales_order_number)
@section('page-title', 'Sales Order')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <h5 class="fw-bold mb-0">{{ $salesOrder->sales_order_number }}</h5>
            <x-status-badge :status="$salesOrder->status" />
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('salesorder.edit')
                <div class="dropdown">
                    <button class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown">Update Status</button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        @foreach (\App\Models\SalesOrder::STATUSES as $status)
                            @if ($status !== $salesOrder->status)
                                <li>
                                    <form action="{{ route('admin.sales-orders.status', $salesOrder) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $status }}">
                                        <button class="dropdown-item text-capitalize">Mark as {{ $status }}</button>
                                    </form>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endcan
            @can('invoice.create')
                @if ($salesOrder->invoices->isEmpty())
                    <form action="{{ route('admin.sales-orders.create-invoice', $salesOrder) }}" method="POST">
                        @csrf
                        <button class="btn btn-primary"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Create Invoice</button>
                    </form>
                @endif
            @endcan
            @can('salesorder.delete')
                @if ($salesOrder->status === 'draft')
                    <form action="{{ route('admin.sales-orders.destroy', $salesOrder) }}" method="POST" data-confirm="Delete this sales order?">
                        @csrf @method('DELETE')
                        <button class="btn btn-light border text-danger"><i class="bi bi-trash"></i></button>
                    </form>
                @endif
            @endcan
        </div>
    </div>

    @if ($salesOrder->invoices->isNotEmpty())
        <div class="alert alert-info d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-info-circle"></i>
            Invoice <a href="{{ route('admin.invoices.show', $salesOrder->invoices->first()) }}" class="fw-semibold">{{ $salesOrder->invoices->first()->invoice_number }}</a> has already been created for this order.
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header bg-transparent"><h6 class="fw-bold mb-0">Items</h6></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Item</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end pe-4">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($salesOrder->items as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold">{{ $item->name }}</div>
                                            @if ($item->description)<div class="text-secondary small">{{ $item->description }}</div>@endif
                                        </td>
                                        <td class="text-end">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} {{ $item->unit }}</td>
                                        <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                        <td class="text-end pe-4 fw-semibold">₹{{ number_format($item->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Summary</h6>
                    <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Customer</span><span>{{ $salesOrder->customer->name }}</span></div>
                    @if ($salesOrder->quotation)
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">From Quotation</span><a href="{{ route('admin.quotations.show', $salesOrder->quotation) }}">{{ $salesOrder->quotation->quotation_number }}</a></div>
                    @endif
                    <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Order Date</span><span>{{ $salesOrder->order_date->format('d M Y') }}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Subtotal</span><span>₹{{ number_format($salesOrder->subtotal, 2) }}</span></div>
                    <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Discount</span><span>- ₹{{ number_format($salesOrder->discount_amount, 2) }}</span></div>
                    <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Tax</span><span>₹{{ number_format($salesOrder->tax_total, 2) }}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold"><span>Grand Total</span><span>₹{{ number_format($salesOrder->grand_total, 2) }}</span></div>
                </div>
            </div>
        </div>
    </div>
@endsection
