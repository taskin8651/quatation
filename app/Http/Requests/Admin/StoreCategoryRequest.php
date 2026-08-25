<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ScopesToCompany;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    use ScopesToCompany;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', $this->scopedUnique('categories', 'slug', $categoryId)],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['sometimes', 'boolean'],
            'custom_field_ids' => ['nullable', 'array'],
            'custom_field_ids.*' => [$this->scopedExists('custom_fields')],
        ];
    }
}
