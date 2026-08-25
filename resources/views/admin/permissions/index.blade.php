@extends('layouts.admin')

@section('title', 'Permissions')
@section('page-title', 'Permissions')

@section('content')
    <x-page-header icon="key" title="Permissions" description="Grouped by module. Edit the role from the Roles page to change what it can do." color="secondary" />

    <p class="text-secondary mb-4">To change what a role can do, edit the role from the <a href="{{ route('admin.roles.index') }}">Roles</a> page.</p>

    @foreach ($groupedPermissions as $module => $permissions)
        <div class="card mb-3">
            <div class="card-header bg-transparent">
                <h6 class="fw-bold mb-0 text-capitalize">{{ str_replace('-', ' ', $module) }}</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Permission</th>
                                <th>Roles Assigned</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($permissions as $permission)
                                <tr>
                                    <td class="ps-4"><code>{{ $permission->name }}</code></td>
                                    <td>
                                        @forelse ($permission->roles as $role)
                                            <span class="badge text-bg-light border">{{ $role->name }}</span>
                                        @empty
                                            <span class="text-secondary small">Not assigned to any role</span>
                                        @endforelse
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
@endsection
