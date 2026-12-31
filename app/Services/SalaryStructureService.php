<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeSalaryStructure;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalaryStructureService
{
    /** @param array<string, mixed> $payload */
    public function assign(Employee $employee, array $payload): EmployeeSalaryStructure
    {
        return DB::transaction(function () use ($employee, $payload) {
            $effectiveFrom = Carbon::parse($payload['effective_from'])->startOfDay();
            $effectiveTo = isset($payload['effective_to']) && $payload['effective_to']
                ? Carbon::parse($payload['effective_to'])->startOfDay()
                : null;

            if ($effectiveTo && $effectiveTo->lt($effectiveFrom)) {
                throw ValidationException::withMessages([
                    'effective_to' => 'Effective end date cannot be before start date.',
                ]);
            }

            // Lock existing active/future rows for this employee to prevent race overlaps
            $existing = EmployeeSalaryStructure::query()
                ->where('employee_id', $employee->id)
                ->lockForUpdate()
                ->orderByDesc('effective_from')
                ->get();

            foreach ($existing as $row) {
                $rowFrom = Carbon::parse($row->effective_from)->startOfDay();
                $rowTo = $row->effective_to ? Carbon::parse($row->effective_to)->startOfDay() : null;

                // Auto-close open-ended prior row if new row starts after it
                if ($rowTo === null && $effectiveFrom->gt($rowFrom)) {
                    $row->update(['effective_to' => $effectiveFrom->copy()->subDay()->toDateString()]);

                    continue;
                }

                $overlaps = (! $rowTo || $effectiveFrom->lte($rowTo))
                    && (! $effectiveTo || $effectiveTo->gte($rowFrom));

                if ($overlaps) {
                    throw ValidationException::withMessages([
                        'effective_from' => 'Salary structure overlaps with an existing effective period.',
                    ]);
                }
            }

            return EmployeeSalaryStructure::create([
                'company_id' => $employee->company_id,
                'employee_id' => $employee->id,
                'salary_template_id' => $payload['salary_template_id'] ?? null,
                'client_contract_id' => $payload['client_contract_id'] ?? null,
                'effective_from' => $effectiveFrom->toDateString(),
                'effective_to' => $effectiveTo?->toDateString(),
                'ctc_snapshot' => $payload['ctc_snapshot'] ?? [],
                'locked_at' => now(),
            ]);
        });
    }
}
