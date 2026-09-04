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

class Category extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompanyWithDefaults, LogsActivity;

    protected $fillable = [
        'company_id', 'name', 'slug', 'description', 'icon', 'image',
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

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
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
