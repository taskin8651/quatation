@extends('layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
    <x-page-header icon="grid" title="Categories" description="Top-level catalog groups — Website Development, Hardware, AMC and more." :count="$categories->total()" color="violet">
        <x-slot:actions>
            @can('category.create')
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Add Category
                </a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search categories...">
            </div>
            <button class="btn btn-light border" type="submit">Search</button>
            <x-clear-filters :route="route('admin.categories.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($categories->isEmpty())
                <x-empty-state icon="grid" title="No categories found" description="Create your first catalog category, e.g. Website Development or Hardware."
                    actionLabel="Add Category" :actionUrl="route('admin.categories.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Modules</th>
                                <th>Items</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width:36px;height:36px;">
                                                <i class="bi bi-{{ $category->icon ?: 'grid' }}"></i>
                                            </span>
                                            <div>
                                                <div class="fw-semibold">{{ $category->name }}</div>
                                                <div class="text-secondary small">{{ $category->slug }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $category->modules_count }}</td>
                                    <td>{{ $category->items_count }}</td>
                                    <td><x-status-badge :status="$category->status ? 'active' : 'inactive'" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            @can('category.edit')
                                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @endcan
                                            @can('category.delete')
                                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" data-confirm="Delete this category? This cannot be undone.">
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

    @if ($categories->hasPages())
        <div class="mt-3">{{ $categories->links() }}</div>
    @endif
@endsection
