# Stripe Configuration Guide

This guide will help you configure Stripe for payment processing in InvoiceRemindr.

## Prerequisites

1. A Stripe account (sign up at https://stripe.com)
2. Access to your Stripe Dashboard

## Step 1: Get Your Stripe API Keys

1. Log in to your [Stripe Dashboard](https://dashboard.stripe.com)
2. Navigate to **Developers** → **API keys**
3. You'll see two keys:
   - **Publishable key** (starts with `pk_test_` for test mode or `pk_live_` for live mode)
   - **Secret key** (starts with `sk_test_` for test mode or `sk_live_` for live mode)

## Step 2: Configure Backend Environment Variables

Add the following to your `.env` file in the `invoiceremindr` directory:

```env
# Stripe Configuration
STRIPE_KEY=pk_test_your_publishable_key_here
STRIPE_SECRET=sk_test_your_secret_key_here
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret_here
STRIPE_WEBHOOK_TOLERANCE=300
```

**Important Notes:**
- Use test keys (`pk_test_` and `sk_test_`) for development
- Use live keys (`pk_live_` and `sk_live_`) for production
- Never commit your secret keys to version control

## Step 3: Configure Frontend Environment Variables

Create a `.env` file in the `frontend` directory with:

```env
# Stripe Publishable Key (used in frontend)
VITE_STRIPE_PUBLISHABLE_KEY=pk_test_your_publishable_key_here

# API URL (if not using default)
VITE_API_URL=http://localhost:8000
```

**Important Notes:**
- Only the publishable key should be in the frontend `.env` file
- Never put the secret key in the frontend configuration
- Restart your Vite dev server after adding/changing environment variables

## Step 4: Set Up Stripe Webhooks (Optional but Recommended)

Webhooks allow Stripe to notify your application about subscription events.

1. In your Stripe Dashboard, go to **Developers** → **Webhooks**
2. Click **Add endpoint**
3. Set the endpoint URL to: `https://yourdomain.com/api/webhooks/stripe`
4. Select the following events to listen to:
   - `customer.subscription.created`
   - `customer.subscription.updated`
   - `customer.subscription.deleted`
   - `invoice.payment_succeeded`
   - `invoice.payment_failed`
5. Copy the **Signing secret** (starts with `whsec_`)
6. Add it to your backend `.env` file as `STRIPE_WEBHOOK_SECRET`

### Testing Webhooks Locally

For local development, use [Stripe CLI](https://stripe.com/docs/stripe-cli):

```bash
# Install Stripe CLI
brew install stripe/stripe-cli/stripe  # macOS
# or download from https://github.com/stripe/stripe-cli/releases

# Login to Stripe
stripe login

# Forward webhooks to local server
stripe listen --forward-to localhost:8000/api/webhooks/stripe
```

This will give you a webhook signing secret that you can use locally.

## Step 5: Test Your Configuration

1. Restart your backend server:
   ```bash
   ./vendor/bin/sail artisan config:clear
   ./vendor/bin/sail up -d
   ```

2. Restart your frontend dev server:
   ```bash
   cd frontend
   npm run dev
   ```

3. Navigate to the Subscription page in the app
4. You should see the payment form instead of the "Stripe is not configured" message

## Troubleshooting

### "Stripe publishable key not found" Error

**Problem:** Frontend cannot find the Stripe publishable key.

**Solution:**
1. Check that `VITE_STRIPE_PUBLISHABLE_KEY` is set in `frontend/.env`
2. Make sure the variable name starts with `VITE_` (required by Vite)
3. Restart your Vite dev server after adding the variable
4. Clear browser cache if the error persists

### "Stripe is not configured" Error

**Problem:** Backend cannot initialize Stripe.

**Solution:**
1. Check that `STRIPE_KEY` and `STRIPE_SECRET` are set in `invoiceremindr/.env`
2. Verify the keys are correct (not expired or invalid)
3. Run `./vendor/bin/sail artisan config:clear` to clear cached config
4. Check Laravel logs: `./vendor/bin/sail artisan log:tail`

### Webhook Verification Fails

**Problem:** Webhook signature verification fails.

**Solution:**
1. Verify `STRIPE_WEBHOOK_SECRET` matches the webhook endpoint secret
2. Check that webhook endpoint URL is correct
3. For local testing, use Stripe CLI's signing secret

## Security Best Practices

1. **Never commit secrets to version control**
   - Add `.env` to `.gitignore`
   - Use `.env.example` files with placeholder values

2. **Use different keys for development and production**
   - Test keys for development (`pk_test_`, `sk_test_`)
   - Live keys for production (`pk_live_`, `sk_live_`)

3. **Rotate keys periodically**
   - Regularly review API key usage in Stripe Dashboard
   - Regenerate keys if they're compromised

4. **Use environment variables in production**
   - Don't hardcode keys in application code
   - Use secure secret management services (e.g., AWS Secrets Manager, HashiCorp Vault)

## Production Deployment

When deploying to production:

1. Set environment variables in your hosting platform
2. Use live Stripe keys (`pk_live_` and `sk_live_`)
3. Configure production webhook endpoint
4. Test payment flow with test mode first
5. Enable Stripe Radar for fraud detection
6. Set up email notifications for failed payments

## Additional Resources

- [Stripe Documentation](https://stripe.com/docs)
- [Stripe Testing](https://stripe.com/docs/testing)
- [Stripe Webhooks](https://stripe.com/docs/webhooks)
- [Stripe CLI](https://stripe.com/docs/stripe-cli)


