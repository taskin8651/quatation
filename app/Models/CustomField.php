<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyWithDefaults;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomField extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompanyWithDefaults, LogsActivity;

    public const TYPES_WITH_OPTIONS = ['select', 'multiselect', 'radio', 'checkbox'];

    protected $fillable = [
        'company_id', 'label', 'name', 'field_type', 'is_required', 'default_value',
        'help_text', 'sort_order', 'status',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'status' => 'boolean',
        ];
    }

    public function options(): HasMany
    {
        return $this->hasMany(CustomFieldOption::class)->orderBy('sort_order');
    }

    public function hasOptions(): bool
    {
        return in_array($this->field_type, self::TYPES_WITH_OPTIONS, true);
    }
}
