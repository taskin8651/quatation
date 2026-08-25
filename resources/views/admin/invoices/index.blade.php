@extends('layouts.admin')

@section('title', 'Invoices')
@section('page-title', 'Invoices')

@section('content')
    <x-page-header icon="file-earmark-spreadsheet" title="Invoices" description="Billed from a sales order or directly from an accepted quotation." :count="$invoices->total()" color="primary" />

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search invoices...">
            </div>
            <select name="status" class="form-select" onchange="this.form.submit()" style="max-width:180px;">
                <option value="">All Statuses</option>
                @foreach (['draft', 'sent', 'partially_paid', 'paid', 'overdue', 'cancelled'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
            <button class="btn btn-light border" type="submit">Search</button>
            <x-clear-filters :route="route('admin.invoices.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($invoices->isEmpty())
                <x-empty-state icon="file-earmark-spreadsheet" title="No invoices yet" description="Invoices are created from a sales order or directly from an accepted quotation." />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Invoice #</th>
                                <th>Customer</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Paid</th>
                                <th class="text-end pe-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoices as $invoice)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-primary-subtle text-primary"><i class="bi bi-file-earmark-spreadsheet"></i></span>
                                            <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-decoration-none fw-semibold text-dark">{{ $invoice->invoice_number }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $invoice->customer->name }}</td>
                                    <td>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</td>
                                    <td><x-status-badge :status="$invoice->displayStatus()" /></td>
                                    <td class="tnum">₹{{ number_format($invoice->paid_amount, 2) }}</td>
                                    <td class="text-end pe-4 tnum">₹{{ number_format($invoice->grand_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($invoices->hasPages())
        <div class="mt-3">{{ $invoices->links() }}</div>
    @endif
@endsection
