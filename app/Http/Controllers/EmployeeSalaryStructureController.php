<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeSalaryStructure;
use App\Models\SalaryTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmployeeSalaryStructureController extends Controller
{
    private function currentCompanyId(): int
    {
        $companyId = auth()->user()?->company_id;

        abort_unless($companyId, 403, 'Your account is not linked to a company.');

        return (int) $companyId;
    }

    public function index(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $employees = Employee::where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        $structures = EmployeeSalaryStructure::with([
            'employee',
            'salaryTemplate',
        ])
            ->where('company_id', $companyId)
            ->when($request->filled('employee_id'), function ($query) use ($request, $companyId) {
                $query->where('employee_id', $request->employee_id)
                    ->whereHas('employee', function ($employeeQuery) use ($companyId) {
                        $employeeQuery->where('company_id', $companyId);
                    });
            })
            ->orderByDesc('effective_from')
            ->paginate(20)
            ->withQueryString();

        $templates = SalaryTemplate::where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('template_name')
            ->get();

        return view('salary-structures.index', compact(
            'employees',
            'structures',
            'templates'
        ));
    }

    public function store(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $validated = $request->validate([
            'employee_id' => [
                'required',
                Rule::exists('employees', 'id')
                    ->where('company_id', $companyId),
            ],
            'salary_template_id' => [
                'nullable',
                Rule::exists('salary_templates', 'id')
                    ->where('company_id', $companyId),
            ],
            'effective_from' => ['required', 'date'],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'hra' => ['nullable', 'numeric', 'min:0'],
            'special_allowance' => ['nullable', 'numeric', 'min:0'],
            'conveyance' => ['nullable', 'numeric', 'min:0'],
            'other_allowance' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'employee_pf' => ['nullable', 'numeric', 'min:0'],
            'employee_esi' => ['nullable', 'numeric', 'min:0'],
            'other_deduction' => ['nullable', 'numeric', 'min:0'],
            'employer_pf' => ['nullable', 'numeric', 'min:0'],
            'employer_esi' => ['nullable', 'numeric', 'min:0'],
            'revision_remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $employee = Employee::where('company_id', $companyId)
            ->findOrFail($validated['employee_id']);

        $structure = DB::transaction(function () use ($validated, $employee, $companyId) {
            $values = [];

            foreach ([
                'basic_salary',
                'hra',
                'special_allowance',
                'conveyance',
                'other_allowance',
                'bonus',
                'employee_pf',
                'employee_esi',
                'other_deduction',
                'employer_pf',
                'employer_esi',
            ] as $field) {
                $values[$field] = (float) ($validated[$field] ?? 0);
            }

            $gross = $values['basic_salary']
                + $values['hra']
                + $values['special_allowance']
                + $values['conveyance']
                + $values['other_allowance']
                + $values['bonus'];

            $net = max(
                0,
                $gross
                - $values['employee_pf']
                - $values['employee_esi']
                - $values['other_deduction']
            );

            $monthlyCtc = $gross
                + $values['employer_pf']
                + $values['employer_esi'];

            $annualCtc = $monthlyCtc * 12;

            EmployeeSalaryStructure::where('company_id', $companyId)
                ->where('employee_id', $employee->id)
                ->whereNull('effective_to')
                ->update([
                    'effective_to' => now()->toDateString(),
                ]);

            $structure = new EmployeeSalaryStructure;

            $structure->fill(array_merge(
                $values,
                [
                    'employee_id' => $employee->id,
                    'salary_template_id' => $validated['salary_template_id'] ?? null,
                    'effective_from' => $validated['effective_from'],
                    'gross_salary' => $gross,
                    'net_salary' => $net,
                    'monthly_ctc' => $monthlyCtc,
                    'annual_ctc' => $annualCtc,
                    'revision_remarks' => $validated['revision_remarks'] ?? null,
                    'created_by' => auth()->id(),
                ]
            ));

            // Company ID is assigned by the server, never by the form.
            $structure->company_id = $companyId;
            $structure->save();

            $employee->salary = $net;
            $employee->save();

            return $structure;
        });

        return redirect()
            ->route('salary-structures.index')
            ->with('success', 'Salary structure saved successfully.');
    }

    public function history(Employee $employee)
    {
        $companyId = $this->currentCompanyId();

        $employee = Employee::where('company_id', $companyId)
            ->findOrFail($employee->id);

        $structures = EmployeeSalaryStructure::where('company_id', $companyId)
            ->where('employee_id', $employee->id)
            ->orderByDesc('effective_from')
            ->get();

        return view('salary-structures.history', compact(
            'employee',
            'structures'
        ));
    }
}
