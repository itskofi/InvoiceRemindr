# Email Not Sending After Checkout - Complete Fix Guide

## Problem

When you complete a checkout and successfully subscribe to a plan, the subscription activation email is **not being sent**.

## Root Cause

The email is triggered by a **Stripe webhook** (`invoice.payment_succeeded`), not the checkout endpoint directly. Here's the flow:

```
1. User completes checkout
2. Frontend creates subscription → Status: 'incomplete'
3. Stripe processes payment
4. Stripe sends webhook event: 'invoice.payment_succeeded'
5. Backend webhook receives event
6. Backend updates subscription → Status: 'active'
7. Backend sends activation email ✉️
```

**If the email isn't sending, the webhook isn't being received.**

---

## Solution: Setting Up Webhooks

### Step 1: Install & Configure Stripe CLI (For Local Testing)

```bash
# Install Stripe CLI
brew install stripe/stripe-cli/stripe

# Login to your Stripe account
stripe login

# This will open browser for authentication - approve it
```

### Step 2: Forward Webhooks to Your Local Server

**In a NEW terminal window**, run:

```bash
cd /Users/kofi/Documents/InvoiceRemindr/invoiceremindr

stripe listen --forward-to http://localhost:8000/api/webhooks/stripe
```

**Important:** Keep this terminal open while testing!

**You should see output like:**
```
> Ready! Your webhook signing secret is: whsec_test_... [COPY THIS]
```

### Step 3: Update .env with Webhook Secret

Copy the webhook signing secret from the previous step and add it to your `.env`:

```env
STRIPE_WEBHOOK_SECRET=whsec_test_XXXXX
```

Restart Sail to apply:

```bash
./vendor/bin/sail restart
```

### Step 4: Ensure Queue Worker is Running

In another terminal:

```bash
./vendor/bin/sail artisan queue:work
```

**Keep this running!** You should see:
```
[2025-11-09 ...] Processing: App\Mail\SubscriptionActivated
[2025-11-09 ...] Processed:  App\Mail\SubscriptionActivated
```

---

## Testing the Complete Flow

### Prerequisites
- ✅ Stripe CLI forwarding running (`stripe listen ...`)
- ✅ Queue worker running (`./vendor/bin/sail artisan queue:work`)
- ✅ Sail containers running (`./vendor/bin/sail ps`)
- ✅ STRIPE_WEBHOOK_SECRET in `.env`

### Test Steps

1. **Open your app**: http://localhost:5173

2. **Go to Subscription page** and select a plan

3. **Fill in payment form**:
   - Card: `4242 4242 4242 4242`
   - Expiry: `12/34`
   - CVC: `123`
   - ZIP: `12345`

4. **Click "Subscribe Now"**

5. **Watch for webhooks**:
   - **In Stripe CLI window**: Should see webhook events coming in
   - **In Queue worker window**: Should see email processing
   - **In Laravel logs**: Should see success messages

### Expected Output

**Stripe CLI window:**
```
2025-11-09 10:30:45 → customer.subscription.created [evt_...]
2025-11-09 10:30:46 → invoice.created [evt_...]
2025-11-09 10:30:47 → invoice.payment_succeeded [evt_...]
```

**Queue worker window:**
```
[2025-11-09 10:30:48] Processing: App\Mail\SubscriptionActivated
[2025-11-09 10:30:48] Processed:  App\Mail\SubscriptionActivated
```

**Laravel logs:**
```bash
tail -f storage/logs/laravel.log | grep -i "email\|subscription activation"
```

Should show:
```
[2025-11-09 ...] local.INFO: Subscription activation email sent ...
```

---

## Verify Email Was Sent

### Check Email in MailHog

1. **Open**: http://localhost:8025
2. **Look for latest email**
3. **Subject should be**: "Your [Plan Name] Subscription is Active! 🎉"

### Check Email in Logs

```bash
# View all recent activity
./vendor/bin/sail artisan queue:work --once

# Check Laravel logs
tail -f storage/logs/laravel.log | grep -i "mail\|email"

# Check for errors
./vendor/bin/sail artisan queue:failed
```

---

## Common Issues & Fixes

### Issue 1: "Connection refused" when running stripe listen

**Solution:**
```bash
# Make sure Sail is running
./vendor/bin/sail ps

# If containers are down, start them
./vendor/bin/sail up -d

# Then restart stripe listen
stripe listen --forward-to http://localhost:8000/api/webhooks/stripe
```

### Issue 2: Webhooks show in CLI but no email sent

**Solution:** Queue worker might not be running

```bash
# Check if queue worker is running
ps aux | grep "queue:work"

# Start it if not running
./vendor/bin/sail artisan queue:work

# Keep the terminal open!
```

### Issue 3: "Invalid webhook signature" error

**Solution:** Your `STRIPE_WEBHOOK_SECRET` is wrong or missing

```bash
# 1. Check your .env
cat .env | grep STRIPE_WEBHOOK_SECRET

# 2. Get the correct secret from Stripe CLI (it shows when you run listen)
stripe listen --forward-to http://localhost:8000/api/webhooks/stripe

# 3. Update .env with the secret it shows
# 4. Restart Sail
./vendor/bin/sail restart

# 5. Restart stripe listen
```

### Issue 4: Email still not sending after all steps

**Debug checklist:**

