<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
@page { size: A4; margin: 0; }
* { box-sizing: border-box; }
body { margin: 0; font-family: DejaVu Sans, sans-serif; color: #263449; font-size: 10px; line-height: 1.55; }
.page {
    width: 210mm;
    height: 297mm;
    position: relative;
    page-break-after: always;
    overflow: hidden;
}
.page:last-child { page-break-after: auto; }
.letterhead {
    position: absolute; top: 0; left: 0;
    width: 210mm; height: 297mm;
}
.content {
    position: relative;
    padding: 49mm 19mm 32mm;
    }
h1 { color: #102442; font-size: 21px; margin: 0 0 5px; }
h2 { color: #102442; font-size: 14px; border-bottom: 1px solid #cbd5e1; padding-bottom: 5px; margin: 13px 0 8px; }
h3 { color: #183b63; font-size: 11px; margin: 10px 0 4px; }
p { margin: 5px 0 8px; }
.muted { color: #64748b; }
.small { font-size: 9px; }
.topline { color: #64748b; font-size: 9px; margin-bottom: 12px; }
.letter-title { text-align: center; margin-bottom: 15px; }
.letter-title h1 { font-size: 20px; letter-spacing: 1px; }
.rule { height: 2px; background: #183b63; margin: 8px 0 13px; }
.details { width: 100%; border-collapse: collapse; margin: 6px 0 8px; font-size: 9px; }
.details td, .details th { border: 1px solid #dbe2ea; padding: 5px; text-align: left; }
.details th { background: #edf1f6; color: #102442; }
.details.first-page-details th { background: #ffffff; }
.first-page-callout { background: #ffffff; }
.label { color: #64748b; font-size: 8px; text-transform: uppercase; }
.value { color: #1e293b; font-weight: bold; }
.callout { background: #f1f4f8; border-left: 3px solid #183b63; padding: 9px 11px; margin: 10px 0; }
.signrow { margin-top: 28px; width: 100%; }
.signrow td { width: 50%; vertical-align: bottom; padding: 8px 12px 0 0; }
.signline { border-top: 1px solid #64748b; padding-top: 5px; margin-top: 28px; }
ul { margin: 4px 0 8px; padding-left: 17px; }
li { margin-bottom: 4px; }
.page-label { position: absolute; bottom: 25mm; right: 19mm; color: #64748b; font-size: 8px; }

.details.first-page-details th {
    background: #ffffff !important;
}
.first-page-callout {
    background: #ffffff !important;
}
</style>
</head>
<body>
@php
$employee = $offerLetter->employee;
$salary = $offerLetter->salaryStructure;
$client = $offerLetter->client;
$money = fn($value) => 'Rs. ' . number_format((float)($value ?? 0), 2);
$companyName = 'NAVIGATION STAFFING SOLUTION PRIVATE LIMITED';
$employeeName = $employee?->name ?? 'Candidate';
$letterDate = $offerLetter->letter_date?->format('d-m-Y') ?? '—';
$joiningDate = ($offerLetter->joining_date ?? $employee?->joining_date)?->format('d-m-Y') ?? 'To be confirmed';
$designation = $offerLetter->designation ?? $employee?->designation ?? 'As assigned';
@endphp

@for($page = 1; $page <= 7; $page++)
<div class="page">
    <img class="letterhead" src="{{ public_path('images/navigation-letterhead.jpeg') }}">
    <div class="content">

    @if($page === 1)
        <div class="letter-title">
            <h1>OFFER LETTER</h1>
        </div>
        <div class="rule"></div>
        <p><strong>Letter No.:</strong> {{ $offerLetter->letter_number }} <span style="float:right"><strong>Date:</strong> {{ $letterDate }}</span></p>
        <p>To,<br><strong>{{ $employeeName }}</strong><br>{{ $employee?->email ?? '' }}</p>
        <p>Dear {{ $employeeName }},</p>
        <p>We are pleased to offer you employment with {{ $companyName }}, subject to the terms and conditions set out in this letter and its annexures.</p>
        <h2>Appointment Summary</h2>
        <table class="details first-page-details">
            <tr><th>Particular</th><th>Details</th></tr>
            <tr><td>Employee Name</td><td>{{ $employeeName }}</td></tr>
            <tr><td>Employee ID</td><td>{{ $employee?->employee_id ?? 'To be allotted' }}</td></tr>
            <tr><td>Designation</td><td>{{ $designation }}</td></tr>
            <tr><td>Department</td><td>{{ $offerLetter->department ?? 'As assigned' }}</td></tr>
            <tr><td>Work Location</td><td>Navigation Staffing Solution Private Limited Office</td></tr>
            <tr><td>Joining Date</td><td>{{ $joiningDate }}</td></tr>
        </table>
        <div class="callout first-page-callout"><strong>Compensation:</strong> Monthly Gross: {{ $salary ? $money($salary->gross_salary) : 'As per approved salary annexure' }} | Monthly Net: {{ $salary ? $money($salary->net_salary) : 'To be confirmed' }}</div>
        <p>Please review all pages carefully. Your appointment will be subject to verification of the information and documents submitted by you.</p>
        <p>We look forward to a professional and productive association.</p>
        

    @elseif($page === 2)
        <div class="letter-title"><h1>ROLE & RESPONSIBILITIES</h1></div>
        <h2>1. Position Details</h2>
        <table class="details">
            <tr><td>Designation</td><td>{{ $designation }}</td></tr>
            <tr><td>Department</td><td>{{ $offerLetter->department ?? 'As assigned' }}</td></tr>
            <tr><td>Work Location</td><td>Navigation Staffing Solution Private Limited Office</td></tr>
            <tr><td>Reporting Manager</td><td>As notified by the company</td></tr>
        </table>
        <h2>2. Duties and Responsibilities</h2>
        <ul>
            <li>Perform duties connected with the assigned designation with reasonable skill, care and diligence.</li>
            <li>Follow lawful and reasonable instructions issued by authorized supervisors.</li>
            <li>Comply with applicable workplace, safety, security and attendance procedures.</li>
            <li>Maintain professional conduct and protect company and client property.</li>
            <li>Maintain confidentiality of business, employee and client information.</li>
            <li>Promptly report work-related incidents, hazards or operational concerns.</li>
        </ul>
        <h2>3. Office Reporting</h2>
        <p>You will report to the manager or department head designated by Navigation Staffing Solution Private Limited. Your duties and reporting arrangements may be communicated separately by the company.</p>
        <h2>4. Work Instructions</h2>
        <p>Specific job duties, targets and reporting arrangements may be communicated by the company.

    @elseif($page === 3)
<div class="letter-title">
    <h1>SALARY ANNEXURE</h1>
    
</div>

@if($salary)
<table class="details">
    <tr>
        <td>Employee Name</td>
        <td><strong>{{ $employee->name ?? '—' }}</strong></td>
    </tr>
    <tr>
        <td>Effective From</td>
        <td>{{ $salary->effective_from?->format('d-m-Y') ?? '—' }}</td>
    </tr>
</table>


<table class="details">
    <tr>
        <th>Category</th>
        <th>Salary Component</th>
        <th>Monthly (₹)</th>
        <th>Annual (₹)</th>
    </tr>
    <tr><td>Earnings</td><td>Basic Salary</td><td>{{ $money($salary->basic_salary) }}</td><td>{{ $money($salary->basic_salary * 12) }}</td></tr>
    <tr><td>Earnings</td><td>House Rent Allowance (HRA)</td><td>{{ $money($salary->hra) }}</td><td>{{ $money($salary->hra * 12) }}</td></tr>
    <tr><td>Earnings</td><td>Special Allowance</td><td>{{ $money($salary->special_allowance) }}</td><td>{{ $money($salary->special_allowance * 12) }}</td></tr>
    <tr><td>Earnings</td><td>Conveyance</td><td>{{ $money($salary->conveyance) }}</td><td>{{ $money($salary->conveyance * 12) }}</td></tr>
    <tr><td>Earnings</td><td>Other Allowance</td><td>{{ $money($salary->other_allowance) }}</td><td>{{ $money($salary->other_allowance * 12) }}</td></tr>
    <tr><td>Earnings</td><td>Bonus</td><td>{{ $money($salary->bonus) }}</td><td>{{ $money($salary->bonus * 12) }}</td></tr>
    <tr>
        <th colspan="2">GROSS EARNINGS</th>
        <th>{{ $money($salary->gross_salary) }}</th>
        <th>{{ $money($salary->gross_salary * 12) }}</th>
    </tr>

    <tr><td>Deductions</td><td>Employee PF</td><td>{{ $money($salary->employee_pf) }}</td><td>{{ $money($salary->employee_pf * 12) }}</td></tr>
    <tr><td>Deductions</td><td>Employee ESI</td><td>{{ $money($salary->employee_esi) }}</td><td>{{ $money($salary->employee_esi * 12) }}</td></tr>
    <tr><td>Deductions</td><td>Other Deductions</td><td>{{ $money($salary->other_deduction) }}</td><td>{{ $money($salary->other_deduction * 12) }}</td></tr>
    <tr>
        <th colspan="2">TOTAL EMPLOYEE DEDUCTIONS</th>
        <th>{{ $money($salary->employee_pf + $salary->employee_esi + $salary->other_deduction) }}</th>
        <th>{{ $money(($salary->employee_pf + $salary->employee_esi + $salary->other_deduction) * 12) }}</th>
    </tr>
    <tr>
        <th colspan="2">NET TAKE-HOME SALARY</th>
        <th>{{ $money($salary->net_salary) }}</th>
        <th>{{ $money($salary->net_salary * 12) }}</th>
    </tr>

    <tr><td>Employer Benefits</td><td>Employer PF</td><td>{{ $money($salary->employer_pf) }}</td><td>{{ $money($salary->employer_pf * 12) }}</td></tr>
    <tr><td>Employer Benefits</td><td>Employer ESI</td><td>{{ $money($salary->employer_esi) }}</td><td>{{ $money($salary->employer_esi * 12) }}</td></tr>
    <tr>
        <th colspan="2">TOTAL EMPLOYER CONTRIBUTIONS</th>
        <th>{{ $money($salary->employer_pf + $salary->employer_esi) }}</th>
        <th>{{ $money(($salary->employer_pf + $salary->employer_esi) * 12) }}</th>
    </tr>
    <tr>
        <th colspan="2">TOTAL COST TO COMPANY (CTC)</th>
        <th>{{ $money($salary->monthly_ctc) }}</th>
        <th>{{ $money($salary->annual_ctc) }}</th>
    </tr>
</table>


@else
<div class="callout">No salary structure was linked when this offer was created. The company must issue and attach an approved salary annexure before communicating final compensation.</div>
@endif
        

    @elseif($page === 4)
        <div class="letter-title"><h1>STATUTORY BENEFITS & ATTENDANCE</h1></div>
        <h2>1. Provident Fund and Social Security</h2>
        <p>Provident Fund, Employees’ State Insurance and other statutory benefits or contributions shall be provided and deducted where applicable, subject to eligibility, coverage, wage limits and prevailing law.</p>
        <h2>2. Attendance and Working Hours</h2>
        <p>You must record attendance using the attendance system or process notified by the company or client. Working days, shift timings, weekly rest and breaks will be communicated for your assignment and will be administered in accordance with applicable law.</p>
        <h2>3. Overtime and Holidays</h2>
        <p>Overtime must be authorized and recorded. Payment or compensatory treatment, weekly holidays and public holidays shall be governed by applicable law and the company’s approved policies.</p>
        <h2>4. Leave</h2>
        <p>Leave eligibility, accrual, approval and carry-forward, where applicable, shall be governed by prevailing law and the leave policy communicated by the company.</p>
        <h2>5. Payslips and Records</h2>
        <p>Salary payments and payslips shall be processed through the company’s payroll process. You should promptly notify HR of changes to your bank, address or contact details.</p>
        <div class="callout">All statutory entitlements are subject to applicable eligibility and legal requirements. This letter does not reduce any mandatory benefit available under law.</div>

    @elseif($page === 5)
        <div class="letter-title"><h1>EMPLOYMENT CONDITIONS</h1></div>
        <h2>1. Probation</h2>
        <p>Your probation period, if applicable, shall be as specified in the approved appointment terms communicated by the company. Confirmation or extension shall be communicated to you in writing.</p>
        <h2>2. Transfer and Deployment</h2>
        <p>You may be assigned to another department or office location based on reasonable business requirements, subject to applicable law and written instructions.</p>
        <h2>3. Confidentiality</h2>
        <p>You must not disclose or misuse confidential information relating to the company, its clients, employees, operations, pricing, records or business affairs during or after employment, except where disclosure is legally required or authorized.</p>
        <h2>4. Company and Client Property</h2>
        <p>Documents, identity cards, devices, access cards, equipment and other property provided to you must be used responsibly and returned when requested or upon separation.</p>
        <h2>5. Accuracy of Information</h2>
        <p>Your employment is based on the accuracy of information and documents submitted by you. Any material discrepancy may be reviewed through a fair process and dealt with in accordance with applicable law and company policy.</p>
        <h2>6. Workplace Conduct</h2>
        <p>You are expected to maintain respectful conduct and comply with applicable workplace policies, including safety, anti-harassment, information security and client-site rules.</p>

    @elseif($page === 6)
        <div class="letter-title"><h1>NOTICE, SEPARATION & DECLARATION</h1></div>
        <h2>1. Notice Period</h2>
        <p>The notice period applicable to this appointment is {{ $offerLetter->notice_period_days }} days, subject to applicable law, the employment terms and any lawful written agreement between the parties.</p>
        <h2>2. Separation</h2>
        <p>Resignation, termination, handover, final settlement and return of company property shall be handled in accordance with applicable law, the company’s communicated policies and the terms of employment.</p>
        <h2>3. Discipline and Grievances</h2>
        <p>Workplace concerns or grievances may be raised with the designated HR representative. Disciplinary matters will be handled in accordance with applicable law and fair procedures.</p>
        <h2>4. Employee Declaration</h2>
        <p>I declare that the information and documents provided by me are true and complete to the best of my knowledge. I agree to comply with lawful employment conditions and policies communicated to me.</p>
        @if($offerLetter->special_terms)
        <h2>5. Additional Agreed Terms</h2>
        <p>{{ $offerLetter->special_terms }}</p>
        @endif
        <p class="small muted">This offer is subject to applicable law. Where any provision conflicts with mandatory law, the applicable legal requirement shall prevail.</p>

    @elseif($page === 7)
        <div class="letter-title"><h1>ACCEPTANCE OF OFFER</h1></div>
        <p>I, <strong>{{ $employeeName }}</strong>, acknowledge that I have read and understood this offer letter and its annexures. I accept the offer subject to the terms stated herein and applicable law.</p>
        <table class="details">
            <tr><td>Candidate Name</td><td>{{ $employeeName }}</td></tr>
            <tr><td>Designation</td><td>{{ $designation }}</td></tr>
            <tr><td>Joining Date</td><td>{{ $joiningDate }}</td></tr>
            <tr><td>Letter Number</td><td>{{ $offerLetter->letter_number }}</td></tr>
        </table>
        <table class="signrow" style="width:100%;margin-top:38px;border-collapse:collapse">
            <tr>
                <td style="width:50%;vertical-align:bottom;padding:8px 14px 8px 0">
                    <strong>For {{ $companyName }}</strong>
                    @if($company->signatory_signature_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($company->signatory_signature_path))
                        <p style="height:55px;margin:8px 0">
                            <img src="{{ storage_path('app/private/'.$company->signatory_signature_path) }}" style="max-width:125px;max-height:55px">
                        </p>
                    @else
                        <div style="height:63px"></div>
                    @endif
                    
                
                    <div class="signline">Authorized Signatory</div>
                </td>
                <td style="width:50%;vertical-align:bottom;padding:8px 0 8px 14px">
                    <strong>Candidate Acceptance</strong>
                    <div style="height:63px"></div>
                    <div class="signline">Candidate Signature</div>
                </td>
            </tr>
            <tr>
                
                <td style="padding:20px 0 8px 14px">Date: __________________________</td>
            </tr>
        </table>
                <h2>Company Contact</h2>
        <p class="small">New Mahasul Colony, Khadki, Akola, Maharashtra 444001<br>
        www.navigationstaffingsolution.in<br>
        navigationstaffingsolution@gmail.com</p>
    @endif

    </div>
    <div class="page-label">Page {{ $page }} of 7 | {{ $offerLetter->letter_number }}</div>
</div>
@endfor
</body>
</html>





