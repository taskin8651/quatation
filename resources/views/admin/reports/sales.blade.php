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
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            @if (request('date_from') || request('date_to'))
                <a href="{{ route('admin.reports.sales') }}" class="btn btn-light border">Clear</a>
            @endif
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-primary-subtle text-primary mb-2"><i class="bi bi-stack"></i></div>
                <div class="stat-value">₹{{ number_format($summary['total_value'], 2) }}</div>
                <div class="text-secondary small">Total Value &middot; {{ number_format($summary['total_count']) }} quotations</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-success-subtle text-success mb-2"><i class="bi bi-check-circle"></i></div>
                <div class="stat-value text-success">₹{{ number_format($summary['accepted_value'], 2) }}</div>
                <div class="text-secondary small">Accepted &middot; {{ number_format($summary['accepted_count']) }} won</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-danger-subtle text-danger mb-2"><i class="bi bi-x-circle"></i></div>
                <div class="stat-value text-danger">₹{{ number_format($summary['rejected_value'], 2) }}</div>
                <div class="text-secondary small">Rejected &middot; {{ number_format($summary['rejected_count']) }} lost</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-warning-subtle text-warning mb-2"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-value">₹{{ number_format($summary['pending_value'], 2) }}</div>
                <div class="text-secondary small">Pending &middot; {{ number_format($summary['pending_count']) }} in progress</div>
            </div>
        </div>
    </div>

    @if ($monthly->isNotEmpty())
        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line me-1 text-primary"></i>Monthly Trend</h6>
                            <span class="badge text-bg-light border">{{ $monthly->count() }} months</span>
                        </div>
                        <canvas id="salesTrendChart" height="100"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart me-1 text-primary"></i>Value by Status</h6>
                        <canvas id="salesStatusChart" height="220"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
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
                                <th>Accepted Value</th>
                                <th class="pe-4" style="width:160px;">Win Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($monthly as $row)
                                @php $winRate = $row->total_value > 0 ? ($row->accepted_value / $row->total_value) * 100 : 0; @endphp
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ \Carbon\Carbon::createFromFormat('Y-m', $row->month)->format('M Y') }}</td>
                                    <td>{{ $row->total_count }}</td>
                                    <td class="tnum">₹{{ number_format($row->total_value, 2) }}</td>
                                    <td class="tnum text-success">₹{{ number_format($row->accepted_value, 2) }}</td>
                                    <td class="pe-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height:6px;">
                                                <div class="progress-bar bg-success" style="width: {{ round($winRate) }}%"></div>
                                            </div>
                                            <span class="small text-secondary tnum" style="width:38px;">{{ round($winRate) }}%</span>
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
@endsection

@push('scripts')
    @if ($monthly->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Chart.defaults.font.family = "'Plus Jakarta Sans', 'Inter', sans-serif";

                const trendGradient = document.getElementById('salesTrendChart').getContext('2d').createLinearGradient(0, 0, 0, 260);
                trendGradient.addColorStop(0, '#6a63f6');
                trendGradient.addColorStop(1, '#4f46e5');

                new Chart(document.getElementById('salesTrendChart'), {
                    data: {
                        labels: @json($monthly->map(fn ($row) => \Carbon\Carbon::createFromFormat('Y-m', $row->month)->format('M Y'))),
                        datasets: [
                            { type: 'bar', label: 'Total Value (₹)', data: @json($monthly->pluck('total_value')), backgroundColor: trendGradient, borderRadius: 8, maxBarThickness: 36 },
                            { type: 'line', label: 'Accepted Value (₹)', data: @json($monthly->pluck('accepted_value')), borderColor: '#16a34a', backgroundColor: '#16a34a', tension: 0.35, pointRadius: 3, pointBackgroundColor: '#16a34a' },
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

                new Chart(document.getElementById('salesStatusChart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Accepted', 'Rejected', 'Pending'],
                        datasets: [{
                            data: [{{ $summary['accepted_value'] }}, {{ $summary['rejected_value'] }}, {{ $summary['pending_value'] }}],
                            backgroundColor: ['#16a34a', '#dc2626', '#d97706'],
                            borderWidth: 0,
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        cutout: '68%',
                        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } },
                    },
                });
            });
        </script>
    @endif
@endpush
