# AWS SES Setup Guide

This guide explains how to configure Amazon SES for sending invoice reminder emails from InvoiceRemindr.

## Overview

InvoiceRemindr now uses a **platform email approach** where all emails are sent from a single verified email address (e.g., `noreply@invoiceremindr.com`) with Reply-To headers set to the user's email. This simplifies the setup process and eliminates the need for users to configure their own SMTP servers.

### Benefits

- **Simpler for users**: No SMTP configuration required
- **Better deliverability**: Professional email infrastructure
- **Cost-effective**: $0.10 per 1,000 emails with AWS SES
- **Reliable**: AWS infrastructure with high uptime
- **Reply functionality**: Clients can still reply directly to users via Reply-To headers

## Architecture

```
┌─────────────┐
│  Your App   │
└──────┬──────┘
       │
       │ (Laravel Mail)
       ▼
┌─────────────────────┐
│    AWS SES          │
│                     │
│ From: noreply@      │
│       invoiceremindr│
│       .com          │
│                     │
│ Reply-To: user@     │
│          email.com  │
└──────┬──────────────┘
       │
       ▼
┌─────────────┐
│   Client    │
│             │
│ Sees: From  │
│ platform    │
│             │
│ Replies go  │
│ to user's   │
│ email       │
└─────────────┘
```

## Step 1: AWS Account Setup

