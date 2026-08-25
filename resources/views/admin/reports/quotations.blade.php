@extends('layouts.admin')

@section('title', 'Quotation Report')
@section('page-title', 'Quotation Report')

@section('content')
    <x-page-header icon="bar-chart" title="Quotation Report" description="Filter by customer, status, date range and user." color="primary" />

    <form method="GET" class="list-toolbar mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <select name="customer_id" class="form-select ts-select" data-placeholder="All Customers" style="max-width:220px;">
                <option value="">All Customers</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select" style="max-width:160px;">
                <option value="">All Statuses</option>
                @foreach (['draft', 'sent', 'viewed', 'accepted', 'rejected', 'expired', 'cancelled'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <select name="user_id" class="form-select" style="max-width:180px;">
                <option value="">All Users</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="max-width:160px;">
            <span class="text-secondary small">to</span>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="max-width:160px;">
            <button class="btn btn-light border" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            @if ($quotations->isEmpty())
                <x-empty-state icon="bar-chart" title="No quotations match these filters" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Quotation #</th>
                                <th>Customer</th>
                                <th>Created By</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($quotations as $quotation)
                                <tr>
                                    <td class="ps-4"><a href="{{ route('admin.quotations.show', $quotation) }}" class="text-decoration-none fw-semibold">{{ $quotation->quotation_number }}</a></td>
                                    <td>{{ $quotation->customer->name }}</td>
                                    <td>{{ $quotation->creator->name ?? '—' }}</td>
                                    <td>{{ $quotation->quotation_date->format('d M Y') }}</td>
                                    <td><x-status-badge :status="$quotation->status" /></td>
                                    <td class="text-end pe-4">₹{{ number_format($quotation->grand_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td class="ps-4" colspan="5">Total (this page)</td>
                                <td class="text-end pe-4">₹{{ number_format($quotations->sum('grand_total'), 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($quotations->hasPages())
        <div class="mt-3">{{ $quotations->links() }}</div>
    @endif
@endsection
