<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        @php
            $primary = '#2952c8';
            $primaryRgb = '41,82,200';
            $statusColors = [
                'draft' => '#6b7385', 'sent' => '#0ea5e9', 'partially_paid' => '#d97706',
                'paid' => '#16a34a', 'overdue' => '#dc2626', 'cancelled' => '#1f2430',
            ];
            $statusColor = $statusColors[$invoice->displayStatus()] ?? '#6b7385';
        @endphp
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e2430; margin: 0; }
        .page-frame { position: relative; overflow: hidden; border: 1.5px solid {{ $primary }}; border-left-width: 6px; border-radius: 10px; padding: 26px 30px; }
        .corner-fold { position: absolute; top: -2px; right: -2px; width: 0; height: 0; border-style: solid; border-width: 0 64px 64px 0; border-color: transparent rgba({{ $primaryRgb }},0.16) transparent transparent; }
        .corner-fold-inner { position: absolute; top: 10px; right: -2px; width: 0; height: 0; border-style: solid; border-width: 0 36px 36px 0; border-color: transparent rgba({{ $primaryRgb }},0.22) transparent transparent; }
        .header-band { position: relative; overflow: hidden; background: rgba({{ $primaryRgb }},0.05); border-radius: 8px; padding: 14px 16px; }
        .deco-circle { position: absolute; border-radius: 50%; background: rgba({{ $primaryRgb }},0.14); }
        .deco-circle-1 { width: 150px; height: 150px; top: -90px; right: -50px; }
        .deco-circle-2 { width: 90px; height: 90px; bottom: -55px; right: 100px; background: rgba({{ $primaryRgb }},0.10); }
        .dot { display: inline-block; width: 6px; height: 6px; background: {{ $primary }}; margin-right: 5px; vertical-align: middle; }
        table { border-collapse: collapse; width: 100%; }
        .muted { color: #6b7385; }
        .small { font-size: 10px; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .brand-mark { width: 40px; height: 40px; background: {{ $primary }}; border-radius: 9px; color: #fff; font-size: 20px; font-weight: bold; text-align: center; }
        .company-name { font-size: 18px; font-weight: bold; color: #1e2430; }
        .doc-title { font-size: 26px; font-weight: bold; color: {{ $primary }}; letter-spacing: 1px; }
        .rule { border: none; border-top: 2px solid {{ $primary }}; margin: 16px 0; }
        .rule-thin { border: none; border-top: 1px solid #dde3f0; margin: 20px 0; }
        .section-title { font-size: 10px; text-transform: uppercase; letter-spacing: 0.6px; color: {{ $primary }}; font-weight: bold; margin-bottom: 6px; }
        .bill-from-table td { vertical-align: top; padding: 0 14px; }
        .bill-from-table td.divider { border-left: 1px solid #e4e8f2; width: 1px; padding: 0; }
        .items-table thead th { background: {{ $primary }}; color: #fff; font-size: 9.5px; text-transform: uppercase; letter-spacing: 0.4px; padding: 10px 8px; text-align: left; }
        .items-table tbody td { padding: 9px 8px; border-bottom: 1px solid #eef0f5; font-size: 10.5px; }
        .items-table tbody tr:nth-child(even) td { background: #f8fafc; }
        .info-box { border: 1px solid #e4e8f2; border-radius: 8px; padding: 12px 14px; margin-bottom: 12px; }
        .info-box .box-title { font-size: 10px; font-weight: bold; color: {{ $primary }}; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 4px; }
        .summary-table td { padding: 5px 0; font-size: 10.5px; }
        .grand-total-bar { position: relative; overflow: hidden; background: {{ $primary }}; color: #fff; border-radius: 6px; padding: 10px 14px; margin-top: 6px; }
        .grand-total-bar table td { color: #fff; font-size: 13px; font-weight: bold; padding: 0; }
        .total-deco { position: absolute; width: 70px; height: 70px; border-radius: 50%; background: rgba(255,255,255,0.14); top: -35px; left: -20px; }
        .total-deco-2 { position: absolute; width: 34px; height: 34px; border-radius: 50%; background: rgba(255,255,255,0.10); bottom: -18px; left: 40px; }
        .words-box { background: #eef2fc; border-radius: 6px; padding: 10px 14px; margin-top: 12px; }
        .words-box .box-title { font-size: 9px; font-weight: bold; color: {{ $primary }}; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 3px; }
        .balance-due { background: #fef2f2; border-radius: 8px; padding: 10px 14px; margin-top: 10px; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 9px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.4px; background: {{ $statusColor }}; color: #fff; }
        .footer-table td { vertical-align: top; padding-right: 14px; }
        .signature-img { height: 40px; }
        .thank-you { font-size: 13px; font-style: italic; color: {{ $primary }}; }
    </style>
</head>
<body>
    <div class="page-frame">
        <div class="corner-fold"></div>
        <div class="corner-fold-inner"></div>

        <div class="header-band">
            <div class="deco-circle deco-circle-1"></div>
            <div class="deco-circle deco-circle-2"></div>
            <table>
                <tr>
                    <td style="width:55%;">
                        <table style="width:auto;">
                            <tr>
                                @if ($invoice->company->logo)
                                    <td style="width:1%; white-space:nowrap; padding-right:10px;"><img src="{{ Storage::disk('local')->path($invoice->company->logo) }}" style="height:44px;"></td>
                                @else
                                    <td style="width:1%; white-space:nowrap; padding-right:10px;"><div class="brand-mark">{{ strtoupper(substr($invoice->company->name, 0, 1)) }}</div></td>
                                @endif
                                <td><div class="company-name">{{ $invoice->company->name }}</div></td>
                            </tr>
                        </table>
                        <div class="small muted" style="margin-top:8px;">{{ $invoice->company->address }}</div>
                        <div class="small muted">{{ $invoice->company->city }}{{ $invoice->company->city && $invoice->company->state ? ',' : '' }} {{ $invoice->company->state }} {{ $invoice->company->pincode }}</div>
                        <div class="small muted">{{ $invoice->company->email }} @if($invoice->company->phone) &middot; {{ $invoice->company->phone }} @endif</div>
                        @if ($invoice->company->gstin)<div class="small muted">GSTIN: {{ $invoice->company->gstin }}</div>@endif
                    </td>
                    <td style="width:45%;" class="text-end">
                        <div class="doc-title">INVOICE</div>
                        <div style="margin-top:6px;"><span class="status-badge">{{ strtoupper($invoice->displayStatus()) }}</span></div>
                        <table style="margin-top:10px;">
                            <tr><td class="text-end muted small" style="padding-right:6px;">Invoice No.</td><td class="text-end small"><strong>{{ $invoice->invoice_number }}</strong></td></tr>
                            <tr><td class="text-end muted small" style="padding-right:6px;">Invoice Date</td><td class="text-end small">{{ $invoice->invoice_date->format('d M Y') }}</td></tr>
                            @if ($invoice->due_date)
                                <tr><td class="text-end muted small" style="padding-right:6px;">Due Date</td><td class="text-end small">{{ $invoice->due_date->format('d M Y') }}</td></tr>
                            @endif
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <hr class="rule">

        <table class="bill-from-table">
            <tr>
                <td style="width:48%;">
                    <div class="section-title"><span class="dot"></span>Bill To</div>
                    <div style="font-weight:bold;">{{ $invoice->customer->name }}</div>
                    @if ($invoice->customer->company_name)<div>{{ $invoice->customer->company_name }}</div>@endif
                    <div class="small muted">{{ $invoice->customer->billing_address }}</div>
                    <div class="small muted">{{ $invoice->customer->email }} @if($invoice->customer->phone) &middot; {{ $invoice->customer->phone }} @endif</div>
                    @if ($invoice->customer->gstin)<div class="small muted">GSTIN: {{ $invoice->customer->gstin }}</div>@endif
                </td>
                <td class="divider">&nbsp;</td>
                <td style="width:48%;" class="text-end">
                    <div class="section-title"><span class="dot"></span>From</div>
                    <div style="font-weight:bold;">{{ $invoice->company->name }}</div>
                    <div class="small muted">{{ $invoice->company->address }}</div>
                    <div class="small muted">{{ $invoice->company->city }}{{ $invoice->company->city && $invoice->company->state ? ',' : '' }} {{ $invoice->company->state }} {{ $invoice->company->pincode }}</div>
                    <div class="small muted">{{ $invoice->company->email }} @if($invoice->company->phone) &middot; {{ $invoice->company->phone }} @endif</div>
                    @if ($invoice->company->gstin)<div class="small muted">GSTIN: {{ $invoice->company->gstin }}</div>@endif
                </td>
            </tr>
        </table>

        <table class="items-table" style="margin-top:22px;">
            <thead>
                <tr>
                    <th style="width:4%;">#</th>
                    <th style="width:38%;">Description</th>
                    <th style="width:10%;" class="text-end">Qty</th>
                    <th style="width:14%;" class="text-end">Unit Price (₹)</th>
                    <th style="width:12%;" class="text-end">Tax</th>
                    <th style="width:14%;" class="text-end">Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div style="font-weight:bold;">{{ $item->name }}</div>
                            @if ($item->description)<div class="small muted">{{ $item->description }}</div>@endif
                        </td>
                        <td class="text-end">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} {{ $item->unit }}</td>
                        <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-end">{{ number_format($item->tax_rate_snapshot, 2) }}%</td>
                        <td class="text-end" style="font-weight:bold;">{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table style="margin-top:18px;">
            <tr>
                <td style="width:56%; vertical-align:top; padding-right:16px;">
                    <div class="info-box">
                        <div class="box-title"><span class="dot"></span>Payment Method</div>
                        <div class="small">{{ $invoice->company->upi ? 'UPI / Bank Transfer / Card' : 'Bank Transfer / Card' }}</div>
                    </div>
                    @if ($invoice->notes)
                        <div class="info-box">
                            <div class="box-title"><span class="dot"></span>Notes</div>
                            <div class="small">{{ $invoice->notes }}</div>
                        </div>
                    @endif
                    @if ($invoice->terms->isNotEmpty())
                        <div class="info-box">
                            <div class="box-title"><span class="dot"></span>Terms &amp; Conditions</div>
                            @foreach ($invoice->terms as $term)
                                <div style="margin-bottom:6px;">
                                    <div class="small" style="font-weight:bold;">{{ $term->title }}</div>
                                    <div class="small muted">{{ $term->content }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </td>
                <td style="width:44%; vertical-align:top;">
                    <table class="summary-table">
                        <tr><td class="muted">Subtotal</td><td class="text-end">₹{{ number_format($invoice->subtotal, 2) }}</td></tr>
                        <tr><td class="muted">Discount</td><td class="text-end">- ₹{{ number_format($invoice->discount_amount, 2) }}</td></tr>
                        <tr><td class="muted">Tax</td><td class="text-end">₹{{ number_format($invoice->tax_total, 2) }}</td></tr>
                        <tr><td class="muted">Shipping</td><td class="text-end">₹{{ number_format($invoice->shipping, 2) }}</td></tr>
                    </table>
                    <div class="grand-total-bar">
                        <div class="total-deco"></div>
                        <div class="total-deco-2"></div>
                        <table>
                            <tr><td>TOTAL</td><td class="text-end">₹{{ number_format($invoice->grand_total, 2) }}</td></tr>
                        </table>
                    </div>
                    <div class="words-box">
                        <div class="box-title"><span class="dot"></span>Amount in Words</div>
                        <div class="small">{{ amount_in_words_inr((float) $invoice->grand_total) }}</div>
                    </div>
                    @if ((float) $invoice->paid_amount > 0)
                        <div class="balance-due">
                            <table class="summary-table">
                                <tr><td class="muted">Paid</td><td class="text-end">₹{{ number_format($invoice->paid_amount, 2) }}</td></tr>
                                <tr><td style="font-weight:bold;">Balance Due</td><td class="text-end" style="font-weight:bold;">₹{{ number_format($invoice->balanceDue(), 2) }}</td></tr>
                            </table>
                        </div>
                    @endif
                </td>
            </tr>
        </table>

        <hr class="rule">

        <table class="footer-table">
            <tr>
                <td style="width:38%;">
                    @if ($invoice->company->bank_name)
                        <div class="section-title"><span class="dot"></span>Bank Details</div>
                        <div class="small">Account Name: {{ $invoice->company->account_holder }}</div>
                        <div class="small">Bank Name: {{ $invoice->company->bank_name }}</div>
                        <div class="small">Account No: {{ $invoice->company->account_number }}</div>
                        <div class="small">IFSC Code: {{ $invoice->company->ifsc }}</div>
                        @if ($invoice->company->upi)<div class="small">UPI: {{ $invoice->company->upi }}</div>@endif
                    @endif
                </td>
                <td style="width:32%;">
                    <div class="section-title"><span class="dot"></span>Need Help?</div>
                    <div class="small">{{ $invoice->company->email }}</div>
                    @if ($invoice->company->phone)<div class="small">{{ $invoice->company->phone }}</div>@endif
                    @if ($invoice->company->website)<div class="small">{{ $invoice->company->website }}</div>@endif
                </td>
                <td style="width:30%;" class="text-end">
                    <div class="section-title"><span class="dot"></span>Authorized Signature</div>
                    @if ($invoice->company->signature)
                        <img src="{{ Storage::disk('local')->path($invoice->company->signature) }}" class="signature-img"><br>
                    @else
                        <div style="height:40px;"></div>
                    @endif
                    <div class="small muted" style="border-top:1px solid #cfd6e6; padding-top:4px; margin-top:4px;">For {{ $invoice->company->name }}</div>
                </td>
            </tr>
        </table>

        <div class="rule-thin"></div>
        <div class="text-center thank-you">Thank you for your business and trust!</div>
    </div>
</body>
</html>
