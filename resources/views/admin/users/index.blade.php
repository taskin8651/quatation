@extends('layouts.admin')

@section('title', 'Users')
@section('page-title', 'Users')

@section('content')
    <x-page-header icon="person-badge" title="Users" description="Your team, their roles, and which company they belong to." :count="$users->total()" color="teal">
        <x-slot:actions>
            @can('user.create')
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add User</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="list-toolbar mb-4">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search users...">
            </div>
            <button class="btn btn-light border" type="submit">Search</button>
            <x-clear-filters :route="route('admin.users.index')" />
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($users->isEmpty())
                <x-empty-state icon="person-badge" title="No users found" description="Add team members and assign them roles to control what they can access."
                    actionLabel="Add User" :actionUrl="route('admin.users.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">User</th>
                                <th>Company</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold" style="width:32px;height:32px;font-size:.8rem;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                            <div>
                                                <div class="fw-semibold">{{ $user->name }}</div>
                                                <div class="text-secondary small">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->company->name ?? '—' }}</td>
                                    <td>
                                        @foreach ($user->roles as $role)
                                            <span class="badge text-bg-light border">{{ $role->name }}</span>
                                        @endforeach
                                    </td>
                                    <td><x-status-badge :status="$user->status ? 'active' : 'inactive'" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            @can('user.edit')
                                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @endcan
                                            @can('user.delete')
                                                @if ($user->id !== auth()->id())
                                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" data-confirm="Delete this user?">
                                                        @csrf @method('DELETE')
                                                        <button class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                @endif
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

    @if ($users->hasPages())
        <div class="mt-3">{{ $users->links() }}</div>
    @endif
@endsection
