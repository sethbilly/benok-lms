<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Benok LMS Account</title>
</head>
<body style="margin:0;padding:0;background:#f5f7fb;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif;color:#111827;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="560" style="background:#ffffff;border-radius:16px;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;">
                    <tr>
                        <td style="padding:32px 40px;background:#4f46e5;color:#ffffff;">
                            <h1 style="margin:0;font-size:22px;font-weight:700;">Welcome to Benok LMS</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 40px;">
                            <p style="margin:0 0 12px;font-size:15px;">Hello {{ $name }},</p>
                            <p style="margin:0 0 16px;font-size:14px;line-height:1.5;color:#374151;">
                                Your Benok LMS account has been activated. Use the temporary credentials below to sign in.
                                You will be required to set a new password on your first login.
                            </p>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:16px;margin:16px 0;">
                                <tr>
                                    <td style="padding:8px 12px;font-size:13px;color:#6b7280;">Email</td>
                                    <td style="padding:8px 12px;font-size:13px;font-family:monospace;text-align:right;">{{ $email }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 12px;font-size:13px;color:#6b7280;border-top:1px solid #e5e7eb;">Temporary Password</td>
                                    <td style="padding:8px 12px;font-size:14px;font-weight:700;font-family:monospace;color:#4f46e5;text-align:right;border-top:1px solid #e5e7eb;">{{ $password }}</td>
                                </tr>
                            </table>
                            <p style="margin:16px 0 0;text-align:center;">
                                <a href="{{ $loginUrl }}" style="display:inline-block;background:#4f46e5;color:#ffffff;text-decoration:none;padding:12px 24px;border-radius:8px;font-weight:600;font-size:14px;">Sign in to Benok LMS</a>
                            </p>
                            <p style="margin:24px 0 0;font-size:12px;color:#9ca3af;line-height:1.5;">
                                If you did not expect this email, please ignore it or contact your administrator.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
