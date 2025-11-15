<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to InvoiceRemindr</title>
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
        .features {
            background-color: #f9fafb;
            border-radius: 8px;
            padding: 24px;
            margin: 30px 0;
        }
        .features h3 {
            color: #1f2937;
            font-size: 18px;
            margin-top: 0;
            margin-bottom: 16px;
        }
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .feature-item {
            display: flex;
            align-items: center;
            padding: 8px 0;
            color: #4b5563;
        }
        .feature-icon {
            width: 20px;
            height: 20px;
            background-color: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
        }
        .button {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 20px 0;
            transition: transform 0.2s;
        }
        .button:hover {
            transform: translateY(-2px);
        }
        .info-box {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 16px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-box p {
            margin: 0;
            color: #1e40af;
            font-size: 14px;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
                <span class="logo-text">InvoiceRemindr</span>
            </div>
            <h1>🎉 Welcome Aboard!</h1>
        </div>
        
        <div class="content">
            <div class="greeting">Hi {{ $userName }},</div>
            
            <div class="message">
                <p>Thank you for registering with <strong>InvoiceRemindr</strong>! We're excited to help you automate your payment reminders and streamline your invoice management.</p>
                
                <p>Your account has been successfully created with the email: <strong>{{ $userEmail }}</strong></p>
            </div>
            
            <div class="info-box">
                <p><strong>💡 Pro Tip:</strong> Start by importing your clients and invoices via CSV for a quick setup!</p>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ config('app.frontend_url') }}/dashboard" class="button">
                    Get Started →
                </a>
            </div>
            
            <div class="features">
                <h3>What's Next?</h3>
                <ul class="feature-list">
                    <li class="feature-item">
                        <div class="feature-icon">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span>Configure your SMTP settings for sending emails</span>
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span>Add your first client and invoice</span>
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span>Customize your email templates</span>
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span>Set up automated reminder schedules</span>
                    </li>
                </ul>
            </div>
            
            <div class="message">
                <p>If you have any questions or need assistance, feel free to reach out to our support team. We're here to help!</p>
                
                <p>Happy invoicing! 🚀</p>
                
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

