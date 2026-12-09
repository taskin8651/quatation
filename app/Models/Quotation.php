<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use App\Models\Concerns\LogsActivity;
use App\Models\Scopes\CompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Quotation extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany, LogsActivity;

    public const STATUSES = ['draft', 'sent', 'viewed', 'accepted', 'rejected', 'expired', 'cancelled'];

    protected $fillable = [
        'company_id', 'customer_id', 'quotation_template_id', 'quotation_number',
        'quotation_date', 'valid_until', 'subject', 'reference', 'currency', 'notes',
        'subtotal', 'discount_type', 'discount_value', 'discount_amount', 'tax_total',
        'shipping', 'round_off', 'grand_total', 'status', 'secure_token',
        'sent_at', 'first_viewed_at', 'last_viewed_at', 'accepted_at', 'rejected_at',
        'rejection_reason', 'response_ip', 'response_user_agent', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'quotation_date' => 'date',
            'valid_until' => 'date',
            'subtotal' => 'decimal:2',
            'discount_value' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'shipping' => 'decimal:2',
            'round_off' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'sent_at' => 'datetime',
            'first_viewed_at' => 'datetime',
            'last_viewed_at' => 'datetime',
            'accepted_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Quotation $quotation) {
            if (empty($quotation->secure_token)) {
                $quotation->secure_token = Str::random(48);
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(QuotationTemplate::class, 'quotation_template_id')
            ->withoutGlobalScope(CompanyScope::class)
            ->where(fn ($query) => $query->whereNull('quotation_templates.company_id')
                ->orWhereIn('quotation_templates.company_id', static::query()->select('company_id')));
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sort_order');
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }

    public function salesOrders(): HasMany
    {
        return $this->hasMany(SalesOrder::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function terms(): BelongsToMany
    {
        return $this->belongsToMany(TermsCondition::class, 'quotation_terms')
            ->forSavedDocument('quotations', 'quotation_terms', 'quotation_id')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->visibleToCompany();
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')->visibleToCompany();
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['draft'], true);
    }
}
