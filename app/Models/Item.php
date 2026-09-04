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
use Illuminate\Support\Collection;

class Item extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompanyWithDefaults, LogsActivity;

    protected $fillable = [
        'category_id', 'module_id', 'company_id', 'item_type', 'name', 'sku', 'slug',
        'short_description', 'full_description', 'image', 'unit', 'base_price', 'cost_price',
        'tax_rate_id', 'status', 'sort_order', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'base_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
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

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function taxRate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(ItemPrice::class)->orderBy('min_qty');
    }

    public function customFieldAssignments(): MorphMany
    {
        return $this->morphMany(ItemCustomField::class, 'fieldable');
    }

    /**
     * Effective custom fields for this item: its own assignments plus those
     * inherited from its module and category, de-duplicated by custom_field_id.
     */
    public function resolveCustomFields(): Collection
    {
        $assignments = ItemCustomField::with(['customField.options'])
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('fieldable_type', self::class)->where('fieldable_id', $this->id);
                });

                if ($this->module_id) {
                    $query->orWhere(function ($q) {
                        $q->where('fieldable_type', Module::class)->where('fieldable_id', $this->module_id);
                    });
                }

                $query->orWhere(function ($q) {
                    $q->where('fieldable_type', Category::class)->where('fieldable_id', $this->category_id);
                });
            })
            ->orderBy('sort_order')
            ->get();

        return $assignments->unique('custom_field_id')->pluck('customField')->filter()->values();
    }
}
