<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Navigation Workforce ERP</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Inter,"Segoe UI",Arial,sans-serif;background:#f4f7fc;color:#24344d}
.sidebar{position:fixed;inset:0 auto 0 0;width:255px;background:#142b49;color:#fff;padding:25px 17px;overflow-y:auto;z-index:1000;pointer-events:auto}
.nav{position:relative;z-index:1001}
.nav a{pointer-events:auto;cursor:pointer}
.brand{display:flex;align-items:center;gap:12px;padding:0 9px 28px;border-bottom:1px solid #30445e}
.logo{width:43px;height:43px;border-radius:12px;background:linear-gradient(135deg,#31a8f5,#1766c0);display:grid;place-items:center;font-size:23px;font-weight:800}
.brand h2{font-size:17px;margin:0;letter-spacing:1px}
.brand small{font-size:10px;color:#9bb3d0;letter-spacing:2px}
.menu-title{font-size:10px;color:#829bb9;font-weight:700;letter-spacing:1.5px;margin:27px 12px 12px}
.nav a{display:flex;align-items:center;gap:13px;padding:12px 13px;margin:5px 0;color:#c3d1e2;text-decoration:none;border-radius:9px;font-size:13px;transition:.2s}
.nav a:hover,.nav a.active{background:#24517f;color:white}
.nav .ico{width:21px;text-align:center;font-size:17px}
.sidebar-bottom{margin-top:35px;padding:15px 12px;border-top:1px solid #30445e;color:#9bb3d0;font-size:11px;line-height:1.7}
.main{margin-left:255px;padding:25px 32px}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:27px;gap:15px}
.page-title h1{font-size:23px;margin:0 0 5px;color:#1b2d46}
.page-title p{font-size:12px;color:#8290a3;margin:0}
.top-actions{display:flex;align-items:center;gap:16px}
.search{background:white;border:1px solid #e4eaf2;border-radius:9px;padding:11px 14px;width:220px;color:#7e8ca0;font-size:12px}
.bell{background:white;border:1px solid #e4eaf2;border-radius:9px;padding:10px 13px;font-size:17px}
.profile{display:flex;align-items:center;gap:9px}
.avatar{width:37px;height:37px;background:#dcecff;color:#1766b7;border-radius:50%;display:grid;place-items:center;font-weight:800}
.profile strong{font-size:12px;display:block}
.profile small{font-size:10px;color:#8794a6}
.welcome{background:linear-gradient(110deg,#1768b7,#278edb);padding:27px 30px;border-radius:15px;color:white;display:flex;justify-content:space-between;align-items:center;overflow:hidden;position:relative}
.welcome h2{font-size:23px;margin:0 0 8px}
.welcome p{font-size:13px;margin:0;color:#e0f0ff}
.welcome .date{font-size:12px;background:#ffffff22;border:1px solid #ffffff40;padding:10px 14px;border-radius:9px}
.section-head{display:flex;justify-content:space-between;align-items:center;margin:27px 0 15px}
.section-head h2{font-size:16px;margin:0;color:#263b57}
.section-head span{font-size:11px;color:#8795a8}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.card{background:#fff;border:1px solid #e9eef5;border-radius:13px;padding:19px;box-shadow:0 3px 12px #1c385008}
.card-top{display:flex;justify-content:space-between;align-items:center}
.card-icon{width:40px;height:40px;border-radius:11px;display:grid;place-items:center;font-size:19px}
.blue{background:#e6f2ff}.green{background:#e5f8ef}.orange{background:#fff1df}.purple{background:#f1eaff}
.card-label{font-size:12px;color:#8290a3;margin-top:15px}
.card-value{font-size:27px;font-weight:750;color:#1d3451;margin-top:5px}
.card-note{font-size:10px;color:#95a1b1;margin-top:7px}
.lower{display:grid;grid-template-columns:1.4fr 1fr;gap:17px;margin-top:20px}
.panel{background:white;border:1px solid #e9eef5;border-radius:13px;padding:20px;min-width:0}
.panel h3{font-size:14px;margin:0;color:#263b57}
.panel-sub{font-size:11px;color:#94a0b0;margin-top:5px}
.chart{height:155px;display:flex;align-items:end;justify-content:space-around;gap:12px;padding:20px 5px 0;border-bottom:1px solid #e9eef5;margin-top:10px}
.bar-group{height:100%;display:flex;flex-direction:column;justify-content:end;align-items:center;gap:8px;flex:1}
.bar{width:70%;max-width:35px;background:linear-gradient(180deg,#42a5f5,#2175c7);border-radius:6px 6px 2px 2px}
.bar-group small{font-size:10px;color:#93a0b0}
.pay-row{display:flex;justify-content:space-between;align-items:center;padding:15px 0;border-bottom:1px solid #edf1f6;font-size:12px}
.pay-row:last-child{border:0}
.pay-row strong{color:#263b57}
.status{font-size:10px;color:#b7791f;background:#fff4dc;padding:5px 9px;border-radius:20px}
.quick{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:15px}
.quick a{display:flex;align-items:center;gap:10px;padding:14px;background:#f7faff;border:1px solid #e9eef5;border-radius:10px;text-decoration:none;color:#34506e;font-size:11px;font-weight:600}
.quick a span{font-size:18px}
.footer{text-align:center;font-size:10px;color:#9aa6b5;margin-top:28px;padding:10px}
@media(max-width:1100px){.stats{grid-template-columns:repeat(2,1fr)}.lower{grid-template-columns:1fr}}
@media(max-width:700px){.sidebar{position:relative;width:100%;height:auto}.brand{padding-bottom:15px}.nav{display:grid;grid-template-columns:repeat(2,1fr)}.menu-title,.sidebar-bottom{display:none}.main{margin:0;padding:18px}.topbar{align-items:flex-start}.search{display:none}.welcome{padding:22px}.welcome .date{display:none}.stats{grid-template-columns:repeat(2,1fr)}.quick{grid-template-columns:1fr}.profile small{display:none}}
</style>
</head>
<body>
<aside class="sidebar">
 <div class="brand"><div class="logo">N</div><div><h2>NAVIGATION</h2><small>WORKFORCE ERP</small></div></div>
 <div class="menu-title">MAIN MENU</div>
 <nav class="nav">
    <a class="active" href="/dashboard">
    <span class="ico">▦</span>Dashboard
  </a>

  <a href="{{ route('clients.index') }}">
    <span class="ico">▣</span>Client Management
  </a>

  <a href="{{ route('employees.index') }}">
    <span class="ico">♙</span>Employee Management
  </a>

  <a href="{{ route('attendances.index') }}">
    <span class="ico">▦</span>Attendance
  </a>

  <a href="{{ route('attendances.summary') }}">
    <span class="ico">▤</span>Monthly Attendance Summary
  </a>

 <a href="{{ route('payrolls.index') }}">

    <span class="ico">₹</span>Payroll

</a>

  <a href="{{ route('offer-letters.index') }}">
    <span class="ico">✉</span>Offer Letters
  </a>

  <a href="#">
    <span class="ico">▤</span>Billing &amp; Invoicing
  </a>

  <a href="#">
    <span class="ico">✓</span>Compliance
  </a>

  <a href="#">
    <span class="ico">▥</span>Reports
  </a>

  <a href="#">
    <span class="ico">⚙</span>Settings
  </a>
 </nav>
 <div class="sidebar-bottom">NAVIGATION STAFFING SOLUTION PRIVATE LIMITED<br>Workforce Management System<br>Version 1.0</div>
</aside>
<main class="main">
 <header class="topbar">
  <div class="page-title"><h1>Dashboard</h1><p>Welcome to your workforce management overview</p></div>
  <div class="top-actions">
   <div class="search">⌕ &nbsp; Search anything...</div>
   <div class="bell">♧</div>
   <div class="profile"><div class="avatar">A</div><div><strong>Administrator</strong><small>Super Admin</small></div></div>
  </div>
 </header>
 <section class="welcome">
  <div><h2>Welcome to Navigation ERP 👋</h2><p>Manage your employees, clients, attendance and payroll in one place.</p></div>
  <div class="date">✦ &nbsp; Workforce Control Center</div>
 </section>
 <div class="section-head"><h2>Workforce Overview</h2><span>Live business summary</span></div>
 <section class="stats">
 <div class="card"><div class="card-top"><span class="card-icon blue">♙</span><span>↗</span></div><div class="card-label">Total Employees</div><div class="card-value">{{ $totalEmployees }}</div><div class="card-note">Registered workforce</div></div>
 <div class="card">
    <div class="card-top">
        <span class="card-icon green">▣</span>
        <span>↗</span>
    </div>
    <div class="card-label">Active Clients</div>
    <div class="card-value">{{ $totalClients }}</div>
    <div class="card-note">Currently active clients</div>
</div>
  <div class="card"><div class="card-top"><span class="card-icon orange">▦</span><span>•</span></div><div class="card-label">Today's Attendance</div><div class="card-value">{{ $todayAttendance }}</div><div class="card-note">Attendance entries today</div></div>
  <div class="card"><div class="card-top"><span class="card-icon purple">₹</span><span>•</span></div><div class="card-label">Pending Payroll</div><div class="card-value">0</div><div class="card-note">Payroll records to process</div></div>
 </section>
 <section class="lower">
  <div class="panel">
   <h3>Attendance Overview</h3><div class="panel-sub">Weekly attendance snapshot · Sample display</div>
   <div class="chart">
    <div class="bar-group"><div class="bar" style="height:45%"></div><small>Mon</small></div>
    <div class="bar-group"><div class="bar" style="height:68%"></div><small>Tue</small></div>
    <div class="bar-group"><div class="bar" style="height:55%"></div><small>Wed</small></div>
    <div class="bar-group"><div class="bar" style="height:82%"></div><small>Thu</small></div>
    <div class="bar-group"><div class="bar" style="height:72%"></div><small>Fri</small></div>
    <div class="bar-group"><div class="bar" style="height:35%"></div><small>Sat</small></div>
    <div class="bar-group"><div class="bar" style="height:18%"></div><small>Sun</small></div>
   </div>
  </div>
  <div class="panel">
   <h3>Payroll Summary</h3><div class="panel-sub">Payroll processing status</div>
   <div class="pay-row"><span>Current payroll</span><strong>Not started</strong></div>
   <div class="pay-row"><span>Pending approvals</span><strong>0</strong></div>
   <div class="pay-row"><span>Payment status</span><span class="status">Awaiting data</span></div>
   <div class="pay-row"><span>Payroll records</span><strong>0</strong></div>
  </div>
 </section>
 <div class="section-head"><h2>Quick Access</h2><span>Frequently used modules</span></div>
 <section class="quick">
  <a href="{{ route('employees.index') }}"><span>＋</span>Add Employee</a>
<a href="{{ route('clients.index') }}"><span>▣</span>Add New Client</a>
<a href="{{ route('attendances.index') }}"><span>▦</span>Mark Attendance</a>
 </section>
 <div class="footer">© 2026 Navigation Staffing Solution Private Limited · All Rights Reserved</div>
</main>
</body>
</html>