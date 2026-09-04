<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->with(['company', 'roles'])
            ->when(! $request->user()->isSuperAdmin(), fn ($q) => $q->where('company_id', $request->user()->company_id))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(fn ($sub) => $sub->where('name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(Request $request): View
    {
        return view('admin.users.create', array_merge($this->formData($request), ['user' => new User]));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);
        $data['password'] = Hash::make($data['password']);
        $data['company_id'] = $request->user()->isSuperAdmin() ? $data['company_id'] : $request->user()->company_id;

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('users/avatars', 'public');
        }

        $role = $data['role'];
        unset($data['role']);

        abort_if($role === 'Super Admin', 403, 'Super Admin cannot be assigned as a role; use the user:promote-super-admin command.');

        $user = User::create($data);

        // Roles are team-scoped by company_id; a Super Admin (whose own team
        // context is null) can create a user for any company, so the pivot
        // must be written under the *target* user's company, not the actor's.
        app(PermissionRegistrar::class)->setPermissionsTeamId($data['company_id']);
        $user->syncRoles([$role]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(Request $request, User $user): View
    {
        $this->ensureAccess($request, $user);

        return view('admin.users.edit', array_merge($this->formData($request), ['user' => $user]));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->ensureAccess($request, $user);

        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->user()->isSuperAdmin()) {
            $data['company_id'] = $data['company_id'] ?? null;
        } else {
            $data['company_id'] = $user->company_id;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('users/avatars', 'public');
        }

        $role = $data['role'];
        unset($data['role']);

        abort_if($role === 'Super Admin', 403, 'Super Admin cannot be assigned as a role; use the user:promote-super-admin command.');

        $user->update($data);

        app(PermissionRegistrar::class)->setPermissionsTeamId($data['company_id']);
        $user->syncRoles([$role]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->ensureAccess($request, $user);

        abort_if($user->id === $request->user()->id, 403, 'You cannot delete your own account.');

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    private function ensureAccess(Request $request, User $user): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $request->user()->company_id === $user->company_id,
            403
        );
    }

    private function formData(Request $request): array
    {
        return [
            'companies' => $request->user()->isSuperAdmin() ? Company::orderBy('name')->get() : collect(),
            'roles' => Role::query()
                ->where('name', '!=', 'Super Admin')
                ->when(! $request->user()->isSuperAdmin(), function ($q) use ($request) {
                    $q->where(fn ($sub) => $sub->whereNull('company_id')->orWhere('company_id', $request->user()->company_id));
                })
                ->orderBy('name')
                ->pluck('name'),
        ];
    }
}
