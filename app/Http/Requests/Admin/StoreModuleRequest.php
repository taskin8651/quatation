<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ScopesToCompany;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;

class StoreModuleRequest extends FormRequest
{
    use ScopesToCompany;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $moduleId = $this->route('module')?->id;
        $companyId = $this->route('module')?->company_id
            ?? $this->user()->company_id
            ?? Category::find($this->integer('category_id'))?->company_id;

        return [
            'category_id' => ['bail', 'required', 'integer', $this->scopedExists('categories', $companyId)],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', $this->scopedUnique('modules', 'slug', $moduleId, $companyId)],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['sometimes', 'boolean'],
            'custom_field_ids' => ['nullable', 'array'],
            'custom_field_ids.*' => ['bail', 'integer', $this->scopedExists('custom_fields', $companyId)],
        ];
    }
}
