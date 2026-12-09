<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $roleId = $this->route('role')?->id;
        $companyId = $roleId ? $this->route('role')->company_id : $this->user()->company_id;

        return [
            'name' => ['required', 'string', 'max:255', Rule::notIn(['Super Admin']),
                Rule::unique('roles', 'name')->where('guard_name', 'web')
                    ->where(fn ($query) => $query->where(fn ($roles) => $roles->where('company_id', $companyId)->orWhereNull('company_id')))
                    ->ignore($roleId)],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ];
    }
}
