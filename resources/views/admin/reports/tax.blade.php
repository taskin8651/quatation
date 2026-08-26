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
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            @if (request('date_from') || request('date_to'))
                <a href="{{ route('admin.reports.tax') }}" class="btn btn-light border">Clear</a>
            @endif
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-secondary-subtle text-secondary mb-2"><i class="bi bi-cash-coin"></i></div>
                <div class="stat-value">₹{{ number_format($totalTaxable, 2) }}</div>
                <div class="text-secondary small">Total Taxable Amount</div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon" style="background:#fce7f3;color:#db2777;"><i class="bi bi-receipt"></i></div>
                <div class="stat-value" style="color:#db2777;">₹{{ number_format($totalTaxCollected, 2) }}</div>
                <div class="text-secondary small">Total Tax Collected</div>
            </div>
        </div>
        <div class="col-md-4 col-12">
            <div class="stat-card h-100">
                <div class="stat-icon bg-info-subtle text-info mb-2"><i class="bi bi-tags"></i></div>
                <div class="stat-value">{{ $rows->count() }}</div>
                <div class="text-secondary small">Tax Rate Groups</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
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
                                        <th>Tax Collected</th>
                                        <th class="pe-4" style="width:110px;">Share</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rows as $row)
                                        @php $share = $totalTaxCollected > 0 ? ($row->tax_collected / $totalTaxCollected) * 100 : 0; @endphp
                                        <tr>
                                            <td class="ps-4 fw-semibold">{{ $row->tax_name }}</td>
                                            <td>{{ number_format($row->rate, 2) }}%</td>
                                            <td>{{ $row->line_count }}</td>
                                            <td class="tnum">₹{{ number_format($row->taxable_amount, 2) }}</td>
                                            <td class="tnum fw-semibold" style="color:#db2777;">₹{{ number_format($row->tax_collected, 2) }}</td>
                                            <td class="pe-4">{{ round($share) }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart me-1" style="color:#db2777;"></i>Tax Collected by Rate</h6>
                    @if ($rows->isEmpty())
                        <p class="text-secondary small mb-0">No data to chart yet.</p>
                    @else
                        <canvas id="taxChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($rows->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Chart.defaults.font.family = "'Plus Jakarta Sans', 'Inter', sans-serif";

                new Chart(document.getElementById('taxChart'), {
                    type: 'doughnut',
                    data: {
                        labels: @json($rows->pluck('tax_name')),
                        datasets: [{
                            data: @json($rows->pluck('tax_collected')),
                            backgroundColor: ['#db2777', '#4f46e5', '#0891b2', '#d97706', '#16a34a', '#7c3aed', '#dc2626'],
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
