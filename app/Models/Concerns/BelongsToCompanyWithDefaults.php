<?php

namespace App\Models\Concerns;

use App\Models\Scopes\CompanyOrSharedScope;
use Illuminate\Database\Eloquent\Model;

/**
 * Like BelongsToCompany, but also exposes shared/system-default rows
 * (company_id IS NULL) to every company. Use for catalog-style models that
 * ship with global defaults (tax rates, terms, templates, item catalog) —
 * never for transactional/customer-owned data, which must stay isolated.
 */
trait BelongsToCompanyWithDefaults
{
    public static function bootBelongsToCompanyWithDefaults(): void
    {
        static::addGlobalScope(new CompanyOrSharedScope);

        static::creating(function (Model $model) {
            if (empty($model->company_id) && auth()->check() && ! auth()->user()->is_super_admin) {
                $model->company_id = auth()->user()->company_id;
            }
        });
    }
}
