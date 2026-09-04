<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreExpenseCategoryRequest;
use App\Http\Requests\Admin\UpdateExpenseCategoryRequest;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseCategoryController extends Controller
{
    public function index(): View
    {
        $expenseCategories = ExpenseCategory::orderBy('name')->paginate(15);

        return view('admin.expense-categories.index', compact('expenseCategories'));
    }

    public function create(): View
    {
        return view('admin.expense-categories.create', ['expenseCategory' => new ExpenseCategory]);
    }

    public function store(StoreExpenseCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        ExpenseCategory::create($data);

        return redirect()->route('admin.expense-categories.index')->with('success', 'Expense category created successfully.');
    }

    public function edit(Request $request, ExpenseCategory $expenseCategory): View
    {
        $this->ensureAccess($request, $expenseCategory);

        return view('admin.expense-categories.edit', compact('expenseCategory'));
    }

    public function update(UpdateExpenseCategoryRequest $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $this->ensureAccess($request, $expenseCategory);

        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        $expenseCategory->update($data);

        return redirect()->route('admin.expense-categories.index')->with('success', 'Expense category updated successfully.');
    }

    public function destroy(Request $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $this->ensureAccess($request, $expenseCategory);

        $expenseCategory->delete();

        return redirect()->route('admin.expense-categories.index')->with('success', 'Expense category deleted successfully.');
    }

    private function ensureAccess(Request $request, ExpenseCategory $expenseCategory): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $expenseCategory->company_id === $request->user()->company_id,
            403,
            'You cannot modify a shared default expense category.'
        );
    }
}
