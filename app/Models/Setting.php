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
     * Resolve the setting for the specified company or return the given default.
     */
    public static function get(string $key, mixed $default = null, ?int $companyId = null): mixed
    {
        $setting = static::where('key', $key)->where('company_id', $companyId)->first();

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
