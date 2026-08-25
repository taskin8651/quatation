<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'name', 'legal_name', 'logo', 'favicon', 'email', 'phone', 'alternate_phone',
        'website', 'gstin', 'pan', 'cin', 'address', 'city', 'state', 'country', 'pincode',
        'currency', 'bank_name', 'account_holder', 'account_number', 'ifsc', 'branch', 'upi',
        'signature', 'authorized_person', 'designation', 'terms',
        'quotation_prefix', 'quotation_number_format', 'quotation_number_padding', 'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }
}
