<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    public function index(): View
    {
        $groupedPermissions = Permission::with('roles')->orderBy('name')->get()
            ->groupBy(fn ($permission) => Str::before($permission->name, '.'));

        $roles = Role::orderBy('name')->get();

        return view('admin.permissions.index', compact('groupedPermissions', 'roles'));
    }
}
