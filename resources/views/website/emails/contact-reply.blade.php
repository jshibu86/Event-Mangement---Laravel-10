<!doctype html>
<html>
<body style="margin:0;padding:24px;background:#f4f1f8;font-family:Arial,Helvetica,sans-serif;color:#25233a">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:14px;overflow:hidden">
                    <tr>
                        <td style="background:#6b2e92;color:#ffffff;padding:18px 24px;font-size:18px;font-weight:bold">{{ $brand }}</td>
                    </tr>
                    <tr>
                        <td style="padding:24px;font-size:15px;line-height:1.6">
                            <p style="margin:0 0 14px">Hello {{ $contact->name }},</p>

                            <div style="white-space:pre-line">{{ $reply->body }}</div>

                            @if ($admin)
                                <p style="margin:22px 0 0">Warm regards,<br>{{ $admin->name }}<br>{{ $brand }}</p>
                            @else
                                <p style="margin:22px 0 0">Warm regards,<br>{{ $brand }}</p>
                            @endif

                            <hr style="border:none;border-top:1px solid #e7e1ee;margin:24px 0 14px">
                            <p style="margin:0 0 6px;font-size:12px;color:#6c757d">Your message to us on {{ $contact->created_at->format('d M Y') }}:</p>
                            <div style="font-size:13px;color:#6c757d;white-space:pre-line;border-left:3px solid #e7e1ee;padding-left:10px">{{ $contact->message }}</div>
                        </td>
                    </tr>
                </table>
                <p style="font-size:12px;color:#8a8499;margin:14px 0 0">You can reply directly to this email.</p>
            </td>
        </tr>
    </table>
</body>
</html>
