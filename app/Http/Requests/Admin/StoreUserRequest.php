<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;
        $isSuperAdmin = $this->user()->isSuperAdmin();
        $companyId = $isSuperAdmin ? $this->integer('company_id') : $this->user()->company_id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'password' => [$userId ? 'nullable' : 'required', 'string', 'min:8'],
            'company_id' => $isSuperAdmin
                ? ['required', 'integer', Rule::exists('companies', 'id')->withoutTrashed()]
                : ['exclude'],
            'role' => ['required', 'string', Rule::notIn(['Super Admin']), Rule::exists('roles', 'name')
                ->where('guard_name', 'web')->where(fn ($query) => $query
                    ->where(fn ($roles) => $roles->where('company_id', $companyId)->orWhereNull('company_id')))],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
