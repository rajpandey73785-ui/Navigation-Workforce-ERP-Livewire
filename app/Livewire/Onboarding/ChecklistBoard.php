<?php

namespace App\Livewire\Onboarding;

use App\Models\Candidate;
use App\Models\Employee;
use App\Models\OnboardingChecklist;
use App\Models\User;
use App\Services\SalaryStructureService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ChecklistBoard extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    /** @var array<int, string> */
    public array $remarks = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function verifyItem(int $itemId): void
    {
        $item = $this->scopedItem($itemId);
        $item->update([
            'status' => 'verified',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'remarks' => $this->remarks[$itemId] ?? $item->remarks,
        ]);
        session()->flash('success', "Verified: {$item->label}.");
    }

    public function rejectItem(int $itemId): void
    {
        $item = $this->scopedItem($itemId);
        $item->update([
            'status' => 'rejected',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'remarks' => $this->remarks[$itemId] ?? 'Document rejected — please re-upload.',
        ]);
        session()->flash('success', "Rejected: {$item->label}.");
    }

    public function convertToEmployee(int $candidateId, SalaryStructureService $salaryService): void
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        $candidate = Candidate::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->findOrFail($candidateId);

        $items = OnboardingChecklist::query()
            ->where('candidate_id', $candidate->id)
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->get();

        $pendingRequired = $items->where('is_required', true)->where('status', '!=', 'verified');
        if ($pendingRequired->isNotEmpty()) {
            $this->addError('convert', 'All required onboarding checklist items must be verified before conversion.');

            return;
        }

        DB::transaction(function () use ($candidate, $companyId, $salaryService) {
            $employee = Employee::query()
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->when(
                    Schema::hasColumn('employees', 'email') && $candidate->email,
                    fn ($q) => $q->where('email', $candidate->email)
                )
                ->first();

            if (! $employee) {
                $payload = [
                    'name' => $candidate->name ?? ('Candidate #'.$candidate->id),
                ];

                if (Schema::hasColumn('employees', 'company_id') && $companyId) {
                    $payload['company_id'] = $companyId;
                }
                if (Schema::hasColumn('employees', 'email') && $candidate->email) {
                    $payload['email'] = $candidate->email;
                }
                if (Schema::hasColumn('employees', 'phone') && Schema::hasColumn('candidates', 'phone') && $candidate->phone) {
                    $payload['phone'] = $candidate->phone;
                }
                if (Schema::hasColumn('employees', 'status')) {
                    $payload['status'] = 'active';
                }
                if (Schema::hasColumn('employees', 'joining_date')) {
                    $payload['joining_date'] = now()->toDateString();
                }

                $employee = Employee::create($payload);
            }

            if (Schema::hasColumn('candidates', 'status')) {
                $candidate->update(['status' => 'converted']);
            }
            if (Schema::hasColumn('candidates', 'converted_employee_id')) {
                $candidate->update(['converted_employee_id' => $employee->id]);
            }

            // Seed initial effective-dated CTC snapshot only if none exists yet
            $hasStructure = DB::table('employee_salary_structures')
                ->where('employee_id', $employee->id)
                ->exists();

            if (! $hasStructure && Schema::hasColumn('employee_salary_structures', 'ctc_snapshot')) {
                $salaryService->assign($employee, [
                    'effective_from' => now()->toDateString(),
                    'ctc_snapshot' => [
                        'source' => 'onboarding_conversion',
                        'candidate_id' => $candidate->id,
                    ],
                ]);
            }
        });

        session()->flash('success', "Candidate #{$candidate->id} converted to Employee successfully.");
    }

    private function scopedItem(int $itemId): OnboardingChecklist
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        return OnboardingChecklist::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->findOrFail($itemId);
    }

    public function render(): View
    {
        $companyId = Auth::user() instanceof User ? Auth::user()->companyId() : null;

        $candidateIds = OnboardingChecklist::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->search, function ($q) {
                $term = '%'.$this->search.'%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('label', 'like', $term)
                        ->orWhereHas('candidate', fn ($c) => $c->where('name', 'like', $term));
                });
            })
            ->distinct()
            ->pluck('candidate_id');

        $candidates = Candidate::query()
            ->whereIn('id', $candidateIds)
            ->with(['onboardingChecklists' => fn ($q) => $q->orderByDesc('is_required')->orderBy('id')])
            ->latest()
            ->paginate(6);

        $allItems = OnboardingChecklist::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId));

        $stats = [
            'total' => (clone $allItems)->count(),
            'pending' => (clone $allItems)->where('status', 'pending')->count(),
            'verified' => (clone $allItems)->where('status', 'verified')->count(),
            'rejected' => (clone $allItems)->where('status', 'rejected')->count(),
        ];

        return view('livewire.onboarding.checklist-board', compact('candidates', 'stats'));
    }
}
