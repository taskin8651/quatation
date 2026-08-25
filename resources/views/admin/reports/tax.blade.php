@extends('layouts.admin')

@section('title', 'Tax Report')
@section('page-title', 'Tax Report')

@section('content')
    <x-page-header icon="receipt" title="Tax Report" description="Taxable amount and tax collected, grouped by tax rate." color="pink" />

    <form method="GET" class="list-toolbar mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="max-width:180px;">
            <span class="text-secondary small">to</span>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="max-width:180px;">
            <button class="btn btn-light border" type="submit">Filter</button>
        </div>
    </form>

    <div class="stat-card mb-4" style="max-width:320px;">
        <div class="text-secondary small mb-1">Total Tax Collected</div>
        <div class="stat-value">₹{{ number_format($totalTaxCollected, 2) }}</div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($rows->isEmpty())
                <x-empty-state icon="receipt" title="No taxable quotation items yet" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Tax</th>
                                <th>Rate</th>
                                <th>Line Items</th>
                                <th>Taxable Amount</th>
                                <th class="text-end pe-4">Tax Collected</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $row->tax_name }}</td>
                                    <td>{{ number_format($row->rate, 2) }}%</td>
                                    <td>{{ $row->line_count }}</td>
                                    <td>₹{{ number_format($row->taxable_amount, 2) }}</td>
                                    <td class="text-end pe-4">₹{{ number_format($row->tax_collected, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
