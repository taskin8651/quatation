<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;background:#f5f6fa;font-family:Arial,Helvetica,sans-serif;color:#1e2430;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f6fa;padding:32px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="background:#4f46e5;padding:24px 32px;">
                            <span style="color:#ffffff;font-size:18px;font-weight:bold;">{{ $quotation->company->name }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;">Dear {{ $quotation->customer->name }},</p>
                            <p style="margin:0 0 16px; white-space: pre-line;">{{ $customMessage }}</p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border-radius:8px;margin:20px 0;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <p style="margin:0 0 4px;font-size:13px;color:#6b7385;">Quotation Number</p>
                                        <p style="margin:0 0 12px;font-weight:bold;">{{ $quotation->quotation_number }}</p>
                                        <p style="margin:0 0 4px;font-size:13px;color:#6b7385;">Grand Total</p>
                                        <p style="margin:0;font-weight:bold;font-size:18px;">₹{{ number_format($quotation->grand_total, 2) }}</p>
                                    </td>
                                </tr>
                            </table>

                            <p style="text-align:center;margin:24px 0;">
                                <a href="{{ $publicUrl }}" style="background:#4f46e5;color:#ffffff;text-decoration:none;padding:12px 28px;border-radius:8px;font-weight:bold;display:inline-block;">View &amp; Respond to Quotation</a>
                            </p>

                            <p style="margin:0;color:#6b7385;font-size:13px;">A PDF copy is also attached to this email. If you have any questions, simply reply to this email.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;background:#fafbfd;border-top:1px solid #eef0f5;">
                            <p style="margin:0;font-size:12px;color:#8a92a6;">{{ $quotation->company->name }} &middot; {{ $quotation->company->email }} @if($quotation->company->phone) &middot; {{ $quotation->company->phone }} @endif</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
