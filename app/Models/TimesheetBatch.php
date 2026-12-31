<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $company_id
 * @property int $client_contract_id
 * @property string $batch_code
 * @property string $gross_payout_amount
 * @property string $status
 */
class TimesheetBatch extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    protected $fillable = [
        'company_id', 'client_contract_id', 'batch_code', 'period_start',
        'period_end', 'total_man_days', 'total_overtime_hours',
        'gross_payout_amount', 'status', 'created_by', 'approved_by',
        'approved_at', 'locked_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'total_man_days' => 'decimal:2',
            'total_overtime_hours' => 'decimal:2',
            'gross_payout_amount' => 'decimal:2',
            'approved_at' => 'datetime',
            'locked_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Company, $this> */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /** @return BelongsTo<ClientContract, $this> */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(ClientContract::class, 'client_contract_id');
    }

    /** @return HasOne<ClientInvoice, $this> */
    public function invoice(): HasOne
    {
        return $this->hasOne(ClientInvoice::class);
    }
}
