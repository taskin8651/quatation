<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ScopesToCompany;
use Illuminate\Foundation\Http\FormRequest;

class StoreQuotationRequest extends FormRequest
{
    use ScopesToCompany;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', $this->scopedExists('customers')],
            'quotation_template_id' => ['nullable', $this->scopedExists('quotation_templates')],
            'quotation_date' => ['required', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:quotation_date'],
            'subject' => ['nullable', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'discount_type' => ['required', 'in:fixed,percentage'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'shipping' => ['nullable', 'numeric', 'min:0'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['bail', 'nullable', 'integer', $this->catalogItemExists()],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount_type' => ['required', 'in:fixed,percentage'],
            'items.*.discount_value' => ['nullable', 'numeric', 'min:0'],
            'items.*.tax_rate_id' => ['nullable', $this->scopedExists('tax_rates')],
            'items.*.options' => ['nullable', 'array'],
            'items.*.options.*.custom_field_id' => ['nullable', $this->scopedExists('custom_fields')],
            'items.*.options.*.label' => ['required_with:items.*.options', 'string', 'max:255'],
            'items.*.options.*.value' => ['nullable', 'string'],

            'term_ids' => ['nullable', 'array'],
            'term_ids.*' => [$this->scopedExists('terms_conditions')],
        ];
    }
}
