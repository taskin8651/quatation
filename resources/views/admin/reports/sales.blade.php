@extends('layouts.admin')

@section('title', 'Sales Report')
@section('page-title', 'Sales Report')

@section('content')
    <x-page-header icon="graph-up-arrow" title="Sales Report" description="Total, accepted, rejected and pending quotation value with monthly trend." color="success" />

    <form method="GET" class="list-toolbar mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="max-width:180px;">
            <span class="text-secondary small">to</span>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="max-width:180px;">
            <button class="btn btn-light border" type="submit">Filter</button>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card h-100">
                <div class="text-secondary small mb-1">Total Value</div>
                <div class="fs-4 fw-bold">₹{{ number_format($summary['total_value'], 2) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card h-100">
                <div class="text-secondary small mb-1">Accepted Value</div>
                <div class="fs-4 fw-bold text-success">₹{{ number_format($summary['accepted_value'], 2) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card h-100">
                <div class="text-secondary small mb-1">Rejected Value</div>
                <div class="fs-4 fw-bold text-danger">₹{{ number_format($summary['rejected_value'], 2) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card h-100">
                <div class="text-secondary small mb-1">Pending Value</div>
                <div class="fs-4 fw-bold">₹{{ number_format($summary['pending_value'], 2) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-transparent"><h6 class="fw-bold mb-0">Monthly Breakdown</h6></div>
        <div class="card-body p-0">
            @if ($monthly->isEmpty())
                <x-empty-state icon="graph-up-arrow" title="No sales data for this period" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Month</th>
                                <th>Quotations</th>
                                <th>Total Value</th>
                                <th class="text-end pe-4">Accepted Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($monthly as $row)
                                <tr>
                                    <td class="ps-4">{{ \Carbon\Carbon::createFromFormat('Y-m', $row->month)->format('M Y') }}</td>
                                    <td>{{ $row->total_count }}</td>
                                    <td>₹{{ number_format($row->total_value, 2) }}</td>
                                    <td class="text-end pe-4">₹{{ number_format($row->accepted_value, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
