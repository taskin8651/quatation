@extends('layouts.admin')

@section('title', 'Terms & Conditions')
@section('page-title', 'Terms & Conditions')

@section('content')
    <x-page-header icon="file-earmark-check" title="Terms & Conditions" description="Reusable payment, warranty, delivery and AMC terms to attach to quotations." :count="$terms->total()" color="success">
        <x-slot:actions>
            @can('termscondition.create')
                <a href="{{ route('admin.terms-conditions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Terms</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <select name="type" class="form-select" onchange="this.form.submit()" style="max-width:220px;">
                <option value="">All Types</option>
                @foreach (['general', 'payment', 'software', 'hardware', 'warranty', 'amc', 'delivery', 'hosting', 'custom'] as $type)
                    <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            <x-clear-filters :route="route('admin.terms-conditions.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($terms->isEmpty())
                <x-empty-state icon="file-earmark-check" title="No terms & conditions yet" description="Add reusable payment, warranty, delivery or AMC terms to attach to quotations."
                    actionLabel="Add Terms" :actionUrl="route('admin.terms-conditions.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Title</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($terms as $term)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-success-subtle text-success"><i class="bi bi-file-earmark-check"></i></span>
                                            <span class="fw-semibold">{{ $term->title }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge text-bg-light border text-capitalize">{{ $term->type }}</span></td>
                                    <td><x-status-badge :status="$term->status ? 'active' : 'inactive'" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            @can('termscondition.edit')
                                                <a href="{{ route('admin.terms-conditions.edit', $term) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @endcan
                                            @can('termscondition.delete')
                                                <form action="{{ route('admin.terms-conditions.destroy', $term) }}" method="POST" data-confirm="Delete these terms?">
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

    @if ($terms->hasPages())
        <div class="mt-3">{{ $terms->links() }}</div>
    @endif
@endsection
