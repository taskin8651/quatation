@extends('layouts.admin')

@section('title', 'Cash Flow Report')
@section('page-title', 'Cash Flow Report')

@section('content')
    <x-page-header icon="arrow-left-right" title="Cash Flow Report" description="Money collected from customers vs money paid out, side by side." color="teal" />

    <form method="GET" class="list-toolbar mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="max-width:180px;">
            <span class="text-secondary small">to</span>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="max-width:180px;">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            <x-clear-filters :route="route('admin.reports.cash-flow')" />
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-success-subtle text-success mb-2"><i class="bi bi-arrow-down-circle"></i></div>
                <div class="stat-value text-success">₹{{ number_format($summary['total_in'], 2) }}</div>
                <div class="text-secondary small">Money In &middot; payments received</div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-danger-subtle text-danger mb-2"><i class="bi bi-arrow-up-circle"></i></div>
                <div class="stat-value text-danger">₹{{ number_format($summary['total_out'], 2) }}</div>
                <div class="text-secondary small">Money Out &middot; expenses paid</div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon {{ $summary['net'] >= 0 ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning' }} mb-2"><i class="bi bi-piggy-bank"></i></div>
                <div class="stat-value {{ $summary['net'] >= 0 ? '' : 'text-warning' }}">₹{{ number_format($summary['net'], 2) }}</div>
                <div class="text-secondary small">Net Cash Flow</div>
            </div>
        </div>
    </div>

    @if ($monthly->isNotEmpty())
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-line me-1 text-primary"></i>Monthly In vs Out</h6>
                <canvas id="cashFlowChart" height="100"></canvas>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent"><h6 class="fw-bold mb-0">Monthly Breakdown</h6></div>
        <div class="card-body p-0">
            @if ($monthly->isEmpty())
                <x-empty-state icon="arrow-left-right" title="No cash flow data for this period" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Month</th>
                                <th>Money In</th>
                                <th>Money Out</th>
                                <th class="pe-4">Net</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($monthly as $row)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ \Carbon\Carbon::createFromFormat('Y-m', $row->month)->format('M Y') }}</td>
                                    <td class="tnum text-success">₹{{ number_format($row->total_in, 2) }}</td>
                                    <td class="tnum text-danger">₹{{ number_format($row->total_out, 2) }}</td>
                                    <td class="pe-4 tnum fw-semibold">₹{{ number_format($row->total_in - $row->total_out, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    @if ($monthly->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Chart.defaults.font.family = "'Plus Jakarta Sans', 'Inter', sans-serif";

                new Chart(document.getElementById('cashFlowChart'), {
                    type: 'bar',
                    data: {
                        labels: @json($monthly->map(fn ($row) => \Carbon\Carbon::createFromFormat('Y-m', $row->month)->format('M Y'))),
                        datasets: [
                            { label: 'Money In (₹)', data: @json($monthly->pluck('total_in')), backgroundColor: '#16a34a', borderRadius: 8, maxBarThickness: 28 },
                            { label: 'Money Out (₹)', data: @json($monthly->pluck('total_out')), backgroundColor: '#dc2626', borderRadius: 8, maxBarThickness: 28 },
                        ],
                    },
                    options: {
                        responsive: true,
                        interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } },
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#f0f1f7' }, ticks: { callback: (v) => '₹' + v.toLocaleString('en-IN') } },
                            x: { grid: { display: false } },
                        },
                    },
                });
            });
        </script>
    @endif
@endpush
