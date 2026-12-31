<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Salary Structure | Navigation Workforce ERP</title>

<style>
*{box-sizing:border-box}
body{margin:0;background:#f3f6fb;color:#24344d;font-family:Arial,sans-serif}
.main{max-width:1450px;margin:auto;padding:30px}
.header{background:linear-gradient(120deg,#10264b,#1765a5);color:white;padding:28px;border-radius:15px;margin-bottom:24px}
.header h1{margin:0 0 8px;font-size:26px}
.header p{margin:0;color:#dce9f8}
.card{background:white;padding:25px;border-radius:14px;margin-bottom:22px;box-shadow:0 4px 18px rgba(25,50,90,.06)}
.card h2{font-size:19px;margin:0 0 20px;color:#17365e}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.field label{display:block;font-size:13px;font-weight:600;margin-bottom:7px;color:#40536d}
.field input,.field select,.field textarea{width:100%;padding:11px;border:1px solid #d6dfeb;border-radius:8px;font-size:14px;background:white}
.field input:focus,.field select:focus{outline:2px solid #a9d4ff;border-color:#3185d5}
.section{font-weight:bold;color:#1765a5;margin:24px 0 14px;border-bottom:1px solid #e6edf5;padding-bottom:9px}
.btn{background:#1765b0;color:white;border:0;padding:13px 23px;border-radius:8px;font-weight:bold;cursor:pointer;margin-top:20px}
.btn:hover{background:#104c87}
table{width:100%;border-collapse:collapse;min-width:850px}
th,td{padding:13px;text-align:left;border-bottom:1px solid #edf0f5;font-size:13px}
th{background:#f4f7fb;color:#40536d}
.scroll{overflow-x:auto}
.success{background:#e6f7ed;color:#176b3a;padding:12px;border-radius:8px;margin-bottom:15px}
.error{color:#bd2525;font-size:12px;margin-top:5px}
.badge{background:#e8f3ff;color:#1765a5;padding:5px 9px;border-radius:20px;font-size:11px}
@media(max-width:800px){.main{padding:14px}.grid{grid-template-columns:1fr 1fr}.card{padding:17px}}
@media(max-width:500px){.grid{grid-template-columns:1fr}}
</style>
</head>

<body>
<div class="main">

<div class="header">
    <h1>Salary Structure Management</h1>
    <p>Navigation Staffing Solution Private Limited | Employee Compensation Management</p>
</div>

@if(session('success'))
<div class="success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="card">
    <strong>Please correct the following errors:</strong>
    @foreach($errors->all() as $error)
        <div class="error">{{ $error }}</div>
    @endforeach
</div>
@endif

<div class="card">
<h2>ï¼‹ Create Employee Salary Structure</h2>

<form method="POST" action="{{ route('salary-structures.store') }}">
@csrf

<div class="grid">

<div class="field">
<label>Select Employee *</label>
<select name="employee_id" required>
<option value="">Choose Employee</option>
@foreach($employees as $employee)
<option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
{{ $employee->employee_id }} - {{ $employee->name }}
</option>
@endforeach
</select>
</div>

<div class="field">
<label>Salary Template</label>
<select name="salary_template_id" id="salary_template_id">
<option value="">Manual Salary Structure</option>
@foreach($templates as $template)
<option value="{{ $template->id }}"
data-basic="{{ $template->basic_salary }}"
data-hra="{{ $template->hra }}"
data-special="{{ $template->special_allowance }}"
data-conveyance="{{ $template->conveyance }}"
data-other="{{ $template->other_allowance }}"
data-bonus="{{ $template->bonus }}"
data-employee-pf="{{ $template->employee_pf }}"
data-employee-esi="{{ $template->employee_esi }}"
data-employer-pf="{{ $template->employer_pf }}"
data-employer-esi="{{ $template->employer_esi }}"
{{ old('salary_template_id') == $template->id ? 'selected' : '' }}>
{{ $template->template_name }}
</option>
@endforeach
</select>
</div>

<div class="field">
<label>Effective From *</label>
<input type="date" name="effective_from" value="{{ old('effective_from', date('Y-m-d')) }}" required>
</div>

</div>

<div class="section">Earnings & Salary Components</div>

<div class="grid">

<div class="field">
<label>Basic Salary (â‚¹) *</label>
<input type="number" name="basic_salary" min="0" step="0.01" value="{{ old('basic_salary', 0) }}" required>
</div>

<div class="field">
<label>HRA (â‚¹)</label>
<input type="number" name="hra" min="0" step="0.01" value="{{ old('hra', 0) }}">
</div>

<div class="field">
<label>Special Allowance (â‚¹)</label>
<input type="number" name="special_allowance" min="0" step="0.01" value="{{ old('special_allowance', 0) }}">
</div>

<div class="field">
<label>Conveyance (â‚¹)</label>
<input type="number" name="conveyance" min="0" step="0.01" value="{{ old('conveyance', 0) }}">
</div>

<div class="field">
<label>Other Allowance (â‚¹)</label>
<input type="number" name="other_allowance" min="0" step="0.01" value="{{ old('other_allowance', 0) }}">
</div>

<div class="field">
<label>Bonus / Incentives (â‚¹)</label>
<input type="number" name="bonus" min="0" step="0.01" value="{{ old('bonus', 0) }}">
</div>

</div>

<div class="section">Employee Deductions</div>

<div class="grid">

<div class="field">
<label>Employee PF (â‚¹)</label>
<input type="number" name="employee_pf" min="0" step="0.01" value="{{ old('employee_pf', 0) }}">
</div>

<div class="field">
<label>Employee ESI (â‚¹)</label>
<input type="number" name="employee_esi" min="0" step="0.01" value="{{ old('employee_esi', 0) }}">
</div>

<div class="field">
<label>Other Deductions (â‚¹)</label>
<input type="number" name="other_deduction" min="0" step="0.01" value="{{ old('other_deduction', 0) }}">
</div>

</div>

<div class="section">Employer Contributions</div>

<div class="grid">

<div class="field">
<label>Employer PF (â‚¹)</label>
<input type="number" name="employer_pf" min="0" step="0.01" value="{{ old('employer_pf', 0) }}">
</div>

<div class="field">
<label>Employer ESI (â‚¹)</label>
<input type="number" name="employer_esi" min="0" step="0.01" value="{{ old('employer_esi', 0) }}">
</div>

</div>

<div class="section">Revision Information</div>

<div class="field">
<label>Revision Remarks</label>
<textarea name="revision_remarks" rows="3" placeholder="New joining salary, annual increment, promotion, etc.">{{ old('revision_remarks') }}</textarea>
</div>

<button type="submit" class="btn">Save Salary Structure</button>

</form>
</div>

<div class="card">
<h2>Employee Salary Structure Records</h2>

<form method="GET" action="{{ route('salary-structures.index') }}" style="margin-bottom:20px">
<div class="grid">
<div class="field">
<label>Filter by Employee</label>
<select name="employee_id">
<option value="">All Employees</option>
@foreach($employees as $employee)
<option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
{{ $employee->employee_id }} - {{ $employee->name }}
</option>
@endforeach
</select>
</div>
<div class="field" style="align-self:end">
<button class="btn" type="submit">Search Records</button>
</div>
</div>
</form>

<div class="scroll">
<table>
<thead>
<tr>
<th>Employee</th>
<th>Effective From</th>
<th>Basic</th>
<th>Gross Salary</th>
<th>Net Salary</th>
<th>Monthly CTC</th>
<th>Annual CTC</th>
<th>Revision</th>
</tr>
</thead>
<tbody>
@forelse($structures as $structure)
<tr>
<td>
<strong>{{ $structure->employee->name ?? 'Employee Deleted' }}</strong><br>
{{ $structure->employee->employee_id ?? '' }}
</td>
<td>{{ $structure->effective_from->format('d-m-Y') }}</td>
<td>â‚¹{{ number_format($structure->basic_salary, 2) }}</td>
<td>â‚¹{{ number_format($structure->gross_salary, 2) }}</td>
<td><strong>â‚¹{{ number_format($structure->net_salary, 2) }}</strong></td>
<td>â‚¹{{ number_format($structure->monthly_ctc, 2) }}</td>
<td>â‚¹{{ number_format($structure->annual_ctc, 2) }}</td>
<td><span class="badge">Saved</span></td>
</tr>
@empty
<tr>
<td colspan="8" style="text-align:center;padding:30px;color:#78889d">
No salary structure records found.
</td>
</tr>
@endforelse
</tbody>
</table>
</div>

<div style="margin-top:20px">
{{ $structures->links() }}
</div>

</div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selector = document.getElementById('salary_template_id');

    if (!selector) return;

    const fields = {
        basic: 'basic_salary',
        hra: 'hra',
        special: 'special_allowance',
        conveyance: 'conveyance',
        other: 'other_allowance',
        bonus: 'bonus',
        employeePf: 'employee_pf',
        employeeEsi: 'employee_esi',
        employerPf: 'employer_pf',
        employerEsi: 'employer_esi'
    };

    selector.addEventListener('change', function () {
        const option = selector.options[selector.selectedIndex];

        if (!option || !option.value) return;

        Object.entries(fields).forEach(([key, fieldName]) => {
            const input = document.querySelector(
                '[name="' + fieldName + '"]'
            );

            const value = option.dataset[
                key
            ];

            if (input && value !== undefined) {
                input.value = value || 0;
            }
        });
    });

    if (selector.value) {
        selector.dispatchEvent(new Event('change'));
    }
});
</script>
</body>
</html>


