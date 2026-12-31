<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monthly Attendance Summary</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:25px;background:#f4f7fc;font-family:Arial,sans-serif;color:#24344d}
.container{max-width:1200px;margin:auto}
.header{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}
h1{font-size:24px;margin:0 0 8px}
p{color:#8491a3;font-size:13px}
a,button{background:#1768b7;color:white;padding:10px 15px;border:0;border-radius:7px;text-decoration:none;cursor:pointer}
.filter,.panel{background:white;padding:20px;border-radius:12px;margin-top:20px;border:1px solid #e5ebf3}
select{padding:10px;border:1px solid #dce3ed;border-radius:7px;margin-right:8px}
table{width:100%;border-collapse:collapse;margin-top:15px;background:white}
th,td{padding:13px 10px;text-align:left;border-bottom:1px solid #edf1f6;font-size:13px}
th{background:#edf4fc;color:#34506e}
.empty{text-align:center;padding:25px;color:#8491a3}
@media(max-width:700px){body{padding:12px}.panel{overflow-x:auto}table{min-width:750px}}
</style>
</head>
<body>
<div class="container">
 <div class="header">
  <div>
   <h1>Monthly Attendance Summary</h1>
   <p>Employee-wise monthly attendance report</p>
  </div>
  <a href="{{ route('dashboard') }}">Back to Dashboard</a>
 </div>

 <div class="filter">
  <form method="GET" action="{{ route('attendances.summary') }}">
   <label>Month:</label>
   <select name="month">
    @for($m = 1; $m <= 12; $m++)
     <option value="{{ $m }}" {{ (int)$month === $m ? 'selected' : '' }}>
      {{ date('F', mktime(0, 0, 0, $m, 1)) }}
     </option>
    @endfor
   </select>

   <label>Year:</label>
   <select name="year">
    @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
     <option value="{{ $y }}" {{ (int)$year === $y ? 'selected' : '' }}>{{ $y }}</option>
    @endfor
   </select>

   <button type="submit">Show Summary</button>
  </form>
 </div>

 <div class="panel">
  <h3>Attendance Report</h3>
  <table>
   <thead>
    <tr>
     <th>Employee ID</th>
     <th>Employee Name</th>
     <th>Present</th>
     <th>Absent</th>
     <th>Half Day</th>
     <th>Leave</th>
     <th>Total Entries</th>
    </tr>
   </thead>
   <tbody>
    @forelse($attendances as $employeeAttendances)
     @php
      $employee = $employeeAttendances->first()->employee;
      $present = $employeeAttendances->where('status', 'Present')->count();
      $absent = $employeeAttendances->where('status', 'Absent')->count();
      $halfDay = $employeeAttendances->where('status', 'Half Day')->count();
      $leave = $employeeAttendances->where('status', 'Leave')->count();
     @endphp
     <tr>
      <td>{{ $employee->employee_id ?? '-' }}</td>
      <td>{{ $employee->name ?? 'Unknown' }}</td>
      <td>{{ $present }}</td>
      <td>{{ $absent }}</td>
      <td>{{ $halfDay }}</td>
      <td>{{ $leave }}</td>
      <td>{{ $employeeAttendances->count() }}</td>
     </tr>
    @empty
     <tr>
      <td colspan="7" class="empty">No attendance records found for this month.</td>
     </tr>
    @endforelse
   </tbody>
  </table>
 </div>
</div>
</body>
</html>
