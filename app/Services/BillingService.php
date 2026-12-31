<?php

namespace App\Services;

use App\Models\ClientContract;
use App\Models\ClientInvoice;
use App\Models\PermissionAudit;
use App\Models\TimesheetBatch;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class BillingService
{
    public function generateInvoiceFromBatch(TimesheetBatch $batch, User $actor, string $supplierState = 'MH'): ClientInvoice
    {
        return DB::transaction(function () use ($batch, $actor, $supplierState) {
            $lockedBatch = TimesheetBatch::query()
                ->whereKey($batch->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBatch->status === 'billed') {
                throw new RuntimeException("Batch #{$lockedBatch->batch_code} has already been billed.");
            }

            if (! in_array($lockedBatch->status, ['approved', 'locked'], true)) {
                throw new RuntimeException('Only approved or locked batches can be billed.');
            }

            $contract = ClientContract::query()
                ->whereKey($lockedBatch->client_contract_id)
                ->lockForUpdate()
                ->firstOrFail();

            $baseAmount = round((float) $lockedBatch->gross_payout_amount, 2);

            $markupAmount = $contract->markup_type === 'fixed'
                ? round((float) $contract->markup_value, 2)
                : round($baseAmount * ((float) $contract->markup_value / 100), 2);

            $taxableAmount = round($baseAmount + $markupAmount, 2);

            $poValue = (float) $contract->po_value;
            $consumed = (float) $contract->consumed_value;
            if ($poValue > 0 && ($consumed + $taxableAmount) > $poValue) {
                throw new RuntimeException(
                    "PO budget exceeded for contract {$contract->contract_code}. Remaining: ".
                    number_format(max(0, $poValue - $consumed), 2)
                );
            }

            $supplyState = strtoupper((string) ($contract->state_code ?: $supplierState));
            $isIgst = strtoupper($supplierState) !== $supplyState;
            $gstRate = (float) ($contract->gst_rate ?: 18);

            $cgst = 0.0;
            $sgst = 0.0;
            $igst = 0.0;

            if ($isIgst) {
                $igst = round($taxableAmount * ($gstRate / 100), 2);
            } else {
                $halfRate = $gstRate / 2;
                $cgst = round($taxableAmount * ($halfRate / 100), 2);
                $sgst = round($taxableAmount * ($halfRate / 100), 2);
            }

            $totalAmount = round($taxableAmount + $cgst + $sgst + $igst, 2);
            $termsDays = (int) ($contract->payment_terms_days ?: 30);

            $invoiceNumber = 'INV-'.now()->format('Ymd').'-'.strtoupper(substr(uniqid(), -5));

            $invoice = ClientInvoice::create([
                'company_id' => $lockedBatch->company_id,
                'client_contract_id' => $contract->id,
                'timesheet_batch_id' => $lockedBatch->id,
                'invoice_number' => $invoiceNumber,
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays($termsDays)->toDateString(),
                'place_of_supply_state' => $supplyState,
                'is_igst' => $isIgst,
                'base_amount' => $baseAmount,
                'markup_amount' => $markupAmount,
                'taxable_amount' => $taxableAmount,
                'cgst_amount' => $cgst,
                'sgst_amount' => $sgst,
                'igst_amount' => $igst,
                'total_amount' => $totalAmount,
                'paid_amount' => 0,
                'status' => 'issued',
                'issued_at' => now(),
                'created_by' => $actor->id,
            ]);

            $lockedBatch->update([
                'status' => 'billed',
                'locked_at' => $lockedBatch->locked_at ?? now(),
            ]);

            $contract->update([
                'consumed_value' => round($consumed + $taxableAmount, 2),
            ]);

            if (Schema::hasTable('permission_audits')) {
                PermissionAudit::create([
                    'actor_user_id' => $actor->id,
                    'action' => 'invoice.generated_from_batch',
                    'module' => 'billing',
                    'metadata' => json_encode([
                        'invoice_id' => $invoice->id,
                        'invoice_number' => $invoice->invoice_number,
                        'batch_id' => $lockedBatch->id,
                        'contract_id' => $contract->id,
                        'taxable_amount' => $taxableAmount,
                        'total_amount' => $totalAmount,
                    ]),
                ]);
            }

            return $invoice;
        });
    }
}
