<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Employee Access Management</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:25px;background:#f3f6fc;font-family:Arial,sans-serif;color:#24344d}
.container{max-width:1200px;margin:auto}
h1{color:#172b4d;margin-bottom:8px}
.subtitle{color:#68778d;margin-bottom:25px}
.card{background:white;padding:22px;border-radius:14px;margin-bottom:20px;box-shadow:0 4px 18px #172b4d0c}
.employee{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;align-items:center}
.employee h3{margin:0 0 6px}
.muted{color:#718096;font-size:13px}
button{border:0;border-radius:7px;padding:10px 16px;background:#155eef;color:white;cursor:pointer;font-weight:600}
button.danger{background:#c62828}
button.success{background:#16834a}
input[type=email]{padding:10px;border:1px solid #ccd5e2;border-radius:7px;max-width:280px}
.permissions{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin:18px 0}
.module{border:1px solid #e1e7f0;padding:14px;border-radius:9px}
.module strong{display:block;margin-bottom:10px;text-transform:capitalize}
.module label{display:block;font-size:13px;margin:8px 0}
.actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.notice{padding:13px;border-radius:8px;margin:12px 0;background:#e8f4ff;color:#174477}
.error{background:#ffebeb;color:#9d2020}
.status{font-weight:bold;color:#16834a}
.inactive{color:#c62828}
.pagination{margin-top:20px}
@media(max-width:600px){body{padding:12px}.card{padding:15px}}
</style>
</head>
<body>
<div class="container">
<h1>Employee Access Management</h1>
<p class="subtitle">Owner Control Panel — Manage employee login accounts and individual permissions.</p>

@if(session('success'))
<div class="notice">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="notice error">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="notice error">
<strong>Please correct these errors:</strong>
<ul>
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

@forelse($employees as $employee)
<div class="card">
<div class="employee">
<div>
<h3>{{ $employee->name }}</h3>
<div class="muted">
{{ $employee->employee_id }} |
{{ $employee->designation ?? 'No designation' }} |
{{ $employee->email ?? 'No email' }}
</div>
</div>
<div>
@if($employee->user)
<span class="{{ $employee->user->is_active ? 'status' : 'inactive' }}">
{{ $employee->user->is_active ? 'ACTIVE LOGIN' : 'INACTIVE LOGIN' }}
</span>
@else
<span class="muted">NO LOGIN ACCOUNT</span>
@endif
</div>
</div>

<hr style="border:0;border-top:1px solid #edf0f5;margin:18px 0">

@if(!$employee->user)
<form method="POST" action="{{ route('employee-access.create-account', $employee) }}">
@csrf
<p>Create a login account using this employee's registered email address.</p>
<button type="submit">Create Employee Login</button>
</form>
@else
<div class="actions">
<form method="POST" action="{{ route('employee-access.update-status', $employee->user) }}">
@csrf
@method('PUT')
<input type="hidden" name="is_active" value="{{ $employee->user->is_active ? 0 : 1 }}">
<button class="{{ $employee->user->is_active ? 'danger' : 'success' }}" type="submit">
{{ $employee->user->is_active ? 'Deactivate Login' : 'Activate Login' }}
</button>
</form>
<span class="muted">Login email: {{ $employee->user->email }}</span>
</div>

<form method="POST" action="{{ route('employee-access.permissions', $employee->user) }}">
@csrf
@method('PUT')

<h4>Module Permissions</h4>
<p class="muted">Select only the actions this employee is allowed to perform.</p>

<div class="permissions">
@foreach($modules as $module => $permissions)
<div class="module">
<strong>{{ ucfirst($module) }}</strong>
@foreach($permissions as $permission)
<label>
<input
type="checkbox"
name="permissions[]"
value="{{ $module }}.{{ $permission }}"
{{ $employee->user->permissions->contains(fn($item) => $item->module === $module && $item->permission === $permission) ? 'checked' : '' }}
>
{{ ucfirst($permission) }}
</label>
@endforeach
</div>
@endforeach
</div>

<button type="submit">Save Permissions</button>
</form>
@endif
</div>
@empty
<div class="card">No employees found. Please add employees first.</div>
@endforelse

<div class="pagination">
{{ $employees->links() }}
</div>
</div>
</body>
</html>
