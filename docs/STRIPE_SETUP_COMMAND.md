# Stripe Setup Command Guide

## Overview

The `stripe:setup-plans` command is a Laravel Artisan console command that automatically creates Stripe Products and Prices for all paid subscription plans in your database. This eliminates the need to manually create these in the Stripe Dashboard and ensures your local database is synchronized with your Stripe account.

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [What the Command Does](#what-the-command-does)
3. [Usage](#usage)
4. [Step-by-Step Guide](#step-by-step-guide)
5. [Understanding the Output](#understanding-the-output)
6. [Troubleshooting](#troubleshooting)
7. [Advanced Usage](#advanced-usage)
8. [Manual Alternative](#manual-alternative)

---

## Prerequisites

Before running the command, ensure you have:

### 1. Stripe API Keys Configured

Your `.env` file must contain valid Stripe API keys:

```env
STRIPE_KEY=pk_test_51...                    # Publishable key (starts with pk_test_ or pk_live_)
STRIPE_SECRET=sk_test_51...                 # Secret key (starts with sk_test_ or sk_live_)
```

**Important:** Use **test mode keys** (starting with `pk_test_` and `sk_test_`) during development. Only use live mode keys in production.

### 2. Plans Seeded in Database

Your `plans` table must contain subscription plans. If not already seeded, run:

```bash
php artisan db:seed --class=DefaultPlansSeeder
```

This creates four default plans:
- **Free** - $0/month (no Stripe integration needed)
- **Pro** - $19.99/month
- **Pro Annual** - $199.99/year
- **Business** - $49.99/month

### 3. Stripe PHP SDK Installed

Ensure the Stripe PHP library is installed (should be in `composer.json`):

```bash
composer require stripe/stripe-php
```

### 4. Internet Connection

The command makes API calls to Stripe, so an active internet connection is required.

---

## What the Command Does

The `stripe:setup-plans` command performs the following actions automatically:

1. **Validates Configuration**
   - Checks that `STRIPE_SECRET` is set in your environment
   - Verifies the Stripe API key is valid

2. **Fetches Paid Plans**
   - Retrieves all plans from the database where `amount > 0`
   - Skips the Free plan (amount = 0) as it doesn't need Stripe integration

3. **Creates Stripe Products**
   - For each plan without a valid `stripe_product_id`, creates a Product in Stripe
   - Uses the plan name as the product name
   - Includes plan features in the product description
   - Adds metadata linking back to your database plan ID

4. **Creates Stripe Prices**
   - For each plan without a valid `stripe_price_id`, creates a Price in Stripe
   - Converts dollar amounts to cents (Stripe uses smallest currency unit)
   - Sets up recurring billing (monthly or annual based on plan interval)
   - Links the price to the product

5. **Updates Database**
   - Saves the Stripe Product ID and Price ID back to your `plans` table
   - This links your local plans with Stripe objects

6. **Displays Summary**
   - Shows a table of all updated plans with their Stripe IDs

---

## Usage

### Basic Command

```bash
php artisan stripe:setup-plans
```

### Using Docker/Sail

If you're using Laravel Sail (Docker):

```bash
./vendor/bin/sail artisan stripe:setup-plans
```

### Using Docker Exec

If running Docker directly:

```bash
docker exec <container-name> php artisan stripe:setup-plans
```

Replace `<container-name>` with your Laravel container name (e.g., `invoiceremindr-laravel.test-1`).

---

## Step-by-Step Guide

### Step 1: Verify Your Environment

Check that your Stripe keys are configured:

```bash
# View your current Stripe configuration
php artisan tinker
>>> config('stripe.secret_key')
=> "sk_test_51..."
>>> exit
```

If `null` is returned, add your keys to `.env`:

```env
STRIPE_SECRET=
```

Then clear the config cache:

```bash
php artisan config:clear
```

### Step 2: Ensure Plans Exist

Check if plans are in your database:

```bash
php artisan tinker
>>> \App\Models\Plan::count()
=> 4
>>> \App\Models\Plan::where('amount', '>', 0)->get(['id', 'name', 'amount'])
```

If you see 0 or fewer than expected, seed the plans:

```bash
php artisan db:seed --class=DefaultPlansSeeder
```

### Step 3: Run the Setup Command

Execute the command:

```bash
php artisan stripe:setup-plans
```

### Step 4: Review the Output

You should see output similar to:

```
Creating Stripe products and prices...

Processing: Pro (monthly)
  ✓ Created product: prod_R1234567890abc
  ✓ Created price: price_1234567890abcdef
  ✓ Updated plan in database

Processing: Pro Annual (annual)
  ✓ Created product: prod_R0987654321xyz
  ✓ Created price: price_0987654321xyzabc
  ✓ Updated plan in database

Processing: Business (monthly)
  ✓ Created product: prod_R5678901234def
  ✓ Created price: price_5678901234defghi
  ✓ Updated plan in database

✓ Stripe setup completed!

Updated Plans:
+----+--------------+------------------------+---------------------------+----------+
| ID | Name         | Product ID             | Price ID                  | Amount   |
+----+--------------+------------------------+---------------------------+----------+
| 2  | Pro          | prod_R1234567890abc    | price_1234567890abcdef    | $19.99   |
| 3  | Pro Annual   | prod_R0987654321xyz    | price_0987654321xyzabc    | $199.99  |
| 4  | Business     | prod_R5678901234def    | price_5678901234defghi    | $49.99   |
+----+--------------+------------------------+---------------------------+----------+
```

### Step 5: Verify in Stripe Dashboard

1. Go to https://dashboard.stripe.com/test/products
2. You should see your three products listed (Pro, Pro Annual, Business)
3. Click on each to verify the prices are correct

### Step 6: Test Subscription Creation

Now you can test creating a subscription through your application:

1. Navigate to the checkout page in your frontend
2. Select a plan
3. Enter test card: `4242 4242 4242 4242`
4. Complete the subscription creation
5. Verify the subscription appears in https://dashboard.stripe.com/test/subscriptions

---

## Understanding the Output

### Success Messages

- **"✓ Created product: prod_xxx"** - A new Stripe Product was created
- **"✓ Created price: price_xxx"** - A new Stripe Price was created
- **"✓ Updated plan in database"** - Database record updated with Stripe IDs

### Info Messages

- **"- Product already exists: prod_xxx"** - Plan already has a valid Product ID, skipped creation
- **"- Price already exists: price_xxx"** - Plan already has a valid Price ID, skipped creation

### Warning Messages

- **"No paid plans found in database"** - No plans with `amount > 0` exist. Run the seeder first.

### Error Messages

- **"Stripe secret key is not configured"** - Missing `STRIPE_SECRET` in `.env`
- **"✗ Failed to create product: [error]"** - Stripe API error when creating product
- **"✗ Failed to create price: [error]"** - Stripe API error when creating price

---

## Troubleshooting

### Issue: "Stripe secret key is not configured"

**Cause:** Missing or invalid `STRIPE_SECRET` environment variable.

**Solution:**
1. Add your Stripe secret key to `.env`:
   ```env
   STRIPE_SECRET=sk_test_51...
   ```
2. Clear config cache:
   ```bash
   php artisan config:clear
   ```
3. Restart your application/server

### Issue: "No paid plans found in database"

**Cause:** Plans table is empty or only contains free plan.

**Solution:**
```bash
php artisan db:seed --class=DefaultPlansSeeder
```

### Issue: "Failed to create product: Invalid API Key provided"

**Cause:** Stripe secret key is incorrect or expired.

**Solution:**
1. Go to https://dashboard.stripe.com/test/apikeys
2. Copy the correct **Secret key** (starts with `sk_test_`)
3. Update `.env` file
4. Clear config cache: `php artisan config:clear`

### Issue: "Failed to create price: No such product"

**Cause:** Product ID in database doesn't exist in Stripe account.

**Solution:**
Clear the invalid IDs from database:
```bash
php artisan tinker
>>> \App\Models\Plan::where('amount', '>', 0)->update(['stripe_product_id' => null, 'stripe_price_id' => null])
>>> exit
```

Then run the setup command again:
```bash
php artisan stripe:setup-plans
```

### Issue: Command runs but creates duplicate products

**Cause:** Plans in database have invalid Stripe IDs that look valid but don't exist.

**Solution:**
1. Delete the old products in Stripe Dashboard
2. Clear IDs from database (see solution above)
3. Run setup command again

### Issue: "Class 'Stripe\StripeClient' not found"

**Cause:** Stripe PHP library not installed.

**Solution:**
```bash
composer require stripe/stripe-php
```

---

## Advanced Usage

### Re-running the Command Safely

The command is **idempotent**, meaning you can run it multiple times safely:

- Plans with valid Stripe IDs are skipped
- Only plans missing Product or Price IDs are processed
- Existing Stripe objects are not modified or duplicated

### Checking What Will Be Created

To preview which plans will be processed without making changes:

```bash
php artisan tinker
>>> \App\Models\Plan::whereNotNull('amount')
    ->where('amount', '>', 0)
    ->whereNull('stripe_price_id')
    ->orWhereNull('stripe_product_id')
    ->get(['id', 'name', 'stripe_product_id', 'stripe_price_id'])
```

### Resetting All Stripe Data

To start fresh (useful for testing):

```bash
# 1. Delete all products in Stripe Dashboard
# Go to https://dashboard.stripe.com/test/products and archive each product

# 2. Clear Stripe IDs from database
php artisan tinker
>>> \App\Models\Plan::query()->update(['stripe_product_id' => null, 'stripe_price_id' => null])
>>> exit

# 3. Run setup command again
php artisan stripe:setup-plans
```

### Using Environment Variables for Pre-existing Stripe IDs

If you already have Stripe Products/Prices created manually, you can specify them in `.env`:

```env
STRIPE_PRO_PRICE_ID=price_1234567890abcdef
STRIPE_PRO_PRODUCT_ID=prod_R1234567890abc
STRIPE_PRO_ANNUAL_PRICE_ID=price_0987654321xyzabc
STRIPE_PRO_ANNUAL_PRODUCT_ID=prod_R0987654321xyz
STRIPE_BUSINESS_PRICE_ID=price_5678901234defghi
STRIPE_BUSINESS_PRODUCT_ID=prod_R5678901234def
```

Then re-seed the plans:

```bash
php artisan db:seed --class=DefaultPlansSeeder
```

The command will detect these valid IDs and skip creation.

---

## Manual Alternative

If you prefer to create products and prices manually, follow these steps:

### Option 1: Using Stripe Dashboard

1. **Go to Products Page**
   - Navigate to: https://dashboard.stripe.com/test/products
   - Click **"+ Add product"**

2. **Create Pro Monthly Plan**
   - Name: `Pro`
   - Description: `Up to 100 unpaid invoices, Unlimited email reminders, CSV import, Advanced dashboard, Priority support`
   - Click **"Add pricing"**
   - Select **"Recurring"**
   - Set price: `$19.99`
   - Billing period: **Monthly**
   - Click **"Add product"**
   - **Copy the Price ID** (e.g., `price_1234567890abcdef`)

3. **Repeat for Pro Annual**
   - Name: `Pro Annual`
   - Price: `$199.99`
   - Billing period: **Yearly**

4. **Repeat for Business**
   - Name: `Business`
   - Price: `$49.99`
   - Billing period: **Monthly**

5. **Update Database**
   ```bash
   php artisan tinker
   >>> $proPlan = \App\Models\Plan::where('name', 'Pro')->where('interval', 'monthly')->first();
   >>> $proPlan->update(['stripe_price_id' => 'price_xxx', 'stripe_product_id' => 'prod_xxx']);
   
   >>> $proAnnual = \App\Models\Plan::where('name', 'Pro Annual')->first();
   >>> $proAnnual->update(['stripe_price_id' => 'price_yyy', 'stripe_product_id' => 'prod_yyy']);
   
   >>> $business = \App\Models\Plan::where('name', 'Business')->first();
   >>> $business->update(['stripe_price_id' => 'price_zzz', 'stripe_product_id' => 'prod_zzz']);
   ```

### Option 2: Using Stripe CLI

```bash
# Create Pro Monthly
stripe products create \
  --name="Pro" \
  --description="Up to 100 unpaid invoices"

# Note the product ID, then create price
stripe prices create \
  --product=prod_XXX \
  --unit-amount=1999 \
  --currency=usd \
  --recurring='{"interval":"month"}'

# Create Pro Annual
stripe products create \
  --name="Pro Annual" \
  --description="Up to 100 unpaid invoices - Annual billing"

stripe prices create \
  --product=prod_YYY \
  --unit-amount=19999 \
  --currency=usd \
  --recurring='{"interval":"year"}'

# Create Business
stripe products create \
  --name="Business" \
  --description="Unlimited invoices"

stripe prices create \
  --product=prod_ZZZ \
  --unit-amount=4999 \
  --currency=usd \
  --recurring='{"interval":"month"}'
```

Then update the database as shown above.

---

## Validation

After running the command, validate everything is set up correctly:

### 1. Check Database

```bash
php artisan tinker
>>> \App\Models\Plan::where('amount', '>', 0)->get(['name', 'stripe_product_id', 'stripe_price_id'])
```

All plans should have valid `stripe_product_id` and `stripe_price_id` values.

### 2. Check Stripe Dashboard

- Go to https://dashboard.stripe.com/test/products
- Verify you see 3 products (Pro, Pro Annual, Business)
- Click each product to verify:
  - Price matches your plan amount
  - Recurring interval is correct (monthly/yearly)

### 3. Test Subscription Creation

1. Start your frontend: `npm run dev` (in `frontend/` directory)
2. Navigate to checkout page
3. Select a plan
4. Use test card: `4242 4242 4242 4242`
5. Verify subscription is created successfully
6. Check https://dashboard.stripe.com/test/subscriptions - new subscription should appear

---

## Command Source Code

The command is located at:
```
app/Console/Commands/SetupStripePlans.php
```

To view or modify the command:

```bash
cat app/Console/Commands/SetupStripePlans.php
```

Key features:
- **Validation**: Checks for valid Stripe IDs using regex pattern
- **Error Handling**: Catches and displays Stripe API errors gracefully
- **Idempotency**: Safe to run multiple times
- **Metadata**: Links Stripe objects back to database records

---

## Best Practices

### Development Workflow

1. **Always use test mode** during development
2. **Run the command after** seeding or migrating your database
3. **Clear old test data** regularly to avoid confusion
4. **Document your Stripe IDs** in team documentation or `.env.example`

### Production Deployment

1. **Create separate products** for production (with live API keys)
2. **Update `.env` production file** with live Stripe IDs
3. **Test thoroughly** in test mode before going live
4. **Run the command on production** after deployment:
   ```bash
   php artisan stripe:setup-plans --env=production
   ```

### Maintenance

1. **Keep Stripe IDs in sync** between database and Stripe
2. **Don't delete products** in Stripe that have active subscriptions
3. **Use webhooks** to keep subscription status synchronized
4. **Monitor Stripe Dashboard** for failed payments and issues

---

## Summary

The `stripe:setup-plans` command is a powerful tool that:

✅ Automates Stripe product and price creation  
✅ Synchronizes your database with Stripe  
✅ Prevents manual errors and inconsistencies  
✅ Saves time during setup and deployment  
✅ Is safe to run multiple times  

**Quick Reference:**

```bash
# Standard usage
php artisan stripe:setup-plans

# With Docker/Sail
./vendor/bin/sail artisan stripe:setup-plans

# Check what would be created
php artisan tinker
>>> \App\Models\Plan::where('amount', '>', 0)->whereNull('stripe_price_id')->get(['name'])

# Reset and start over
php artisan tinker
>>> \App\Models\Plan::query()->update(['stripe_product_id' => null, 'stripe_price_id' => null])
>>> exit
php artisan stripe:setup-plans
```

For issues or questions, refer to the [Troubleshooting](#troubleshooting) section above.
