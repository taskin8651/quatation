<?php

namespace App\Http\Requests\Admin\Concerns;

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
    protected function scopedExists(string $table, string $column = 'id'): Exists
    {
        return Rule::exists($table, $column)->where(function ($query) {
            if (! auth()->user()?->isSuperAdmin()) {
                $query->where('company_id', auth()->user()?->company_id);
            }
        });
    }

    protected function scopedUnique(string $table, string $column, ?int $ignoreId = null): Unique
    {
        $rule = Rule::unique($table, $column)->where(
            fn ($query) => $query->where('company_id', auth()->user()?->company_id)
        );

        return $ignoreId ? $rule->ignore($ignoreId) : $rule;
    }
}
