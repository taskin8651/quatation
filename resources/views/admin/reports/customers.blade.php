@extends('layouts.admin')

@section('title', 'Customer Report')
@section('page-title', 'Customer Report')

@section('content')
    <x-page-header icon="person-lines-fill" title="Customer Report" description="Quotation volume and value per customer." color="info" />

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-info-subtle text-info mb-2"><i class="bi bi-people"></i></div>
                <div class="stat-value">{{ number_format($stats['total_customers']) }}</div>
                <div class="text-secondary small">Customers with Quotations</div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-primary-subtle text-primary mb-2"><i class="bi bi-cash-stack"></i></div>
                <div class="stat-value">₹{{ number_format($stats['total_value'], 2) }}</div>
                <div class="text-secondary small">Total Quotation Value</div>
            </div>
        </div>
        <div class="col-md-4 col-12">
            <div class="stat-card h-100">
                <div class="stat-icon bg-success-subtle text-success mb-2"><i class="bi bi-check-circle"></i></div>
                <div class="stat-value text-success">₹{{ number_format($stats['accepted_value'], 2) }}</div>
                <div class="text-secondary small">Accepted Value</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            @if ($customers->isEmpty())
                <x-empty-state icon="person-lines-fill" title="No customer activity yet" description="This report populates once customers have quotations." />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Customer</th>
                                <th>Quotations</th>
                                <th>Total Value</th>
                                <th>Accepted Value</th>
                                <th class="pe-4" style="width:180px;">Acceptance Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customers as $customer)
                                @php
                                    $rank = $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage();
                                    $rate = $customer->quotations_count > 0 ? ($customer->accepted_count / $customer->quotations_count) * 100 : 0;
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        @if ($rank <= 3)
                                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" style="width:26px;height:26px;font-size:.72rem;background:{{ ['#fde68a','#e5e7eb','#fbcfe8'][$rank - 1] }};color:#78350f;">{{ $rank }}</span>
                                        @else
                                            <span class="text-secondary small">{{ $rank }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="text-decoration-none d-flex align-items-center gap-2">
                                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary fw-bold flex-shrink-0" style="width:32px;height:32px;font-size:.75rem;">
                                                {{ strtoupper(substr($customer->name, 0, 2)) }}
                                            </span>
                                            <span class="fw-semibold text-dark">{{ $customer->name }}</span>
                                        </a>
                                    </td>
                                    <td>{{ $customer->quotations_count }} <span class="text-secondary small">({{ $customer->accepted_count }} accepted)</span></td>
                                    <td class="tnum">₹{{ number_format($customer->quotations_sum_grand_total ?? 0, 2) }}</td>
                                    <td class="tnum text-success">₹{{ number_format($customer->accepted_value ?? 0, 2) }}</td>
                                    <td class="pe-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height:6px;">
                                                <div class="progress-bar bg-info" style="width: {{ round($rate) }}%"></div>
                                            </div>
                                            <span class="small text-secondary tnum" style="width:38px;">{{ round($rate) }}%</span>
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

    @if ($customers->hasPages())
        <div class="mt-3">{{ $customers->links() }}</div>
    @endif
@endsection
