# Quick Test Guide: Subscription Success Flow

This guide will help you quickly test the subscription success notification feature.

## Prerequisites

1. **Stripe CLI installed and logged in**
2. **Backend running** (Laravel)
3. **Frontend running** (Vue)
4. **Queue worker running**
5. **Mail configured** (Mailtrap or MailHog for development)

---

## Quick Test (5 minutes)

### Step 1: Start All Services

```bash
# Terminal 1: Start Laravel (with Docker/Sail)
cd invoiceremindr
./vendor/bin/sail up

# Terminal 2: Start Queue Worker
./vendor/bin/sail artisan queue:work

# Terminal 3: Start Stripe Webhook Listener
stripe listen --forward-to http://localhost:8000/api/webhooks/stripe

# Terminal 4: Start Frontend
cd frontend
npm run dev
```

### Step 2: Create Test Subscription

1. **Open browser:** http://localhost:5173
2. **Login** with test user or register new account
3. **Go to subscription page:** Click on "Subscription" or navigate to `/subscription`
4. **Select a paid plan:** Click "Subscribe" on Pro or Business plan
5. **Enter test card details:**
   - Card: `4242 4242 4242 4242`
   - Expiry: Any future date (e.g., `12/34`)
   - CVC: Any 3 digits (e.g., `123`)
   - ZIP: Any 5 digits (e.g., `12345`)
6. **Click "Subscribe Now"**

### Step 3: Verify Success

**✓ Frontend:**
- [ ] Should redirect to `/subscription/thank-you`
- [ ] Page should load with success checkmark
- [ ] Plan details should display correctly
- [ ] Features list should appear
- [ ] Billing dates should show
- [ ] Action cards should be clickable

**✓ Email:**
- [ ] Check your mail inbox (Mailtrap/MailHog)
- [ ] Email subject: "Your [Plan Name] Subscription is Active! 🎉"
- [ ] Email body renders correctly with plan details
- [ ] Links in email work

**✓ Backend:**
- [ ] Check Laravel logs: `tail -f storage/logs/laravel.log`
- [ ] Look for: `Subscription activation email sent`
- [ ] Subscription status in DB should be `active`

### Step 4: Quick Navigation Test

From the thank you page, test these actions:
- [ ] Click "Create Invoice" → Should go to `/invoices/new`
- [ ] Click "Import Invoices" → Should go to `/import`
- [ ] Click "Set Up Reminders" → Should go to `/reminder-schedules`
- [ ] Click "View Dashboard" → Should go to `/dashboard`
- [ ] Click "Go to Dashboard" (main button) → Should go to `/dashboard`

---

## Alternative: Test with Webhook Trigger

If you don't want to complete a full checkout:

### Step 1: Create Incomplete Subscription Manually

```bash
./vendor/bin/sail artisan tinker
```

```php
$user = User::first();
$plan = Plan::where('name', 'Pro')->first();

// Create incomplete subscription
$subscription = Subscription::create([
    'user_id' => $user->id,
    'plan_id' => $plan->id,
    'stripe_subscription_id' => 'sub_test_' . uniqid(),
    'status' => 'incomplete',
]);

$user->update(['subscription_id' => $subscription->id]);

echo "Subscription ID: " . $subscription->id . "\n";
echo "Stripe Subscription ID: " . $subscription->stripe_subscription_id . "\n";
```

### Step 2: Trigger Webhook

Create a test event file `test-webhook.json`:

```json
{
  "id": "evt_test",
  "type": "invoice.payment_succeeded",
  "data": {
    "object": {
      "id": "in_test",
      "subscription": "sub_test_xxxxx",
      "payment_intent": "pi_test",
      "amount_paid": 1999,
      "currency": "usd",
      "number": "INV-001"
    }
  }
}
```

**Note:** Replace `sub_test_xxxxx` with the actual `stripe_subscription_id` from step 1.

Send the webhook:

```bash
curl -X POST http://localhost:8000/api/webhooks/stripe \
  -H "Content-Type: application/json" \
  -H "Stripe-Signature: test_signature" \
  -d @test-webhook.json
```

**Note:** This will fail signature verification. Better to use Stripe CLI:

```bash
# With actual Stripe test event
stripe trigger invoice.payment_succeeded
```

But you'll need to match the subscription ID in Stripe with your local DB.

---

## Verify Email Sending

### Check Queue Jobs

```bash
# List pending jobs
./vendor/bin/sail artisan queue:work --once

# Check failed jobs
./vendor/bin/sail artisan queue:failed

# Retry failed jobs
./vendor/bin/sail artisan queue:retry all
```

### Check Mail in Mailtrap

1. Go to https://mailtrap.io
2. Login to your account
3. Select your inbox
4. Look for latest email
5. Click on HTML/Text tabs to preview
6. Test email client compatibility (Gmail, Outlook, etc.)

### Check Mail in MailHog

1. Go to http://localhost:8025
2. Look for latest email
3. Click to view HTML preview
4. Check source to verify HTML structure

---

## Debug Common Issues

### Issue: Email Not Sending

**Quick Fix:**
```bash
# Check if queue worker is running
ps aux | grep "queue:work"

# Start worker if not running
./vendor/bin/sail artisan queue:work

# Check logs
tail -f storage/logs/laravel.log | grep "email"
```

### Issue: Thank You Page Blank

**Quick Fix:**
```bash
# Check browser console for errors
# Open DevTools → Console tab

# Check if subscription exists
./vendor/bin/sail artisan tinker
>>> $user = User::find(1);
>>> $user->subscription;

# Check API response
curl -X GET http://localhost:8000/api/subscriptions/current \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Issue: Redirect Not Working

**Quick Fix:**
```javascript
// In browser console on checkout page
router.push({ name: 'subscription-thank-you' })

