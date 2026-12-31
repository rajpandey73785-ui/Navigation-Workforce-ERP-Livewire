<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee - {{ config('app.name') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f1f5fb; color: #243b5a; }
        .wrap { max-width: 680px; margin: 30px auto; background: #fff; padding: 24px; border-radius: 12px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        label { display: block; font-size: 13px; margin-bottom: 4px; font-weight: bold; }
        input, select { width: 100%; padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
        .btn { margin-top: 16px; padding: 10px 16px; border-radius: 8px; border: 0; background: #1769aa; color: #fff; cursor: pointer; }
        .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 12px; }
    </style>
</head>
<body>
<div class="wrap">
    <h2 style="margin-top:0;">Add Employee</h2>
    <p><a href="{{ route('employees.index') }}">&larr; Back to Employees</a></p>
    @if ($errors->any())<div class="err"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('employees.store') }}">
        @csrf
        <div class="grid">
            <div><label>Full Name *</label><input name="name" value="{{ old('name') }}" required></div>
            <div><label>Phone</label><input name="phone" value="{{ old('phone') }}"></div>
            <div><label>City</label><input name="city" value="{{ old('city') }}"></div>
            <div><label>Role / Skill</label><input name="role_skill" value="{{ old('role_skill') }}"></div>
            <div><label>Assigned Client</label><select name="client_id"><option value="">Unassigned</option>@foreach ($clients as $client)<option value="{{ $client->id }}">{{ $client->name }}</option>@endforeach</select></div>
            <div><label>Shift *</label><select name="shift"><option value="Day">Day</option><option value="Night">Night</option><option value="Flexible">Flexible</option></select></div>
            <div><label>Daily Rate (INR) *</label><input type="number" step="0.01" min="0" name="daily_rate" value="{{ old('daily_rate', '600') }}" required></div>
            <div><label>Status *</label><select name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
        </div>
        <label style="margin-top:12px; display:flex; gap:8px; align-items:center; font-weight:normal;"><input type="checkbox" name="kyc_verified" value="1" style="width:auto;"> KYC Verified</label>
        <button type="submit" class="btn">Save Employee</button>
    </form>
</div>
</body>
</html>