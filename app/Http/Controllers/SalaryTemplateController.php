<?php

namespace App\Http\Controllers;

use App\Models\SalaryTemplate;
use Illuminate\Http\Request;

class SalaryTemplateController extends Controller
{
    private function currentCompanyId(): int
    {
        $companyId = auth()->user()?->company_id;

        abort_unless($companyId, 403, 'Your account is not linked to a company.');

        return (int) $companyId;
    }

    public function index()
    {
        $companyId = $this->currentCompanyId();

        $templates = SalaryTemplate::where('company_id', $companyId)
            ->latest()
            ->paginate(20);

        return view('salary-templates.index', compact('templates'));
    }

    public function store(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $validated = $request->validate([
            'template_name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'basic_salary' => 'required|numeric|min:0',
            'hra' => 'nullable|numeric|min:0',
            'special_allowance' => 'nullable|numeric|min:0',
            'conveyance' => 'nullable|numeric|min:0',
            'other_allowance' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'employee_pf' => 'nullable|numeric|min:0',
            'employee_esi' => 'nullable|numeric|min:0',
            'employer_pf' => 'nullable|numeric|min:0',
            'employer_esi' => 'nullable|numeric|min:0',
        ]);

        $template = new SalaryTemplate;
        $template->fill($validated);
        $template->is_active = true;
        $template->company_id = $companyId;
        $template->save();

        return redirect()
            ->route('salary-templates.index')
            ->with('success', 'Salary template created successfully.');
    }

    public function destroy(SalaryTemplate $salaryTemplate)
    {
        $companyId = $this->currentCompanyId();

        abort_unless(
            (int) $salaryTemplate->company_id === $companyId,
            404
        );

        if ($salaryTemplate->employeeSalaryStructures()->exists()) {
            return back()->with(
                'error',
                'This template is already assigned to an employee and cannot be deleted.'
            );
        }

        $salaryTemplate->delete();

        return back()->with('success', 'Salary template deleted successfully.');
    }
}
