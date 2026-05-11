<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Benok LMS Login Code</title>
</head>
<body style="margin:0;padding:0;background:#f5f7fb;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif;color:#111827;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="520" style="background:#ffffff;border-radius:16px;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;">
                    <tr>
                        <td style="padding:32px 40px;background:#4f46e5;color:#ffffff;">
                            <h1 style="margin:0;font-size:22px;font-weight:700;">Login Verification</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 40px;">
                            <p style="margin:0 0 12px;font-size:15px;">Hello {{ $name }},</p>
                            <p style="margin:0 0 16px;font-size:14px;line-height:1.5;color:#374151;">
                                Use the verification code below to complete your sign-in.
                            </p>
                            <div style="text-align:center;margin:24px 0;">
                                <div style="display:inline-block;background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;padding:18px 28px;font-size:32px;font-weight:700;letter-spacing:8px;font-family:monospace;color:#4f46e5;">
                                    {{ $otp }}
                                </div>
                            </div>
                            <p style="margin:16px 0 0;font-size:13px;color:#6b7280;text-align:center;">
                                This code expires in <strong>{{ $expiresInMinutes }} minutes</strong>.
                            </p>
                            <p style="margin:24px 0 0;font-size:12px;color:#9ca3af;line-height:1.5;">
                                If you did not attempt to sign in, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
