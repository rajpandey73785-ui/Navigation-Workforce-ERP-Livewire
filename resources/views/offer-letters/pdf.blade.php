<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Offer Letter - {{ $offerLetter->employee->name ?? 'Candidate' }}</title>
    <style>
        @page {
            size: A4;
            margin: 86px 36px 66px 36px;
        }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10px;
            line-height: 1.48;
            color: #17202e;
            margin: 0;
        }
        .header {
            position: fixed;
            top: -68px;
            left: 0;
            right: 0;
            border-bottom: 3px solid #17417f;
            padding-bottom: 8px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo-img {
            max-height: 54px;
            max-width: 165px;
        }
        .logo-box {
            display: inline-block;
            border: 1px dashed #94a3b8;
            color: #475569;
            font-size: 8.5px;
            padding: 5px 10px;
        }
        .company-name {
            text-align: right;
            font-size: 15px;
            font-weight: 700;
            color: #17417f;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .company-sub {
            text-align: right;
            font-size: 8.2px;
            color: #475569;
            margin-top: 2px;
        }
        .footer {
            position: fixed;
            bottom: -50px;
            left: 0;
            right: 0;
            background: #17417f;
            color: #ffffff;
            font-size: 8px;
            padding: 6px 10px;
            text-align: center;
        }
        .doc-title {
            text-align: center;
            font-size: 15px;
            font-weight: 700;
            text-decoration: underline;
            color: #17417f;
            margin: 6px 0 12px;
            letter-spacing: 0.6px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 9.2px;
        }
        .meta-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        h3 {
            font-size: 10.8px;
            font-weight: 700;
            color: #17417f;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 2px;
            margin: 12px 0 5px;
            page-break-after: avoid;
        }
        p {
            margin: 0 0 6px;
            text-align: justify;
        }
        ul.terms-list, ol.terms-list {
            margin: 3px 0 7px 18px;
            padding: 0;
        }
        ul.terms-list li, ol.terms-list li {
            margin-bottom: 3px;
        }
        table.sal {
            width: 100%;
            border-collapse: collapse;
            margin: 7px 0 8px;
            font-size: 9.2px;
        }
        table.sal th, table.sal td {
            border: 1px solid #334155;
            padding: 4px 8px;
            text-align: right;
        }
        table.sal th:first-child, table.sal td:first-child {
            text-align: left;
        }
        table.sal th {
            background: #f1f5f9;
            color: #17202e;
            font-weight: 700;
        }
        table.sal tr.tot td {
            font-weight: 700;
            background: #f8fafc;
        }
        .page-break {
            page-break-before: always;
        }
        .sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
            page-break-inside: avoid;
            font-size: 9.2px;
        }
        .sig-table td {
            width: 50%;
            vertical-align: top;
            padding-right: 18px;
        }
        .sig-img {
            display: block;
            height: 44px;
            margin: 6px 0 4px;
        }
        .sig-line {
            margin-top: 34px;
            border-top: 1px solid #334155;
            width: 88%;
            padding-top: 4px;
        }
        .sig-img + .sig-line {
            margin-top: 4px;
        }
    </style>
