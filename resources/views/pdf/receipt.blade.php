<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $receipt->receipt_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #1e2430; margin: 0; }
        .container { padding: 40px; }
        table { border-collapse: collapse; width: 100%; }
        .muted { color: #6b7385; }
        .text-end { text-align: right; }
        .doc-title { font-size: 22px; font-weight: bold; color: #4f46e5; }
        .section-title { font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; color: #8a92a6; font-weight: bold; margin-bottom: 4px; }
        .amount-box { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 20px; text-align: center; margin: 24px 0; }
        .amount-box .amount { font-size: 28px; font-weight: bold; color: #16a34a; }
        .details-table td { padding: 6px 0; font-size: 11px; border-bottom: 1px solid #eef0f5; }
        .signature-img { height: 45px; }
    </style>
</head>
<body>
    <div class="container">
        <table>
            <tr>
                <td style="width:60%;">
                    @if ($receipt->company->logo)
                        <img src="{{ Storage::disk('local')->path($receipt->company->logo) }}" style="height:42px;"><br>
                    @else
                        <div style="font-size:18px;font-weight:bold;color:#4f46e5;">{{ $receipt->company->name }}</div>
                    @endif
                    <div class="muted" style="margin-top:6px;font-size:10px;">{{ $receipt->company->address }}</div>
                    <div class="muted" style="font-size:10px;">{{ $receipt->company->email }} @if($receipt->company->phone) &middot; {{ $receipt->company->phone }} @endif</div>
                </td>
                <td style="width:40%;" class="text-end">
                    <div class="doc-title">RECEIPT</div>
                    <div class="muted" style="margin-top:4px;">{{ $receipt->receipt_number }}</div>
                    <div class="muted" style="font-size:10px;">{{ $receipt->issued_date->format('d M Y') }}</div>
                </td>
            </tr>
        </table>

        <div class="amount-box">
            <div class="muted" style="font-size:11px;margin-bottom:4px;">Amount Received</div>
            <div class="amount">₹{{ number_format($receipt->payment->amount, 2) }}</div>
        </div>

        <table class="details-table">
            <tr><td class="muted">Received From</td><td class="text-end" style="font-weight:bold;">{{ $receipt->customer->name }}</td></tr>
            <tr><td class="muted">Against Invoice</td><td class="text-end">{{ $receipt->invoice->invoice_number }}</td></tr>
            <tr><td class="muted">Payment Date</td><td class="text-end">{{ $receipt->payment->payment_date->format('d M Y') }}</td></tr>
            <tr><td class="muted">Payment Method</td><td class="text-end" style="text-transform:capitalize;">{{ str_replace('_', ' ', $receipt->payment->payment_method) }}</td></tr>
            @if ($receipt->payment->transaction_id)
                <tr><td class="muted">Transaction ID</td><td class="text-end">{{ $receipt->payment->transaction_id }}</td></tr>
            @endif
            <tr><td class="muted">Invoice Total</td><td class="text-end">₹{{ number_format($receipt->invoice->grand_total, 2) }}</td></tr>
            <tr><td class="muted">Balance Remaining</td><td class="text-end" style="font-weight:bold;">₹{{ number_format($receipt->invoice->balanceDue(), 2) }}</td></tr>
        </table>

        @if ($receipt->company->signature)
            <div style="text-align:right;margin-top:30px;">
                <img src="{{ Storage::disk('local')->path($receipt->company->signature) }}" class="signature-img"><br>
                <div class="muted" style="font-size:10px;">{{ $receipt->company->authorized_person }}</div>
            </div>
        @endif
    </div>
</body>
</html>
