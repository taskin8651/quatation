@extends('layouts.admin')

@section('title', 'Follow-ups')
@section('page-title', 'Follow-ups')

@section('content')
    <x-page-header icon="telephone-outbound" title="Follow-ups" description="Stay on top of pending quotations with scheduled reminders." :count="$followUps->total()" color="warning">
        <x-slot:actions>
            @can('followup.create')
                <a href="{{ route('admin.follow-ups.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Follow-up</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <select name="status" class="form-select" onchange="this.form.submit()" style="max-width:160px;">
                <option value="pending" {{ request('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <select name="assigned_to" class="form-select" onchange="this.form.submit()" style="max-width:200px;">
                <option value="">All Users</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
            <x-clear-filters :route="route('admin.follow-ups.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($followUps->isEmpty())
                <x-empty-state icon="telephone-outbound" title="No follow-ups found" description="Schedule a follow-up to stay on top of pending quotations."
                    actionLabel="Add Follow-up" :actionUrl="route('admin.follow-ups.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Customer</th>
                                <th>Quotation</th>
                                <th>Follow-up Date</th>
                                <th>Assigned To</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($followUps as $followUp)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar rounded-circle bg-warning-subtle text-warning">{{ strtoupper(substr($followUp->customer->name, 0, 2)) }}</span>
                                            <span class="fw-semibold">{{ $followUp->customer->name }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($followUp->quotation)
                                            <a href="{{ route('admin.quotations.show', $followUp->quotation) }}" class="text-decoration-none">{{ $followUp->quotation->quotation_number }}</a>
                                        @else
                                            <span class="text-secondary">—</span>
                                        @endif
                                    </td>
                                    <td class="{{ $followUp->follow_up_date->isPast() && $followUp->status === 'pending' ? 'text-danger fw-semibold' : '' }}">{{ $followUp->follow_up_date->format('d M Y') }}</td>
                                    <td>{{ $followUp->assignee->name ?? '—' }}</td>
                                    <td><x-status-badge :status="$followUp->status" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            @can('followup.edit')
                                                <a href="{{ route('admin.follow-ups.edit', $followUp) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @endcan
                                            @can('followup.delete')
                                                <form action="{{ route('admin.follow-ups.destroy', $followUp) }}" method="POST" data-confirm="Delete this follow-up?">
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

    @if ($followUps->hasPages())
        <div class="mt-3">{{ $followUps->links() }}</div>
    @endif
@endsection
