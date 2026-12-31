<?php

namespace App\Http\Controllers;

use App\Models\OfferLetter;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Facades\Excel;

class OfferLetterExportController extends Controller
{
    private function companyId(): int
    {
        abort_unless(auth()->check() && auth()->user()->company_id, 403);

        return (int) auth()->user()->company_id;
    }

    public function individual(OfferLetter $offerLetter)
    {
        $letter = OfferLetter::with(['employee', 'client', 'salaryStructure'])
            ->where('company_id', $this->companyId())
            ->findOrFail($offerLetter->id);

        $salary = $letter->salaryStructure;

        $details = [
            [
                'Letter Number', 'Letter Date', 'Employee ID',
                'Employee Name', 'Mobile', 'Email', 'Designation',
                'Department', 'Client', 'Site', 'Joining Date',
                'Contract Start', 'Contract End', 'Probation Months',
                'Notice Period Days', 'Status', 'Special Terms',
                'Remarks', 'Company Signature', 'Candidate Signature',
                'PDF Saved', 'Place', 'Date',
            ],
            [
                $letter->letter_number,
                $letter->letter_date?->format('d-m-Y'),
                $letter->employee?->employee_id,
                $letter->employee?->name,
                (string) $letter->employee?->mobile,
                $letter->employee?->email,
                $letter->designation,
                $letter->department,
                $letter->client?->company_name,
                $letter->site_name,
                $letter->joining_date?->format('d-m-Y'),
                $letter->contract_start_date?->format('d-m-Y'),
                $letter->contract_end_date?->format('d-m-Y'),
                $letter->probation_months,
                $letter->notice_period_days,
                $letter->status,
                $letter->special_terms,
                $letter->remarks,
                $letter->company_signature_path ? 'Uploaded' : 'Not uploaded',
                $letter->candidate_signature_path ? 'Uploaded' : 'Not uploaded',
                $letter->pdf_path ? 'Yes' : 'No',
                '',
                now()->format('d-m-Y'),
            ],
        ];

        $fields = [
            'basic_salary' => 'Basic Salary',
            'hra' => 'HRA',
            'special_allowance' => 'Special Allowance',
            'conveyance' => 'Conveyance',
            'other_allowance' => 'Other Allowance',
            'bonus' => 'Bonus',
            'gross_salary' => 'Gross Salary',
            'employee_pf' => 'Employee PF',
            'employee_esi' => 'Employee ESI',
            'other_deduction' => 'Other Deduction',
            'net_salary' => 'Net Salary',
            'employer_pf' => 'Employer PF',
            'employer_esi' => 'Employer ESI',
        ];

        $components = [[], []];

        foreach ($fields as $field => $label) {
            $monthly = (float) ($salary?->{$field} ?? 0);

            $components[0][] = $label.' Monthly';
            $components[1][] = $monthly;

            $components[0][] = $label.' Annual';
            $components[1][] = $monthly * 12;
        }

        $components[0][] = 'Monthly CTC';
        $components[1][] = (float) ($salary?->monthly_ctc ?? 0);

        $components[0][] = 'Annual CTC';
        $components[1][] = (float) ($salary?->annual_ctc ?? 0);
        $export = new class($details, $components) implements Export, WithMultipleSheets
        {
            public function __construct(
                private array $details,
                private array $components
            ) {}

            public function sheets(): array
            {
                return [
                    new class($this->details) implements Export, FromArray, WithTitle
                    {
                        public function __construct(private array $rows) {}

                        public function array(): array
                        {
                            return $this->rows;
                        }

                        public function title(): string
                        {
                            return 'Offer Letter';
                        }
                    },
                    new class($this->components) implements Export, FromArray, WithTitle
                    {
                        public function __construct(private array $rows) {}

                        public function array(): array
                        {
                            return $this->rows;
                        }

                        public function title(): string
                        {
                            return 'Salary Annexure';
                        }
                    },
                ];
            }
        };

        return Excel::download($export, 'Offer-Letter-'.$letter->id.'.xlsx');
    }

    public function bulk()
    {
        $letters = OfferLetter::with(['employee', 'client', 'salaryStructure'])
            ->where('company_id', $this->companyId())
            ->latest()
            ->get();

        $rows = [[
            'Letter Number', 'Letter Date', 'Employee ID', 'Employee Name',
            'Mobile', 'Email', 'Designation', 'Department', 'Client', 'Site',
            'Joining Date', 'Contract Start', 'Contract End', 'Status',
            'Basic Monthly', 'Gross Monthly', 'Net Monthly',
            'Monthly CTC', 'Annual CTC', 'PDF Saved',
        ]];

        foreach ($letters as $letter) {
            $salary = $letter->salaryStructure;

            $rows[] = [
                $letter->letter_number,
                $letter->letter_date?->format('d-m-Y'),
                $letter->employee?->employee_id,
                $letter->employee?->name,
                $letter->employee?->mobile,
                $letter->employee?->email,
                $letter->designation,
                $letter->department,
                $letter->client?->company_name,
                $letter->site_name,
                $letter->joining_date?->format('d-m-Y'),
                $letter->contract_start_date?->format('d-m-Y'),
                $letter->contract_end_date?->format('d-m-Y'),
                $letter->status,
                $salary?->basic_salary,
                $salary?->gross_salary,
                $salary?->net_salary,
                $salary?->monthly_ctc,
                $salary?->annual_ctc,
                $letter->pdf_path ? 'Yes' : 'No',
            ];
        }

        $export = new class($rows) implements Export, FromArray, WithTitle
        {
            public function __construct(private array $rows) {}

            public function array(): array
            {
                return $this->rows;
            }

            public function title(): string
            {
                return 'All Offer Letters';
            }
        };

        return Excel::download($export, 'All-Offer-Letters.xlsx');
    }
}
