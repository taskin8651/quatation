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

    <div class="row g-3">
        @foreach ($reports as $report)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route($report['route']) }}" class="text-decoration-none">
                    <div class="card card-hover h-100">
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
