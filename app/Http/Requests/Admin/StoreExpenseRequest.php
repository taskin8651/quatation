<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ScopesToCompany;
use App\Models\Expense;
use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    use ScopesToCompany;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'expense_category_id' => ['nullable', $this->scopedExists('expense_categories')],
            'paid_to' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:'.implode(',', Expense::METHODS)],
            'notes' => ['nullable', 'string'],
        ];
    }
}
