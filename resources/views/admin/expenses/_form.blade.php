@csrf
@if ($expense->exists ?? false) @method('PUT') @endif

<div class="row">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Expense Details</h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Paid To <span class="text-danger">*</span></label>
                    <input type="text" name="paid_to" value="{{ old('paid_to', $expense->paid_to ?? '') }}" class="form-control @error('paid_to') is-invalid @enderror" placeholder="e.g. Landlord, Electricity board" required>
                    @error('paid_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="expense_category_id" class="form-select @error('expense_category_id') is-invalid @enderror">
                            <option value="">No category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (int) old('expense_category_id', $expense->expense_category_id ?? 0) === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('expense_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                        <input type="date" name="expense_date" value="{{ old('expense_date', isset($expense->expense_date) ? $expense->expense_date->format('Y-m-d') : now()->format('Y-m-d')) }}" class="form-control @error('expense_date') is-invalid @enderror" required>
                        @error('expense_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Amount (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount', $expense->amount ?? '') }}" class="form-control @error('amount') is-invalid @enderror" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
                            @foreach (\App\Models\Expense::METHODS as $method)
                                <option value="{{ $method }}" {{ old('payment_method', $expense->payment_method ?? 'cash') === $method ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $method)) }}</option>
                            @endforeach
                        </select>
                        @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold">Notes</label>
                    <textarea name="notes" rows="2" class="form-control">{{ old('notes', $expense->notes ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>{{ ($expense->exists ?? false) ? 'Update Expense' : 'Save Expense' }}
        </button>
        <a href="{{ route('admin.expenses.index') }}" class="btn btn-light border">Cancel</a>
    </div>
</div>
