<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    private const PROTECTED_ROLE = 'Super Admin';

    public function index(Request $request): View
    {
        $user = $request->user();
        $roles = Role::withCount(['users' => fn ($query) => $query->when(! $user->isSuperAdmin(), fn ($users) => $users
            ->visibleToCompany()->where('model_has_roles.company_id', $user->company_id))])
            ->when(! $user->isSuperAdmin(), function ($query) use ($user) {
                $query->where(fn ($roles) => $roles->where('company_id', $user->company_id)
                    ->orWhere(fn ($defaults) => $defaults->whereNull('company_id')->whereHas('users', fn ($users) => $users
                        ->visibleToCompany()->where('model_has_roles.company_id', $user->company_id))));
            })
            ->orderBy('name')
            ->paginate(15);

        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        return view('admin.roles.create', [
            'role' => new Role,
            'groupedPermissions' => $this->groupedPermissions(),
            'assignedPermissions' => [],
        ]);
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $role = Role::create([
            'name' => $request->input('name'),
            'guard_name' => 'web',
            'company_id' => $request->user()->isSuperAdmin() ? null : $request->user()->company_id,
        ]);
        $role->syncPermissions($request->input('permissions', []));

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Request $request, Role $role): View
    {
        $this->ensureAccess($request, $role);

        return view('admin.roles.edit', [
            'role' => $role,
            'groupedPermissions' => $this->groupedPermissions(),
            'assignedPermissions' => $role->permissions->pluck('name')->all(),
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $this->ensureAccess($request, $role);
        abort_if($role->name === self::PROTECTED_ROLE, 403, 'The Super Admin role cannot be modified.');

        $role->update(['name' => $request->input('name')]);
        $role->syncPermissions($request->input('permissions', []));

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Request $request, Role $role): RedirectResponse
    {
        $this->ensureAccess($request, $role);
        abort_if($role->name === self::PROTECTED_ROLE, 403, 'The Super Admin role cannot be deleted.');

        if ($role->users()->exists()) {
            return back()->with('error', 'Cannot delete a role that is assigned to users.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully.');
    }

    private function ensureAccess(Request $request, Role $role): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $role->company_id === $request->user()->company_id,
            403
        );
    }

    private function groupedPermissions()
    {
        return Permission::orderBy('name')->get()->groupBy(function ($permission) {
            return Str::before($permission->name, '.');
        });
    }
}
