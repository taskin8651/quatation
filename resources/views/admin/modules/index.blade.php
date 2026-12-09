@extends('layouts.admin')

@section('title', 'Modules')
@section('page-title', 'Modules')

@section('content')
    <x-page-header icon="diagram-3" title="Modules" description="Sub-groups within a category, e.g. Android, iOS under Mobile App Development." :count="$modules->total()" color="teal">
        <x-slot:actions>
            @can('module.create')
                <a href="{{ route('admin.modules.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Module</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search modules...">
            </div>
            <select name="category_id" class="form-select ts-select" data-placeholder="All Categories" onchange="this.form.submit()" style="max-width:220px;">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-light border" type="submit">Search</button>
            <x-clear-filters :route="route('admin.modules.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($modules->isEmpty())
                <x-empty-state icon="diagram-3" title="No modules found" description="Modules group items within a category, e.g. Android, iOS under Mobile App Development."
                    actionLabel="Add Module" :actionUrl="route('admin.modules.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Category</th>
                                <th>Items</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($modules as $module)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-info-subtle text-info"><i class="bi bi-diagram-3"></i></span>
                                            <span class="fw-semibold">{{ $module->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $module->category?->name ?? 'Category unavailable' }}</td>
                                    <td>{{ $module->items_count }}</td>
                                    <td><x-status-badge :status="$module->status ? 'active' : 'inactive'" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            @can('module.edit')
                                                <a href="{{ route('admin.modules.edit', $module) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @endcan
                                            @can('module.delete')
                                                <form action="{{ route('admin.modules.destroy', $module) }}" method="POST" data-confirm="Delete this module?">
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

    @if ($modules->hasPages())
        <div class="mt-3">{{ $modules->links() }}</div>
    @endif
@endsection
