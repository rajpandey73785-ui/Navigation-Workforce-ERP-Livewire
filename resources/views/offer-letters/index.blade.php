<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Offer Letter Management | Navigation ERP</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#f3f6fc;color:#1e293b}
.header{background:#102442;color:white;padding:22px 30px}
.header h2{margin:0 0 7px}
.header p{margin:0;color:#cbd5e1}
.container{max-width:1350px;margin:auto;padding:28px}
.card{background:white;padding:24px;border-radius:12px;margin-bottom:24px;box-shadow:0 3px 15px #0000000b}
h2{margin-top:0;color:#102442}
.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:17px}
.field{margin-bottom:4px}
label{display:block;font-size:13px;font-weight:bold;margin-bottom:7px}
input,select,textarea{width:100%;padding:11px;border:1px solid #d5dce7;border-radius:7px;font-size:14px;background:white}
textarea{min-height:85px;resize:vertical}
.full{grid-column:1/-1}
button,.btn{display:inline-block;background:#1765d1;color:white;padding:12px 20px;border:0;border-radius:7px;cursor:pointer;text-decoration:none;font-weight:bold}
button:hover,.btn:hover{background:#104fa8}
.secondary{background:#475569}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:850px}
th,td{text-align:left;padding:13px;border-bottom:1px solid #e8edf4;font-size:13px}
th{background:#f4f7fb;color:#334155}
.success{background:#dcfce7;color:#166534;padding:13px;border-radius:7px;margin-bottom:16px}
.errors{background:#fee2e2;color:#991b1b;padding:13px;border-radius:7px;margin-bottom:16px}
.muted{color:#64748b;font-size:13px}
.badge{display:inline-block;padding:5px 9px;border-radius:20px;background:#e2e8f0;font-size:11px;font-weight:bold}
.section-title{grid-column:1/-1;border-bottom:1px solid #e2e8f0;padding-bottom:9px;margin:12px 0 0;color:#1765d1}
.actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
@media(max-width:800px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.container{padding:15px}}
@media(max-width:550px){.grid{grid-template-columns:1fr}.full,.section-title{grid-column:auto}.header{padding:18px}}
</style>
</head>
<body>

<div class="header">
    <h2>NAVIGATION | WORKFORCE ERP</h2>
    <p>Offer Letter & Appointment Management</p>
</div>

<div class="container">

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="errors">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <h2>Create New Offer Letter</h2>
        <p class="muted">Employee appointment, client deployment and salary details.</p>

        <form action="{{ route('offer-letters.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid">

                <h3 class="section-title">1. Employee & Client Details</h3>

                <div class="field">
                    <label>Employee *</label>
                    <select name="employee_id" id="employee_id" required>
                        <option value="">Select Employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                {{ $employee->name }} ({{ $employee->employee_id }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Client</label>
                    <select name="client_id" id="client_id">
                        <option value="">Use Employee's Default Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                                {{ $client->company_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Salary Structure</label>
                    <select name="salary_structure_id" id="salary_structure_id">
                        <option value="">Select Employee First</option>
                    </select>
                    <small class="muted" id="salary_message">Select an employee to load salary structures.</small>
                </div>

                <h3 class="section-title">2. Appointment & Deployment</h3>

                <div class="field">
                    <label>Letter Date *</label>
                    <input type="date" name="letter_date" value="{{ old('letter_date', now()->format('Y-m-d')) }}" required>
                </div>

                <div class="field">
                    <label>Joining Date</label>
                    <input type="date" name="joining_date" value="{{ old('joining_date') }}">
                </div>

                <div class="field">
                    <label>Designation</label>
                    <input type="text" name="designation" value="{{ old('designation') }}" placeholder="Employee designation">
                </div>

                <div class="field">
                    <label>Department</label>
                    <input type="text" name="department" value="{{ old('department') }}" placeholder="Department">
                </div>

                <div class="field">
                    <label>Client Site / Work Location</label>
                    <input type="text" name="site_name" value="{{ old('site_name') }}" placeholder="Work location">
                </div>

                <div class="field">
                    <label>Contract Start Date</label>
                    <input type="date" name="contract_start_date" value="{{ old('contract_start_date') }}">
                </div>

                <div class="field">
                    <label>Contract End Date</label>
                    <input type="date" name="contract_end_date" value="{{ old('contract_end_date') }}">
                </div>

                <div class="field">
                    <label>Probation (Months) *</label>
                    <input type="number" name="probation_months" min="0" max="60" value="{{ old('probation_months', 3) }}" required>
                </div>

                <div class="field">
                    <label>Notice Period (Days) *</label>
                    <input type="number" name="notice_period_days" min="0" max="365" value="{{ old('notice_period_days', 30) }}" required>
                </div>

                <h3 class="section-title">3. Salary Reference</h3>
                      <p><a href="{{ route('company-signature.edit') }}">Manage Company Signature</a> — signature automatically sabhi offer letters mein lagega.</p>
                      <div class="field">
                          <div class="field full">
    <label style="font-size:16px;color:#1765d1">Manual Salary Structure</label>
    <label style="font-weight:normal">
        <input type="checkbox" name="manual_salary" value="1" id="manual_salary"
               style="width:auto" {{ old('manual_salary') ? 'checked' : '' }}>
        Enter a new salary structure for this offer letter
    </label>
    <small class="muted">Manual entry select karne par existing salary structure replace nahi hoga; naya record create hoga.</small>
</div>
<div id="manual_salary_fields" class="full" style="display:none;background:#f8fafc;padding:18px;border-radius:10px">
    <div class="grid">
        <h3 class="section-title">Monthly Salary Components</h3>
        @foreach([
            'basic_salary' => 'Basic Salary',
            'hra' => 'HRA',
            'special_allowance' => 'Special Allowance',
            'conveyance' => 'Conveyance',
            'other_allowance' => 'Other Allowance',
            'bonus' => 'Bonus / Incentives',
            'employee_pf' => 'Employee PF',
            'employee_esi' => 'Employee ESI',
            'other_deduction' => 'Other Deductions',
            'employer_pf' => 'Employer PF',
            'employer_esi' => 'Employer ESI'
        ] as $field => $caption)
            <div class="field">
                <label>{{ $caption }} (Monthly ₹)</label>
                <input type="number" step="0.01" min="0"
                       name="{{ $field }}" class="salary-input"
                       id="{{ $field }}"
                       value="{{ old($field, 0) }}">
            </div>
        @endforeach
    </div>
    <h3 class="section-title">Automatic Salary Calculation</h3>
    <div class="table-wrap">
        <table style="min-width:500px">
            <thead><tr><th>Particulars</th><th>Monthly ₹</th><th>Annual ₹</th></tr></thead>
            <tbody>
                <tr><td>Gross Earnings (A)</td><td id="calc_gross">0.00</td><td id="calc_gross_annual">0.00</td></tr>
                <tr><td>Total Deductions (B)</td><td id="calc_deductions">0.00</td><td id="calc_deductions_annual">0.00</td></tr>
                <tr><th>Net Salary (A − B)</th><th id="calc_net">0.00</th><th id="calc_net_annual">0.00</th></tr>
                <tr><td>Employer Benefits (C)</td><td id="calc_benefits">0.00</td><td id="calc_benefits_annual">0.00</td></tr>
                <tr><th>Total CTC (A + C)</th><th id="calc_ctc">0.00</th><th id="calc_ctc_annual">0.00</th></tr>
            </tbody>
        </table>
    </div>
    <div class="field">
        <label>Salary Revision Remarks</label>
        <textarea name="salary_revision_remarks">{{ old('salary_revision_remarks') }}</textarea>
    </div>
</div>
<label>Salary Structure Reference (PDF/JPG/PNG)</label>
                    <input type="file" name="salary_reference" accept=".pdf,.jpg,.jpeg,.png">
                    <small class="muted">Maximum 10 MB</small>
                </div>

                

                <div class="field full">
                    <label>Special Terms & Conditions</label>
                    <textarea name="special_terms" placeholder="Enter additional employment terms...">{{ old('special_terms') }}</textarea>
                </div>

                <div class="field full">
                    <label>Internal Remarks</label>
                    <textarea name="remarks" placeholder="Internal notes (not necessarily part of the letter)...">{{ old('remarks') }}</textarea>
                </div>

                <div class="field full actions">
                    <button type="submit">Create Offer Letter</button>
                    <button type="reset" class="secondary">Reset Form</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <h2>Offer Letter Register</h2>
    <a class="btn" href="{{ route('offer-letters.export.bulk') }}"
       style="background:#16834a;color:white;padding:11px 18px;text-decoration:none;border-radius:7px">
        Export All to Excel
    </a>
</div>
        <p class="muted">Company offer letters and their current status.</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Letter Number</th>
                        <th>Employee</th>
                        <th>Client</th>
                        <th>Designation</th>
                        <th>Letter Date</th>
                        <th>Joining Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($letters as $letter)
                        <tr>
                            <td>{{ $letter->letter_number }}</td>
                            <td>{{ $letter->employee?->name ?? 'N/A' }}</td>
                            <td>{{ $letter->client?->company_name ?? 'Not assigned' }}</td>
                            <td>{{ $letter->designation ?? '—' }}</td>
                            <td>{{ $letter->letter_date?->format('d-m-Y') ?? '—' }}</td>
                            <td>{{ $letter->joining_date?->format('d-m-Y') ?? '—' }}</td>
                            <td><span class="badge">{{ $letter->status }}</span></td>
                            <td style="white-space:nowrap">
    <a class="btn" href="{{ route('offer-letters.show', $letter) }}">View</a>
    <a class="btn" href="{{ route('offer-letters.export.individual', $letter) }}"
       style="background:#16834a;color:white;text-decoration:none;margin-left:5px">
        Excel
    </a>
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="muted">No offer letters created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:18px">
            {{ $letters->links() }}
        </div>
    </div>

</div>

<script>
const employeeSelect = document.getElementById('employee_id');
const salarySelect = document.getElementById('salary_structure_id');
const salaryMessage = document.getElementById('salary_message');

const salaryUrlTemplate = @json(route('offer-letters.salary-structures', ['employee' => '__EMPLOYEE__']));
const oldSalaryId = @json(old('salary_structure_id'));

async function loadSalaryStructures(employeeId) {
    salarySelect.innerHTML = '<option value="">Loading...</option>';
    salarySelect.disabled = true;
    salaryMessage.textContent = '';

    if (!employeeId) {
        salarySelect.innerHTML = '<option value="">Select Employee First</option>';
        salarySelect.disabled = false;
        return;
    }

    try {
        const url = salaryUrlTemplate.replace('__EMPLOYEE__', encodeURIComponent(employeeId));
        const response = await fetch(url, {
            headers: {'Accept': 'application/json'}
        });

        if (!response.ok) {
            throw new Error('Unable to load salary structures.');
        }

        const salaries = await response.json();
        salarySelect.innerHTML = '<option value="">No salary structure selected</option>';

        salaries.forEach(salary => {
            const option = document.createElement('option');
            option.value = salary.id;
            option.textContent =
                'Effective: ' + (salary.effective_from || 'N/A') +
                ' | Monthly CTC: ' + Number(salary.monthly_ctc || 0).toLocaleString('en-IN');

            if (String(salary.id) === String(oldSalaryId)) {
                option.selected = true;
            }

            salarySelect.appendChild(option);
        });

        salaryMessage.textContent = salaries.length
            ? salaries.length + ' salary structure(s) available.'
            : 'No salary structures found for this employee.';
    } catch (error) {
        salarySelect.innerHTML = '<option value="">Unable to load salary structures</option>';
        salaryMessage.textContent = 'Please refresh and try again.';
    } finally {
        salarySelect.disabled = false;
    }
}

employeeSelect.addEventListener('change', function () {
    loadSalaryStructures(this.value);
});

if (employeeSelect.value) {
    loadSalaryStructures(employeeSelect.value);
}
const manualSalaryToggle = document.getElementById('manual_salary');
const manualSalaryFields = document.getElementById('manual_salary_fields');

function updateManualSalary() {
    if (!manualSalaryToggle || !manualSalaryFields) return;
    manualSalaryFields.style.display = manualSalaryToggle.checked ? 'block' : 'none';

    const val = id => Number(document.getElementById(id)?.value || 0);
    const earnings = ['basic_salary','hra','special_allowance','conveyance','other_allowance','bonus']
        .reduce((sum, id) => sum + val(id), 0);
    const deductions = ['employee_pf','employee_esi','other_deduction']
        .reduce((sum, id) => sum + val(id), 0);
    const benefits = val('employer_pf') + val('employer_esi');
    const net = Math.max(0, earnings - deductions);
    const ctc = earnings + benefits;

    const put = (id, amount) => {
        const el = document.getElementById(id);
        if (el) el.textContent = amount.toFixed(2);
    };
    put('calc_gross', earnings);
    put('calc_gross_annual', earnings * 12);
    put('calc_deductions', deductions);
    put('calc_deductions_annual', deductions * 12);
    put('calc_net', net);
    put('calc_net_annual', net * 12);
    put('calc_benefits', benefits);
    put('calc_benefits_annual', benefits * 12);
    put('calc_ctc', ctc);
    put('calc_ctc_annual', ctc * 12);
}
manualSalaryToggle?.addEventListener('change', updateManualSalary);
document.querySelectorAll('.salary-input').forEach(input =>
    input.addEventListener('input', updateManualSalary)
);
updateManualSalary();
</script>

</body>
</html>





