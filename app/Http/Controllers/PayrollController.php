<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $payrolls = Payroll::with('employee')
            ->where('month', $month)
            ->where('year', $year)
            ->latest()
            ->get();

        $employees = Employee::where('status', 'Active')
            ->orderBy('name')
            ->get();

        return view('payrolls.index', compact(
            'payrolls',
            'employees',
            'month',
            'year'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'month' => ['required', 'date_format:m'],
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'allowances' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'pf_deduction' => ['nullable', 'numeric', 'min:0'],
            'esi_deduction' => ['nullable', 'numeric', 'min:0'],
            'other_deduction' => ['nullable', 'numeric', 'min:0'],
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);

        $month = $validated['month'];
        $year = $validated['year'];

        $basicSalary = (float) $employee->salary;
        $allowances = (float) ($validated['allowances'] ?? 0);
        $bonus = (float) ($validated['bonus'] ?? 0);

        $totalDays = cal_days_in_month(
            CAL_GREGORIAN,
            (int) $month,
            $year
        );

        $attendanceRecords = Attendance::where('employee_id', $employee->id)
            ->whereMonth('attendance_date', (int) $month)
            ->whereYear('attendance_date', $year)
            ->get();

        $presentDays = 0;

        foreach ($attendanceRecords as $record) {
            $status = strtolower(trim((string) $record->status));

            if ($status === 'present') {
                $presentDays += 1;
            } elseif (in_array($status, ['half day', 'half_day'], true)) {
                $presentDays += 0.5;
            }
        }

        $payableDays = $presentDays;

        $grossSalary = ($basicSalary + $allowances + $bonus)
            * ($totalDays > 0 ? $payableDays / $totalDays : 0);

        $pf = (float) ($validated['pf_deduction'] ?? 0);
        $esi = (float) ($validated['esi_deduction'] ?? 0);
        $other = (float) ($validated['other_deduction'] ?? 0);

        $netSalary = max(0, $grossSalary - $pf - $esi - $other);

        Payroll::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'month' => $month,
                'year' => $year,
            ],
            [
                'basic_salary' => $basicSalary,
                'allowances' => $allowances,
                'bonus' => $bonus,
                'total_days' => $totalDays,
                'present_days' => $presentDays,
                'payable_days' => $payableDays,
                'pf_deduction' => $pf,
                'esi_deduction' => $esi,
                'other_deduction' => $other,
                'gross_salary' => round($grossSalary, 2),
                'net_salary' => round($netSalary, 2),
                'status' => 'Draft',
            ]
        );

        return redirect()->route('payrolls.index', [
            'month' => $month,
            'year' => $year,
        ])->with('success', 'Payroll calculated successfully.');
    }

    public function edit(Payroll $payroll)
    {
        $payroll->load('employee');

        return view('payrolls.edit', compact('payroll'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        if ($payroll->status !== 'Draft') {
            return redirect()->route('payrolls.index', [
                'month' => $payroll->month,
                'year' => $payroll->year,
            ])->with('success', 'Only Draft payroll can be edited.');
        }

        $validated = $request->validate([
            'allowances' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'pf_deduction' => ['nullable', 'numeric', 'min:0'],
            'esi_deduction' => ['nullable', 'numeric', 'min:0'],
            'other_deduction' => ['nullable', 'numeric', 'min:0'],
        ]);

        $allowances = (float) ($validated['allowances'] ?? 0);
        $bonus = (float) ($validated['bonus'] ?? 0);
        $pf = (float) ($validated['pf_deduction'] ?? 0);
        $esi = (float) ($validated['esi_deduction'] ?? 0);
        $other = (float) ($validated['other_deduction'] ?? 0);

        $grossSalary = (
            (float) $payroll->basic_salary + $allowances + $bonus
        ) * (
            $payroll->total_days > 0
                ? $payroll->payable_days / $payroll->total_days
                : 0
        );

        $netSalary = max(0, $grossSalary - $pf - $esi - $other);

        $payroll->update([
            'allowances' => $allowances,
            'bonus' => $bonus,
            'pf_deduction' => $pf,
            'esi_deduction' => $esi,
            'other_deduction' => $other,
            'gross_salary' => round($grossSalary, 2),
            'net_salary' => round($netSalary, 2),
        ]);

        return redirect()->route('payrolls.index', [
            'month' => $payroll->month,
            'year' => $payroll->year,
        ])->with('success', 'Payroll updated successfully.');
    }

    public function destroy(Payroll $payroll)
    {
        if ($payroll->status !== 'Draft') {
            return redirect()->route('payrolls.index', [
                'month' => $payroll->month,
                'year' => $payroll->year,
            ])->with('success', 'Only Draft payroll can be deleted.');
        }

        $month = $payroll->month;
        $year = $payroll->year;

        $payroll->delete();

        return redirect()->route('payrolls.index', [
            'month' => $month,
            'year' => $year,
        ])->with('success', 'Payroll deleted successfully.');
    }

    public function approve(Payroll $payroll)
    {
        if ($payroll->status !== 'Draft') {
            return redirect()->route('payrolls.index', [
                'month' => $payroll->month,
                'year' => $payroll->year,
            ])->with('success', 'Only Draft payroll can be approved.');
        }

        $payroll->update([
            'status' => 'Approved',
        ]);

        return redirect()->route('payrolls.index', [
            'month' => $payroll->month,
            'year' => $payroll->year,
        ])->with('success', 'Payroll approved successfully.');
    }
}
