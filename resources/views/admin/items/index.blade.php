@extends('layouts.admin')

@section('title', 'Products & Services')
@section('page-title', 'Products & Services')

@section('content')
    <x-page-header icon="box-seam" title="Products & Services" description="Every product, service and package you can drop into a quotation." :count="$items->total()" color="warning">
        <x-slot:actions>
            @can('item.create')
                <a href="{{ route('admin.items.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Item</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name or SKU...">
            </div>
            <select name="category_id" class="form-select ts-select" data-placeholder="All Categories" onchange="this.form.submit()" style="max-width:220px;">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="type" class="form-select" onchange="this.form.submit()" style="max-width:160px;">
                <option value="">All Types</option>
                @foreach (['product', 'service', 'package'] as $type)
                    <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            <button class="btn btn-light border" type="submit">Search</button>
            <x-clear-filters :route="route('admin.items.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($items->isEmpty())
                <x-empty-state icon="box-seam" title="No products or services yet" description="Add a product, service or package to start building quotations."
                    actionLabel="Add Item" :actionUrl="route('admin.items.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Category</th>
                                <th>Type</th>
                                <th>Unit</th>
                                <th>Base Price</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    @php
                                        $typeColor = ['product' => 'primary', 'service' => 'info', 'package' => 'warning'][$item->item_type] ?? 'secondary';
                                        $typeIcon = ['product' => 'box-seam', 'service' => 'gear', 'package' => 'gift'][$item->item_type] ?? 'box';
                                    @endphp
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-{{ $typeColor }}-subtle text-{{ $typeColor }}"><i class="bi bi-{{ $typeIcon }}"></i></span>
                                            <div>
                                                <div class="fw-semibold">{{ $item->name }}</div>
                                                @if ($item->sku)<div class="text-secondary small">{{ $item->sku }}</div>@endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{ $item->category?->name ?? 'Category unavailable' }}
                                        @if ($item->module)<div class="text-secondary small">{{ $item->module->name }}</div>@endif
                                    </td>
                                    <td><span class="badge bg-{{ $typeColor }}-subtle text-{{ $typeColor }} text-capitalize">{{ $item->item_type }}</span></td>
                                    <td>{{ $item->unit }}</td>
                                    <td class="tnum">₹{{ number_format($item->base_price, 2) }}</td>
                                    <td><x-status-badge :status="$item->status ? 'active' : 'inactive'" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            @can('item.edit')
                                                <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @endcan
                                            @can('item.delete')
                                                <form action="{{ route('admin.items.destroy', $item) }}" method="POST" data-confirm="Delete this item?">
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

    @if ($items->hasPages())
        <div class="mt-3">{{ $items->links() }}</div>
    @endif
@endsection
