<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your OTP Code - SRC E-voting System</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #003366, #002244);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            border: 1px solid #ddd;
            border-top: none;
        }
        .otp-box {
            background: linear-gradient(135deg, #003366, #002244);
            border-radius: 10px;
            padding: 30px;
            margin: 25px 0;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .otp-code {
            font-size: 48px;
            font-weight: bold;
            color: #ffd700;
            letter-spacing: 10px;
            font-family: 'Courier New', monospace;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #003366;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; color: white;">SRC E-voting System</h1>
        <p style="margin:10px 0 0; opacity:0.9;">University of Botswana</p>
    </div>
    
    <div class="content">
        <h2 style="color: #003366;">Hello, {{ $user->name }}!</h2>
        
        <p>You have requested to log in to the SRC E-voting System. Use the following One-Time Password (OTP) to complete your login:</p>
        
        <div class="otp-box">
            <div style="color: white; margin-bottom: 10px; font-size: 14px;">Your OTP Code</div>
            <div class="otp-code">{{ $otp }}</div>
            <div style="color: white; margin-top: 10px; font-size: 12px;">Valid for 10 minutes</div>
        </div>
        
        <div class="warning">
            <strong>⚠️ Important Security Notice:</strong>
            <ul style="margin: 10px 0 0 20px;">
                <li>Never share this OTP with anyone</li>
                <li>Our staff will never ask for your OTP</li>
                <li>If you didn't request this, please ignore this email</li>
            </ul>
        </div>
        
        <p><strong>Login Details:</strong></p>
        <ul>
            <li><strong>Email:</strong> {{ $user->email }}</li>
            <li><strong>Time:</strong> {{ now()->format('F j, Y, g:i a') }}</li>
            <li><strong>IP Address:</strong> {{ request()->ip() }}</li>
        </ul>
        
        <hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;">
        
        <p style="font-size: 14px; color: #666;">
            If you did not attempt to log in, please contact the IT department immediately at 
            <a href="mailto:it@ub.ac.bw" style="color: #003366;">it@ub.ac.bw</a>
        </p>
    </div>
    
    <div class="footer">
        <p>&copy; {{ date('Y') }} University of Botswana. All rights reserved.</p>
        <p>This is an automated message, please do not reply.</p>
        <p style="margin-top: 10px;">
            <a href="#" style="color: #003366; text-decoration: none;">Privacy Policy</a> |
            <a href="#" style="color: #003366; text-decoration: none;">Contact Support</a>
        </p>
    </div>
</body>
</html>