<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Like CompanyScope, but also exposes shared/system-default rows
 * (company_id IS NULL) to every company — used for catalog-style models
 * that ship with global defaults (tax rates, terms, templates, catalog).
 */
class CompanyOrSharedScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! auth()->check()) {
            return;
        }

        $user = auth()->user();

        if ($user->is_super_admin) {
            return;
        }

        $table = $model->getTable();

        $builder->where(fn ($q) => $q->where($table.'.company_id', $user->company_id)->orWhereNull($table.'.company_id'));
    }
}
