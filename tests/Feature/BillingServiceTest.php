<?php

use App\Models\Client;
use App\Models\ClientContract;
use App\Models\Company;
use App\Models\TimesheetBatch;
use App\Models\User;
use App\Services\BillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

/**
 * @param  array<string, mixed>  $candidates
 */
function insertModelRow(string $table, array $candidates): int
{
    $columns = array_flip(Schema::getColumnListing($table));
    $payload = array_intersect_key($candidates, $columns);

    if (isset($columns['created_at']) && ! isset($payload['created_at'])) {
        $payload['created_at'] = now();
    }
    if (isset($columns['updated_at']) && ! isset($payload['updated_at'])) {
        $payload['updated_at'] = now();
    }

    return (int) DB::table($table)->insertGetId($payload);
}

/**
 * @return array{0: Company, 1: User, 2: ClientContract, 3: TimesheetBatch}
 */
function makeBillingFixture(string $stateCode = 'MH', string $poValue = '100000.00', string $consumed = '0.00'): array
{
    $uid = uniqid();
    $code = strtoupper(substr($uid, -5));

    $companyId = insertModelRow('companies', [
        'company_name' => 'Navigation Staffing '.$uid,
        'name' => 'Navigation Staffing '.$uid,
        'slug' => 'nav-staffing-'.$uid,
        'code' => 'NAV'.$code,
        'company_code' => 'NAV'.$code,
        'state_code' => 'MH',
        'status' => 'active',
    ]);
    $company = Company::findOrFail($companyId);

    $user = User::factory()->create([
        'company_id' => $company->id,
    ]);

    $clientId = insertModelRow('clients', [
        'company_id' => $company->id,
        'company_name' => 'Client '.$uid,
        'contact_person' => 'Accounts Team',
        'mobile' => '9876543210',
        'client_name' => 'Client '.$uid,
        'name' => 'Client '.$uid,
        'slug' => 'client-'.$uid,
        'code' => 'CL'.$code,
        'client_code' => 'CL'.$code,
        'state_code' => $stateCode,
        'status' => 'active',
    ]);
    $client = Client::findOrFail($clientId);

    $contract = ClientContract::create([
        'company_id' => $company->id,
        'client_id' => $client->id,
        'contract_code' => 'CNT-'.$uid,
        'title' => 'Staffing Contract',
        'state_code' => $stateCode,
        'po_number' => 'PO-'.$uid,
        'effective_from' => '2026-01-01',
        'po_value' => $poValue,
        'consumed_value' => $consumed,
        'billing_cycle' => 'monthly',
        'markup_type' => 'percent',
        'markup_value' => '10.00',
        'gst_rate' => '18.00',
        'payment_terms_days' => 30,
        'status' => 'active',
        'created_by' => $user->id,
    ]);

    $batch = TimesheetBatch::create([
        'company_id' => $company->id,
        'client_contract_id' => $contract->id,
        'batch_code' => 'TS-'.$uid,
        'period_start' => '2026-12-01',
        'period_end' => '2026-12-31',
        'total_man_days' => 20,
        'total_overtime_hours' => 0,
        'gross_payout_amount' => '10000.00',
        'status' => 'approved',
        'created_by' => $user->id,
        'approved_by' => $user->id,
        'approved_at' => now(),
    ]);

    return [$company, $user, $contract, $batch];
}

it('generates intra-state cgst and sgst invoice and increments po burn', function () {
    [, $user, $contract, $batch] = makeBillingFixture('MH', '100000.00', '0.00');

    $invoice = app(BillingService::class)->generateInvoiceFromBatch($batch, $user, 'MH');

    expect($invoice->is_igst)->toBeFalse()
        ->and((float) $invoice->base_amount)->toBe(10000.0)
        ->and((float) $invoice->markup_amount)->toBe(1000.0)
        ->and((float) $invoice->taxable_amount)->toBe(11000.0)
        ->and((float) $invoice->cgst_amount)->toBe(990.0)
        ->and((float) $invoice->sgst_amount)->toBe(990.0)
        ->and((float) $invoice->igst_amount)->toBe(0.0)
        ->and((float) $invoice->total_amount)->toBe(12980.0)
        ->and($batch->fresh()->status)->toBe('billed')
        ->and((float) $contract->fresh()->consumed_value)->toBe(11000.0);
});

it('generates inter-state igst invoice when supply state differs', function () {
    [, $user, , $batch] = makeBillingFixture('KA', '100000.00', '0.00');

    $invoice = app(BillingService::class)->generateInvoiceFromBatch($batch, $user, 'MH');

    expect($invoice->is_igst)->toBeTrue()
        ->and($invoice->place_of_supply_state)->toBe('KA')
        ->and((float) $invoice->igst_amount)->toBe(1980.0)
        ->and((float) $invoice->cgst_amount)->toBe(0.0)
        ->and((float) $invoice->sgst_amount)->toBe(0.0)
        ->and((float) $invoice->total_amount)->toBe(12980.0);
});

it('blocks double billing an already billed batch', function () {
    [, $user, , $batch] = makeBillingFixture('MH', '200000.00', '0.00');
    $service = app(BillingService::class);

    $service->generateInvoiceFromBatch($batch, $user, 'MH');

    expect(fn () => $service->generateInvoiceFromBatch($batch, $user, 'MH'))
        ->toThrow(RuntimeException::class);
});

it('enforces po budget cap atomically', function () {
    [, $user, $contract, $batch] = makeBillingFixture('MH', '10500.00', '0.00');

    expect(fn () => app(BillingService::class)->generateInvoiceFromBatch($batch, $user, 'MH'))
        ->toThrow(RuntimeException::class)
        ->and((float) $contract->fresh()->consumed_value)->toBe(0.0)
        ->and($batch->fresh()->status)->toBe('approved');
});

it('blocks cross-tenant invoice print access', function () {
    [, $userA, , $batchA] = makeBillingFixture('MH', '100000.00', '0.00');
    $invoice = app(BillingService::class)->generateInvoiceFromBatch($batchA, $userA, 'MH');

    $uidB = uniqid();
    $companyBId = insertModelRow('companies', [
        'company_name' => 'Other Staffing '.$uidB,
        'name' => 'Other Staffing '.$uidB,
        'slug' => 'other-staffing-'.$uidB,
        'code' => 'OTH01',
        'company_code' => 'OTH01',
        'state_code' => 'MH',
        'status' => 'active',
    ]);
    $companyB = Company::findOrFail($companyBId);
    $userB = User::factory()->create(['company_id' => $companyB->id]);

    $this->actingAs($userB)
        ->get(route('invoices.print', $invoice))
        ->assertForbidden();

    $this->actingAs($userA)
        ->get(route('invoices.print', $invoice))
        ->assertOk();
});
