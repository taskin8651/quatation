@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')

@section('content')
    <x-page-header icon="clock-history" title="Activity Logs" description="A full audit trail of who did what, and when." :count="$logs->total()" color="secondary" />

    <form method="GET" class="list-toolbar mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <select name="user_id" class="form-select" style="max-width:200px;">
                <option value="">All Users</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
            <select name="module" class="form-select" style="max-width:180px;">
                <option value="">All Modules</option>
                @foreach ($modules as $module)
                    <option value="{{ $module }}" {{ request('module') === $module ? 'selected' : '' }}>{{ str_replace('_', ' ', $module) }}</option>
                @endforeach
            </select>
            <select name="action" class="form-select" style="max-width:160px;">
                <option value="">All Actions</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>{{ ucfirst($action) }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="max-width:160px;">
            <span class="text-secondary small">to</span>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="max-width:160px;">
            <button class="btn btn-light border" type="submit"><i class="bi bi-search"></i></button>
            <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-light border">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            @if ($logs->isEmpty())
                <x-empty-state icon="clock-history" title="No activity recorded yet" description="Actions like creating quotations, sending them, and logging in will appear here." />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">When</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Module</th>
                                <th>Description</th>
                                <th class="text-end pe-4">IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($logs as $log)
                                <tr>
                                    <td class="ps-4 small">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                                    <td class="small">{{ $log->user->name ?? 'System' }}</td>
                                    <td><span class="badge text-bg-light border text-capitalize">{{ $log->action }}</span></td>
                                    <td class="small text-capitalize">{{ str_replace('_', ' ', $log->module) }}</td>
                                    <td class="small">{{ $log->description ?? '—' }}</td>
                                    <td class="text-end pe-4 small text-secondary">{{ $log->ip_address }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($logs->hasPages())
        <div class="mt-3">{{ $logs->links() }}</div>
    @endif
@endsection
