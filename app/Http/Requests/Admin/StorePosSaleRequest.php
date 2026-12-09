<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ScopesToCompany;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;

class StorePosSaleRequest extends FormRequest
{
    use ScopesToCompany;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $companyId = $this->user()->company_id
            ?? Customer::find($this->integer('customer_id'))?->company_id
            ?? Company::orderBy('id')->value('id');

        return [
            'customer_id' => ['bail', 'nullable', 'required_without:customer_name', 'integer', $this->scopedExists('customers', $companyId)],
            'customer_name' => ['nullable', 'string', 'max:255', 'required_without:customer_id'],
            'customer_phone' => ['nullable', 'string', 'max:20'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['bail', 'nullable', 'integer', $this->scopedExists('items', $companyId)],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount_type' => ['required', 'in:fixed,percentage'],
            'items.*.discount_value' => ['nullable', 'numeric', 'min:0'],
            'items.*.tax_rate_id' => ['bail', 'nullable', 'integer', $this->scopedExists('tax_rates', $companyId)],

            'discount_type' => ['required', 'in:fixed,percentage'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'shipping' => ['nullable', 'numeric', 'min:0'],

            'payment_method' => ['required', 'in:'.implode(',', Payment::METHODS)],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],

            'term_ids' => ['nullable', 'array'],
            'term_ids.*' => ['bail', 'integer', $this->scopedExists('terms_conditions', $companyId)],
        ];
    }
}
