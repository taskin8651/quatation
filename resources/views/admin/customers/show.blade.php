@extends('layouts.admin')

@section('title', $customer->name)
@section('page-title', 'Customer Profile')

@section('content')
    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold mb-0">{{ $customer->name }}</h5>
                            @if ($customer->company_name)
                                <div class="text-secondary">{{ $customer->company_name }}</div>
                            @endif
                        </div>
                        <x-status-badge :status="$customer->status ? 'active' : 'inactive'" />
                    </div>
                    <dl class="row small mb-0">
                        <dt class="col-5 text-secondary">Type</dt><dd class="col-7 text-capitalize">{{ $customer->customer_type }}</dd>
                        <dt class="col-5 text-secondary">Email</dt><dd class="col-7">{{ $customer->email ?: '—' }}</dd>
                        <dt class="col-5 text-secondary">Phone</dt><dd class="col-7">{{ $customer->phone ?: '—' }}</dd>
                        <dt class="col-5 text-secondary">GSTIN</dt><dd class="col-7">{{ $customer->gstin ?: '—' }}</dd>
                        <dt class="col-5 text-secondary">City</dt><dd class="col-7">{{ $customer->city ?: '—' }}</dd>
                        <dt class="col-5 text-secondary">State</dt><dd class="col-7">{{ $customer->state ?: '—' }}</dd>
                    </dl>
                    @can('customer.edit')
                        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-light border w-100 mt-3">
                            <i class="bi bi-pencil me-1"></i>Edit Customer
                        </a>
                    @endcan
                </div>
            </div>

            <div class="row g-3">
                <div class="col-6">
                    <div class="stat-card">
                        <div class="text-secondary small">Total Quotations</div>
                        <div class="fs-4 fw-bold">{{ $stats['total'] }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-card">
                        <div class="text-secondary small">Accepted</div>
                        <div class="fs-4 fw-bold text-success">{{ $stats['accepted'] }}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="stat-card">
                        <div class="text-secondary small">Total Quotation Value</div>
                        <div class="fs-4 fw-bold">₹{{ number_format($stats['total_value'], 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Recent Quotations</h6>
                    @can('quotation.create')
                        <a href="{{ route('admin.quotations.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>New Quotation</a>
                    @endcan
                </div>
                <div class="card-body p-0">
                    @if ($customer->quotations->isEmpty())
                        <x-empty-state icon="file-earmark-text" title="No quotations yet" description="Create the first quotation for this customer." />
                    @else
                        <div class="table-responsive">
                            <table class="table table-modern align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Quotation #</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($customer->quotations as $quotation)
                                        <tr>
                                            <td class="ps-4">
                                                <a href="{{ route('admin.quotations.show', $quotation) }}" class="fw-semibold text-decoration-none">{{ $quotation->quotation_number }}</a>
                                            </td>
                                            <td>{{ $quotation->quotation_date->format('d M Y') }}</td>
                                            <td><x-status-badge :status="$quotation->status" /></td>
                                            <td class="text-end pe-4">₹{{ number_format($quotation->grand_total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
