<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $company_id
 * @property int $client_id
 * @property string $contract_code
 * @property string|null $title
 * @property string|null $state_code
 * @property string|null $gstin
 * @property string|null $po_number
 * @property string $po_value
 * @property string $consumed_value
 * @property int|null $headcount_cap
 * @property string $billing_cycle
 * @property string $markup_type
 * @property string $markup_value
 * @property string $gst_rate
 * @property int $payment_terms_days
 * @property string $status
 */
class ClientContract extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    protected $fillable = [
        'company_id', 'client_id', 'contract_code', 'title', 'state_code',
        'gstin', 'po_number', 'po_value', 'consumed_value', 'headcount_cap',
        'billing_cycle', 'markup_type', 'markup_value', 'gst_rate',
        'payment_terms_days', 'effective_from', 'effective_to', 'status',
        'compliance_rules', 'created_by', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'po_value' => 'decimal:2',
            'consumed_value' => 'decimal:2',
            'markup_value' => 'decimal:2',
            'gst_rate' => 'decimal:2',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'approved_at' => 'datetime',
            'compliance_rules' => 'array',
        ];
    }

    /** @return BelongsTo<Company, $this> */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** @return HasMany<EmployeeSalaryStructure, $this> */
    public function salaryStructures(): HasMany
    {
        return $this->hasMany(EmployeeSalaryStructure::class);
    }

    /** @return HasMany<OfferLetter, $this> */
    public function offerLetters(): HasMany
    {
        return $this->hasMany(OfferLetter::class);
    }
}
