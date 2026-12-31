<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Offer Letter Preview | Navigation ERP</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f3f6fc;color:#1e293b;font-family:Arial,sans-serif}
.header{background:#102442;color:white;padding:22px 30px}
.header h2{margin:0 0 6px}
.header p{margin:0;color:#cbd5e1}
.container{max-width:1150px;margin:auto;padding:28px}
.card{background:white;padding:24px;border-radius:12px;margin-bottom:22px;box-shadow:0 3px 15px #0000000b}
h2{color:#102442;margin-top:0}
.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
.item label{display:block;color:#64748b;font-size:12px;margin-bottom:6px}
.item strong{font-size:14px;overflow-wrap:anywhere}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:12px;border-bottom:1px solid #e8edf4;font-size:13px}
th{background:#f4f7fb}
.btn,button{display:inline-block;background:#1765d1;color:white;padding:11px 17px;border:0;border-radius:7px;text-decoration:none;font-weight:bold;cursor:pointer}
.secondary{background:#475569}
input,select{padding:10px;border:1px solid #d5dce7;border-radius:7px;font-size:14px}
.success{background:#dcfce7;color:#166534;padding:13px;border-radius:7px;margin-bottom:16px}
.errors{background:#fee2e2;color:#991b1b;padding:13px;border-radius:7px;margin-bottom:16px}
.badge{display:inline-block;padding:6px 11px;border-radius:20px;background:#e2e8f0;font-size:12px;font-weight:bold}
.muted{color:#64748b;font-size:13px}
.actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
@media(max-width:750px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.container{padding:14px}}
@media(max-width:500px){.grid{grid-template-columns:1fr}.header{padding:18px}}
</style>
</head>
<body>

<div class="header">
    <h2>NAVIGATION | WORKFORCE ERP</h2>
    <p>Offer Letter Preview & Appointment Details</p>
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

    <div class="actions" style="margin-bottom:20px">
        <a href="{{ route('offer-letters.index') }}" class="btn secondary">Back to Register</a>
        <a href="{{ route('offer-letters.download', $offerLetter) }}" class="btn">Generate / Download 7-Page PDF</a>
        <span class="badge">{{ $offerLetter->status }}</span>
    </div>

    <div class="card">
        <h2>Offer Letter Information</h2>
        <p class="muted">Letter Number: <strong>{{ $offerLetter->letter_number }}</strong></p>

        <div class="grid">
            <div class="item">
                <label>Letter Number</label>
                <strong>{{ $offerLetter->letter_number }}</strong>
            </div>
            <div class="item">
                <label>Letter Date</label>
                <strong>{{ $offerLetter->letter_date?->format('d-m-Y') ?? '—' }}</strong>
            </div>
            <div class="item">
                <label>Current Status</label>
                <strong>{{ $offerLetter->status }}</strong>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Employee Details</h2>
        <div class="grid">
            <div class="item">
                <label>Employee Name</label>
                <strong>{{ $offerLetter->employee?->name ?? 'N/A' }}</strong>
            </div>
            <div class="item">
                <label>Employee ID</label>
                <strong>{{ $offerLetter->employee?->employee_id ?? '—' }}</strong>
            </div>
            <div class="item">
                <label>Email</label>
                <strong>{{ $offerLetter->employee?->email ?? '—' }}</strong>
            </div>
            <div class="item">
                <label>Mobile</label>
                <strong>{{ $offerLetter->employee?->mobile ?? '—' }}</strong>
            </div>
            <div class="item">
                <label>Designation</label>
                <strong>{{ $offerLetter->designation ?? $offerLetter->employee?->designation ?? '—' }}</strong>
            </div>
            <div class="item">
                <label>Department</label>
                <strong>{{ $offerLetter->department ?? $offerLetter->employee?->department ?? '—' }}</strong>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Client & Deployment Details</h2>
        <div class="grid">
            <div class="item">
                <label>Client Company</label>
                <strong>{{ $offerLetter->client?->company_name ?? 'Not assigned' }}</strong>
            </div>
            <div class="item">
                <label>Work Site</label>
                <strong>{{ $offerLetter->site_name ?? $offerLetter->employee?->site_name ?? '—' }}</strong>
            </div>
            <div class="item">
                <label>Joining Date</label>
                <strong>{{ $offerLetter->joining_date?->format('d-m-Y') ?? '—' }}</strong>
            </div>
            <div class="item">
                <label>Contract Start</label>
                <strong>{{ $offerLetter->contract_start_date?->format('d-m-Y') ?? '—' }}</strong>
            </div>
            <div class="item">
                <label>Contract End</label>
                <strong>{{ $offerLetter->contract_end_date?->format('d-m-Y') ?? '—' }}</strong>
            </div>
            <div class="item">
                <label>Probation</label>
                <strong>{{ $offerLetter->probation_months }} months</strong>
            </div>
            <div class="item">
                <label>Notice Period</label>
                <strong>{{ $offerLetter->notice_period_days }} days</strong>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Salary Annexure / Reference</h2>

        @if($offerLetter->salaryStructure)
            @php($salary = $offerLetter->salaryStructure)

            <div class="grid" style="margin-bottom:20px">
                <div class="item">
                    <label>Effective From</label>
                    <strong>{{ $salary->effective_from?->format('d-m-Y') ?? '—' }}</strong>
                </div>
                <div class="item">
                    <label>Monthly Gross</label>
                    <strong>₹{{ number_format((float)$salary->gross_salary, 2) }}</strong>
                </div>
                <div class="item">
                    <label>Monthly Net</label>
                    <strong>₹{{ number_format((float)$salary->net_salary, 2) }}</strong>
                </div>
                <div class="item">
                    <label>Monthly CTC</label>
                    <strong>₹{{ number_format((float)$salary->monthly_ctc, 2) }}</strong>
                </div>
                <div class="item">
                    <label>Annual CTC</label>
                    <strong>₹{{ number_format((float)$salary->annual_ctc, 2) }}</strong>
                </div>
            </div>

            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>Salary Component</th>
                            <th>Monthly Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                            'Basic Salary' => 'basic_salary',
                            'HRA' => 'hra',
                            'Special Allowance' => 'special_allowance',
                            'Conveyance' => 'conveyance',
                            'Other Allowance' => 'other_allowance',
                            'Bonus' => 'bonus',
                            'Employee PF' => 'employee_pf',
                            'Employee ESI' => 'employee_esi',
                            'Other Deduction' => 'other_deduction',
                            'Employer PF' => 'employer_pf',
                            'Employer ESI' => 'employer_esi',
                        ] as $component => $field)
                            <tr>
                                <td>{{ $component }}</td>
                                <td>₹{{ number_format((float)($salary->$field ?? 0), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="muted">No salary structure is linked to this offer letter yet.</p>
        @endif

        @if($offerLetter->salary_reference_path)
            <p style="margin-top:18px">
                <a class="btn" href="{{ route('offer-letters.reference', $offerLetter) }}">Download Salary Reference</a>
            </p>
        @endif
    </div>

    <div class="card">
        <h2>Terms & Conditions</h2>
        <p style="white-space:pre-line">{{ $offerLetter->special_terms ?: 'No additional terms have been entered.' }}</p>

        @if($offerLetter->remarks)
            <h3>Internal Remarks</h3>
            <p class="muted" style="white-space:pre-line">{{ $offerLetter->remarks }}</p>
        @endif
    </div>

    <div class="card">
        <h2>Update Offer Letter Status</h2>

        <form action="{{ route('offer-letters.status', $offerLetter) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="actions">
                <div>
                    <label for="status">Status</label><br>
                    <select name="status" id="status" required>
                        @foreach(['Generated', 'Sent', 'Joined', 'Cancelled'] as $status)
                            <option value="{{ $status }}" @selected($offerLetter->status === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="sent_at">Sent Date</label><br>
                    <input type="date" name="sent_at" id="sent_at"
                        value="{{ $offerLetter->sent_at?->format('Y-m-d') }}">
                </div>

                <div>
                    <label for="joined_at">Joined Date</label><br>
                    <input type="date" name="joined_at" id="joined_at"
                        value="{{ $offerLetter->joined_at?->format('Y-m-d') }}">
                </div>

                <div style="align-self:end">
                    <button type="submit">Update Status</button>
                </div>
            </div>
        </form>
    </div>

</div>
</body>
</html>