// Check if route exists
router.getRoutes().find(r => r.name === 'subscription-thank-you')
```

---

## Visual Verification Checklist

### Email Preview

Open email in Mailtrap and verify:
- [ ] **Header:** Purple gradient with 🎉 emoji
- [ ] **Subject:** "Your [Plan Name] Subscription is Active! 🎉"
- [ ] **Greeting:** "Hi [User Name],"
- [ ] **Plan Card:** Shows correct plan name and price
- [ ] **Features:** List displays with checkmarks
- [ ] **Next Steps:** Yellow box with action items
- [ ] **CTA Button:** Purple gradient "Go to Dashboard" button
- [ ] **Billing Info:** Shows activation date and next billing date
- [ ] **Footer:** Company info and links

### Thank You Page Preview

Open `/subscription/thank-you` and verify:
- [ ] **Background:** Purple-blue gradient
- [ ] **Success Icon:** Green checkmark in circle
- [ ] **Title:** "Payment Successful! 🎉"
- [ ] **Subtitle:** "Welcome to [Plan Name]"
- [ ] **Plan Card:** Purple gradient header
- [ ] **Confirmation:** Green box with email address
- [ ] **Features:** List with green checkmarks
- [ ] **Billing Grid:** 4 items (start date, next billing, cycle, status)
- [ ] **Action Cards:** 4 cards with icons and hover effects
- [ ] **Support Card:** Blue box with help info
- [ ] **Main CTA:** Purple gradient button

---

## Performance Check

### Email Send Time

```bash
# Start timer when payment completes
# Check when email arrives in inbox
# Should be < 30 seconds
```

### Page Load Time

```bash
# Open DevTools → Network tab
# Navigate to /subscription/thank-you
# Check "Load" time
# Should be < 2 seconds
```

### Webhook Processing Time

```bash
# Check Laravel logs for timing
tail -f storage/logs/laravel.log | grep "invoice.payment_succeeded"

# Should process in < 500ms
```

---

## Clean Up After Testing

```bash
# Cancel test subscription (if created in Stripe)
stripe subscriptions cancel sub_test_xxxxx

# Clear test data from database
./vendor/bin/sail artisan tinker
>>> Subscription::where('stripe_subscription_id', 'like', 'sub_test_%')->delete();
>>> Payment::where('status', 'succeeded')->delete();

# Clear queue jobs
./vendor/bin/sail artisan queue:flush

# Clear logs (optional)
rm storage/logs/laravel.log
```

---

## Test Different Scenarios

### Scenario 1: Monthly Plan

1. Select Pro Monthly ($19.99/month)
2. Complete checkout
3. Verify email shows "Monthly" billing cycle
4. Verify thank you page shows monthly price

### Scenario 2: Annual Plan

1. Select Pro Annual ($199.99/year)
2. Complete checkout
3. Verify email shows "Annually" billing cycle
4. Verify thank you page shows annual price

### Scenario 3: Free Plan

1. Select Free plan
2. Complete signup (no payment)
3. Should NOT receive activation email
4. Should NOT redirect to thank you page

### Scenario 4: Failed Payment

1. Use declining card: `4000 0000 0000 0002`
2. Complete checkout
3. Payment should fail
4. Should NOT send email
5. Should show error message

### Scenario 5: 3D Secure

1. Use 3D Secure card: `4000 0027 6000 3184`
2. Complete checkout
3. Handle 3D Secure modal
4. After authentication succeeds
5. Should redirect to thank you page
6. Should receive email

---

## Automated Test Script

Create a test script `test-subscription-success.sh`:

```bash
#!/bin/bash

echo "🚀 Testing Subscription Success Flow"
echo "===================================="
echo ""

# Check if services are running
echo "1. Checking services..."

if ! pgrep -f "artisan serve" > /dev/null; then
    echo "❌ Laravel not running"
    exit 1
fi
echo "✓ Laravel running"

if ! pgrep -f "queue:work" > /dev/null; then
    echo "❌ Queue worker not running"
    exit 1
fi
echo "✓ Queue worker running"

if ! pgrep -f "npm" > /dev/null; then
    echo "❌ Frontend not running"
    exit 1
fi
echo "✓ Frontend running"

echo ""
echo "2. Creating test subscription..."

# Create test subscription via API
RESPONSE=$(curl -s -X POST http://localhost:8000/api/subscriptions/create \
  -H "Authorization: Bearer $TEST_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "plan_id": 2,
    "payment_method_id": "pm_card_visa"
  }')

echo "Response: $RESPONSE"

echo ""
echo "3. Checking database..."

# Check subscription status
./vendor/bin/sail artisan tinker --execute="
\$sub = Subscription::latest()->first();
echo 'Status: ' . \$sub->status . PHP_EOL;
"

echo ""
echo "4. Checking logs..."
tail -5 storage/logs/laravel.log | grep "Subscription activation email sent"

echo ""
echo "✅ Test complete! Check email inbox and visit /subscription/thank-you"
```

Run with:
```bash
chmod +x test-subscription-success.sh
./test-subscription-success.sh
```

---

## Summary

Quick test steps:
1. ✅ Start services (Laravel, Queue, Stripe CLI, Frontend)
2. ✅ Complete test checkout with card `4242 4242 4242 4242`
3. ✅ Verify redirect to thank you page
4. ✅ Check email in Mailtrap/MailHog
5. ✅ Test navigation links
6. ✅ Clean up test data

**Expected Results:**
- Thank you page loads in < 2 seconds
- Email arrives within 30 seconds
- All links work correctly
- Mobile responsive design works
- No errors in console or logs

If everything works: **You're done! 🎉**
