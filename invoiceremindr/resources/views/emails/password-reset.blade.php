<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password - InvoiceRemindr</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            padding: 40px 30px;
            text-align: center;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .logo-icon {
            width: 48px;
            height: 48px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-text {
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 20px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
        }
        .message {
            color: #4b5563;
            margin-bottom: 30px;
            line-height: 1.7;
        }
        .reset-box {
            background: linear-gradient(135deg, #eff6ff 0%, #f3f4f6 100%);
            border: 2px solid #3b82f6;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
        }
        .reset-box h2 {
            color: #1f2937;
            font-size: 18px;
            margin-top: 0;
            margin-bottom: 20px;
        }
        .button {
            display: inline-block;
            padding: 16px 40px;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            transition: transform 0.2s;
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.3);
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(59, 130, 246, 0.4);
        }
        .security-notice {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 16px;
            margin: 30px 0;
            border-radius: 4px;
        }
        .security-notice p {
            margin: 0;
            color: #92400e;
            font-size: 14px;
        }
        .security-notice strong {
            color: #78350f;
        }
        .alternative-link {
            margin-top: 30px;
            padding: 20px;
            background-color: #f9fafb;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .alternative-link p {
            margin: 0 0 10px 0;
            color: #6b7280;
            font-size: 14px;
        }
        .alternative-link a {
            color: #3b82f6;
            word-break: break-all;
            font-size: 12px;
        }
        .footer {
            background-color: #f9fafb;
            padding: 30px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            border-top: 1px solid #e5e7eb;
        }
        .footer p {
            margin: 8px 0;
        }
        .footer a {
            color: #3b82f6;
            text-decoration: none;
        }
        .expiry-note {
            text-align: center;
            color: #6b7280;
            font-size: 13px;
            margin-top: 20px;
        }
        .icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
                <span class="logo-text">InvoiceRemindr</span>
            </div>
            <h1>Reset Your Password</h1>
        </div>
        
        <div class="content">
            <div class="greeting">Hi {{ $userName }},</div>
            
            <div class="message">
                <p>We received a request to reset the password for your <strong>InvoiceRemindr</strong> account.</p>
                
                <p>Click the button below to create a new password:</p>
            </div>
            
            <div class="reset-box">
                <div class="icon-wrapper">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h2>Click the button below to reset your password</h2>
                <a href="{{ $resetUrl }}" class="button">
                    🔑 Reset Password
                </a>
                <p class="expiry-note">This link will expire in 60 minutes</p>
            </div>
            
            <div class="security-notice">
                <p><strong>🔒 Security Note:</strong> If you didn't request a password reset, you can safely ignore this email. Your password will remain unchanged and your account is secure.</p>
            </div>
            
            <div class="message">
                <p><strong>For your security:</strong></p>
                <ul style="color: #4b5563; line-height: 1.8;">
                    <li>This link is valid for 1 hour only</li>
                    <li>You can only use this link once</li>
                    <li>If the link expires, request a new one</li>
                    <li>Never share this link with anyone</li>
                </ul>
            </div>
            
            <div class="alternative-link">
                <p><strong>Button not working?</strong> Copy and paste this link into your browser:</p>
                <a href="{{ $resetUrl }}">{{ $resetUrl }}</a>
            </div>
            
            <div class="message" style="margin-top: 30px;">
                <p>If you have any questions or need assistance, feel free to reach out to our support team.</p>
                
                <p style="margin-top: 30px;">
                    Best regards,<br>
                    <strong>The InvoiceRemindr Team</strong>
                </p>
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} InvoiceRemindr. All rights reserved.</p>
            <p>
                <a href="{{ config('app.frontend_url') }}">Visit our website</a> | 
                <a href="{{ config('app.frontend_url') }}/support">Get Support</a>
            </p>
        </div>
    </div>
</body>
</html>
