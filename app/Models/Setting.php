<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    protected $fillable = ['company_id', 'key', 'value'];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Resolve a setting, preferring a company-specific value and falling back
     * to the global (company_id null) value, then the given default.
     */
    public static function get(string $key, mixed $default = null, ?int $companyId = null): mixed
    {
        $query = static::where('key', $key);

        $setting = (clone $query)->where('company_id', $companyId)->first()
            ?? $query->whereNull('company_id')->first();

        return $setting?->value ?? $default;
    }

    public static function set(string $key, mixed $value, ?int $companyId = null): void
    {
        static::updateOrCreate(
            ['key' => $key, 'company_id' => $companyId],
            ['value' => $value]
        );
    }
}
