@extends('layouts.admin')

@section('title', 'Custom Fields')
@section('page-title', 'Custom Fields')

@section('content')
    <x-page-header icon="input-cursor-text" title="Custom Fields" description="Dynamic extra details captured per item, e.g. Number of Screens for an app." :count="$customFields->total()" color="secondary">
        <x-slot:actions>
            @can('customfield.create')
                <a href="{{ route('admin.custom-fields.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Custom Field</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search custom fields...">
            </div>
            <button class="btn btn-light border" type="submit">Search</button>
            <x-clear-filters :route="route('admin.custom-fields.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($customFields->isEmpty())
                <x-empty-state icon="input-cursor-text" title="No custom fields yet"
                    description="Custom fields let you capture extra details per item, e.g. Number of Screens for an Android app."
                    actionLabel="Add Custom Field" :actionUrl="route('admin.custom-fields.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Label</th>
                                <th>Key</th>
                                <th>Type</th>
                                <th>Required</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customFields as $field)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-secondary-subtle text-secondary"><i class="bi bi-input-cursor-text"></i></span>
                                            <span class="fw-semibold">{{ $field->label }}</span>
                                        </div>
                                    </td>
                                    <td><code>{{ $field->name }}</code></td>
                                    <td><span class="badge text-bg-light border">{{ $field->field_type }}</span></td>
                                    <td>{{ $field->is_required ? 'Yes' : 'No' }}</td>
                                    <td><x-status-badge :status="$field->status ? 'active' : 'inactive'" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                        @can('customfield.edit')
                                            <a href="{{ route('admin.custom-fields.edit', $field) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('customfield.delete')
                                            <form action="{{ route('admin.custom-fields.destroy', $field) }}" method="POST" data-confirm="Delete this custom field?">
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

    @if ($customFields->hasPages())
        <div class="mt-3">{{ $customFields->links() }}</div>
    @endif
@endsection
