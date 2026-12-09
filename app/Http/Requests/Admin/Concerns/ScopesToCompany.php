<?php

namespace App\Http\Requests\Admin\Concerns;

use App\Models\Item;
use Closure;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Unique;

/**
 * Helpers for scoping `exists`/`unique` validation rules to the authenticated
 * user's company. Plain `exists:table,column` / `unique:table,column` rules
 * run a raw DB query and ignore Eloquent's CompanyScope entirely, so without
 * this a user could reference another company's catalog IDs.
 */
trait ScopesToCompany
{
    /**
     * Allows the user's own rows plus shared/system rows (company_id NULL) —
     * mirrors CompanyOrSharedScope so a shared tax rate, terms & conditions
     * entry, quotation template, category, module, or custom field
     * (all BelongsToCompanyWithDefaults models) can still be referenced by ID
     * from a form even though it isn't owned by this company. Tables that
     * never have a NULL company_id (e.g. customers) are unaffected — the
     * "or null" half simply never matches any row there.
     */
    protected function scopedExists(string $table, string $column = 'id'): Exists
    {
        return Rule::exists($table, $column)->where(function ($query) {
            if (! auth()->user()?->isSuperAdmin()) {
                $query->where(fn ($q) => $q->where('company_id', auth()->user()?->company_id)->orWhereNull('company_id'));
            }
        });
    }

    protected function catalogItemExists(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! Item::whereKey($value)->exists()) {
                $fail('validation.exists')->translate();
            }
        };
    }

    protected function scopedUnique(string $table, string $column, ?int $ignoreId = null): Unique
    {
        $rule = Rule::unique($table, $column)->where(
            fn ($query) => $query->where('company_id', auth()->user()?->company_id)
        );

        return $ignoreId ? $rule->ignore($ignoreId) : $rule;
    }
}