</head>
<body>
@php
    $company = $offerLetter->company ?? null;
    $employee = $offerLetter->employee ?? null;
    $client = $offerLetter->client ?? null;
    $salary = $offerLetter->salaryStructure ?? null;

    $companyName = $company->name ?? 'Navigation Staffing Solution Private Limited';
    $companyAddress = $company->address ?? 'Akola, Maharashtra, India';
    $companyWebsite = $company->website ?? '';
    $companyEmail = $company->email ?? '';
    $signatoryName = $company->signatory_name ?? $company->authorized_signatory ?? 'Authorized Signatory';

    $logoPath = $company->logo_path ?? null;
    $sigPath = $company->signature_path ?? null;

    $basic = (float) ($salary->basic_salary ?? $offerLetter->basic_salary ?? 0);
    $hra = (float) ($salary->hra ?? $offerLetter->hra ?? 0);
    $special = (float) ($salary->special_allowance ?? $offerLetter->special_allowance ?? 0);
    $conveyance = (float) ($salary->conveyance ?? $offerLetter->conveyance ?? 0);
    $otherAllow = (float) ($salary->other_allowance ?? $offerLetter->other_allowance ?? 0);
    $bonus = (float) ($salary->bonus ?? $offerLetter->bonus ?? 0);

    $empPf = (float) ($salary->employee_pf ?? $offerLetter->employee_pf ?? 0);
    $empEsi = (float) ($salary->employee_esi ?? $offerLetter->employee_esi ?? 0);
    $otherDed = (float) ($salary->other_deduction ?? $offerLetter->other_deduction ?? 0);

    $erPf = (float) ($salary->employer_pf ?? $offerLetter->employer_pf ?? 0);
    $erEsi = (float) ($salary->employer_esi ?? $offerLetter->employer_esi ?? 0);

    $grossMonthly = $basic + $hra + $special + $conveyance + $otherAllow + $bonus;
    $dedMonthly = $empPf + $empEsi + $otherDed;
    $netMonthly = max(0, $grossMonthly - $dedMonthly);
    $benefitsMonthly = $erPf + $erEsi;
    $ctcMonthly = $grossMonthly + $benefitsMonthly;

    $probationMonths = (int) ($offerLetter->probation_months ?? 3);
    $noticeProbationDays = (int) ($offerLetter->probation_notice_days ?? 15);
    $noticeDays = (int) ($offerLetter->notice_period_days ?? 30);

    $letterDate = optional($offerLetter->letter_date)->format('d-M-Y') ?? now()->format('d-M-Y');
    $doj = optional($employee->joining_date ?? null)->format('d-M-Y') ?? $letterDate;

    $footerParts = array_values(array_filter([$companyAddress, $companyWebsite, $companyEmail]));
    $footerText = implode(' | ', $footerParts);
@endphp

<div class="header">
    <table class="header-table">
        <tr>
            <td>
                @if ($logoPath && file_exists(storage_path('app/public/' . $logoPath)))
                    <img class="logo-img" src="{{ public_path('storage/' . $logoPath) }}" alt="Company Logo">
                @else
                    <span class="logo-box">LOGO</span>
                @endif
            </td>
            <td>
                <div class="company-name">{{ $companyName }}</div>
                @if ($client)
                    <div class="company-sub">Client Deployment: {{ $client->company_name }}</div>
                @endif
            </td>
        </tr>
    </table>
</div>

@if ($footerText !== '')
    <div class="footer">{{ $footerText }}</div>
@endif

<div class="doc-title">OFFER LETTER</div>

<table class="meta-table">
    <tr>
        <td><strong>Name:</strong> {{ $employee->name ?? 'Candidate' }}</td>
        <td style="text-align:right;"><strong>Date:</strong> {{ $letterDate }}</td>
    </tr>
    <tr>
        <td><strong>Emp. Code:</strong> {{ $employee->employee_id ?? ('EMP-' . ($employee->id ?? 'NA')) }}</td>
        <td style="text-align:right;"><strong>DOJ:</strong> {{ $doj }}</td>
    </tr>
</table>

<p>Dear {{ $employee->name ?? 'Candidate' }},</p>

<p>
    Congratulations! We are pleased to offer you the position of <strong>{{ $employee->designation ?? 'Associate' }}</strong>
    at <strong>{{ $companyName }}</strong>
    @if ($client)
        (deployed for <strong>{{ $client->company_name }}</strong>)
    @endif
    , with effect from <strong>{{ $doj }}</strong>, on the following terms and conditions.
</p>

<h3>Probation &amp; Notice Period</h3>
<p>
    You will be on probation for <strong>{{ $probationMonths }}</strong> months from your date of joining.
    Confirmation will be communicated in writing. Notice period is <strong>{{ $noticeProbationDays }}</strong> days
    during probation and <strong>{{ $noticeDays }}</strong> days post-probation, subject to company policy.
</p>

