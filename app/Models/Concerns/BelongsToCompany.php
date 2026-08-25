<?php

namespace App\Models\Concerns;

use App\Models\Scopes\CompanyScope;
use Illuminate\Database\Eloquent\Model;

/**
 * Scopes a model to the authenticated user's company (Super Admin bypasses the scope).
 */
trait BelongsToCompany
{
    public static function bootBelongsToCompany(): void
    {
        static::addGlobalScope(new CompanyScope);

        static::creating(function (Model $model) {
            if (empty($model->company_id) && auth()->check() && ! auth()->user()->hasRole('Super Admin')) {
                $model->company_id = auth()->user()->company_id;
            }
        });
    }
}
