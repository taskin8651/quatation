<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $quotation->quotation_number }}</title>
    <style>
        @php
            $primary = $quotation->template->config['primary_color'] ?? '#4f46e5';
            [$pr, $pg, $pb] = sscanf($primary, '#%02x%02x%02x') ?: [79, 70, 229];
            $primaryRgb = "{$pr},{$pg},{$pb}";
            $statusColors = [
                'draft' => '#6b7385', 'sent' => '#0ea5e9', 'viewed' => '#7c3aed',
                'accepted' => '#16a34a', 'rejected' => '#dc2626', 'expired' => '#d97706', 'cancelled' => '#1f2430',
            ];
            $statusColor = $statusColors[$quotation->status] ?? '#6b7385';
        @endphp
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e2430; margin: 0; }
        .page-frame { position: relative; overflow: hidden; border: 1.5px solid {{ $primary }}; border-left-width: 6px; border-radius: 10px; padding: 26px 34px; }
        .corner-fold { position: absolute; top: -2px; right: -2px; width: 0; height: 0; border-style: solid; border-width: 0 64px 64px 0; border-color: transparent rgba({{ $primaryRgb }},0.16) transparent transparent; }
        .corner-fold-inner { position: absolute; top: 10px; right: -2px; width: 0; height: 0; border-style: solid; border-width: 0 36px 36px 0; border-color: transparent rgba({{ $primaryRgb }},0.22) transparent transparent; }
        .header-band { position: relative; overflow: hidden; background: rgba({{ $primaryRgb }},0.05); border-radius: 8px; padding: 14px 16px; }
        .deco-circle { position: absolute; border-radius: 50%; background: rgba({{ $primaryRgb }},0.14); }
        .deco-circle-1 { width: 150px; height: 150px; top: -90px; right: -50px; }
        .deco-circle-2 { width: 90px; height: 90px; bottom: -55px; right: 100px; background: rgba({{ $primaryRgb }},0.10); }
        .dot { display: inline-block; width: 6px; height: 6px; background: {{ $primary }}; margin-right: 5px; vertical-align: middle; }
        table { border-collapse: collapse; width: 100%; }
        .header-table td { vertical-align: top; }
        .company-name { font-size: 19px; font-weight: bold; color: #1e2430; margin-bottom: 4px; }
        .muted { color: #6b7385; }
        .small { font-size: 10px; }
        .text-end { text-align: right; }
        .doc-title { font-size: 25px; font-weight: bold; color: {{ $primary }}; margin-bottom: 8px; letter-spacing: 1px; }
        .section-title { font-size: 9px; text-transform: uppercase; letter-spacing: 0.8px; color: {{ $primary }}; font-weight: bold; margin-bottom: 7px; padding-bottom: 4px; border-bottom: 1.5px solid {{ $primary }}; }
        .info-card { background: #f8fafc; border: 1px solid #edeff5; border-radius: 8px; padding: 14px 16px; margin-top: 24px; }
        .items-table { margin-top: 22px; }
        .items-table thead th { background: {{ $primary }}; color: #fff; font-size: 9px; text-transform: uppercase; letter-spacing: 0.4px; padding: 9px 8px; text-align: left; }
        .items-table tbody td { padding: 9px 8px; border-bottom: 1px solid #eef0f5; font-size: 10.5px; }
        .items-table tbody tr:nth-child(even) td { background: #fafbfd; }
        .badge { display: inline-block; background: #fff; border: 1px solid #dfe2ea; border-radius: 4px; padding: 1px 6px; font-size: 9px; margin: 1px; color: #4b5266; }
        .summary-table td { padding: 5px 0; font-size: 10.5px; }
        .summary-box { background: #f8fafc; border: 1px solid #edeff5; border-radius: 8px; padding: 14px 16px; margin-top: 12px; }
        .grand-total-bar { position: relative; overflow: hidden; background: {{ $primary }}; color: #fff; border-radius: 6px; padding: 10px 14px; margin-top: 10px; }
        .grand-total-bar table td { color: #fff; font-size: 14px; font-weight: bold; padding: 0; }
        .total-deco { position: absolute; width: 70px; height: 70px; border-radius: 50%; background: rgba(255,255,255,0.14); top: -35px; left: -20px; }
        .total-deco-2 { position: absolute; width: 34px; height: 34px; border-radius: 50%; background: rgba(255,255,255,0.10); bottom: -18px; left: 40px; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 9px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.4px; background: {{ $statusColor }}; color: #fff; }
        .footer-section { margin-top: 30px; border-top: 1px solid #eaecf2; padding-top: 16px; }
        .thank-you { font-size: 13px; font-style: italic; font-weight: bold; color: {{ $primary }}; margin-bottom: 3px; }
        .signature-box { text-align: right; }
        .signature-img { height: 45px; }
    </style>
</head>
<body>
    <div class="page-frame">
        <div class="corner-fold"></div>
        <div class="corner-fold-inner"></div>

        <div class="header-band">
            <div class="deco-circle deco-circle-1"></div>
            <div class="deco-circle deco-circle-2"></div>
            <table class="header-table">
                <tr>
                    <td style="width:55%;">
                        @if ($quotation->company->logo)
                            <img src="{{ Storage::disk('local')->path($quotation->company->logo) }}" style="height:42px;"><br>
                        @else
                            <div class="company-name">{{ $quotation->company->name }}</div>
                        @endif
                        <div class="small muted" style="margin-top:6px;">{{ $quotation->company->address }}</div>
                        <div class="small muted">{{ $quotation->company->city }}{{ $quotation->company->city && $quotation->company->state ? ',' : '' }} {{ $quotation->company->state }} {{ $quotation->company->pincode }}</div>
                        <div class="small muted">{{ $quotation->company->email }} @if($quotation->company->phone) &middot; {{ $quotation->company->phone }} @endif</div>
                        @if ($quotation->company->gstin)<div class="small muted">GSTIN: {{ $quotation->company->gstin }}</div>@endif
                    </td>
                    <td style="width:45%;" class="text-end">
                        <div class="doc-title">QUOTATION</div>
                        <div class="status-badge">{{ strtoupper($quotation->status) }}</div>
                        <table style="margin-top:10px;">
                            <tr><td class="text-end muted small" style="padding-right:6px;">Number:</td><td class="text-end small"><strong>{{ $quotation->quotation_number }}</strong></td></tr>
                            <tr><td class="text-end muted small" style="padding-right:6px;">Date:</td><td class="text-end small">{{ $quotation->quotation_date->format('d M Y') }}</td></tr>
                            @if ($quotation->valid_until)
                                <tr><td class="text-end muted small" style="padding-right:6px;">Valid Until:</td><td class="text-end small">{{ $quotation->valid_until->format('d M Y') }}</td></tr>
                            @endif
                            @if ($quotation->reference)
                                <tr><td class="text-end muted small" style="padding-right:6px;">Reference:</td><td class="text-end small">{{ $quotation->reference }}</td></tr>
                            @endif
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <div class="info-card">
            <table>
                <tr>
                    <td style="width:55%; vertical-align:top;">
                        <div class="section-title"><span class="dot"></span>Bill To</div>
                        <div style="font-weight:bold;">{{ $quotation->customer->name }}</div>
                        @if ($quotation->customer->company_name)<div>{{ $quotation->customer->company_name }}</div>@endif
                        <div class="small muted">{{ $quotation->customer->billing_address }}</div>
                        <div class="small muted">{{ $quotation->customer->email }} @if($quotation->customer->phone) &middot; {{ $quotation->customer->phone }} @endif</div>
                        @if ($quotation->customer->gstin)<div class="small muted">GSTIN: {{ $quotation->customer->gstin }}</div>@endif
                    </td>
                    @if ($quotation->subject)
                        <td style="width:45%; vertical-align:top;" class="text-end">
                            <div class="section-title"><span class="dot"></span>Subject</div>
                            <div>{{ $quotation->subject }}</div>
                        </td>
                    @endif
                </tr>
            </table>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width:4%;">#</th>
                    <th style="width:38%;">Item</th>
                    <th style="width:10%;" class="text-end">Qty</th>
                    <th style="width:14%;" class="text-end">Price</th>
                    <th style="width:12%;" class="text-end">Discount</th>
                    <th style="width:8%;" class="text-end">Tax</th>
                    <th style="width:14%;" class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($quotation->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div style="font-weight:bold;">{{ $item->name }}</div>
                            @if ($item->description)<div class="small muted">{{ $item->description }}</div>@endif
                            @if ($item->options->isNotEmpty())
                                <div style="margin-top:4px;">
                                    @foreach ($item->options as $option)
                                        <span class="badge">{{ $option->label }}: {{ $option->value ?: '—' }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="text-end">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} {{ $item->unit }}</td>
                        <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-end">₹{{ number_format($item->discount_amount, 2) }}</td>
                        <td class="text-end">{{ number_format($item->tax_rate_snapshot, 2) }}%</td>
                        <td class="text-end" style="font-weight:bold;">₹{{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table style="margin-top:16px;">
            <tr>
                <td style="width:58%; vertical-align:top;">
                    @if (($quotation->template->config['show_notes'] ?? true) && $quotation->notes)
                        <div style="margin-bottom:14px;">
                            <div class="section-title"><span class="dot"></span>Notes</div>
                            <div class="small">{{ $quotation->notes }}</div>
                        </div>
                    @endif

                    @if ($quotation->terms->isNotEmpty())
                        <div style="margin-bottom:14px;">
                            <div class="section-title"><span class="dot"></span>Terms &amp; Conditions</div>
                            @foreach ($quotation->terms as $term)
                                <div style="margin-bottom:6px;">
                                    <div class="small" style="font-weight:bold;">{{ $term->title }}</div>
                                    <div class="small muted">{{ $term->content }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if (($quotation->template->config['show_bank_details'] ?? true) && $quotation->company->bank_name)
                        <div>
                            <div class="section-title"><span class="dot"></span>Bank Details</div>
                            <div class="small">{{ $quotation->company->bank_name }} &middot; {{ $quotation->company->account_holder }}</div>
                            <div class="small muted">A/C: {{ $quotation->company->account_number }} &middot; IFSC: {{ $quotation->company->ifsc }}</div>
                            @if ($quotation->company->upi)<div class="small muted">UPI: {{ $quotation->company->upi }}</div>@endif
                        </div>
                    @endif
                </td>
                <td style="width:42%; vertical-align:top;">
                    <div class="summary-box">
                        <table class="summary-table">
                            <tr><td class="muted">Subtotal</td><td class="text-end">₹{{ number_format($quotation->subtotal, 2) }}</td></tr>
                            <tr><td class="muted">Discount</td><td class="text-end">- ₹{{ number_format($quotation->discount_amount, 2) }}</td></tr>
                            <tr><td class="muted">Tax</td><td class="text-end">₹{{ number_format($quotation->tax_total, 2) }}</td></tr>
                            <tr><td class="muted">Shipping</td><td class="text-end">₹{{ number_format($quotation->shipping, 2) }}</td></tr>
                            <tr><td class="muted">Round Off</td><td class="text-end">₹{{ number_format($quotation->round_off, 2) }}</td></tr>
                        </table>
                    </div>
                    <div class="grand-total-bar">
                        <div class="total-deco"></div>
                        <div class="total-deco-2"></div>
                        <table>
                            <tr><td>GRAND TOTAL</td><td class="text-end">₹{{ number_format($quotation->grand_total, 2) }}</td></tr>
                        </table>
                    </div>

                    @if (($quotation->template->config['show_signature'] ?? true) && $quotation->company->signature)
                        <div class="signature-box" style="margin-top:20px;">
                            <img src="{{ Storage::disk('local')->path($quotation->company->signature) }}" class="signature-img"><br>
                            <div class="small muted">{{ $quotation->company->authorized_person }}</div>
                            <div class="small muted">{{ $quotation->company->designation }}</div>
                        </div>
                    @endif
                </td>
            </tr>
        </table>

        <div class="footer-section">
            <div class="thank-you">Thank you for your business!</div>
            <div class="small muted">This is a system-generated quotation from {{ $quotation->company->name }}.</div>
        </div>
    </div>
</body>
</html>