```bash
# 1. Check if subscription was created
./vendor/bin/sail artisan tinker
>>> User::find(1)->subscription;

# 2. Check if subscription status is 'incomplete' or 'active'
>>> User::find(1)->subscription->status;

# 3. Check failed jobs
>>> php artisan queue:failed

# 4. Check mail configuration
>>> config('mail');

# 5. Check logs
>>> tail -f storage/logs/laravel.log | grep -i "error\|exception"
```

### Issue 5: "Docker is not running"

**Solution:**
1. Open **Docker Desktop** application
2. Wait for it to fully start
3. Then run `./vendor/bin/sail` commands

---

## Production Setup

In production, webhooks work automatically without Stripe CLI:

1. **Generate a signing secret** in Stripe Dashboard → Developers → Webhooks
2. **Add to production `.env`**: `STRIPE_WEBHOOK_SECRET=whsec_prod_...`
3. **Set webhook URL** in Stripe Dashboard to: `https://yourdomain.com/api/webhooks/stripe`
4. **Run queue worker** with a process manager (Supervisor, Laravel Horizon, etc.):

```bash
# Using Supervisor
[program:invoiceremindr-worker]
command=php /path/to/artisan queue:work
autostart=true
autorestart=true
redirect_stderr=true
stdout_logfile=/path/to/storage/logs/worker.log
```

---

## Full Testing Timeline

This is what should happen when you complete checkout:

```
T=0s  User fills form & clicks "Subscribe Now"
T=1s  Frontend calls /api/subscriptions/create
T=2s  Backend creates subscription in Stripe (status: incomplete)
T=3s  Stripe processes payment
T=4s  Stripe sends webhook: invoice.payment_succeeded
T=4.5s Backend receives webhook, updates subscription (status: active)
T=5s  Backend queues email to send
T=5.5s Frontend redirects to /subscription/thank-you
T=6s  Queue worker picks up email job
T=7s  Email sent successfully ✉️
T=8s  Thank you page fully loaded
T=30-60s Email arrives in user's inbox
```

---

## Verification Checklist

Before and after testing, verify:

- [ ] **Stripe CLI running**: `stripe listen --forward-to http://localhost:8000/api/webhooks/stripe`
- [ ] **Queue worker running**: `./vendor/bin/sail artisan queue:work`
- [ ] **Sail containers running**: `./vendor/bin/sail ps`
- [ ] **STRIPE_WEBHOOK_SECRET in .env**: `grep STRIPE_WEBHOOK_SECRET .env`
- [ ] **Mail config correct**: Mail should use MAILER=log or MAILER=smtp
- [ ] **Database has pending subscriptions**: Check `subscriptions` table
- [ ] **No failed jobs**: `./vendor/bin/sail artisan queue:failed` should be empty

---

## Next Steps If Still Not Working

1. **Check backend logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Check webhook status in Stripe CLI:**
   - Should show `POST /api/webhooks/stripe` with 200 status

3. **Check queue worker output:**
   - Should show `Processing:` and `Processed:` messages

4. **Check mail driver:**
   ```bash
   ./vendor/bin/sail artisan config:show mail.driver
   ```

5. **Test email directly:**
   ```bash
   ./vendor/bin/sail artisan tinker
   >>> Mail::raw('Test', function($msg) { $msg->to('test@example.com')->subject('Test'); });
   ```

---

## Quick Reference Commands

```bash
# View all commands
./vendor/bin/sail artisan

# Start everything you need
./vendor/bin/sail up -d                    # Start containers
./vendor/bin/sail artisan queue:work       # Start queue (new terminal)
stripe listen --forward-to http://localhost:8000/api/webhooks/stripe  # Start webhooks (new terminal)

# Monitor
tail -f storage/logs/laravel.log           # Watch logs
./vendor/bin/sail artisan queue:work --once # Process one job
http://localhost:8025                      # View MailHog

# Debug
./vendor/bin/sail artisan queue:failed     # See failed jobs
./vendor/bin/sail artisan queue:retry all  # Retry failed jobs
./vendor/bin/sail artisan queue:flush      # Clear pending jobs
```

---

## Summary

**The email sending flow is:**

1. ✅ **Frontend** → User submits checkout form
2. ✅ **API** → Create subscription endpoint
3. ✅ **Stripe** → Processes payment
4. ⚠️ **Webhook** → Stripe sends `invoice.payment_succeeded` (THIS IS KEY!)
5. ✅ **Backend** → Receives webhook, updates subscription
6. ✅ **Queue** → Email queued for sending
7. ✅ **Worker** → Worker processes email
8. ✅ **Mail** → Email sent to user

If email isn't arriving, **the webhook (step 4) isn't being received or processed**.

**Most likely causes:**
- Stripe CLI not running or wrong URL
- Queue worker not running
- Wrong/missing STRIPE_WEBHOOK_SECRET
- STRIPE_WEBHOOK_SECRET not set in .env

**Start with these commands in 3 separate terminals:**

```bash
# Terminal 1: Containers
./vendor/bin/sail up -d

# Terminal 2: Queue Worker (keep open!)
./vendor/bin/sail artisan queue:work

# Terminal 3: Stripe Webhooks (keep open!)
stripe listen --forward-to http://localhost:8000/api/webhooks/stripe
```

Then test checkout and watch all three terminals for activity! 🚀
