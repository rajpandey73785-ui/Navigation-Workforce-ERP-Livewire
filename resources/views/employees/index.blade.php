<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employees - {{ config('app.name') }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f1f5fb; color: #243b5a; }
        .wrap { max-width: 1050px; margin: 30px auto; background: #fff; padding: 24px; border-radius: 12px; }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .btn { display: inline-block; padding: 9px 14px; border-radius: 8px; text-decoration: none; background: #1769aa; color: #fff; border: 0; cursor: pointer; font-size: 14px; }
        .btn-muted { background: #e2e8f0; color: #1e293b; }
        .btn-danger { background: #dc2626; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .msg { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; }
        .actions { display: flex; gap: 8px; align-items: center; }
        form { margin: 0; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <div><h2 style="margin:0;">Employees</h2><small><a href="{{ route('dashboard') }}">&larr; Dashboard</a></small></div>
        <a href="{{ route('employees.create') }}" class="btn">+ Add Employee</a>
    </div>
    @if (session('status'))<div class="msg">{{ session('status') }}</div>@endif
    <table>
        <thead><tr><th>Name</th><th>Client</th><th>Role / Shift</th><th>Daily Rate</th><th>KYC</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td><strong>{{ $employee->name }}</strong><br><small>{{ $employee->phone ?? '-' }}</small></td>
                    <td>{{ $employee->client?->name ?? 'Unassigned' }}</td>
                    <td>{{ $employee->role_skill ?? '-' }} ({{ $employee->shift }})</td>
                    <td>INR {{ number_format((float) $employee->daily_rate, 0) }}</td>
                    <td>{{ $employee->kyc_verified ? 'Verified' : 'Pending' }}</td>
                    <td>{{ ucfirst($employee->status) }}</td>
                    <td class="actions">
                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-muted">Edit</a>
                        <form method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Delete employee?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No employees yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:14px;">{{ $employees->links() }}</div>
</div>
</body>
</html>