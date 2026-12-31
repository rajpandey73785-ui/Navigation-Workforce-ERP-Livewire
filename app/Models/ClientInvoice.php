<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $company_id
 * @property int $client_contract_id
 * @property int|null $timesheet_batch_id
 * @property string $invoice_number
 * @property string $total_amount
 * @property string $status
 */
class ClientInvoice extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    protected $fillable = [
        'company_id', 'client_contract_id', 'timesheet_batch_id',
        'invoice_number', 'invoice_date', 'due_date',
        'place_of_supply_state', 'is_igst', 'base_amount',
        'markup_amount', 'taxable_amount', 'cgst_amount',
        'sgst_amount', 'igst_amount', 'total_amount', 'paid_amount',
        'status', 'issued_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'due_date' => 'date',
            'is_igst' => 'boolean',
            'base_amount' => 'decimal:2',
            'markup_amount' => 'decimal:2',
            'taxable_amount' => 'decimal:2',
            'cgst_amount' => 'decimal:2',
            'sgst_amount' => 'decimal:2',
            'igst_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'issued_at' => 'datetime',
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

    /** @return BelongsTo<TimesheetBatch, $this> */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(TimesheetBatch::class, 'timesheet_batch_id');
    }
}
