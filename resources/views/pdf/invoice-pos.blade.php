<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; }
        html { margin: 0; }
        body { font-family: 'DejaVu Sans Mono', monospace; font-size: 10px; color: #000; margin: 0; }
        .container { padding: 10px 12px; }
        table { border-collapse: collapse; width: 100%; }
        .center { text-align: center; }
        .text-end { text-align: right; }
        .muted { color: #444; }
        .bold { font-weight: bold; }
        .shop-name { font-size: 14px; font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 6px 0; }
        .items-table { table-layout: fixed; }
        .items-table td, .items-table th { padding: 2px 0; font-size: 9.5px; vertical-align: top; word-wrap: break-word; }
        .totals-table td { padding: 1px 0; font-size: 10px; }
        .grand-total td { font-size: 12px; font-weight: bold; border-top: 1px dashed #000; padding-top: 4px; }
        .footer { margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="center">
            <div class="shop-name">{{ $invoice->company->name }}</div>
            @if ($invoice->company->address)<div>{{ $invoice->company->address }}</div>@endif
            <div class="muted">{{ $invoice->company->city }} {{ $invoice->company->state }} {{ $invoice->company->pincode }}</div>
            @if ($invoice->company->phone)<div>Ph: {{ $invoice->company->phone }}</div>@endif
            @if ($invoice->company->gstin)<div>GSTIN: {{ $invoice->company->gstin }}</div>@endif
        </div>

        <div class="divider"></div>

        <table>
            <tr><td>Invoice #</td><td class="text-end bold">{{ $invoice->invoice_number }}</td></tr>
            <tr><td>Date</td><td class="text-end">{{ $invoice->invoice_date->format('d/m/Y H:i') }}</td></tr>
            <tr><td>Customer</td><td class="text-end">{{ $invoice->customer->name }}</td></tr>
            @if ($invoice->customer->phone)
                <tr><td>Phone</td><td class="text-end">{{ $invoice->customer->phone }}</td></tr>
            @endif
        </table>

        <div class="divider"></div>

        <table class="items-table">
            <colgroup>
                <col style="width:46%;">
                <col style="width:14%;">
                <col style="width:20%;">
                <col style="width:20%;">
            </colgroup>
            <thead>
                <tr>
                    <th style="text-align:left;">Item</th>
                    <th style="text-align:right;">Qty</th>
                    <th style="text-align:right;">Price</th>
                    <th style="text-align:right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->items as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td class="text-end">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }}</td>
                        <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-end bold">{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <table class="totals-table">
            <tr><td>Subtotal</td><td class="text-end">₹{{ number_format($invoice->subtotal, 2) }}</td></tr>
            @if ($invoice->discount_amount > 0)
                <tr><td>Discount</td><td class="text-end">- ₹{{ number_format($invoice->discount_amount, 2) }}</td></tr>
            @endif
            @if ($invoice->tax_total > 0)
                <tr><td>Tax</td><td class="text-end">₹{{ number_format($invoice->tax_total, 2) }}</td></tr>
            @endif
            @if ($invoice->shipping > 0)
                <tr><td>Shipping</td><td class="text-end">₹{{ number_format($invoice->shipping, 2) }}</td></tr>
            @endif
            <tr class="grand-total"><td>Grand Total</td><td class="text-end">₹{{ number_format($invoice->grand_total, 2) }}</td></tr>
            <tr><td>Paid</td><td class="text-end">₹{{ number_format($invoice->paid_amount, 2) }}</td></tr>
            @if ($invoice->balanceDue() > 0)
                <tr><td class="bold">Balance Due</td><td class="text-end bold">₹{{ number_format($invoice->balanceDue(), 2) }}</td></tr>
            @endif
            @if ($invoice->payments->isNotEmpty())
                <tr><td>Payment Mode</td><td class="text-end">{{ ucwords(str_replace('_', ' ', $invoice->payments->last()->payment_method)) }}</td></tr>
            @endif
        </table>

        @if ($invoice->terms->isNotEmpty())
            <div class="divider"></div>
            <div class="bold">Terms &amp; Conditions</div>
            @foreach ($invoice->terms as $term)
                <div>- {{ $term->title }}</div>
            @endforeach
        @endif

        <div class="divider"></div>

        <div class="center footer">Thank you for your business!</div>
    </div>
</body>
</html>
