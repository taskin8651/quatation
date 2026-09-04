@extends('layouts.admin')

@section('title', 'Expense Categories')
@section('page-title', 'Expense Categories')

@section('content')
    <x-page-header icon="tags" title="Expense Categories" description="Group your expenses — rent, salaries, utilities and more." :count="$expenseCategories->total()" color="orange">
        <x-slot:actions>
            @can('expense.create')
                <a href="{{ route('admin.expense-categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Category</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="card">
        <div class="card-body p-0">
            @if ($expenseCategories->isEmpty())
                <x-empty-state icon="tags" title="No expense categories yet" description="Add categories like Rent, Salary or Utilities to organize your expenses."
                    actionLabel="Add Category" :actionUrl="route('admin.expense-categories.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($expenseCategories as $category)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-warning-subtle text-warning"><i class="bi bi-tag"></i></span>
                                            <span class="fw-semibold">{{ $category->name }}</span>
                                            @if (is_null($category->company_id))
                                                <span class="badge bg-secondary-subtle text-secondary">Shared</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td><x-status-badge :status="$category->status ? 'active' : 'inactive'" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            @can('expense.edit')
                                                <a href="{{ route('admin.expense-categories.edit', $category) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @endcan
                                            @can('expense.delete')
                                                <form action="{{ route('admin.expense-categories.destroy', $category) }}" method="POST" data-confirm="Delete this category?">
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

    @if ($expenseCategories->hasPages())
        <div class="mt-3">{{ $expenseCategories->links() }}</div>
    @endif
@endsection
