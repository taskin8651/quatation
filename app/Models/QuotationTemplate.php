<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompanyWithDefaults;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuotationTemplate extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompanyWithDefaults, LogsActivity;

    protected $fillable = ['company_id', 'name', 'layout', 'config', 'is_default', 'status'];

    protected function casts(): array
    {
        return [
            'config' => 'array',
            'is_default' => 'boolean',
            'status' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
