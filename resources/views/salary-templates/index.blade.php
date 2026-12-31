<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Salary Template Management</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f3f6fc;font-family:Arial,sans-serif;color:#24344d}
.container{max-width:1250px;margin:30px auto;padding:20px}
.header{background:#142b4a;color:white;padding:25px;border-radius:14px;margin-bottom:22px}
.header h1{margin:0 0 8px;font-size:25px}
.header p{margin:0;color:#cbd8ea}
.card{background:white;padding:24px;border-radius:14px;margin-bottom:22px;box-shadow:0 4px 18px #172b4a0c}
h2{font-size:19px;margin:0 0 20px}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:15px}
label{display:block;font-size:13px;font-weight:bold;margin-bottom:7px}
input{width:100%;padding:11px;border:1px solid #d9e1ed;border-radius:7px}
input:focus{outline:2px solid #b8d3ff}
.section{font-weight:bold;color:#245b9b;margin:23px 0 13px}
button{border:0;background:#1765c1;color:white;padding:12px 22px;border-radius:7px;cursor:pointer;font-weight:bold}
button:hover{background:#104e99}
.delete{background:#dc3545;padding:8px 12px}
table{width:100%;border-collapse:collapse;min-width:750px}
th,td{text-align:left;padding:13px;border-bottom:1px solid #e8edf4;font-size:13px}
th{background:#f5f8fc;color:#53647b}
.alert{padding:12px;border-radius:7px;margin-bottom:15px}
.success{background:#e5f7eb;color:#176b36}
.error{background:#ffe9e9;color:#a32222}
.table-wrap{overflow-x:auto}
@media(max-width:750px){.grid{grid-template-columns:1fr 1fr}.container{padding:12px}}
@media(max-width:480px){.grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="container">

<div class="header">
<h1>NAVIGATION | Salary Templates</h1>
<p>Navigation Staffing Solution Private Limited</p>
</div>

<div class="card">
<h2>＋ Create New Salary Template</h2>

@if(session('success'))
<div class="alert success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert error">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="alert error">
@foreach($errors->all() as $error)
<div>{{ $error }}</div>
@endforeach
</div>
@endif

<form method="POST" action="{{ route('salary-templates.store') }}">
@csrf

<div class="grid">
<div>
<label>Template Name *</label>
<input type="text" name="template_name" placeholder="e.g. Security Guard" value="{{ old('template_name') }}" required>
</div>
<div>
<label>Designation</label>
<input type="text" name="designation" placeholder="e.g. Security Guard" value="{{ old('designation') }}">
</div>
<div>
<label>Basic Salary (₹) *</label>
<input type="number" name="basic_salary" min="0" step="0.01" value="{{ old('basic_salary', 0) }}" required>
</div>
</div>

<div class="section">EARNINGS</div>
<div class="grid">
<div><label>HRA (₹)</label><input type="number" name="hra" min="0" step="0.01" value="{{ old('hra', 0) }}"></div>
<div><label>Special Allowance (₹)</label><input type="number" name="special_allowance" min="0" step="0.01" value="{{ old('special_allowance', 0) }}"></div>
<div><label>Conveyance (₹)</label><input type="number" name="conveyance" min="0" step="0.01" value="{{ old('conveyance', 0) }}"></div>
<div><label>Other Allowance (₹)</label><input type="number" name="other_allowance" min="0" step="0.01" value="{{ old('other_allowance', 0) }}"></div>
<div><label>Bonus (₹)</label><input type="number" name="bonus" min="0" step="0.01" value="{{ old('bonus', 0) }}"></div>
</div>

<div class="section">EMPLOYEE DEDUCTIONS</div>
<div class="grid">
<div><label>Employee PF (₹)</label><input type="number" name="employee_pf" min="0" step="0.01" value="{{ old('employee_pf', 0) }}"></div>
<div><label>Employee ESI (₹)</label><input type="number" name="employee_esi" min="0" step="0.01" value="{{ old('employee_esi', 0) }}"></div>
</div>

<div class="section">EMPLOYER CONTRIBUTIONS</div>
<div class="grid">
<div><label>Employer PF (₹)</label><input type="number" name="employer_pf" min="0" step="0.01" value="{{ old('employer_pf', 0) }}"></div>
<div><label>Employer ESI (₹)</label><input type="number" name="employer_esi" min="0" step="0.01" value="{{ old('employer_esi', 0) }}"></div>
</div>

<br>
<button type="submit">Save Salary Template</button>
</form>
</div>

<div class="card">
<h2>Saved Salary Templates</h2>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Template</th>
<th>Designation</th>
<th>Basic Salary</th>
<th>HRA</th>
<th>Active</th>
<th>Action</th>
</tr>
</thead>
<tbody>
@forelse($templates as $template)
<tr>
<td>{{ $template->template_name }}</td>
<td>{{ $template->designation ?? '-' }}</td>
<td>₹{{ number_format($template->basic_salary, 2) }}</td>
<td>₹{{ number_format($template->hra, 2) }}</td>
<td>{{ $template->is_active ? 'Active' : 'Inactive' }}</td>
<td>
<form method="POST" action="{{ route('salary-templates.destroy', $template) }}" onsubmit="return confirm('Delete this salary template?')">
@csrf
@method('DELETE')
<button class="delete" type="submit">Delete</button>
</form>
</td>
</tr>
@empty
<tr><td colspan="6">No salary templates created yet.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div style="margin-top:18px">{{ $templates->links() }}</div>
</div>

</div>
</body>
</html>
