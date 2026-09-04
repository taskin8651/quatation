@extends('layouts.admin')

@section('title', 'Expenses')
@section('page-title', 'Expenses')

@section('content')
    <x-page-header icon="wallet2" title="Expenses" description="Rent, salaries, utilities and everything else you pay out." :count="$expenses->total()" color="danger">
        <x-slot:actions>
            @can('expense.create')
                <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Expense</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="list-toolbar mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <select name="category_id" class="form-select" style="max-width:220px;">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="max-width:180px;">
            <span class="text-secondary small">to</span>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="max-width:180px;">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            <x-clear-filters :route="route('admin.expenses.index')" />
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-danger-subtle text-danger mb-2"><i class="bi bi-wallet2"></i></div>
                <div class="stat-value text-danger">₹{{ number_format($totalAmount, 2) }}</div>
                <div class="text-secondary small">Total &middot; {{ number_format($expenses->total()) }} expenses</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($expenses->isEmpty())
                <x-empty-state icon="wallet2" title="No expenses recorded yet" description="Record rent, salaries, utilities or any other outgoing payment."
                    actionLabel="Add Expense" :actionUrl="route('admin.expenses.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Paid To</th>
                                <th>Category</th>
                                <th>Method</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($expenses as $expense)
                                <tr>
                                    <td class="ps-4">{{ $expense->expense_date->format('d M Y') }}</td>
                                    <td class="fw-semibold">{{ $expense->paid_to }}</td>
                                    <td>{{ $expense->category?->name ?? '—' }}</td>
                                    <td class="text-capitalize">{{ str_replace('_', ' ', $expense->payment_method) }}</td>
                                    <td class="text-end fw-semibold text-danger tnum">- ₹{{ number_format($expense->amount, 2) }}</td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            @can('expense.edit')
                                                <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @endcan
                                            @can('expense.delete')
                                                <form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST" data-confirm="Delete this expense?">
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

    @if ($expenses->hasPages())
        <div class="mt-3">{{ $expenses->links() }}</div>
    @endif
@endsection