1. **Create AWS Account** (if you don't have one)
   - Go to https://aws.amazon.com/
   - Click "Create an AWS Account"
   - Follow the registration process

2. **Navigate to SES Console**
   - Go to https://console.aws.amazon.com/ses/
   - Select your preferred region (e.g., `us-east-1`)

## Step 2: Verify Your Domain

### Option A: Verify Domain (Recommended)

1. **Add Domain**
   - In SES Console, go to "Verified identities"
   - Click "Create identity"
   - Select "Domain"
   - Enter your domain: `invoiceremindr.com`

2. **Configure DNS Records**
   - AWS will provide DNS records to add
   - Add these records to your DNS provider:
     - **DKIM records** (3 CNAME records) - for email authentication
     - **MX record** (optional) - for receiving bounce notifications
     - **TXT record** - for domain verification

3. **Wait for Verification**
   - Verification typically takes 5-10 minutes
   - Check status in SES Console

### Option B: Verify Single Email (For Testing)

1. **Add Email Address**
   - In SES Console, go to "Verified identities"
   - Click "Create identity"
   - Select "Email address"
   - Enter: `noreply@invoiceremindr.com`

2. **Confirm Verification**
   - Check the email inbox
   - Click verification link in AWS email

## Step 3: Request Production Access

**Important**: New AWS accounts start in "Sandbox mode" with limitations:
- Can only send to verified email addresses
- Limited to 200 emails per day
- Limited to 1 email per second

### Request Production Access

1. **Open Support Case**
   - In SES Console, click "Get set up" or "Request production access"
   - Fill out the form:
     - **Use case description**: "Sending invoice reminder emails to clients"
     - **Email content**: "Automated invoice payment reminders"
     - **Bounce handling**: "We monitor bounces and handle them appropriately"
     - **Compliance**: "Emails are only sent to clients who have outstanding invoices"

2. **Typical Approval Time**
   - Usually approved within 24 hours
   - AWS may ask follow-up questions

## Step 4: Create IAM User for Application

1. **Go to IAM Console**
   - Navigate to https://console.aws.amazon.com/iam/

2. **Create New User**
   - Click "Users" → "Add users"
   - Username: `invoiceremindr-ses`
   - Access type: "Programmatic access"

3. **Attach Policy**
   - Click "Attach policies directly"
   - Search for and select: `AmazonSESFullAccess`
   - Or create custom policy:
     ```json
     {
       "Version": "2012-10-17",
       "Statement": [
         {
           "Effect": "Allow",
           "Action": [
             "ses:SendEmail",
             "ses:SendRawEmail"
           ],
           "Resource": "*"
         }
       ]
     }
     ```

4. **Save Credentials**
   - **IMPORTANT**: Copy the Access Key ID and Secret Access Key
   - You won't be able to see the secret key again
   - Store them securely

## Step 5: Configure Laravel Application

1. **Update Production `.env` File**

```env
# Change mailer to SES
MAIL_MAILER=ses

# Platform email (must be verified in SES)
MAIL_FROM_ADDRESS="noreply@invoiceremindr.com"
MAIL_FROM_NAME="InvoiceRemindr"

# AWS Credentials (from IAM user created above)
AWS_ACCESS_KEY_ID=your_access_key_id_here
AWS_SECRET_ACCESS_KEY=your_secret_access_key_here

# AWS Region (where you verified your domain)
AWS_DEFAULT_REGION=us-east-1
AWS_SES_REGION=us-east-1
```

2. **Install AWS SDK** (if not already installed)

```bash
composer require aws/aws-sdk-php
```

3. **Clear Config Cache** (in production)

```bash
php artisan config:clear
php artisan cache:clear
```

## Step 6: Test Email Sending

### Test in Laravel Tinker

```bash
php artisan tinker
```

```php
Mail::raw('Test email from InvoiceRemindr', function ($message) {
    $message->to('your-email@example.com')
            ->subject('Test Email')
            ->replyTo('reply@example.com', 'Reply Name');
});
```

### Check Email Headers

When you receive the test email, check the headers:
- **From**: `noreply@invoiceremindr.com`
- **Reply-To**: `reply@example.com`
- **Return-Path**: AWS SES address

## Step 7: Monitor Email Sending

### SES Console Monitoring

1. **Check Sending Statistics**
   - Go to SES Console → "Account dashboard"
   - View: Sends, Bounces, Complaints

2. **Set Up SNS Notifications** (Recommended)
   - Configure SNS topics for:
     - Bounces
     - Complaints
     - Deliveries
   - Add webhook endpoints to handle these events

### Laravel Logs

Monitor logs for email errors:

```bash
tail -f storage/logs/laravel.log | grep -i mail
```

## Common Issues and Solutions

### Issue 1: "Email address is not verified"

**Error**: `Email address is not verified. The following identities failed the check in region US-EAST-1: noreply@invoiceremindr.com`

**Solution**:
- Verify the email address or domain in SES Console
- Make sure you're using the correct region
- Wait for verification to complete

### Issue 2: "Daily sending quota exceeded"

**Error**: `Maximum sending rate exceeded`

**Solution**:
- You're still in Sandbox mode
- Request production access (Step 3)
- Or verify all recipient email addresses for testing

### Issue 3: "Access Denied"

**Error**: `User: arn:aws:iam::xxx:user/xxx is not authorized to perform: ses:SendEmail`

**Solution**:
- Check IAM user has correct permissions
- Verify Access Key ID and Secret Key are correct
- Ensure policy is attached to the IAM user

### Issue 4: "Configuration set does not exist"

**Solution**:
- Remove any configuration set references in your mail config
- Configuration sets are optional

## Cost Estimation

### AWS SES Pricing (as of 2024)

| Volume | Price |
|--------|-------|
| First 1,000 emails | **FREE** (if sent from EC2) |
| First 62,000 emails/month | $0.10 per 1,000 |
| Beyond 62,000 | Tiered pricing |

**Example Calculations:**

- **1,000 emails/month**: $0.10 (or FREE from EC2)
- **10,000 emails/month**: $1.00
- **50,000 emails/month**: $5.00
- **100,000 emails/month**: $10.00

**Data transfer**: $0.12 per GB

### Comparison with Other Providers

| Provider | 50k emails/month | Notes |
|----------|------------------|-------|
| **AWS SES** | **$5.00** | Most cost-effective, requires setup |
| Resend | $20.00 | Simpler API, better DX |
| SendGrid | $19.95 | Includes email validation |
| Mailgun | $35.00 | More features included |

## Production Checklist

- [ ] Domain verified in AWS SES
- [ ] Production access approved
- [ ] IAM user created with SES permissions
- [ ] `.env` configured with AWS credentials
- [ ] Test email sent successfully
- [ ] Reply-To headers working correctly
- [ ] Bounce/complaint handling configured
- [ ] Monitoring and alerts set up
- [ ] DKIM and SPF records configured
- [ ] Email sending limits understood

## Security Best Practices

1. **Credential Management**
   - Never commit AWS credentials to Git
   - Use environment variables
   - Rotate keys regularly
   - Use AWS Secrets Manager in production

2. **IAM Permissions**
   - Follow principle of least privilege
   - Only grant `ses:SendEmail` and `ses:SendRawEmail`
   - Create separate IAM users per environment

3. **Email Authentication**
   - Configure DKIM (automatically done by SES)
   - Set up SPF record for your domain
   - Consider DMARC policy

4. **Rate Limiting**
   - Respect SES sending limits
   - Implement exponential backoff for retries
   - Monitor bounce rates

## Support and Resources

- **AWS SES Documentation**: https://docs.aws.amazon.com/ses/
- **Laravel Mail Documentation**: https://laravel.com/docs/11.x/mail
- **AWS SES Pricing**: https://aws.amazon.com/ses/pricing/
- **AWS Support**: https://console.aws.amazon.com/support/

## Migration from SMTP

If you were previously using user-configured SMTP:

1. **Database Migration**: No changes needed - SMTP fields remain but are unused
2. **User Communication**: Notify users that SMTP configuration is no longer required
3. **Frontend Updates**: Remove or hide SMTP settings UI
4. **Testing**: Verify all email types work with new platform email

## Rollback Plan

If you need to revert to SMTP:

1. Change `.env`: `MAIL_MAILER=smtp`
2. Restore `configureUserMail()` method in `SendReminderEmailJob`
3. Update `InvoiceReminder` mailable to use `from` instead of `replyTo`
4. Clear config cache: `php artisan config:clear`

---

**Last Updated**: January 3, 2026
**Version**: 1.0
