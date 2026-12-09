@extends('layouts.admin')

@section('title', 'Companies')
@section('page-title', 'Companies')

@section('content')
    <x-page-header icon="building" title="Companies" description="Every tenant company and its branding, GST and bank details." :count="$companies->total()" color="primary">
        <x-slot:actions>
            @can('company.create')
                <a href="{{ route('admin.companies.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Company</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search companies...">
            </div>
            <button class="btn btn-light border" type="submit">Search</button>
            <x-clear-filters :route="route('admin.companies.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($companies->isEmpty())
                <x-empty-state icon="building" title="No companies yet" description="Add your first company to start creating quotations under its branding."
                    actionLabel="Add Company" :actionUrl="route('admin.companies.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Company</th>
                                <th>Customers</th>
                                <th>Quotations</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($companies as $company)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            @if ($company->logo)
                                                <img src="{{ route('admin.assets.company', [$company, 'logo']) }}" class="rounded-3" style="width:36px;height:36px;object-fit:cover;">
                                            @else
                                                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width:36px;height:36px;"><i class="bi bi-building"></i></span>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $company->name }}</div>
                                                <div class="text-secondary small">{{ $company->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $company->customers_count }}</td>
                                    <td>{{ $company->quotations_count }}</td>
                                    <td><x-status-badge :status="$company->status ? 'active' : 'inactive'" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @can('company.delete')
                                                <form action="{{ route('admin.companies.destroy', $company) }}" method="POST" data-confirm="Delete this company and all its data?">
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

    @if ($companies->hasPages())
        <div class="mt-3">{{ $companies->links() }}</div>
    @endif
@endsection
