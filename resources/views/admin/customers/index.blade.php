@extends('layouts.admin')

@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')
    <x-page-header icon="people" title="Customers" description="Everyone you quote — individuals, businesses, companies and government." :count="$customers->total()" color="info">
        <x-slot:actions>
            @can('customer.create')
                <a href="{{ route('admin.customers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Customer</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search customers...">
            </div>
            <select name="type" class="form-select" onchange="this.form.submit()" style="max-width:180px;">
                <option value="">All Types</option>
                @foreach (['individual', 'business', 'company', 'government'] as $type)
                    <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            <button class="btn btn-light border" type="submit">Search</button>
            <x-clear-filters :route="route('admin.customers.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($customers->isEmpty())
                <x-empty-state icon="people" title="No customers found" description="Add your first customer to start creating quotations for them."
                    actionLabel="Add Customer" :actionUrl="route('admin.customers.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Customer</th>
                                <th>Type</th>
                                <th>Contact</th>
                                <th>Quotations</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customers as $customer)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar rounded-circle bg-primary-subtle text-primary">{{ strtoupper(substr($customer->name, 0, 2)) }}</span>
                                            <div>
                                                <a href="{{ route('admin.customers.show', $customer) }}" class="fw-semibold text-decoration-none text-dark">{{ $customer->name }}</a>
                                                @if ($customer->company_name)
                                                    <div class="text-secondary small">{{ $customer->company_name }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-capitalize">{{ $customer->customer_type }}</td>
                                    <td>
                                        <div class="small">{{ $customer->email }}</div>
                                        <div class="small text-secondary">{{ $customer->phone }}</div>
                                    </td>
                                    <td>{{ $customer->quotations_count }}</td>
                                    <td><x-status-badge :status="$customer->status ? 'active' : 'inactive'" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            @can('customer.edit')
                                                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @endcan
                                            @can('customer.delete')
                                                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" data-confirm="Delete this customer?">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                                                </form>
                                            @endcan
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
