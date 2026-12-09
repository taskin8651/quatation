<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $groupedPermissions = Permission::with(['roles' => fn ($query) => $query
            ->when(! $user->isSuperAdmin(), fn ($roles) => $roles->where(fn ($visible) => $visible
                ->where('roles.company_id', $user->company_id)
                ->orWhere(fn ($defaults) => $defaults->whereNull('roles.company_id')->whereHas('users', fn ($users) => $users
                    ->visibleToCompany()->where('model_has_roles.company_id', $user->company_id))))),
        ])->orderBy('name')->get()
            ->groupBy(fn ($permission) => Str::before($permission->name, '.'));

        return view('admin.permissions.index', compact('groupedPermissions'));
    }
}
