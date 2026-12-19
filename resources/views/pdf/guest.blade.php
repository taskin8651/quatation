<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Quotation</title>
<style>
    @page { size: A4; margin: 52px 36px 78px; }
    body { margin: 0; color: #142640; font: 13px/1.45 "DejaVu Sans", sans-serif; }
    table { width: 100%; border-collapse: collapse; table-layout: fixed; }
    td, th { padding: 0; vertical-align: top; word-wrap: break-word; }
    .right { text-align: right; }
    .mast { position: relative; background: #101f38; color: white; border-bottom: 4px solid #d7a565; }
    .wave { position: absolute; top: 0; left: 0; width: 100%; height: 154px; }
    .top { position: relative; }
    .gold .top { height: 156px; }
    .top td { padding: 18px 26px 30px; vertical-align: middle; }
    .title { font: bold 45px/1.25 "DejaVu Serif", Georgia, serif; letter-spacing: -1.8px; }
    #number { color: #f2c788; font-size: 16px; font-weight: bold; letter-spacing: 1px; margin-top: 7px; }
    .label { text-transform: uppercase; font-size: 10px; font-weight: bold; letter-spacing: 1.6px; color: #91602b; }
    .top .label { color: #f2c788; margin-bottom: 3px; }
    #validity { margin-top: 12px; }
    .party { margin: 16px 0; background: #f7f5f0; }
    .party td { padding: 14px 18px; border-left: 3px solid #d0a064; }
    .party td + td { border-color: #243c5b; background: #f0f4f8; }
    .party td + td .label { color: #385675; }
    .name { font-size: 18px; font-weight: bold; margin: 6px 0 4px; }
    .detail { color: #536277; font-size: 13px; white-space: pre-line; }
    .lines { font-size: 12px; counter-reset: item; }
    .lines th { background: #192f4c; color: white; padding: 14px 7px; text-align: right; font-size: 11px; }
    .lines td { border-bottom: 1px solid #dce3eb; padding: 12px 7px; text-align: right; }
    .lines tbody tr:nth-child(even) { background: #f5f8fb; }
    .lines .desc { width: 34%; text-align: left; padding-left: 15px; }
    .lines td.desc:before { counter-increment: item; content: counter(item, decimal-leading-zero) "   "; color: #a16c31; font-weight: bold; white-space: pre; }
    .lines .short { width: 10%; }
    .lines .amount { width: 23%; }
    .lines td:last-child, .lines .amount { padding-right: 16px; font-weight: bold; }
    tr, .mast, .summary { page-break-inside: avoid; }
    .summary { margin: 0; }
    .summary td { padding: 6px 16px; background: #f0f4f8; }
    .summary .grand td { background: #101f38; color: white; font-size: 16px; font-weight: bold; padding: 11px 16px; vertical-align: middle; }
    .summary #total { font-size: 17px; color: #ffd69a; }
    #terms { border: 1px solid #e9dfcf; background: #fcfaf6; padding: 12px 16px; page-break-inside: avoid; }
    #notes { margin: 6px 0 0; line-height: 1.6; }
    .thanks { text-align: center; margin-top: 18px; font: italic 18px "DejaVu Serif", Georgia, serif; }
    .thanks span { color: #bd8b4f; font: 14px "DejaVu Sans", sans-serif; }
    [hidden] { display: none !important; }
    .running, .foot { position: fixed; left: 0; right: 0; color: #536277; font-size: 10px; }
    .running { top: -34px; letter-spacing: 1.3px; font-weight: bold; }
    .foot { bottom: -61px; border-top: 1px solid #dce3eb; padding-top: 7px; height: 43px; }
    .foot td { padding-right: 10px; }
    .foot { overflow-wrap: anywhere; }
    #logo { max-width: 110px; max-height: 46px; background: white; padding: 4px; vertical-align: middle; margin-right: 10px; }
    #mark { position: fixed; top: 402px; left: 211px; width: 300px; max-height: 290px; opacity: .075; }
    .settlement { margin: 16px 0; page-break-inside: avoid; }
    .verbal { width: 40%; padding: 10px 22px 0 0; }
    #words { font-size: 12px; margin-top: 6px; }
    #extras { margin-top: 14px; page-break-inside: avoid; }
    #extras td { vertical-align: middle; font-size: 12px; }
    #payment { padding-right: 12px; }
    #qrbox { width: 114px; }
    #qr { width: 108px; height: 108px; }
    #stamp, #signature { max-height: 64px; max-width: 105px; vertical-align: middle; }
    #bank, #upi, #signatory { margin-top: 4px; font-size: 12px; }
    .blue .wave, .green .wave, .white .wave { display: none; }
    .blue .mast, .blue .grand td { background: #193daa; border-color: #82d6ff; }
    .blue .mast { border-left: 10px solid #82d6ff; }
    .blue .lines th { background: #254ed0; }
    .green .mast, .green .grand td { background: #06483f; border-color: #74debd; }
    .green .lines th { background: #0b6656; }
    .green .party td, .green #terms { background: #edf8f4; }
    .blue .party td, .blue #terms { background: #eff5ff; }
    .white .mast, .white .lines th, .white .grand td { background: white; color: #142640; border-bottom: 2px solid #142640; }
    .white .top td { padding: 12px 0; }
    .white .party td, .white #terms, .white .summary td, .white .lines tbody tr:nth-child(even) { background: white; }
    .white .party td { padding-left: 0; border: none; }
    .green .summary td { background: #edf8f4; }
    .green .summary .grand td { background: #06483f; }
    @foreach (['blue' => ['#193daa','#c0edff'], 'green' => ['#096355','#9df4d7'], 'white' => ['#344257','#142640']] as $theme => [$ink, $accent])
    .{{ $theme }} .label, .{{ $theme }} .lines td.desc:before, .{{ $theme }} .thanks span { color: {{ $ink }}; }
    .{{ $theme }} .party td, .{{ $theme }} #terms { border-color: {{ $ink }}; }
    .{{ $theme }} #number, .{{ $theme }} .top .label, .{{ $theme }} #total { color: {{ $accent }}; }
    @endforeach
    @unless(isset($data))
    .running, .foot, #mark { position: absolute; left: 36px; right: 36px; }
    .running { top: 14px; }
    .foot { bottom: 10px; }
    #mark { top: 454px; }
    #mark { left: 247px; }
    body { position: relative; min-height: 1123px; box-sizing: border-box; padding: 52px 36px 78px; }
    @endunless

</style>
</head>
<body class="{{ $data['theme'] ?? 'gold' }}">
@php
    $images = $images ?? [];
    $payment = !empty($data['bank']) || !empty($data['upi']);
    $signing = isset($images['signature']) || isset($images['stamp']) || !empty($data['signatory']);
@endphp
<div class="running">Q U O T A T I O N &nbsp; / &nbsp; <span id="reference">{{ $data['number'] ?? '' }}</span></div>
<div class="foot"><table><tr>
    @foreach (['website','public_email','public_phone'] as $field)
        <td id="{{ $field }}">{{ $data[$field] ?? '' }}</td>
    @endforeach
    <td style="width:15%" class="right">{{ isset($data) ? '' : 'Preview' }}</td>
</tr></table></div>
<img id="mark" alt="" @if(isset($images['logo']) && !empty($data['watermark'])) src="{{ $images['logo'] }}" @else hidden @endif>
@php
    // Embed the linework so the iframe and Dompdf can render it offline.
    $wave = '<svg xmlns="http://www.w3.org/2000/svg" width="722" height="170" viewBox="0 0 722 170">
        <path fill="#1b3455" d="M0 155 Q140 105 290 159 C445 178 431 5 595 0 L722 0 V170 H0 Z"/>';
    for ($i = 0; $i < 22; $i++) {
        $wave .= sprintf('<path fill="none" stroke="#cf9d62" stroke-width="0.65" d="M0 %d C180 %d 288 %d 390 %d C486 %d 540 12 722 %d"/>',
            139 + $i, 211 - $i * 4, 139 + $i * 3, 82 + $i * 2, 4 + $i, 4 + $i);
    }
    $wave .= '</svg>';
@endphp
<div class="mast">
    @if(($data['theme'] ?? 'gold') === 'gold')
    <img class="wave" alt="" src="data:image/svg+xml;base64,{{ base64_encode($wave) }}">
    @endif
    <table class="top"><tr>
        <td style="width:57%">
            <div class="title"><img id="logo" alt="" @isset($images['logo']) src="{{ $images['logo'] }}" @else hidden @endisset>Quotation</div>
            <div id="number">{{ $data['number'] ?? '' }}</div>
        </td>
        <td class="right">
            <div class="label">Issued</div>
            <strong id="date">{{ isset($data['date']) ? date('d M Y', strtotime($data['date'])) : '' }}</strong>
            <div class="label" id="validity">Valid until</div>
            <strong id="valid_until">{{ isset($data['valid_until']) ? date('d M Y', strtotime($data['valid_until'])) : '—' }}</strong>
        </td>
    </tr></table>
</div>
<table class="party"><tr>
    @foreach (['business' => 'From', 'client' => 'Prepared for'] as $key => $label)
        <td><div class="label">{{ $label }}</div>
            <div class="name" id="{{ $key }}">{{ $data[$key] ?? '' }}</div>
            <div class="detail" id="{{ $key }}_address">{{ $data[$key.'_address'] ?? '' }}</div>
        </td>
    @endforeach
</tr></table>
<table class="lines">
    <thead><tr><th class="desc">Item description</th><th class="short">Qty</th><th>Rate (₹)</th><th class="short">Tax</th><th class="amount">Amount (₹)</th></tr></thead>
    <tbody id="rows">
    @foreach ($lines ?? [] as $line)
        <tr><td class="desc">{{ $line['name'] }}</td><td>{{ (float) $line['quantity'] }}</td><td>{{ number_format($line['price'], 2) }}</td><td>{{ (float) $line['tax'] }}%</td><td>{{ number_format($line['amount'], 2) }}</td></tr>
    @endforeach
    </tbody>
</table>
<table class="settlement"><tr>
<td class="verbal"><div class="label">Amount in words</div><div id="words">{{ $words ?? '' }}</div></td>
<td><table class="summary">
    @foreach (['subtotal' => 'Subtotal', 'tax' => 'Tax', 'total' => 'Total'] as $key => $label)
        <tr class="{{ $key === 'total' ? 'grand' : '' }}"><td style="width:32%">{{ $label }}</td>
            <td class="right" id="{{ $key }}">₹{{ number_format($totals[$key] ?? 0, 2) }}</td></tr>
    @endforeach
</table></td></tr></table>
<div class="end">
    <div id="terms" style="{{ isset($data) && !isset($data['notes']) ? 'display:none' : '' }}">
        <div class="label">Notes &amp; payment terms</div>
        <p class="detail" id="notes">{{ $data['notes'] ?? '' }}</p>
    </div>
    <table id="extras" @if(!$payment && !$signing) hidden @endif><tr>
        <td id="qrbox" @unless(isset($images['qr'])) hidden @endunless>
            <img id="qr" alt="UPI QR" @isset($images['qr']) src="{{ $images['qr'] }}" @endisset>
        </td>
        <td id="payment" @unless($payment) hidden @endunless>
            <div class="label">Payment details</div>
            <div class="detail" id="bank">{{ $data['bank'] ?? '' }}</div>
            <strong id="upi">{{ $data['upi'] ?? '' }}</strong>
        </td>
        <td id="signing" class="right" @unless($signing) hidden @endunless>
            @foreach (['stamp','signature'] as $key)
                <img id="{{ $key }}" alt="" @isset($images[$key]) src="{{ $images[$key] }}" @else hidden @endisset>
            @endforeach
            <div id="signatory">{{ $data['signatory'] ?? '' }}</div>
            <div class="label">Authorized signatory</div>
        </td>
    </tr></table>
    <div class="thanks"><span>━━ ◆ &nbsp;</span> Thank you for your business. <span>&nbsp; ◆ ━━</span></div>
</div>
</body>
</html>
