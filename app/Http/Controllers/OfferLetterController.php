<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Company;
use App\Models\Employee;
use App\Models\EmployeeSalaryStructure;
use App\Models\OfferLetter;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OfferLetterController extends Controller
{
    private function currentCompanyId(): int
    {
        $companyId = auth()->user()?->company_id;

        abort_if(
            ! $companyId,
            403,
            'Your account is not linked to a company.'
        );

        return (int) $companyId;
    }

    private function ensureCompanyLetter(
        OfferLetter $offerLetter,
        int $companyId
    ): void {
        abort_unless(
            (int) $offerLetter->company_id === $companyId,
            404
        );
    }

    public function index()
    {
        $companyId = $this->currentCompanyId();

        $letters = OfferLetter::where('company_id', $companyId)
            ->with(['employee', 'client', 'salaryStructure'])
            ->latest()
            ->paginate(20);

        $employees = Employee::where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        $clients = Client::where('company_id', $companyId)
            ->orderBy('company_name')
            ->get();

        return view('offer-letters.index', compact(
            'letters',
            'employees',
            'clients'
        ));
    }

    public function create()
    {
        $companyId = $this->currentCompanyId();

        $employees = Employee::where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        $clients = Client::where('company_id', $companyId)
            ->orderBy('company_name')
            ->get();

        if (view()->exists('offer-letters.create')) {
            return view('offer-letters.create', compact('employees', 'clients'));
        }

        $letters = OfferLetter::where('company_id', $companyId)
            ->with(['employee', 'client', 'salaryStructure'])
            ->latest()
            ->paginate(20);

        return view('offer-letters.index', [
            'letters' => $letters,
            'employees' => $employees,
            'clients' => $clients,
            'openCreateModal' => true,
        ]);
    }

    public function salaryStructures(Employee $employee)
    {
        $companyId = $this->currentCompanyId();

        abort_unless(
            (int) $employee->company_id === $companyId,
            404
        );

        return response()->json(
            $employee->salaryStructures()
                ->where('company_id', $companyId)
                ->orderByDesc('effective_from')
                ->get()
                ->map(fn ($salary) => [
                    'id' => $salary->id,
                    'effective_from' => $salary->effective_from?->format('d-m-Y'),
                    'basic_salary' => $salary->basic_salary,
                    'hra' => $salary->hra,
                    'special_allowance' => $salary->special_allowance,
                    'conveyance' => $salary->conveyance,
                    'other_allowance' => $salary->other_allowance,
                    'bonus' => $salary->bonus,
                    'employee_pf' => $salary->employee_pf,
                    'employee_esi' => $salary->employee_esi,
                    'employer_pf' => $salary->employer_pf,
                    'employer_esi' => $salary->employer_esi,
                    'gross_salary' => $salary->gross_salary,
                    'net_salary' => $salary->net_salary,
                    'monthly_ctc' => $salary->monthly_ctc,
                    'annual_ctc' => $salary->annual_ctc,
                ])
        );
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
            'client_id' => [
                'nullable',
                Rule::exists('clients', 'id')
                    ->where('company_id', $companyId),
            ],
            'salary_structure_id' => ['nullable', 'integer'],
            'manual_salary' => ['nullable', 'boolean'],
            'basic_salary' => ['nullable', 'numeric', 'min:0'],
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
            'salary_revision_remarks' => ['nullable', 'string', 'max:2000'],
            'letter_date' => ['required', 'date'],
            'joining_date' => ['nullable', 'date'],
            'contract_start_date' => ['nullable', 'date'],
            'contract_end_date' => [
                'nullable',
                'date',
                'after_or_equal:contract_start_date',
            ],
            'designation' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'site_name' => ['nullable', 'string', 'max:255'],
            'probation_months' => [
                'required', 'integer', 'min:0', 'max:60',
            ],
            'notice_period_days' => [
                'required', 'integer', 'min:0', 'max:365',
            ],
            'salary_reference' => [
                'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240',
            ],
            'company_signature' => [
                'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120',
            ],
            'special_terms' => ['nullable', 'string', 'max:10000'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $employee = Employee::where('company_id', $companyId)
            ->findOrFail($validated['employee_id']);

        $clientId = $validated['client_id'] ?? $employee->client_id;

        if ($clientId) {
            $clientBelongsToCompany = Client::where('company_id', $companyId)
                ->whereKey($clientId)
                ->exists();

            if (! $clientBelongsToCompany) {
                return back()->withErrors([
                    'client_id' => 'Selected client does not belong to your company.',
                ])->withInput();
            }
        }

        if (! empty($validated['salary_structure_id'])) {
            $belongsToEmployee = EmployeeSalaryStructure::where(
                'company_id',
                $companyId
            )->where(
                'employee_id',
                $employee->id
            )->whereKey(
                $validated['salary_structure_id']
            )->exists();

            if (! $belongsToEmployee) {
                return back()->withErrors([
                    'salary_structure_id' => 'Selected salary structure does not belong to this employee and company.',
                ])->withInput();
            }
        }

        $salaryReferencePath = $request->file('salary_reference')
            ? $request->file('salary_reference')->store(
                "companies/{$companyId}/offer-letters/references",
                'local'
            )
            : null;

        $companySignaturePath = $request->file('company_signature')
            ? $request->file('company_signature')->store(
                "companies/{$companyId}/offer-letters/signatures",
                'local'
            )
            : null;

        try {
            $letter = DB::transaction(function () use (
                $validated,
                $employee,
                $clientId,
                $companyId,
                $salaryReferencePath,
                $companySignaturePath
            ) {
                $company = Company::findOrFail($companyId);

                $prefix = strtoupper(
                    Str::substr(
                        preg_replace('/[^A-Za-z0-9]/', '', $company->slug ?? 'COMPANY'),
                        0,
                        8
                    )
                );

                $salaryStructureId = $validated['salary_structure_id'] ?? null;

                if (! empty($validated['manual_salary'])) {
                    $amount = fn ($key) => (float) ($validated[$key] ?? 0);

                    $gross = $amount('basic_salary')
                        + $amount('hra')
                        + $amount('special_allowance')
                        + $amount('conveyance')
                        + $amount('other_allowance')
                        + $amount('bonus');

                    $deductions = $amount('employee_pf')
                        + $amount('employee_esi')
                        + $amount('other_deduction');

                    $benefits = $amount('employer_pf') + $amount('employer_esi');
                    $effectiveDate = $validated['letter_date'];

                    EmployeeSalaryStructure::where('company_id', $companyId)
                        ->where('employee_id', $employee->id)
                        ->whereNull('effective_to')
                        ->update([
                            'effective_to' => Carbon::parse($effectiveDate)
                                ->subDay()->toDateString(),
                        ]);

                    $salary = new EmployeeSalaryStructure;
                    $salary->fill([
                        'employee_id' => $employee->id,
                        'effective_from' => $effectiveDate,
                        'basic_salary' => $amount('basic_salary'),
                        'hra' => $amount('hra'),
                        'special_allowance' => $amount('special_allowance'),
                        'conveyance' => $amount('conveyance'),
                        'other_allowance' => $amount('other_allowance'),
                        'bonus' => $amount('bonus'),
                        'employee_pf' => $amount('employee_pf'),
                        'employee_esi' => $amount('employee_esi'),
                        'other_deduction' => $amount('other_deduction'),
                        'employer_pf' => $amount('employer_pf'),
                        'employer_esi' => $amount('employer_esi'),
                        'gross_salary' => $gross,
                        'net_salary' => max(0, $gross - $deductions),
                        'monthly_ctc' => $gross + $benefits,
                        'annual_ctc' => ($gross + $benefits) * 12,
                        'revision_remarks' => $validated['salary_revision_remarks'] ?? 'Created from offer letter',
                        'created_by' => auth()->id(),
                    ]);
                    $salary->company_id = $companyId;
                    $salary->save();

                    $employee->salary = max(0, $gross - $deductions);
                    $employee->save();

                    $salaryStructureId = $salary->id;
                }

                $letter = new OfferLetter;

                $letter->fill([
                    'employee_id' => $employee->id,
                    'client_id' => $clientId,
                    'salary_structure_id' => $salaryStructureId,
                    'letter_number' => $prefix.'/OL/'.now()->format('Y').'/'.Str::upper(Str::random(8)),
                    'letter_date' => $validated['letter_date'],
                    'joining_date' => $validated['joining_date'] ?? null,
                    'contract_start_date' => $validated['contract_start_date'] ?? null,
                    'contract_end_date' => $validated['contract_end_date'] ?? null,
                    'designation' => $validated['designation'] ?? $employee->designation,
                    'department' => $validated['department'] ?? $employee->department,
                    'site_name' => $validated['site_name'] ?? $employee->site_name,
                    'probation_months' => $validated['probation_months'],
                    'notice_period_days' => $validated['notice_period_days'],
                    'status' => 'Generated',
                    'salary_reference_path' => $salaryReferencePath,
                    'company_signature_path' => $companySignaturePath,
                    'special_terms' => $validated['special_terms'] ?? null,
                    'remarks' => $validated['remarks'] ?? null,
                    'created_by' => auth()->id(),
                ]);

                $letter->company_id = $companyId;
                $letter->save();

                return $letter;
            });
        } catch (\Throwable $exception) {
            if ($salaryReferencePath) {
                Storage::disk('local')->delete($salaryReferencePath);
            }

            if ($companySignaturePath) {
                Storage::disk('local')->delete($companySignaturePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('offer-letters.show', $letter)
            ->with('success', 'Offer Letter created successfully.');
    }

    public function show(OfferLetter $offerLetter)
    {
        $companyId = $this->currentCompanyId();

        $this->ensureCompanyLetter($offerLetter, $companyId);

        $offerLetter->load(['employee', 'client', 'salaryStructure']);

        $company = Company::findOrFail($companyId);

        return view('offer-letters.show', compact('offerLetter', 'company'));
    }

    public function updateStatus(Request $request, OfferLetter $offerLetter)
    {
        $companyId = $this->currentCompanyId();

        $this->ensureCompanyLetter($offerLetter, $companyId);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['Generated', 'Sent', 'Joined', 'Cancelled']),
            ],
            'sent_at' => ['nullable', 'date'],
            'joined_at' => ['nullable', 'date'],
        ]);

        $offerLetter->update([
            'status' => $validated['status'],
            'sent_at' => $validated['status'] === 'Sent'
                ? ($validated['sent_at'] ?? now()->toDateString())
                : $offerLetter->sent_at,
            'joined_at' => $validated['status'] === 'Joined'
                ? ($validated['joined_at'] ?? now()->toDateString())
                : $offerLetter->joined_at,
        ]);

        return back()->with('success', 'Offer Letter status updated.');
    }

    public function reference(OfferLetter $offerLetter)
    {
        $companyId = $this->currentCompanyId();

        $this->ensureCompanyLetter($offerLetter, $companyId);

        abort_unless($offerLetter->salary_reference_path, 404);

        abort_unless(
            Storage::disk('local')->exists($offerLetter->salary_reference_path),
            404
        );

        return Storage::disk('local')->download(
            $offerLetter->salary_reference_path
        );
    }

    public function download(OfferLetter $offerLetter)
    {
        $companyId = $this->currentCompanyId();

        $this->ensureCompanyLetter($offerLetter, $companyId);

        $offerLetter->load(['employee', 'client', 'salaryStructure']);

        $company = Company::findOrFail($companyId);

        $letterhead = public_path('images/navigation-letterhead.jpeg');

        abort_unless(file_exists($letterhead), 404, 'Company letterhead image not found.');

        $pdf = Pdf::loadView('offer-letters.pdf', compact('offerLetter', 'company'))
            ->setPaper('a4', 'portrait');

        $filename = Str::slug($offerLetter->letter_number)
            .'-'.$offerLetter->id.'.pdf';

        $path = "companies/{$companyId}/offer-letters/pdf/{$filename}";

        Storage::disk('local')->put($path, $pdf->output());

        $offerLetter->update(['pdf_path' => $path]);

        return Storage::disk('local')->download(
            $path,
            'Offer-Letter-'.$offerLetter->id.'.pdf'
        );
    }
}
