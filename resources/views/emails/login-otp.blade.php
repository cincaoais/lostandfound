<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Login OTP Code</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f7f7f7;
        }
        .email-container {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #ff6b6b 0%, #ffa500 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 300;
        }
        .content {
            padding: 40px 30px;
            text-align: center;
        }
        .otp-code {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 40px;
            border-radius: 10px;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 8px;
            margin: 30px 0;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .welcome-text {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
            font-size: 14px;
            color: #6c757d;
        }
        .security-note {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
            text-align: left;
        }
        .security-note strong {
            color: #856404;
        }
        .warning-box {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🔐 Login Verification</h1>
        </div>
        
        <div class="content">
            <div class="welcome-text">
                Hello <strong>{{ $username }}</strong>! 👋
            </div>
            
            <p>Someone is trying to sign in to your <strong>Lost and Found System</strong> account.</p>
            
            <p>Your One-Time Password (OTP) is:</p>
            
            <div class="otp-code">
                {{ $otpCode }}
            </div>
            
            <div class="security-note">
                <p><strong>⏰ Time Limit:</strong> This OTP code will expire in <strong>10 minutes</strong>.</p>
                <p><strong>🔒 Security:</strong> Enter this code on the login verification page to complete your sign-in.</p>
                <p><strong>📱 One-Time Use:</strong> This code can only be used once.</p>
            </div>
            
            <div class="warning-box">
                <strong>⚠️ Important Security Notice:</strong><br>
                If you did not attempt to sign in, please ignore this email or contact our support team immediately. 
                Someone may be trying to access your account without authorization.
            </div>
            
            <p style="color: #6c757d; font-size: 14px; margin-top: 30px;">
                This is an automated security email. Please do not reply to this message.
            </p>
        </div>
        
        <div class="footer">
            <p><strong>Lost and Found System</strong></p>
            <p>Keeping your account secure is our priority.</p>
            <p>Need help? Contact our support team.</p>
        </div>
    </div>
</body>
</html>