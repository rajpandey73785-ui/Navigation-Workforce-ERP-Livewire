
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payroll - Navigation Workforce ERP</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #24344d;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
        }

        h2 { margin-top: 0; color: #173b70; }

        .info {
            background: #eef4ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 22px;
            line-height: 1.8;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd5e2;
            border-radius: 7px;
            font-size: 15px;
        }

        .field { margin-bottom: 18px; }

        button, .back {
            display: inline-block;
            padding: 12px 20px;
            border: 0;
            border-radius: 7px;
            background: #1763c6;
            color: white;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: #64748b;
            margin-left: 8px;
        }

        .error {
            color: #dc2626;
            margin-bottom: 15px;
        }

        @media(max-width:600px) {
            body { padding: 12px; }
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
<div class="container">

    <h2>Edit Payroll</h2>

    <div class="info">
        <strong>Employee:</strong> {{ $payroll->employee->name ?? 'N/A' }}<br>
        <strong>Employee ID:</strong> {{ $payroll->employee->employee_id ?? 'N/A' }}<br>
        <strong>Month:</strong> {{ $payroll->month }}/{{ $payroll->year }}<br>
        <strong>Basic Salary:</strong> ₹{{ number_format($payroll->basic_salary, 2) }}<br>
        <strong>Payable Days:</strong> {{ $payroll->payable_days }} / {{ $payroll->total_days }}
    </div>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('payrolls.update', $payroll->id) }}">
        @csrf
        @method('PUT')

        <div class="grid">
            <div class="field">
                <label>Allowances (₹)</label>
                <input type="number" step="0.01" min="0" name="allowances"
                    value="{{ old('allowances', $payroll->allowances) }}">
            </div>

            <div class="field">
                <label>Bonus (₹)</label>
                <input type="number" step="0.01" min="0" name="bonus"
                    value="{{ old('bonus', $payroll->bonus) }}">
            </div>

            <div class="field">
                <label>PF Deduction (₹)</label>
                <input type="number" step="0.01" min="0" name="pf_deduction"
                    value="{{ old('pf_deduction', $payroll->pf_deduction) }}">
            </div>

            <div class="field">
                <label>ESI Deduction (₹)</label>
                <input type="number" step="0.01" min="0" name="esi_deduction"
                    value="{{ old('esi_deduction', $payroll->esi_deduction) }}">
            </div>

            <div class="field">
                <label>Other Deduction (₹)</label>
                <input type="number" step="0.01" min="0" name="other_deduction"
                    value="{{ old('other_deduction', $payroll->other_deduction) }}">
            </div>
        </div>

        <button type="submit">Update Payroll</button>

        <a class="back" href="{{ route('payrolls.index', [
            'month' => $payroll->month,
            'year' => $payroll->year
        ]) }}">Back</a>
    </form>

</div>
</body>
</html>
