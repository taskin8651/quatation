<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ItemCustomField extends Model
{
    protected $fillable = ['fieldable_type', 'fieldable_id', 'custom_field_id', 'is_required_override', 'sort_order'];

    protected function casts(): array
    {
        return [
            'is_required_override' => 'boolean',
        ];
    }

    public function fieldable(): MorphTo
    {
        return $this->morphTo();
    }

    public function customField(): BelongsTo
    {
        return $this->belongsTo(CustomField::class);
    }
}
