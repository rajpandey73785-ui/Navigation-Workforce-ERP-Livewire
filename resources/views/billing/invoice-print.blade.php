<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tax Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; color: #18181b; margin: 0; padding: 32px; background: #fff; }
        .sheet { max-width: 820px; margin: 0 auto; border: 1px solid #e4e4e7; border-radius: 12px; padding: 32px; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #e4e4e7; padding-bottom: 20px; }
        .brand { font-size: 20px; font-weight: 700; }
        .muted { color: #71717a; font-size: 13px; }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin: 24px 0; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
        th, td { padding: 12px; border-bottom: 1px solid #e4e4e7; text-align: left; }
        th { background: #fafafa; font-size: 12px; text-transform: uppercase; color: #52525b; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .totals { width: 340px; margin-left: auto; margin-top: 20px; font-size: 14px; }
        .totals td { padding: 6px 0; border: none; }
        .grand { font-size: 16px; font-weight: 700; border-top: 2px solid #18181b !important; padding-top: 10px !important; }
        .actions { max-width: 820px; margin: 0 auto 16px; display: flex; justify-content: space-between; align-items: center; }
        .btn { background: #4f46e5; color: #fff; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 14px; }
        @media print { .actions { display: none; } body { padding: 0; } .sheet { border: none; padding: 0; } }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('billing.console') }}" class="muted" style="text-decoration:none;">&larr; Back to Billing Console</a>
        <button type="button" class="btn" onclick="window.print()">Print / Save PDF</button>
    </div>

    <div class="sheet">
        <div class="top">
            <div>
                <div class="brand">{{ $invoice->company->name ?? 'Navigation Staffing Solution Private Limited' }}</div>
                <div class="muted">Tax Invoice &bull; Place of Supply: {{ $invoice->place_of_supply_state ?? 'MH' }}</div>
            </div>
            <div style="text-align:right;">
                <div style="font-weight:700; font-size:16px;">{{ $invoice->invoice_number }}</div>
                <div class="muted">Date: {{ optional($invoice->invoice_date)->format('d M Y') }}</div>
                <div class="muted">Due: {{ optional($invoice->due_date)->format('d M Y') }}</div>
            </div>
        </div>

        <div class="meta">
            <div>
                <div class="muted" style="font-weight:600; text-transform:uppercase; font-size:11px;">Billed To</div>
                <div style="font-weight:600; margin-top:4px;">{{ $invoice->contract->client->name ?? 'Client' }}</div>
                <div class="muted">Contract: {{ $invoice->contract->contract_code ?? '-' }}</div>
                @if (!empty($invoice->contract->po_number))
                    <div class="muted">PO #: {{ $invoice->contract->po_number }}</div>
                @endif
                @if (!empty($invoice->contract->gstin))
                    <div class="muted">GSTIN: {{ $invoice->contract->gstin }}</div>
                @endif
            </div>
            <div style="text-align:right;">
                <div class="muted" style="font-weight:600; text-transform:uppercase; font-size:11px;">Billing Reference</div>
                <div class="muted" style="margin-top:4px;">Batch: {{ $invoice->batch->batch_code ?? 'Manual' }}</div>
                <div class="muted">Status: {{ strtoupper($invoice->status) }}</div>
                <div class="muted">Tax Type: {{ $invoice->is_igst ? 'IGST (Inter-State)' : 'CGST + SGST (Intra-State)' }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="num">Amount (INR)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Staffing Payout Base ({{ $invoice->batch ? optional($invoice->batch->period_start)->format('d M Y') . ' - ' . optional($invoice->batch->period_end)->format('d M Y') : 'Service Period' }})</td>
                    <td class="num">{{ number_format((float) $invoice->base_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>Service Markup / Management Fee</td>
                    <td class="num">{{ number_format((float) $invoice->markup_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <table class="totals">
            <tr>
                <td class="muted">Taxable Value</td>
                <td class="num">{{ number_format((float) $invoice->taxable_amount, 2) }}</td>
            </tr>
            @if ($invoice->is_igst)
                <tr>
                    <td class="muted">IGST</td>
                    <td class="num">{{ number_format((float) $invoice->igst_amount, 2) }}</td>
                </tr>
            @else
                <tr>
                    <td class="muted">CGST</td>
                    <td class="num">{{ number_format((float) $invoice->cgst_amount, 2) }}</td>
                </tr>
                <tr>
                    <td class="muted">SGST</td>
                    <td class="num">{{ number_format((float) $invoice->sgst_amount, 2) }}</td>
                </tr>
            @endif
            <tr>
                <td class="grand">Total Payable</td>
                <td class="num grand">INR {{ number_format((float) $invoice->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td class="muted">Paid Amount</td>
                <td class="num">INR {{ number_format((float) $invoice->paid_amount, 2) }}</td>
            </tr>
        </table>
    </div>
</body>
</html>