<h3>Salary Structure</h3>
<table class="sal">
    <thead>
        <tr>
            <th>Component</th>
            <th>Monthly (INR)</th>
            <th>Annual (INR)</th>
        </tr>
    </thead>
    <tbody>
        <tr><td>Basic Salary</td><td>{{ number_format($basic, 2) }}</td><td>{{ number_format($basic * 12, 2) }}</td></tr>
        <tr><td>House Rent Allowance (HRA)</td><td>{{ number_format($hra, 2) }}</td><td>{{ number_format($hra * 12, 2) }}</td></tr>
        <tr><td>Special Allowance</td><td>{{ number_format($special, 2) }}</td><td>{{ number_format($special * 12, 2) }}</td></tr>
        @if ($conveyance > 0)
            <tr><td>Conveyance Allowance</td><td>{{ number_format($conveyance, 2) }}</td><td>{{ number_format($conveyance * 12, 2) }}</td></tr>
        @endif
        @if ($otherAllow > 0)
            <tr><td>Other Allowance</td><td>{{ number_format($otherAllow, 2) }}</td><td>{{ number_format($otherAllow * 12, 2) }}</td></tr>
        @endif
        @if ($bonus > 0)
            <tr><td>Statutory Bonus / Incentive</td><td>{{ number_format($bonus, 2) }}</td><td>{{ number_format($bonus * 12, 2) }}</td></tr>
        @endif
        <tr class="tot"><td>Gross Total Earnings (A)</td><td>{{ number_format($grossMonthly, 2) }}</td><td>{{ number_format($grossMonthly * 12, 2) }}</td></tr>
        <tr><td>Employee PF</td><td>{{ number_format($empPf, 2) }}</td><td>{{ number_format($empPf * 12, 2) }}</td></tr>
        <tr><td>Employee ESIC</td><td>{{ number_format($empEsi, 2) }}</td><td>{{ number_format($empEsi * 12, 2) }}</td></tr>
        @if ($otherDed > 0)
            <tr><td>Other Deductions</td><td>{{ number_format($otherDed, 2) }}</td><td>{{ number_format($otherDed * 12, 2) }}</td></tr>
        @endif
        <tr class="tot"><td>Total Deductions (B)</td><td>{{ number_format($dedMonthly, 2) }}</td><td>{{ number_format($dedMonthly * 12, 2) }}</td></tr>
        <tr class="tot"><td>Estimated Net Salary (A - B)</td><td>{{ number_format($netMonthly, 2) }}</td><td>{{ number_format($netMonthly * 12, 2) }}</td></tr>
        @if ($benefitsMonthly > 0)
            <tr><td>Employer PF &amp; ESIC (C)</td><td>{{ number_format($benefitsMonthly, 2) }}</td><td>{{ number_format($benefitsMonthly * 12, 2) }}</td></tr>
            <tr class="tot"><td>Total CTC (A + C)</td><td>{{ number_format($ctcMonthly, 2) }}</td><td>{{ number_format($ctcMonthly * 12, 2) }}</td></tr>
        @endif
    </tbody>
</table>

<p>Statutory deductions (EPF, ESIC, PT) and Income Tax apply as per applicable Indian laws.</p>

<div class="page-break"></div>

<h3>Terms and Conditions</h3>
<ol class="terms-list">
    <li><strong>Duties:</strong> Follow the policies and code of conduct of {{ $companyName }} and perform assigned duties; no unauthorized outside employment or freelancing.</li>
    <li><strong>Notice &amp; Termination:</strong> {{ $noticeProbationDays }} days during probation and {{ $noticeDays }} days post-probation (or pay in lieu); immediate termination possible for proven misconduct after due process.</li>
    <li><strong>Full &amp; Final Settlement:</strong> Dues are settled within statutory timelines after asset return and clearance.</li>
    <li><strong>Confidentiality:</strong> Maintain strict confidentiality of {{ $companyName }} and client information during and after employment.</li>
    <li><strong>Intellectual Property:</strong> Work created in the course of employment belongs to {{ $companyName }}.</li>
    <li><strong>Non-Solicitation:</strong> Do not run a competing business or solicit clients/employees of {{ $companyName }} during tenure.</li>
    <li><strong>Disputes:</strong> Subject to applicable Indian labor laws and dispute resolution per company policy.</li>
</ol>

@if (!empty($offerLetter->salary_revision_remarks))
    <p><strong>Remarks:</strong> {{ $offerLetter->salary_revision_remarks }}</p>
@endif

<p>Please sign and return a duplicate copy of this letter to confirm your acceptance.</p>

<table class="sig-table">
    <tr>
        <td>
            <strong>For {{ $companyName }}</strong>
            @if ($sigPath && file_exists(storage_path('app/public/' . $sigPath)))
                <img class="sig-img" src="{{ public_path('storage/' . $sigPath) }}" alt="Signature">
            @endif
            <div class="sig-line">{{ $signatoryName }}<br>Authorised Signatory</div>
        </td>
        <td>
            <strong>Accepted</strong>
            <div class="sig-line">Signature &amp; Date<br>{{ $employee->name ?? 'Candidate' }}</div>
        </td>
    </tr>
</table>
</body>
</html>
