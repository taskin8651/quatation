<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyWithDefaults;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompanyWithDefaults, LogsActivity;

    protected $fillable = [
        'category_id', 'company_id', 'name', 'slug', 'description', 'icon',
        'sort_order', 'status', 'created_by',
    ];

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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function customFieldAssignments(): MorphMany
    {
        return $this->morphMany(ItemCustomField::class, 'fieldable');
    }
}
