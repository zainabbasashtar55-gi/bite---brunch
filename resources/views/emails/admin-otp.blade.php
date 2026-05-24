<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f4f6;
            padding: 20px;
            margin: 0;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 28px;
            margin-bottom: 10px;
        }

        h2 {
            color: #1f2937;
            margin: 0 0 8px 0;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
        }

        .otp-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 8px;
            text-align: center;
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .info-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .warning {
            color: #dc2626;
            font-size: 13px;
            font-weight: 500;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #9ca3af;
            text-align: center;
        }

        .btn {
            display: inline-block;
            background: #4f46e5;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">🔐</div>
            <h2>Admin Login Verification</h2>
            <p class="subtitle">PineBook Dashboard Security</p>
        </div>

        <p>Hello <strong>{{ $adminName }}</strong>,</p>
        <p>We received a login request for your admin account. Use this OTP to complete your authentication:</p>

        <div class="otp-box">{{ $otp }}</div>

        <div class="info-box">
            <p style="margin: 0; color: #92400e; font-size: 14px;">
                ⏰ This OTP expires in <strong>5 minutes</strong><br>
                🔒 Never share this code with anyone
            </p>
        </div>

        <p class="warning">
            If you didn't request this login, someone may be trying to access your account.
            Please secure your account immediately.
        </p>

        <div class="footer">
            <p>This is an automated security email from PineBook.</p>
            <p>© {{ date('Y') }} PineBook. All rights reserved.</p>
        </div>
    </div>
</body>

</html>
