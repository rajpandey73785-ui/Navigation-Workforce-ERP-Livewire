<?php

namespace App\Livewire\Billing;

use App\Models\ClientContract;
use App\Models\ClientInvoice;
use App\Models\TimesheetBatch;
use App\Models\User;
use App\Services\BillingService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;

#[Layout('layouts.app')]
class BillingConsole extends Component
{
    use WithPagination;

    public bool $showBatchModal = false;

    public ?int $client_contract_id = null;

    public string $batch_code = '';

    public string $period_start = '';

    public string $period_end = '';

    public string $total_man_days = '0';

    public string $total_overtime_hours = '0';

    public string $gross_payout_amount = '0';

    public string $notes = '';

    public string $supplierState = 'MH';

    public function mount(): void
    {
        $this->period_start = now()->startOfMonth()->toDateString();
        $this->period_end = now()->endOfMonth()->toDateString();
    }

    public function openBatchModal(): void
    {
        $this->resetValidation();
        $this->reset(['client_contract_id', 'batch_code', 'notes']);
        $this->batch_code = 'TS-'.now()->format('Ym').'-'.strtoupper(substr(uniqid(), -4));
        $this->period_start = now()->startOfMonth()->toDateString();
        $this->period_end = now()->endOfMonth()->toDateString();
        $this->total_man_days = '0';
        $this->total_overtime_hours = '0';
        $this->gross_payout_amount = '0';
        $this->showBatchModal = true;
    }

    public function createBatch(): void
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        $data = $this->validate([
            'client_contract_id' => ['required', 'integer', 'exists:client_contracts,id'],
            'batch_code' => ['required', 'string', 'max:64'],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'total_man_days' => ['required', 'numeric', 'min:0'],
            'total_overtime_hours' => ['required', 'numeric', 'min:0'],
            'gross_payout_amount' => ['required', 'numeric', 'min:0.01'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $data['company_id'] = $companyId;
        $data['status'] = 'draft';
        $data['created_by'] = Auth::id();

        TimesheetBatch::create($data);
        $this->showBatchModal = false;
        session()->flash('success', 'Timesheet batch created.');
    }

    public function approveBatch(int $batchId): void
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        $batch = TimesheetBatch::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->findOrFail($batchId);

        $batch->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        session()->flash('success', "Batch {$batch->batch_code} approved for billing.");
    }

    public function generateInvoice(int $batchId, BillingService $billingService): void
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        $batch = TimesheetBatch::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->findOrFail($batchId);

        try {
            $invoice = $billingService->generateInvoiceFromBatch($batch, Auth::user(), $this->supplierState);
            session()->flash('success', "Invoice {$invoice->invoice_number} issued (INR ".number_format((float) $invoice->total_amount, 2).').');
        } catch (RuntimeException $e) {
            $this->addError('billing', $e->getMessage());
        }
    }

    public function markPaid(int $invoiceId): void
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        $invoice = ClientInvoice::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->findOrFail($invoiceId);

        $invoice->update([
            'paid_amount' => $invoice->total_amount,
            'status' => 'paid',
        ]);

        session()->flash('success', "Invoice {$invoice->invoice_number} marked as paid.");
    }

    public function render(): View
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        $contracts = ClientContract::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->with('client')
            ->orderBy('contract_code')
            ->get();

        $batches = TimesheetBatch::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->with(['contract.client', 'invoice'])
            ->latest()
            ->paginate(8, pageName: 'batchesPage');

        $invoices = ClientInvoice::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->with(['contract.client', 'batch'])
            ->latest()
            ->paginate(8, pageName: 'invoicesPage');

        $invBase = ClientInvoice::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId));

        $stats = [
            'pending_batches' => TimesheetBatch::query()
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->whereIn('status', ['draft', 'submitted', 'approved'])
                ->count(),
            'taxable_billed' => (float) (clone $invBase)->where('status', '!=', 'void')->sum('taxable_amount'),
            'gst_collected' => (float) (clone $invBase)->where('status', '!=', 'void')->selectRaw('COALESCE(SUM(cgst_amount + sgst_amount + igst_amount), 0) as gst')->value('gst'),
            'receivables' => (float) (clone $invBase)->whereIn('status', ['issued', 'partially_paid'])->selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as due')->value('due'),
        ];

        return view('livewire.billing.billing-console', compact('contracts', 'batches', 'invoices', 'stats'));
    }
}
