<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ScopesToCompany;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{
    use ScopesToCompany;

    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() || $this->user()?->company_id !== null;
    }

    public function rules(): array
    {
        $item = $this->route('item');
        $itemId = $item?->id;
        $companyId = $item?->company_id
            ?? $this->user()->company_id
            ?? Category::find($this->integer('category_id'))?->company_id;

        return [
            'category_id' => ['bail', 'required', 'integer', $this->scopedExists('categories', $companyId)],
            'module_id' => ['bail', 'nullable', 'integer', $this->scopedExists('modules', $companyId)
                ->where('category_id', $this->integer('category_id'))],
            'item_type' => ['required', 'in:product,service,package'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', $this->scopedUnique('items', 'sku', $itemId, $companyId)],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', $this->scopedUnique('items', 'slug', $itemId, $companyId)],
            'short_description' => ['nullable', 'string', 'max:500'],
            'full_description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'unit' => ['required', 'string', 'max:50'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'tax_rate_id' => ['bail', 'nullable', 'integer', $this->scopedExists('tax_rates', $companyId)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['sometimes', 'boolean'],
            'custom_field_ids' => ['nullable', 'array'],
            'custom_field_ids.*' => ['bail', 'integer', $this->scopedExists('custom_fields', $companyId)],
            'tiers' => ['nullable', 'array'],
            'tiers.*.min_qty' => ['required_with:tiers', 'integer', 'min:1'],
            'tiers.*.max_qty' => ['nullable', 'integer', 'gte:tiers.*.min_qty'],
            'tiers.*.price' => ['required_with:tiers', 'numeric', 'min:0'],
        ];
    }
}
