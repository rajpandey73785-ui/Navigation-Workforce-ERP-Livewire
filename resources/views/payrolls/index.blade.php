<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payroll Management | Navigation Workforce ERP</title>

<style>
*{box-sizing:border-box}
body{margin:0;padding:25px;background:#f4f7fc;font-family:Arial,sans-serif;color:#24344d}
.container{max-width:1250px;margin:auto}
.header{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}
h1{font-size:25px;margin:0 0 8px}
p{color:#8491a3;font-size:13px}
a,button{background:#1768b7;color:white;padding:10px 15px;border:0;border-radius:7px;text-decoration:none;cursor:pointer}
.panel,.card{background:white;padding:20px;border-radius:12px;margin-top:20px;border:1px solid #e5ebf3}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:15px}
.card strong{display:block;font-size:23px;margin-top:10px;color:#1768b7}
label{display:block;font-size:13px;font-weight:bold;margin:12px 0 6px}
input,select{width:100%;padding:11px;border:1px solid #dce3ed;border-radius:7px;background:white}
.form-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.submit{margin-top:18px}
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:12px 9px;text-align:left;border-bottom:1px solid #edf1f6;font-size:12px}
th{background:#edf4fc;color:#34506e}
.success{background:#e8f8ef;color:#167744;padding:12px;border-radius:7px;margin-top:15px}
.empty{text-align:center;padding:25px;color:#8491a3}
.edit-btn{background:#1768b7;color:white;padding:7px 12px;border-radius:5px;text-decoration:none;display:inline-block}
.locked{color:#8491a3;font-weight:bold}
@media(max-width:750px){body{padding:12px}.grid,.form-grid{grid-template-columns:1fr}.panel{overflow-x:auto}table{min-width:1000px}}
</style>
</head>

<body>
<div class="container">

<div class="header">
<div>
<h1>Payroll Management</h1>
<p>Salary calculation and monthly payroll report</p>
</div>
<a href="{{ route('dashboard') }}">Back to Dashboard</a>
</div>

@if(session('success'))
<div class="success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="success" style="background:#fff0f0;color:#b42318">
@foreach($errors->all() as $error)
<div>{{ $error }}</div>
@endforeach
</div>
@endif

<div class="grid">
<div class="card">Total Payroll Records<strong>{{ $payrolls->count() }}</strong></div>
<div class="card">Total Gross Salary<strong>₹{{ number_format($payrolls->sum('gross_salary'),2) }}</strong></div>
<div class="card">Total Net Salary<strong>₹{{ number_format($payrolls->sum('net_salary'),2) }}</strong></div>
</div>

<div class="panel">
<h3>Calculate Employee Payroll</h3>

<form method="POST" action="{{ route('payrolls.store') }}">
@csrf

<div class="form-grid">
<div>
<label>Employee</label>
<select name="employee_id" required>
<option value="">Select Employee</option>
@foreach($employees as $employee)
<option value="{{ $employee->id }}">
{{ $employee->employee_id }} - {{ $employee->name }}
</option>
@endforeach
</select>
</div>

<div>
<label>Month</label>
<select name="month" required>
@for($m=1;$m<=12;$m++)
<option value="{{ sprintf('%02d',$m) }}" {{ (int)$month === $m ? 'selected' : '' }}>
{{ date('F',mktime(0,0,0,$m,1)) }}
</option>
@endfor
</select>
</div>

<div>
<label>Year</label>
<input type="number" name="year" value="{{ $year }}" min="2020" max="2100" required>
</div>

<div>
<label>Allowances (₹)</label>
<input type="number" step="0.01" min="0" name="allowances" value="0">
</div>

<div>
<label>Bonus (₹)</label>
<input type="number" step="0.01" min="0" name="bonus" value="0">
</div>

<div>
<label>PF Deduction (₹)</label>
<input type="number" step="0.01" min="0" name="pf_deduction" value="0">
</div>

<div>
<label>ESI Deduction (₹)</label>
<input type="number" step="0.01" min="0" name="esi_deduction" value="0">
</div>

<div>
<label>Other Deduction (₹)</label>
<input type="number" step="0.01" min="0" name="other_deduction" value="0">
</div>
</div>

<button class="submit" type="submit">Calculate & Save Payroll</button>
</form>
</div>

<div class="panel">
<h3>Monthly Payroll Report</h3>

<form method="GET" action="{{ route('payrolls.index') }}" style="display:flex;gap:10px;flex-wrap:wrap">
<select name="month" style="max-width:180px">
@for($m=1;$m<=12;$m++)
<option value="{{ sprintf('%02d',$m) }}" {{ (int)$month === $m ? 'selected' : '' }}>
{{ date('F',mktime(0,0,0,$m,1)) }}
</option>
@endfor
</select>

<input type="number" name="year" value="{{ $year }}" style="max-width:120px">
<button type="submit">Show Report</button>
</form>

<table>
<thead>
<tr>
<th>Employee ID</th>
<th>Name</th>
<th>Basic Salary</th>
<th>Payable Days</th>
<th>Gross Salary</th>
<th>PF</th>
<th>ESI</th>
<th>Other</th>
<th>Net Salary</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
@forelse($payrolls as $payroll)
<tr>
<td>{{ $payroll->employee->employee_id ?? '-' }}</td>
<td>{{ $payroll->employee->name ?? 'Unknown' }}</td>
<td>₹{{ number_format($payroll->basic_salary,2) }}</td>
<td>{{ $payroll->payable_days }} / {{ $payroll->total_days }}</td>
<td>₹{{ number_format($payroll->gross_salary,2) }}</td>
<td>₹{{ number_format($payroll->pf_deduction,2) }}</td>
<td>₹{{ number_format($payroll->esi_deduction,2) }}</td>
<td>₹{{ number_format($payroll->other_deduction,2) }}</td>
<td><strong>₹{{ number_format($payroll->net_salary,2) }}</strong></td>
<td>{{ $payroll->status }}</td>

<td style="white-space:nowrap;">

@if($payroll->status === 'Draft')

    <a class="edit-btn" href="{{ route('payrolls.edit', $payroll->id) }}">
        Edit
    </a>

    <!-- Delete -->
    <form method="POST"
          action="{{ route('payrolls.destroy', $payroll->id) }}"
          style="display:inline;"
          onsubmit="return confirm('Are you sure you want to delete this payroll?');">

        @csrf
        @method('DELETE')

        <button type="submit"
                style="background:#dc3545;color:white;padding:7px 12px;border:0;border-radius:5px;cursor:pointer;">
            Delete
        </button>
    </form>

    <!-- Approve -->
    <form method="POST"
          action="{{ route('payrolls.approve', $payroll->id) }}"
          style="display:inline;"
          onsubmit="return confirm('Are you sure you want to approve this payroll?');">

        @csrf
        @method('PATCH')

        <button type="submit"
                style="background:#198754;color:white;padding:7px 12px;border:0;border-radius:5px;cursor:pointer;">
            Approve
        </button>
    </form>

@else

    <span class="locked">Locked</span>

@endif

</td>

</tr>
@empty
<tr>
<td colspan="11" class="empty">No payroll records found for this month.</td>
</tr>
@endforelse
</tbody>
</table>
</div>

</div>
</body>
</html>
