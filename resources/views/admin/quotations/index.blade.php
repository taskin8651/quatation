@extends('layouts.admin')

@section('title', 'Quotations')
@section('page-title', 'Quotations')

@section('content')
    @php
        $tabs = [
            '' => 'All',
            'draft' => 'Draft', 'sent' => 'Sent', 'viewed' => 'Viewed',
            'accepted' => 'Accepted', 'rejected' => 'Rejected', 'expired' => 'Expired', 'cancelled' => 'Cancelled',
        ];
    @endphp

    <x-page-header icon="file-earmark-text" title="Quotations" description="Every quotation across the full lifecycle — draft to accepted." :count="$statusCounts->sum()" color="primary">
        <x-slot:actions>
            @can('quotation.create')
                <a href="{{ route('admin.quotations.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Quotation</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="pill-tabs mb-3">
        <ul class="nav nav-pills gap-1 flex-nowrap overflow-auto">
            @foreach ($tabs as $value => $label)
                <li class="nav-item flex-shrink-0">
                    <a class="nav-link {{ request('status', '') === $value ? 'active' : '' }}"
                       href="{{ route('admin.quotations.index', array_filter(['status' => $value ?: null])) }}">
                        {{ $label }}
                        @if ($value !== '')
                            <span class="badge {{ request('status', '') === $value ? 'text-bg-light' : 'text-bg-white border' }} ms-1">{{ $statusCounts->get($value, 0) }}</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="list-toolbar mb-3">
        <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by quotation # or customer...">
            </div>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="max-width:170px;">
            <span class="text-secondary small">to</span>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="max-width:170px;">
            <button class="btn btn-light border" type="submit">Search</button>
            @if (request()->anyFilled(['search', 'date_from', 'date_to']))
                <a href="{{ route('admin.quotations.index', array_filter(['status' => request('status')])) }}" class="btn btn-link text-danger text-decoration-none small fw-semibold">
                    <i class="bi bi-x-circle me-1"></i>Clear filters
                </a>
            @endif
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($quotations->isEmpty())
                <x-empty-state icon="file-earmark-text" title="No quotations found" description="Create your first quotation to get started."
                    actionLabel="Create Quotation" :actionUrl="route('admin.quotations.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Quotation #</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Valid Until</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($quotations as $quotation)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-primary-subtle text-primary"><i class="bi bi-file-earmark-text"></i></span>
                                            <a href="{{ route('admin.quotations.show', $quotation) }}" class="fw-semibold text-decoration-none text-dark">{{ $quotation->quotation_number }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $quotation->customer->name }}</td>
                                    <td>{{ $quotation->quotation_date->format('d M Y') }}</td>
                                    <td>{{ $quotation->valid_until?->format('d M Y') ?? '—' }}</td>
                                    <td><x-status-badge :status="$quotation->status" /></td>
                                    <td class="text-end tnum">₹{{ number_format($quotation->grand_total, 2) }}</td>
                                    <td class="text-end pe-4">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                <li><a class="dropdown-item" href="{{ route('admin.quotations.show', $quotation) }}"><i class="bi bi-eye me-2"></i>View</a></li>
                                                @can('quotation.edit')
                                                    @if ($quotation->isEditable())
                                                        <li><a class="dropdown-item" href="{{ route('admin.quotations.edit', $quotation) }}"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                                    @endif
                                                @endcan
                                                @can('quotation.download')
                                                    <li><a class="dropdown-item" href="{{ route('admin.quotations.pdf', $quotation) }}"><i class="bi bi-download me-2"></i>Download PDF</a></li>
                                                @endcan
                                                @can('quotation.create')
                                                    <li>
                                                        <form action="{{ route('admin.quotations.duplicate', $quotation) }}" method="POST">
                                                            @csrf
                                                            <button class="dropdown-item"><i class="bi bi-copy me-2"></i>Duplicate</button>
                                                        </form>
                                                    </li>
                                                @endcan
                                                @can('quotation.delete')
                                                    @if (in_array($quotation->status, ['draft', 'cancelled']))
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <form action="{{ route('admin.quotations.destroy', $quotation) }}" method="POST" data-confirm="Delete this quotation?">
                                                                @csrf @method('DELETE')
                                                                <button class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                @endcan
                                            </ul>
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

    @if ($quotations->hasPages())
        <div class="mt-3">{{ $quotations->links() }}</div>
    @endif
@endsection
