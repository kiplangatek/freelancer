<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verification Code</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, sans-serif; background-color:#fff; color:#000;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fff; padding:20px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" border="0" style="background-color:#fff; border-collapse:collapse;">

                    <!-- Header -->
                    <tr>
                        <td style="padding:20px 0; text-align:center; font-size:24px; font-weight:bold; text-transform: uppercase;">
                            Your Verification Code
                        </td>
                    </tr>

                    <!-- Message -->
                    <tr>
                        <td style="padding:0 30px 20px 30px; font-size:16px; line-height:1.5; color:#000;">
                            Hello,<br><br>
                            To complete your registration or account recovery, please use the following verification code:
                        </td>
                    </tr>

                    <!-- Code Box -->
                    <tr>
                        <td style="padding:20px 30px; text-align:center; background-color:#e6f2fa; border-radius:8px; font-size:16px; line-height:1.5; color:#000;">
                            <div style="font-weight:bold; margin-bottom:10px;">VERIFICATION CODE</div>
                            <div style="font-size:38px;font-family: Verdana, sans-serif; font-weight:bold; margin-bottom:10px;">{{$otp}}</div>
                            <div style="font-size:14px; color:#555;">
                                Your code is valid for the next 10 minutes. Please enter it on the verification page to proceed.
                            </div>
                        </td>
                    </tr>

                    <!-- Info -->
                    <tr>
                        <td style="padding:20px 30px; font-size:14px; line-height:1.5; color:#000;">
                            If you did not request this verification, please ignore this email. Your account security is important to us.<br><br>
                            For security reasons, do not share this code with anyone.
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:20px 30px; background-color:#f5c68b; text-align:center; font-size:12px; color:#000;">
                            This is an automated message, please do not reply.<br><br>
                            <img
                                src="https://github.com/vybekid1/fcs/blob/main/assets/images/logo.png?raw=true"
                                alt="{{ config('app.name') }} Logo"
                                style="width:80px; display:block; margin:0 auto 5px;"
                            >
                            &copy;{{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                        </td>
                    </tr>


                </table>
            </td>
        </tr>
    </table>

</body>
</html>
