@extends('layouts.admin')

@section('title', 'Roles')
@section('page-title', 'Roles')

@section('content')
    <x-page-header icon="shield-lock" title="Roles" description="Bundles of permissions you assign to users." :count="$roles->total()" color="pink">
        <x-slot:actions>
            @can('role.create')
                <a href="{{ route('admin.roles.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Role</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="card">
        <div class="card-body p-0">
            @if ($roles->isEmpty())
                <x-empty-state icon="shield-lock" title="No roles yet" actionLabel="Add Role" :actionUrl="route('admin.roles.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Role</th>
                                <th>Permissions</th>
                                <th>Users</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $role)
                                @php
                                    $isProtected = $role->name === 'Super Admin';
                                    $canManage = ! $isProtected && (auth()->user()->isSuperAdmin() || $role->company_id === auth()->user()->company_id);
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-primary-subtle text-primary"><i class="bi bi-shield-lock"></i></span>
                                            <span class="fw-semibold">{{ $role->name }}</span>
                                            @if (is_null($role->company_id))
                                                <span class="badge bg-secondary-subtle text-secondary">System</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $role->permissions()->count() }}</td>
                                    <td>{{ $role->users_count }}</td>
                                    <td class="text-end pe-4">
                                        @if ($canManage)
                                            <div class="row-actions">
                                                @can('role.edit')
                                                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                                @endcan
                                                @can('role.delete')
                                                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" data-confirm="Delete this role?">
                                                        @csrf @method('DELETE')
                                                        <button class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                @endcan
                                            </div>
                                        @else
                                            <span class="text-secondary small">Protected</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($roles->hasPages())
        <div class="mt-3">{{ $roles->links() }}</div>
    @endif
@endsection
