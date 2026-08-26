@extends('layouts.admin')

@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
    @php
        $reports = [
            ['title' => 'Quotation Reports', 'desc' => 'Filter and browse every quotation by customer, status, date and user.', 'icon' => 'bar-chart', 'route' => 'admin.reports.quotations', 'color' => 'primary'],
            ['title' => 'Customer Reports', 'desc' => 'See quotation volume and value per customer.', 'icon' => 'person-lines-fill', 'route' => 'admin.reports.customers', 'color' => 'info'],
            ['title' => 'Sales Reports', 'desc' => 'Total, accepted, rejected and pending quotation value with monthly trend.', 'icon' => 'graph-up-arrow', 'route' => 'admin.reports.sales', 'color' => 'success'],
            ['title' => 'Tax Reports', 'desc' => 'Taxable amount and tax collected, grouped by tax rate.', 'icon' => 'receipt', 'route' => 'admin.reports.tax', 'color' => 'pink'],
            ['title' => 'Service Reports', 'desc' => 'Most quoted products/services by revenue and quantity.', 'icon' => 'box-seam', 'route' => 'admin.reports.services', 'color' => 'warning'],
        ];
    @endphp

    <x-page-header icon="graph-up" title="Reports" description="Real-time insights across quotations, customers, sales, tax and services." color="primary" />

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-primary-subtle text-primary mb-2"><i class="bi bi-file-earmark-text"></i></div>
                <div class="stat-value js-count-up" data-count-to="{{ $overview['total_quotations'] }}">0</div>
                <div class="text-secondary small">Total Quotations</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-info-subtle text-info mb-2"><i class="bi bi-cash-stack"></i></div>
                <div class="stat-value js-count-up" data-count-to="{{ (float) $overview['total_value'] }}" data-count-prefix="₹">₹0</div>
                <div class="text-secondary small">Total Quotation Value</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-success-subtle text-success mb-2"><i class="bi bi-check-circle"></i></div>
                <div class="stat-value text-success js-count-up" data-count-to="{{ (float) $overview['accepted_value'] }}" data-count-prefix="₹">₹0</div>
                <div class="text-secondary small">Accepted Value</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-warning-subtle text-warning mb-2"><i class="bi bi-people"></i></div>
                <div class="stat-value js-count-up" data-count-to="{{ $overview['active_customers'] }}">0</div>
                <div class="text-secondary small">Active Customers</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        @foreach ($reports as $report)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route($report['route']) }}" class="text-decoration-none">
                    <div class="card card-hover border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <div class="stat-icon bg-{{ $report['color'] }}-subtle text-{{ $report['color'] }} mb-3">
                                <i class="bi bi-{{ $report['icon'] }}"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">{{ $report['title'] }}</h6>
                            <p class="text-secondary small mb-0">{{ $report['desc'] }}</p>
                            <div class="mt-2 text-primary small fw-semibold">View report <i class="bi bi-arrow-right ms-1"></i></div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endsection
