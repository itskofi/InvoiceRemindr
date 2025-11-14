# Stripe Integration Guide

## Overview

InvoiceRemindr uses Stripe for subscription management and payment processing. This document provides a comprehensive overview of how Stripe is integrated into the application, covering both backend (Laravel) and frontend (Vue.js) implementations.

## Table of Contents

1. [Architecture Overview](#architecture-overview)
2. [Configuration](#configuration)
3. [Database Schema](#database-schema)
4. [Backend Implementation](#backend-implementation)
5. [Frontend Implementation](#frontend-implementation)
6. [API Endpoints](#api-endpoints)
7. [Webhook Integration](#webhook-integration)
8. [Payment Flow](#payment-flow)
9. [Testing](#testing)

---

## Architecture Overview

The Stripe integration follows a service-oriented architecture with the following components:

```
┌─────────────────────────────────────────────────────────────┐
│                         Frontend (Vue.js)                    │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  Stripe.js + Elements  →  stripeService.js           │   │
│  └──────────────────────────────────────────────────────┘   │
└────────────────────────┬────────────────────────────────────┘
                         │ API Calls
                         ↓
┌─────────────────────────────────────────────────────────────┐
│                      Backend (Laravel)                       │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  Controllers:                                         │   │
│  │  • SubscriptionController                            │   │
│  │  • PaymentMethodController                           │   │
│  │  • BillingController                                 │   │
│  │  • WebhookController                                 │   │
│  └────────────────────┬─────────────────────────────────┘   │
│                       ↓                                      │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  Services:                                            │   │
│  │  • StripeService (Stripe API wrapper)                │   │
│  │  • SubscriptionService                               │   │
│  │  • PaymentService                                    │   │
│  └────────────────────┬─────────────────────────────────┘   │
│                       ↓                                      │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  Models:                                              │   │
│  │  • User (stripe_customer_id)                         │   │
│  │  • Plan (stripe_price_id, stripe_product_id)         │   │
│  │  • Subscription (stripe_subscription_id)             │   │
│  │  • Payment (stripe_payment_intent_id)                │   │
│  └──────────────────────────────────────────────────────┘   │
└────────────────────────┬────────────────────────────────────┘
                         ↓
                  ┌──────────────┐
                  │    Stripe    │
                  │     API      │
                  └──────────────┘
```

---

## Configuration

### Backend Configuration

#### 1. Environment Variables

The application requires the following environment variables in `invoiceremindr/.env`:

```env
# Stripe Keys
STRIPE_KEY=pk_test_...                    # Publishable key
STRIPE_SECRET=sk_test_...                 # Secret key
STRIPE_WEBHOOK_SECRET=whsec_...           # Webhook signing secret
STRIPE_WEBHOOK_TOLERANCE=300              # Signature tolerance in seconds
```

#### 2. Configuration Files

**`config/stripe.php`** - Main Stripe configuration:
```php
return [
    'key' => env('STRIPE_KEY'),
    'secret_key' => env('STRIPE_SECRET'),
    'webhook' => [
        'secret' => env('STRIPE_WEBHOOK_SECRET'),
        'tolerance' => env('STRIPE_WEBHOOK_TOLERANCE', 300),
    ],
];
```

#### 3. Dependencies

**`composer.json`** includes:
```json
{
    "require": {
        "stripe/stripe-php": "^18.1"
    }
}
```

### Frontend Configuration

#### 1. Environment Variables

The frontend requires `VITE_STRIPE_PUBLISHABLE_KEY` in `frontend/.env`:

```env
VITE_STRIPE_PUBLISHABLE_KEY=pk_test_...
VITE_API_URL=http://localhost:8000
```

**Note:** Only the publishable key should be exposed to the frontend. Never include the secret key.

#### 2. Dependencies

The frontend uses `@stripe/stripe-js` for Stripe Elements integration.

---

## Database Schema

### Plans Table

Stores subscription plan information synchronized with Stripe Products/Prices:

```sql
CREATE TABLE plans (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255),
    stripe_price_id VARCHAR(255),      -- Stripe Price ID
    stripe_product_id VARCHAR(255),    -- Stripe Product ID
    amount DECIMAL(10, 2),             -- Price amount
    currency VARCHAR(3) DEFAULT 'USD',
    interval VARCHAR(255),              -- 'monthly' or 'annual'
    invoice_limit INT DEFAULT 5,        -- Invoice limit for plan (-1 = unlimited)
    features JSON,                      -- JSON array of features
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Subscriptions Table

Tracks user subscriptions and syncs with Stripe Subscription objects:

```sql
CREATE TABLE subscriptions (
    id BIGINT PRIMARY KEY,
    user_id BIGINT,                         -- FK to users
    plan_id BIGINT,                         -- FK to plans
    stripe_subscription_id VARCHAR(255),    -- Stripe Subscription ID
    stripe_customer_id VARCHAR(255),        -- Stripe Customer ID
    status VARCHAR(255),                     -- Subscription status
    trial_ends_at TIMESTAMP,                -- Trial end date
    ends_at TIMESTAMP,                      -- Cancellation/end date
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

**Status values:**
- `active` - Active subscription
- `trialing` - In trial period
- `past_due` - Payment failed
- `canceled` - Cancelled
- `incomplete` - Awaiting first payment
- `incomplete_expired` - First payment failed

### Payments Table

Records all payment transactions:

```sql
CREATE TABLE payments (
    id BIGINT PRIMARY KEY,
    user_id BIGINT,
    subscription_id BIGINT,
    stripe_payment_intent_id VARCHAR(255),  -- Stripe PaymentIntent ID
    stripe_invoice_id VARCHAR(255),         -- Stripe Invoice ID
    amount DECIMAL(10, 2),
    currency VARCHAR(3) DEFAULT 'USD',
    status VARCHAR(255),                     -- 'succeeded' or 'failed'
    paid_at TIMESTAMP,
    metadata JSON,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Users Table (Stripe fields)

The `users` table includes Stripe-related fields:

```sql
ALTER TABLE users ADD stripe_customer_id VARCHAR(255);
ALTER TABLE users ADD subscription_id BIGINT;
ALTER TABLE users ADD subscription_ends_at TIMESTAMP;
```

---

## Backend Implementation

### Service Layer

#### StripeService

The `StripeService` class (`app/Services/StripeService.php`) provides a wrapper around the Stripe PHP SDK:

**Key Methods:**

```php
// Customer Management
getOrCreateCustomer(User $user): string

// Subscription Management
createSubscription(User $user, Plan $plan, string $paymentMethodId): array
updateSubscription(string $subscriptionId, Plan $plan): void
cancelSubscription(string $subscriptionId, bool $immediately): void
resumeSubscription(string $subscriptionId): void
retrieveSubscription(string $subscriptionId)

// Payment Methods
getPaymentMethods(string $customerId): array
setDefaultPaymentMethod(string $customerId, string $paymentMethodId): void
detachPaymentMethod(string $paymentMethodId): void

// Billing Portal & Invoices
createPortalSession(string $customerId, string $returnUrl): string
getUpcomingInvoice(string $customerId)
```

**Implementation Highlights:**

1. **Lazy Initialization**: Stripe client is initialized only when needed
2. **Customer Creation**: Automatically creates Stripe customer if not exists
3. **Error Handling**: Throws exceptions with meaningful error messages
4. **Metadata Sync**: Links Stripe objects with local database records

#### SubscriptionService

Handles subscription business logic (`app/Services/SubscriptionService.php`):

```php
// Creates both Stripe subscription and local database record
createSubscription(User $user, Plan $plan, string $paymentMethodId): Subscription

// Updates plan and syncs with Stripe
updateSubscription(Subscription $subscription, Plan $plan): Subscription

// Cancels subscription (immediate or at period end)
cancelSubscription(Subscription $subscription, bool $immediately): Subscription

// Resumes cancelled subscription
resumeSubscription(Subscription $subscription): Subscription

// Syncs subscription status from Stripe
syncSubscriptionStatus(Subscription $subscription): Subscription
```

#### PaymentService

Manages payment records (`app/Services/PaymentService.php`):

```php
// Records successful payment
recordPayment(array $data): Payment

// Records failed payment
recordFailedPayment(array $data): Payment

// Retrieves payment history
getPaymentHistory(User $user, int $limit): Collection

// Updates payment status
updatePaymentStatus(Payment $payment, string $status): Payment
```

### Controllers

#### SubscriptionController

**Endpoints:**
- `GET /api/subscriptions/plans` - List available plans
- `GET /api/subscriptions/current` - Get current user's subscription
- `POST /api/subscriptions/create` - Create new subscription
- `POST /api/subscriptions/update` - Update subscription plan
- `POST /api/subscriptions/cancel` - Cancel subscription
- `POST /api/subscriptions/resume` - Resume cancelled subscription

**Example - Create Subscription:**

```php
public function create(Request $request): JsonResponse
{
    $request->validate([
        'plan_id' => 'required|exists:plans,id',
        'payment_method_id' => 'required|string',
    ]);

    $user = $request->user();
    $plan = Plan::findOrFail($request->plan_id);

    $subscription = $this->subscriptionService->createSubscription(
        $user,
        $plan,
        $request->payment_method_id
    );

    // Check if payment confirmation is required (3D Secure)
    $stripeSubscription = $this->stripeService->retrieveSubscription(
        $subscription->stripe_subscription_id
    );
    
    $clientSecret = null;
    if ($stripeSubscription->status === 'incomplete') {
        $clientSecret = $stripeSubscription->latest_invoice
            ->payment_intent->client_secret;
    }

    return response()->json([
        'subscription' => $subscription->load('plan'),
        'client_secret' => $clientSecret,
        'requires_action' => $stripeSubscription->status === 'incomplete',
    ], 201);
}
```

#### PaymentMethodController

**Endpoints:**
- `GET /api/payment-methods` - List user's payment methods
- `POST /api/payment-methods/{id}/default` - Set default payment method
- `DELETE /api/payment-methods/{id}` - Remove payment method

#### BillingController

**Endpoints:**
- `GET /api/billing/history` - Get payment history
- `GET /api/billing/upcoming` - Get upcoming invoice preview
- `POST /api/billing/portal` - Generate Stripe Customer Portal URL

**Example - Customer Portal:**

```php
public function portal(Request $request): JsonResponse
{
    $request->validate([
        'return_url' => 'required|url',
    ]);

    $user = $request->user();
    
    $url = $this->stripeService->createPortalSession(
        $user->stripe_customer_id,
        $request->return_url
    );

    return response()->json(['url' => $url]);
}
```

---

## Frontend Implementation

### Stripe Service

**File:** `frontend/src/services/stripeService.js`

```javascript
import { loadStripe } from '@stripe/stripe-js'

// Initialize Stripe with publishable key
const stripePublishableKey = import.meta.env.VITE_STRIPE_PUBLISHABLE_KEY
let stripePromise = null

export const getStripe = () => {
  if (!stripePromise && stripePublishableKey) {
    stripePromise = loadStripe(stripePublishableKey)
  }
  return stripePromise
}

// Create payment method from card element
export const createPaymentMethod = async (stripe, cardElement) => {
  const { error, paymentMethod } = await stripe.createPaymentMethod({
    type: 'card',
    card: cardElement,
  })
  
  if (error) throw new Error(error.message)
  return paymentMethod
}

// Confirm payment (for 3D Secure)
export const confirmPayment = async (stripe, clientSecret, paymentMethodId) => {
  const { error, paymentIntent } = await stripe.confirmCardPayment(
    clientSecret, 
    { payment_method: paymentMethodId }
  )
  
  if (error) throw new Error(error.message)
  return paymentIntent
}
```

### Integration Flow

1. **Initialize Stripe Elements** in your Vue component
2. **Collect card information** using Stripe Card Element
3. **Create payment method** using `createPaymentMethod()`
4. **Send payment method ID** to backend to create subscription
5. **Handle 3D Secure** if `requires_action` is returned
6. **Confirm payment** using `confirmPayment()` with client secret

---

## API Endpoints

### Subscription Management

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/subscriptions/plans` | List all active plans | ✓ |
| GET | `/api/subscriptions/current` | Get current subscription | ✓ |
| POST | `/api/subscriptions/create` | Create new subscription | ✓ |
| POST | `/api/subscriptions/update` | Change subscription plan | ✓ |
| POST | `/api/subscriptions/cancel` | Cancel subscription | ✓ |
| POST | `/api/subscriptions/resume` | Resume cancelled subscription | ✓ |

### Payment Methods

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/payment-methods` | List saved payment methods | ✓ |
| POST | `/api/payment-methods/{id}/default` | Set default payment method | ✓ |
| DELETE | `/api/payment-methods/{id}` | Remove payment method | ✓ |

### Billing

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/billing/history` | Get payment history | ✓ |
| GET | `/api/billing/upcoming` | Preview upcoming invoice | ✓ |
| POST | `/api/billing/portal` | Generate Customer Portal URL | ✓ |

### Webhooks

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/webhooks/stripe` | Stripe webhook endpoint | Signature |

---

## Webhook Integration

### Overview

Webhooks allow Stripe to notify the application about subscription and payment events in real-time.

### WebhookController

**File:** `app/Http/Controllers/WebhookController.php`

**Handled Events:**

1. **`customer.subscription.created`** - New subscription created
2. **`customer.subscription.updated`** - Subscription status changed
3. **`customer.subscription.deleted`** - Subscription cancelled
4. **`invoice.payment_succeeded`** - Payment successful
5. **`invoice.payment_failed`** - Payment failed
6. **`customer.subscription.trial_will_end`** - Trial ending soon
7. **`payment_method.attached`** - Payment method added

### Signature Verification

```php
public function handleStripeWebhook(Request $request): Response
{
    $payload = $request->getContent();
    $signature = $request->header('Stripe-Signature');
    $secret = config('stripe.webhook.secret');

    try {
        $event = Webhook::constructEvent($payload, $signature, $secret);
    } catch (SignatureVerificationException $e) {
        return response('Invalid signature', 400);
    }

    // Handle event...
}
```

### Event Handlers

**Subscription Updated:**
```php
protected function handleSubscriptionUpdated($subscription): void
{
    $localSubscription = Subscription::where(
        'stripe_subscription_id', 
        $subscription->id
    )->first();

    $localSubscription->update([
        'status' => $subscription->status,
        'trial_ends_at' => /* timestamp conversion */,
        'ends_at' => /* timestamp conversion */,
    ]);
}
```

**Payment Succeeded:**
```php
protected function handleInvoicePaymentSucceeded($invoice): void
{
    $subscription = Subscription::where(
        'stripe_subscription_id', 
        $invoice->subscription
    )->first();

    // Record payment in database
    $this->paymentService->recordPayment([
        'user_id' => $subscription->user_id,
        'subscription_id' => $subscription->id,
        'invoice_id' => $invoice->id,
        'payment_intent_id' => $invoice->payment_intent,
        'amount' => $invoice->amount_paid / 100,
        'currency' => strtolower($invoice->currency),
    ]);

    // Update subscription status if needed
    if ($subscription->status === 'incomplete') {
        $subscription->update(['status' => 'active']);
    }
}
```

### Setting Up Webhooks

1. **In Stripe Dashboard:**
   - Go to **Developers** → **Webhooks**
   - Click **Add endpoint**
   - URL: `https://yourdomain.com/api/webhooks/stripe`
   - Select events to listen to
   - Copy the **Signing secret**

2. **In Application:**
   - Add signing secret to `.env` as `STRIPE_WEBHOOK_SECRET`
   - Webhook endpoint is automatically registered in `routes/api.php`

3. **Local Testing:**
   ```bash
   # Install Stripe CLI
   stripe listen --forward-to localhost:8000/api/webhooks/stripe
   ```

---

## Payment Flow

### Creating a Subscription

```mermaid
sequenceDiagram
    participant User
    participant Frontend
    participant Backend
    participant Stripe

    User->>Frontend: Select Plan & Enter Card
    Frontend->>Stripe: Create Payment Method
    Stripe-->>Frontend: Payment Method ID
    Frontend->>Backend: POST /subscriptions/create
    Backend->>Stripe: Create Customer (if needed)
    Stripe-->>Backend: Customer ID
    Backend->>Stripe: Attach Payment Method
    Backend->>Stripe: Create Subscription
    Stripe-->>Backend: Subscription + Client Secret
    Backend->>Backend: Save to Database
    Backend-->>Frontend: Subscription Data + requires_action
    alt 3D Secure Required
        Frontend->>Stripe: Confirm Payment
        Stripe-->>Frontend: Payment Confirmed
        Frontend->>Backend: Refresh Subscription Status
    end
    Frontend-->>User: Subscription Active
```

### Recurring Payments

1. **Stripe automatically charges** the customer's default payment method
2. **`invoice.payment_succeeded` webhook** is triggered
3. **WebhookController** records payment in database
4. **User receives** invoice receipt from Stripe (if configured)

### Failed Payments

1. **Payment fails** (insufficient funds, expired card, etc.)
2. **`invoice.payment_failed` webhook** is triggered
3. **Subscription status** changes to `past_due`
4. **Failed payment recorded** in database
5. **Stripe Smart Retries** automatically retry payment
6. **User notified** to update payment method

---

## Testing

### Test Mode

Always use test mode for development:

```env
# Test Keys
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

### Test Card Numbers

Stripe provides test card numbers for various scenarios:

| Card Number | Scenario |
|-------------|----------|
| `4242 4242 4242 4242` | Successful payment |
| `4000 0025 0000 3155` | Requires 3D Secure authentication |
| `4000 0000 0000 9995` | Insufficient funds |
| `4000 0000 0000 0069` | Expired card |

**Expiry:** Any future date  
**CVC:** Any 3 digits  
**ZIP:** Any valid zip code

### Testing Webhooks Locally

```bash
# Install Stripe CLI
brew install stripe/stripe-cli/stripe

# Login
stripe login

# Forward webhooks to local server
stripe listen --forward-to http://localhost:8000/api/webhooks/stripe

# Trigger specific webhook events
stripe trigger customer.subscription.updated
stripe trigger invoice.payment_succeeded
```

### Testing Subscription Lifecycle

1. **Create Subscription** with test card
2. **Verify webhook** handling in logs
3. **Update Subscription** to different plan
4. **Cancel Subscription** and verify end date
5. **Resume Subscription** before end date
6. **Test Failed Payment** with declining card

---

## Security Best Practices

### 1. API Keys

- ✅ **Never commit** API keys to version control
- ✅ **Use environment variables** for all keys
- ✅ **Rotate keys** regularly
- ✅ **Use test keys** in development
- ✅ **Restrict API key permissions** in Stripe Dashboard

### 2. Webhook Security

- ✅ **Always verify webhook signatures** using `Webhook::constructEvent()`
- ✅ **Use HTTPS** for webhook endpoints in production
- ✅ **Set appropriate tolerance** for signature verification (300 seconds default)

### 3. Frontend Security

- ✅ **Only expose publishable key** to frontend
- ✅ **Never send card details** to your server (use Stripe.js)
- ✅ **Use Stripe Elements** for PCI compliance
- ✅ **Validate all user inputs** before API calls

### 4. Database Security

- ✅ **Store Stripe IDs only**, not sensitive payment data
- ✅ **Use proper database indexes** on Stripe ID fields
- ✅ **Implement soft deletes** for subscription records
- ✅ **Log all payment operations** for audit trails

---

## Common Issues & Troubleshooting

### Issue: "Stripe is not configured"

**Cause:** Missing or invalid Stripe keys

**Solution:**
1. Verify `STRIPE_KEY` and `STRIPE_SECRET` in `.env`
2. Check keys are not expired in Stripe Dashboard
3. Run `php artisan config:clear`
4. Restart application

### Issue: Webhook signature verification fails

**Cause:** Incorrect webhook secret or payload modification

**Solution:**
1. Verify `STRIPE_WEBHOOK_SECRET` matches Stripe Dashboard
2. Ensure webhook URL uses HTTPS in production
3. Check server isn't modifying request body
4. Verify tolerance setting (300 seconds default)

### Issue: 3D Secure not triggering

**Cause:** Test card doesn't require authentication

**Solution:**
- Use test card `4000 0025 0000 3155` which requires SCA
- Check frontend properly handles `requires_action` response
- Verify `confirmCardPayment()` is called with client secret

### Issue: Subscription status not updating

**Cause:** Webhooks not being received or processed

**Solution:**
1. Check webhook endpoint is publicly accessible
2. Verify webhook events are selected in Stripe Dashboard
3. Check Laravel logs for webhook processing errors
4. Use Stripe CLI to test webhooks locally

---

## Additional Resources

- [Stripe Documentation](https://stripe.com/docs)
- [Stripe PHP SDK](https://github.com/stripe/stripe-php)
- [Stripe.js Reference](https://stripe.com/docs/js)
- [Stripe Testing Guide](https://stripe.com/docs/testing)
- [Stripe Webhooks](https://stripe.com/docs/webhooks)
- [Stripe Customer Portal](https://stripe.com/docs/billing/subscriptions/customer-portal)
- [PCI Compliance](https://stripe.com/docs/security)

---

## Summary

This integration provides a complete subscription management system with:

- ✅ **Subscription creation and management**
- ✅ **Multiple payment methods support**
- ✅ **Automatic recurring billing**
- ✅ **Webhook event handling**
- ✅ **Customer portal access**
- ✅ **Payment history tracking**
- ✅ **3D Secure authentication**
- ✅ **Trial periods support**
- ✅ **Plan upgrades/downgrades**
- ✅ **Proration handling**

The architecture follows Laravel and Vue.js best practices, with proper separation of concerns, service layers, and comprehensive error handling.
