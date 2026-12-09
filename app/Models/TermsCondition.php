<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use App\Models\Concerns\LogsActivity;
use App\Models\Scopes\CompanyScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TermsCondition extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany, LogsActivity;

    protected $fillable = ['company_id', 'title', 'content', 'type', 'status'];

    // Previously attached system terms remain part of their saved document.
    public function scopeForSavedDocument(Builder $query, string $documentTable, string $pivotTable, string $foreignKey): void
    {
        $query->withoutGlobalScope(CompanyScope::class)
            ->where(fn ($terms) => $terms->whereNull('terms_conditions.company_id')
                ->orWhere('terms_conditions.company_id', function ($owner) use ($documentTable, $pivotTable, $foreignKey) {
                    $owner->select('company_id')->from($documentTable)->whereColumn($documentTable.'.id', $pivotTable.'.'.$foreignKey);
                }));
    }

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
