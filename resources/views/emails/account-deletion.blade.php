<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Deletion</title>
</head>
<body style="margin:0; padding:0; font-family: 'Arial', sans-serif; background-color:#f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4; padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#1a73e8; padding:20px; text-align:center; color:#ffffff;">
                            <h1 style="margin:0; font-size:24px;">Account Deletion Notice</h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px; color:#333333; font-size:16px; line-height:1.5;">
                            <p>Hi <strong>{{ $name }}</strong>,</p>
                            <p>We wanted to let you know that your account has been deleted. If this was a mistake or you wish to recover your account within <strong>30 days</strong>, you can click the button below:</p>
                            <p style="text-align:center; margin:30px 0;">
                                <a href="{{ $recoveryLink }}" target="_blank"
                                   style="background-color:#1a73e8; color:#ffffff; text-decoration:none; padding:12px 25px; border-radius:6px; display:inline-block; font-weight:bold;">
                                   Recover My Account
                                </a>
                            </p>
                            <p>If you do not recover your account within 30 days, all your information will be permanently deleted.</p>
                            <p>Best regards,<br><strong>Admin Team</strong></p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#f4f4f4; text-align:center; padding:20px; font-size:12px; color:#777777;">
                            <p>This is an automated message. Please do not reply.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
