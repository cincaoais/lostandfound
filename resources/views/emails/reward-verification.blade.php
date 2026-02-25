<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reward Verification Code</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f7f8fc;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 40px 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 40px 30px;
        }
        .verification-section {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            margin: 20px 0;
        }
        .verification-code {
            font-size: 36px;
            font-weight: bold;
            color: #2d3748;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            background-color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            border-radius: 8px;
            display: inline-block;
            margin: 10px 0;
            border: 2px dashed #667eea;
        }
        .reward-info {
            background-color: #f7fafc;
            border-left: 4px solid #4299e1;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }
        .instructions {
            background-color: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .instructions h3 {
            color: #c53030;
            margin-top: 0;
            display: flex;
            align-items: center;
        }
        .instructions h3::before {
            content: "⚠️";
            margin-right: 8px;
        }
        .footer {
            background-color: #edf2f7;
            text-align: center;
            padding: 30px;
            font-size: 14px;
            color: #718096;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            margin: 20px 0;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .highlight {
            color: #667eea;
            font-weight: 600;
        }
        .small-text {
            font-size: 12px;
            color: #a0aec0;
            margin-top: 10px;
        }
        .emoji {
            font-size: 24px;
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎁 Reward Verification</h1>
            <p>Verify your reward claim to complete the process</p>
        </div>
        
        <div class="content">
            <h2>Hello, <span class="highlight">{{ $username }}</span>! 👋</h2>
            
            <p>Great news! Your reward claim has been submitted successfully. To complete the process and secure your reward, please verify your claim using the code below.</p>
            
            <div class="reward-info">
                <h3 style="margin-top: 0; color: #2d3748;">📦 Claimed Reward</h3>
                <p style="font-size: 18px; font-weight: 600; color: #4299e1; margin: 5px 0;">{{ $rewardName }}</p>
                <p style="margin: 0; color: #718096;">Claim ID: #{{ $claimId }}</p>
            </div>
            
            <div class="verification-section">
                <h3 style="margin-top: 0; color: #2d3748;">🔐 Your Verification Code</h3>
                <div class="verification-code">{{ $verificationCode }}</div>
                <p style="margin-bottom: 0; color: #4a5568;">Enter this code on the rewards page to verify your claim</p>
                <div class="small-text">This code expires in 24 hours</div>
            </div>
            
            <div class="instructions">
                <h3>Important Instructions</h3>
                <ul style="margin: 0; padding-left: 20px;">
                    <li>Log in to your account and go to the <strong>Rewards</strong> page</li>
                    <li>Find your pending claim and click <strong>"Verify Claim"</strong></li>
                    <li>Enter the verification code exactly as shown above</li>
                    <li>Once verified, your reward will be ready for collection at <strong>DSA</strong></li>
                </ul>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ config('app.url') }}/rewards" class="btn">Verify My Claim Now</a>
            </div>
            
            <div style="background-color: #f0fff4; border: 1px solid #9ae6b4; border-radius: 8px; padding: 20px; margin: 20px 0;">
                <h4 style="color: #276749; margin-top: 0;">📍 Collection Information</h4>
                <p style="margin: 5px 0; color: #2f855a;">
                    <strong>Location:</strong> DSA Office<br>
                    <strong>What to bring:</strong> Your account username and a valid ID<br>
                    <strong>Collection hours:</strong> Monday - Friday, 9:00 AM - 5:00 PM
                </p>
            </div>
            
            <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 30px 0;">
            
            <div style="font-size: 14px; color: #718096;">
                <p><strong>Need help?</strong></p>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Didn't receive the code? Check your spam folder</li>
                    <li>Code expired? You can request a new one from the rewards page</li>
                    <li>Having issues? Contact our support team</li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>Secure Lost & Found System</strong></p>
            <p>This email was sent to verify your reward claim. Please do not share this verification code with anyone.</p>
            <div class="small-text" style="margin-top: 20px;">
                If you didn't request this reward claim, please contact our support team immediately.
            </div>
        </div>
    </div>
</body>
</html>