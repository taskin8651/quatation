<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ScopesToCompany;
use App\Models\Company;
use App\Models\Expense;
use App\Models\ExpenseCategory;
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
        $companyId = $this->route('expense')?->company_id
            ?? $this->user()->company_id
            ?? ExpenseCategory::find($this->integer('expense_category_id'))?->company_id
            ?? Company::orderBy('id')->value('id');

        return [
            'expense_category_id' => ['bail', 'nullable', 'integer', $this->scopedExists('expense_categories', $companyId)],
            'paid_to' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:'.implode(',', Expense::METHODS)],
            'notes' => ['nullable', 'string'],
        ];
    }
}
