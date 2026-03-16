<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { background-color: #94D567; padding: 30px; text-align: center; }
        .header h1 { color: white; margin: 0; font-size: 28px; font-weight: bold; }
        .content { padding: 40px 30px; }
        .otp-box { background-color: #f8f9fa; border: 2px dashed #94D567; border-radius: 10px; padding: 20px; text-align: center; margin: 20px 0; }
        .otp-code { font-size: 32px; font-weight: bold; color: #94D567; letter-spacing: 5px; margin: 10px 0; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 14px; }
        .warning { background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>BENIN PROPERTIES</h1>
        </div>
        <div class="content">
            <h2 style="color: #333; margin-bottom: 20px;">Password Reset Request</h2>
            <p style="color: #555; line-height: 1.6;">Hello <strong>{{ $userName }}</strong>,</p>
            <p style="color: #555; line-height: 1.6;">You have requested to reset your password. Please use the OTP code below to proceed:</p>
            
            <div class="otp-box">
                <p style="margin: 0; color: #666;">Your OTP Code</p>
                <div class="otp-code">{{ $otp }}</div>
                <p style="margin: 0; color: #666; font-size: 14px;">Valid for 10 minutes</p>
            </div>
            
            <div class="warning">
                <p style="margin: 0; color: #856404;"><strong>Security Notice:</strong> If you did not request this password reset, please ignore this email and contact our support team immediately.</p>
            </div>
            
            <p style="color: #555; line-height: 1.6;">For your security, this OTP will expire in <strong>10 minutes</strong>.</p>
        </div>
        <div class="footer">
            <p>Best regards,<br><strong>BENIN Properties Team</strong></p>
            <p style="margin-top: 15px;">This is an automated message, please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>