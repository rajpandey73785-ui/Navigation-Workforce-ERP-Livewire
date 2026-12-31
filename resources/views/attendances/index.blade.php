<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management | Navigation ERP</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 25px;
            background: #f1f5fb;
            color: #243b5a;
            font-family: Arial, sans-serif;
        }
        .container { max-width: 1200px; margin: auto; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 25px;
        }
        h1 { margin: 0 0 8px; color: #142b4a; }
        .muted { color: #718096; font-size: 14px; }
        .back {
            background: #142b4a;
            color: white;
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
        }
        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 2px 12px #dce4ef;
        }
        .panel h2 { margin-top: 0; color: #1769aa; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5deea;
            border-radius: 7px;
            background: white;
            font-size: 14px;
        }
        textarea { resize: vertical; }
        .field-full { grid-column: 1 / -1; }
        button {
            background: #1976c9;
            color: white;
            border: 0;
            padding: 13px 25px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover { background: #125b9c; }
        .success {
            padding: 13px;
            margin-bottom: 18px;
            background: #e2f7e9;
            color: #18743b;
            border-radius: 7px;
        }
        .errors {
            background: #fde8e8;
            color: #a32626;
            padding: 13px 30px;
            border-radius: 7px;
            margin-bottom: 18px;
        }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }
        th, td {
            padding: 14px;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
            font-size: 13px;
        }
        th { background: #f4f7fb; color: #53677f; }
        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .Present { background: #dcf7e5; color: #18743b; }
        .Absent { background: #fde3e3; color: #a32626; }
        .Half-Day { background: #fff1d6; color: #966000; }
        .Leave { background: #e5eafa; color: #465caa; }
        .delete {
            background: #d94444;
            padding: 8px 12px;
        }
        .filter {
            display: flex;
            gap: 10px;
            align-items: end;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .filter div { min-width: 200px; }
        @media(max-width: 750px) {
            body { padding: 12px; }
            .form-grid { grid-template-columns: 1fr; }
            .field-full { grid-column: auto; }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Attendance Management</h1>
            <div class="muted">Daily employee attendance records</div>
        </div>
        <a class="back" href="{{ route('dashboard') }}">← Dashboard</a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="errors">
            <strong>Please correct these errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel">
        <h2>Mark Employee Attendance</h2>

        <form method="POST" action="{{ route('attendances.store') }}">
            @csrf

            <div class="form-grid">

                <div>
                    <label>Employee *</label>
                    <select name="employee_id" required>
                        <option value="">Select Employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}"
                                {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->employee_id }} - {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Attendance Date *</label>
                    <input type="date" name="attendance_date"
                        value="{{ old('attendance_date', date('Y-m-d')) }}" required>
                </div>

                <div>
                    <label>Attendance Status *</label>
                    <select name="status" required>
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                        <option value="Half Day">Half Day</option>
                        <option value="Leave">Leave</option>
                    </select>
                </div>

                <div>
                    <label>Check-in Time</label>
                    <input type="time" name="check_in" value="{{ old('check_in') }}">
                </div>

                <div>
                    <label>Check-out Time</label>
                    <input type="time" name="check_out" value="{{ old('check_out') }}">
                </div>

                <div class="field-full">
                    <label>Remarks</label>
                    <textarea name="remarks" rows="2"
                        placeholder="Optional remarks">{{ old('remarks') }}</textarea>
                </div>

                <div class="field-full">
                    <button type="submit">Save Attendance</button>
                </div>

            </div>
        </form>
    </div>

    <div class="panel">
        <h2>Attendance Records</h2>

        <form method="GET" action="{{ route('attendances.index') }}" class="filter">
            <div>
                <label>Filter by Date</label>
                <input type="date" name="date"
                    value="{{ request('date', date('Y-m-d')) }}">
            </div>
            <button type="submit">Search Records</button>
            <a href="{{ route('attendances.index') }}"
                style="padding:12px;color:#1976c9;text-decoration:none;">Today</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Employee Name</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->employee->employee_id ?? '-' }}</td>
                            <td>{{ $attendance->employee->name ?? 'Deleted Employee' }}</td>
                            <td>{{ $attendance->attendance_date }}</td>
                            <td>
                                <span class="status {{ str_replace(' ', '-', $attendance->status) }}">
                                    {{ $attendance->status }}
                                </span>
                            </td>
                            <td>{{ $attendance->check_in ?? '-' }}</td>
                            <td>{{ $attendance->check_out ?? '-' }}</td>
                            <td>{{ $attendance->remarks ?? '-' }}</td>
                            <td>
                                <form method="POST"
                                    action="{{ route('attendances.destroy', $attendance) }}"
                                    onsubmit="return confirm('Delete this attendance record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:25px;">
                                No attendance records found for this date.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
