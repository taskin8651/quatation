@extends('layouts.admin')

@section('title', 'Sales Orders')
@section('page-title', 'Sales Orders')

@section('content')
    <x-page-header icon="cart-check" title="Sales Orders" description="Created automatically once a quotation is accepted." :count="$salesOrders->total()" color="info" />

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search sales orders...">
            </div>
            <select name="status" class="form-select" onchange="this.form.submit()" style="max-width:180px;">
                <option value="">All Statuses</option>
                @foreach (\App\Models\SalesOrder::STATUSES as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn btn-light border" type="submit">Search</button>
            <x-clear-filters :route="route('admin.sales-orders.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($salesOrders->isEmpty())
                <x-empty-state icon="cart-check" title="No sales orders yet" description="Sales orders are created from accepted quotations." />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Order #</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($salesOrders as $salesOrder)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-info-subtle text-info"><i class="bi bi-cart-check"></i></span>
                                            <a href="{{ route('admin.sales-orders.show', $salesOrder) }}" class="text-decoration-none fw-semibold text-dark">{{ $salesOrder->sales_order_number }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $salesOrder->customer->name }}</td>
                                    <td>{{ $salesOrder->order_date->format('d M Y') }}</td>
                                    <td><x-status-badge :status="$salesOrder->status" /></td>
                                    <td class="text-end pe-4 tnum">₹{{ number_format($salesOrder->grand_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($salesOrders->hasPages())
        <div class="mt-3">{{ $salesOrders->links() }}</div>
    @endif
@endsection
