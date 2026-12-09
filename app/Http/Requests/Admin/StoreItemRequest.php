<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ScopesToCompany;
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
        $itemId = $this->route('item')?->id;

        return [
            'category_id' => ['required', $this->scopedExists('categories')],
            'module_id' => ['nullable', $this->scopedExists('modules')],
            'item_type' => ['required', 'in:product,service,package'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', $this->scopedUnique('items', 'sku', $itemId)],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', $this->scopedUnique('items', 'slug', $itemId)],
            'short_description' => ['nullable', 'string', 'max:500'],
            'full_description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'unit' => ['required', 'string', 'max:50'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'tax_rate_id' => ['nullable', $this->scopedExists('tax_rates')],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['sometimes', 'boolean'],
            'custom_field_ids' => ['nullable', 'array'],
            'custom_field_ids.*' => [$this->scopedExists('custom_fields')],
            'tiers' => ['nullable', 'array'],
            'tiers.*.min_qty' => ['required_with:tiers', 'integer', 'min:1'],
            'tiers.*.max_qty' => ['nullable', 'integer', 'gte:tiers.*.min_qty'],
            'tiers.*.price' => ['required_with:tiers', 'numeric', 'min:0'],
        ];
    }
}
