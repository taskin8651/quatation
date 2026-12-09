<?php

namespace App\Http\Requests\Admin;

use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFollowUpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $companyId = $this->route('followUp')?->company_id
            ?? $this->user()->company_id
            ?? Customer::find($this->integer('customer_id'))?->company_id;

        return [
            'customer_id' => ['bail', 'required', 'integer', Rule::exists('customers', 'id')->where('company_id', $companyId)->withoutTrashed()],
            'quotation_id' => ['bail', 'nullable', 'integer', Rule::exists('quotations', 'id')
                ->where('company_id', $companyId)
                ->where('customer_id', $this->integer('customer_id'))
                ->withoutTrashed()],
            'assigned_to' => ['bail', 'nullable', 'integer', Rule::exists('users', 'id')->where('company_id', $companyId)->withoutTrashed()],
            'follow_up_date' => ['required', 'date'],
            'reminder_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,completed,cancelled'],
        ];
    }
}
