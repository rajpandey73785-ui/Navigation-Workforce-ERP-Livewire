<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use App\Models\ClientContract;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ContractManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    // Form fields
    public ?int $client_id = null;

    public string $contract_code = '';

    public string $title = '';

    public string $state_code = 'MH';

    public string $gstin = '';

    public string $po_number = '';

    public string $po_value = '0';

    public ?int $headcount_cap = null;

    public string $billing_cycle = 'monthly';

    public string $markup_type = 'percent';

    public string $markup_value = '8';

    public string $gst_rate = '18';

    public int $payment_terms_days = 30;

    public string $effective_from = '';

    public string $effective_to = '';

    public string $status = 'active';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetValidation();
        $this->reset(['editingId', 'client_id', 'contract_code', 'title', 'gstin', 'po_number', 'headcount_cap', 'effective_to']);
        $this->state_code = 'MH';
        $this->po_value = '0';
        $this->billing_cycle = 'monthly';
        $this->markup_type = 'percent';
        $this->markup_value = '8';
        $this->gst_rate = '18';
        $this->payment_terms_days = 30;
        $this->effective_from = now()->toDateString();
        $this->status = 'active';
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->resetValidation();
        $contract = ClientContract::where('company_id', Auth::user() instanceof User ? Auth::user()->companyId() : null)->findOrFail($id);

        $this->editingId = $contract->id;
        $this->client_id = $contract->client_id;
        $this->contract_code = $contract->contract_code;
        $this->title = (string) $contract->title;
        $this->state_code = (string) ($contract->state_code ?: 'MH');
        $this->gstin = (string) $contract->gstin;
        $this->po_number = (string) $contract->po_number;
        $this->po_value = (string) $contract->po_value;
        $this->headcount_cap = $contract->headcount_cap;
        $this->billing_cycle = $contract->billing_cycle;
        $this->markup_type = $contract->markup_type;
        $this->markup_value = (string) $contract->markup_value;
        $this->gst_rate = (string) $contract->gst_rate;
        $this->payment_terms_days = (int) $contract->payment_terms_days;
        $this->effective_from = optional($contract->effective_from)->toDateString() ?? '';
        $this->effective_to = optional($contract->effective_to)->toDateString() ?? '';
        $this->status = $contract->status;
        $this->showModal = true;
    }

    public function save(): void
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        $data = $this->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'contract_code' => ['required', 'string', 'max:64'],
            'title' => ['nullable', 'string', 'max:255'],
            'state_code' => ['nullable', 'string', 'max:4'],
            'gstin' => ['nullable', 'string', 'max:15'],
            'po_number' => ['nullable', 'string', 'max:64'],
            'po_value' => ['required', 'numeric', 'min:0'],
            'headcount_cap' => ['nullable', 'integer', 'min:1'],
            'billing_cycle' => ['required', 'in:monthly,biweekly,weekly'],
            'markup_type' => ['required', 'in:percent,fixed'],
            'markup_value' => ['required', 'numeric', 'min:0'],
            'gst_rate' => ['required', 'numeric', 'min:0', 'max:28'],
            'payment_terms_days' => ['required', 'integer', 'min:0', 'max:180'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'status' => ['required', 'in:draft,pending_approval,active,expired,suspended'],
        ]);

        $data['company_id'] = $companyId;
        $data['effective_to'] = $data['effective_to'] ?: null;

        if ($this->editingId) {
            ClientContract::where('company_id', $companyId)
                ->findOrFail($this->editingId)
                ->update($data);
            session()->flash('success', 'Contract updated successfully.');
        } else {
            $data['created_by'] = Auth::id();
            ClientContract::create($data);
            session()->flash('success', 'Contract created successfully.');
        }

        $this->showModal = false;
    }

    public function render(): View
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        $baseQuery = ClientContract::query()->where('company_id', $companyId);

        $stats = [
            'active' => (clone $baseQuery)->where('status', 'active')->count(),
            'po_total' => (float) (clone $baseQuery)->sum('po_value'),
            'consumed' => (float) (clone $baseQuery)->sum('consumed_value'),
            'burn_risk' => (clone $baseQuery)
                ->where('po_value', '>', 0)
                ->whereRaw('(consumed_value / po_value) >= 0.8')
                ->count(),
        ];

        $contracts = (clone $baseQuery)
            ->with('client')
            ->when($this->search, function ($q) {
                $term = '%'.$this->search.'\%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('contract_code', 'like', $term)
                        ->orWhere('title', 'like', $term)
                        ->orWhere('po_number', 'like', $term)
                        ->orWhereHas('client', fn ($c) => $c->where('name', 'like', $term));
                });
            })
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(10);

        $clients = Client::query()
            ->where('company_id', $companyId)
            ->orderBy('company_name')
            ->get(['id', 'company_name']);

        return view('livewire.clients.contract-manager', [
            'contracts' => $contracts,
            'clients' => $clients,
            'stats' => $stats,
        ]);
    }
}
