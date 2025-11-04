<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Activated</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 40px 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .header .emoji {
            font-size: 48px;
            margin-bottom: 15px;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            color: #333333;
            margin-bottom: 20px;
        }
        .main-message {
            font-size: 16px;
            color: #555555;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        .plan-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            margin: 30px 0;
        }
        .plan-details h2 {
            color: #667eea;
            margin-top: 0;
            font-size: 22px;
            margin-bottom: 15px;
        }
        .plan-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .plan-info-item {
            flex: 1;
        }
        .plan-info-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .plan-info-value {
            font-size: 20px;
            font-weight: 600;
            color: #333333;
        }
        .features {
            margin-top: 20px;
        }
        .features h3 {
            font-size: 16px;
            color: #333333;
            margin-bottom: 15px;
        }
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .feature-list li {
            padding: 10px 0;
            padding-left: 30px;
            position: relative;
            color: #555555;
            font-size: 15px;
        }
        .feature-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #28a745;
            font-weight: bold;
            font-size: 18px;
        }
        .next-steps {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            margin: 30px 0;
            border-radius: 4px;
        }
        .next-steps h3 {
            margin-top: 0;
            color: #856404;
            font-size: 16px;
        }
        .next-steps p {
            margin-bottom: 10px;
            color: #856404;
        }
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            text-decoration: none;
            padding: 14px 32px;
            border-radius: 6px;
            font-weight: 600;
            margin: 20px 0;
            text-align: center;
            font-size: 16px;
        }
        .billing-info {
            font-size: 14px;
            color: #6c757d;
            margin: 30px 0;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 6px;
        }
        .billing-info strong {
            color: #333333;
        }
        .support {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #e9ecef;
            font-size: 14px;
            color: #6c757d;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 30px;
            text-align: center;
            font-size: 13px;
            color: #6c757d;
        }
        .footer a {
            color: #667eea;
            text-decoration: none;
        }
        @media only screen and (max-width: 600px) {
            .content {
                padding: 30px 20px;
            }
            .plan-details {
                padding: 20px;
            }
            .plan-info {
                flex-direction: column;
            }
            .plan-info-item {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="emoji">🎉</div>
            <h1>Welcome to {{ $planName }}!</h1>
        </div>
        
        <div class="content">
            <div class="greeting">
                Hi {{ $userName }},
            </div>
            
            <div class="main-message">
                <p><strong>Congratulations!</strong> Your subscription payment was successful, and your <strong>{{ $planName }}</strong> plan is now active.</p>
                <p>Thank you for choosing InvoiceRemindr! We're excited to help you streamline your invoice management and never miss a payment reminder again.</p>
            </div>
            
            <div class="plan-details">
                <h2>Your Subscription Details</h2>
                
                <div class="plan-info">
                    <div class="plan-info-item">
                        <div class="plan-info-label">Plan</div>
                        <div class="plan-info-value">{{ $planName }}</div>
                    </div>
                    <div class="plan-info-item">
                        <div class="plan-info-label">Price</div>
                        <div class="plan-info-value">{{ $planPrice }}</div>
                    </div>
                </div>
                
                <div class="features">
                    <h3>What's Included:</h3>
                    <ul class="feature-list">
                        @if($invoiceLimit)
                            <li>Track up to <strong>{{ $invoiceLimit }}</strong> unpaid invoices</li>
                        @else
                            <li><strong>Unlimited</strong> unpaid invoices</li>
                        @endif
                        
                        @if(!empty($planFeatures))
                            @foreach($planFeatures as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        @else
                            <li>Unlimited email reminders</li>
                            <li>CSV import functionality</li>
                            <li>Advanced dashboard analytics</li>
                            <li>Priority email support</li>
                            <li>Customizable reminder schedules</li>
                        @endif
                    </ul>
                </div>
            </div>
            
            <div class="next-steps">
                <h3>🚀 Get Started Now</h3>
                <p>Here's what you can do next:</p>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Import your existing invoices using our CSV import tool</li>
                    <li>Create your first invoice and add client details</li>
                    <li>Set up custom reminder schedules for different clients</li>
                    <li>Explore the advanced dashboard to track your invoices</li>
                </ul>
            </div>
            
            <center>
                <a href="{{ config('app.frontend_url') }}/dashboard" class="cta-button">
                    Go to Dashboard
                </a>
            </center>
            
            <div class="billing-info">
                <strong>📅 Billing Information</strong><br>
                Subscription activated on: <strong>{{ $subscriptionDate }}</strong><br>
                @if($nextBillingDate)
                    Next billing date: <strong>{{ $nextBillingDate }}</strong><br>
                @endif
                Billing cycle: <strong>{{ ucfirst($billingInterval) }}</strong>
            </div>
            
            <div class="support">
                <strong>Need Help?</strong><br>
                We're here to support you! If you have any questions or need assistance:
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Visit our <a href="{{ config('app.frontend_url') }}/settings" style="color: #667eea;">Settings</a> page to manage your subscription</li>
                    <li>Check out our documentation for tips and best practices</li>
                    <li>Contact our support team at <a href="mailto:support@invoiceremindr.com" style="color: #667eea;">support@invoiceremindr.com</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p>
                <strong>InvoiceRemindr</strong><br>
                Never miss a payment reminder again
            </p>
            <p style="margin-top: 15px;">
                <a href="{{ config('app.frontend_url') }}/subscription">Manage Subscription</a> • 
                <a href="{{ config('app.frontend_url') }}/settings">Settings</a> • 
                <a href="mailto:support@invoiceremindr.com">Support</a>
            </p>
            <p style="margin-top: 15px; color: #adb5bd; font-size: 12px;">
                You received this email because you subscribed to InvoiceRemindr.<br>
                © {{ date('Y') }} InvoiceRemindr. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
