<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomFieldOption extends Model
{
    protected $fillable = ['custom_field_id', 'label', 'value', 'sort_order'];

    public function customField(): BelongsTo
    {
        return $this->belongsTo(CustomField::class);
    }
}
