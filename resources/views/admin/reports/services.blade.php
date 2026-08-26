@extends('layouts.admin')

@section('title', 'Service Report')
@section('page-title', 'Service Report')

@section('content')
    <x-page-header icon="box-seam" title="Service Report" description="Most quoted products and services by revenue and quantity." color="warning" />

    <form method="GET" class="list-toolbar mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="max-width:180px;">
            <span class="text-secondary small">to</span>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="max-width:180px;">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            @if (request('date_from') || request('date_to'))
                <a href="{{ route('admin.reports.services') }}" class="btn btn-light border">Clear</a>
            @endif
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-warning-subtle text-warning mb-2"><i class="bi bi-box-seam"></i></div>
                <div class="stat-value">{{ number_format($totals->unique_items ?? 0) }}</div>
                <div class="text-secondary small">Distinct Items Quoted</div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-success-subtle text-success mb-2"><i class="bi bi-cash-stack"></i></div>
                <div class="stat-value text-success">₹{{ number_format($totals->total_revenue ?? 0, 2) }}</div>
                <div class="text-secondary small">Total Revenue</div>
            </div>
        </div>
        <div class="col-md-4 col-12">
            <div class="stat-card h-100">
                <div class="stat-icon bg-info-subtle text-info mb-2"><i class="bi bi-stack"></i></div>
                <div class="stat-value">{{ rtrim(rtrim(number_format($totals->total_quantity ?? 0, 2), '0'), '.') }}</div>
                <div class="text-secondary small">Total Quantity Sold</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            @if ($items->isEmpty())
                <x-empty-state icon="box-seam" title="No items quoted yet" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Item</th>
                                <th>Times Quoted</th>
                                <th>Total Quantity</th>
                                <th class="pe-4" style="width:260px;">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                @php
                                    $rank = $loop->iteration + ($items->currentPage() - 1) * $items->perPage();
                                    $share = $topRevenue > 0 ? ($item->revenue / $topRevenue) * 100 : 0;
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        @if ($rank <= 3)
                                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" style="width:26px;height:26px;font-size:.72rem;background:{{ ['#fde68a','#e5e7eb','#fbcfe8'][$rank - 1] }};color:#78350f;">{{ $rank }}</span>
                                        @else
                                            <span class="text-secondary small">{{ $rank }}</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $item->name }}</td>
                                    <td>{{ $item->times_quoted }}</td>
                                    <td>{{ rtrim(rtrim(number_format($item->total_quantity, 2), '0'), '.') }}</td>
                                    <td class="pe-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height:6px;">
                                                <div class="progress-bar bg-warning" style="width: {{ round($share) }}%"></div>
                                            </div>
                                            <span class="small fw-semibold tnum" style="width:100px;text-align:right;">₹{{ number_format($item->revenue, 2) }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($items->hasPages())
        <div class="mt-3">{{ $items->links() }}</div>
    @endif
@endsection
