# Stripe Test Data Seeder Guide

## Overview

The `StripeTestDataSeeder` creates test users with various Stripe subscription states for development and testing purposes. This allows you to test different subscription scenarios without needing to manually create test data or use the Stripe dashboard.

## Usage

### Option 1: Run the Specific Seeder

```bash
# Run just the Stripe test data seeder
./vendor/bin/sail artisan db:seed --class=StripeTestDataSeeder
```

### Option 2: Include in DatabaseSeeder

Uncomment the line in `database/seeders/DatabaseSeeder.php`:

```php
// Uncomment this line:
$this->call(StripeTestDataSeeder::class);
```

Then run:

```bash
./vendor/bin/sail artisan db:seed
```

### Option 3: Fresh Migration with Test Data

```bash
# Reset database and seed with test data
./vendor/bin/sail artisan migrate:fresh --seed

# Then run the Stripe test data seeder
./vendor/bin/sail artisan db:seed --class=StripeTestDataSeeder
```

## Test Users Created

The seeder creates 8 test users representing different subscription states:

### 1. Active Subscriber
- **Email**: `active.subscriber@test.com`
- **Plan**: Pro (Monthly)
- **Status**: `active`
- **Stripe Customer ID**: `cus_test_active_001`
- **Stripe Subscription ID**: `sub_test_active_001`
- **Use Case**: Testing active subscription features, invoice generation, feature access

### 2. Trial User
- **Email**: `trial.user@test.com`
- **Plan**: Business
- **Status**: `trialing`
- **Stripe Customer ID**: `cus_test_trial_001`
- **Stripe Subscription ID**: `sub_test_trial_001`
- **Trial Ends**: 14 days from now
- **Use Case**: Testing trial period functionality, trial end notifications

### 3. Past Due User
- **Email**: `pastdue.user@test.com`
- **Plan**: Pro (Monthly)
- **Status**: `past_due`
- **Stripe Customer ID**: `cus_test_pastdue_001`
- **Stripe Subscription ID**: `sub_test_pastdue_001`
- **Use Case**: Testing failed payment scenarios, dunning emails, feature restrictions

### 4. Canceled User
- **Email**: `canceled.user@test.com`
- **Plan**: Pro (Monthly)
- **Status**: `active` (but scheduled to cancel)
- **Stripe Customer ID**: `cus_test_canceled_001`
- **Stripe Subscription ID**: `sub_test_canceled_001`
- **Ends At**: 15 days from now
- **Use Case**: Testing subscription cancellation, end-of-period access

### 5. Free User
- **Email**: `free.user@test.com`
- **Plan**: Free (default)
- **Status**: No subscription
- **Stripe Customer ID**: None
- **Use Case**: Testing free tier limitations, upgrade flows

### 6. Annual Subscriber
- **Email**: `annual.user@test.com`
- **Plan**: Pro Annual
- **Status**: `active`
- **Stripe Customer ID**: `cus_test_annual_001`
- **Stripe Subscription ID**: `sub_test_annual_001`
- **Use Case**: Testing annual billing, yearly renewal

### 7. Incomplete Subscription
- **Email**: `incomplete.user@test.com`
- **Plan**: Business
- **Status**: `incomplete`
- **Stripe Customer ID**: `cus_test_incomplete_001`
- **Stripe Subscription ID**: `sub_test_incomplete_001`
- **Use Case**: Testing payment requiring action (3D Secure), incomplete subscription flows

### 8. Upgraded User
- **Email**: `upgraded.user@test.com`
- **Plan**: Business (upgraded from Pro)
- **Status**: `active`
- **Stripe Customer ID**: `cus_test_upgraded_001`
- **Stripe Subscription ID**: `sub_test_upgraded_001`
- **Use Case**: Testing plan upgrades, prorated billing

## Common Password

All test users have the password: **`password`**

## Testing Scenarios

### Manual Testing in Browser

1. Seed the test data
2. Login as any test user (e.g., `active.subscriber@test.com`)
3. Navigate to subscription/billing pages
4. Test features based on subscription status

### API Testing

```bash
# Login as active subscriber
curl -X POST http://localhost/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"active.subscriber@test.com","password":"password"}'

# Check subscription status
curl -X GET http://localhost/api/subscription \
  -H "Authorization: Bearer {token}"
```

### Automated Tests

Use the seeder in your test setup:

```php
use Database\Seeders\StripeTestDataSeeder;

class SubscriptionFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(StripeTestDataSeeder::class);
    }

    public function test_active_subscriber_can_access_features()
    {
        $user = User::where('email', 'active.subscriber@test.com')->first();
        
        $this->actingAs($user)
            ->get('/api/dashboard')
            ->assertStatus(200);
    }
}
```

## Stripe Test IDs

The seeder uses deterministic test IDs that can be used with Stripe's test mode:

- **Customer IDs**: `cus_test_{state}_{number}`
- **Subscription IDs**: `sub_test_{state}_{number}`

## Important Notes

### ⚠️ Development Only

This seeder is designed for **development and testing environments only**. Do not run in production.

### Stripe Product/Price IDs

The seeder uses Stripe Product and Price IDs from the `DefaultPlansSeeder`:

- Pro Monthly: `STRIPE_PRO_PRICE_ID` env variable
- Pro Annual: `STRIPE_PRO_ANNUAL_PRICE_ID` env variable
- Business: `STRIPE_BUSINESS_PRICE_ID` env variable

Make sure these are set in your `.env` file, or the seeder will use fallback values.

### Webhook Testing

For webhook testing, you'll need to update the subscription IDs to actual Stripe subscription IDs created via the Stripe API or dashboard.

## Cleaning Up Test Data

To remove all test data and start fresh:

```bash
# Reset database
./vendor/bin/sail artisan migrate:fresh --seed

# Or just delete test users
./vendor/bin/sail artisan tinker
>>> User::whereIn('email', [
    'active.subscriber@test.com',
    'trial.user@test.com',
    'pastdue.user@test.com',
    'canceled.user@test.com',
    'free.user@test.com',
    'annual.user@test.com',
    'incomplete.user@test.com',
    'upgraded.user@test.com'
])->delete();
```

## Integration with Tests

### Feature Tests

```php
public function test_subscription_status_scenarios()
{
    $this->seed(StripeTestDataSeeder::class);
    
    // Test active subscription
    $activeUser = User::where('email', 'active.subscriber@test.com')->first();
    $this->assertTrue($activeUser->subscription->active());
    
    // Test past due subscription
    $pastDueUser = User::where('email', 'pastdue.user@test.com')->first();
    $this->assertTrue($pastDueUser->subscription->pastDue());
    
    // Test trialing subscription
    $trialUser = User::where('email', 'trial.user@test.com')->first();
    $this->assertTrue($trialUser->subscription->onTrial());
}
```

### Unit Tests

```php
public function test_subscription_service_with_test_data()
{
    $this->seed(StripeTestDataSeeder::class);
    
    $user = User::where('email', 'active.subscriber@test.com')->first();
    $subscriptionService = app(SubscriptionService::class);
    
    $result = $subscriptionService->getSubscriptionDetails($user);
    
    $this->assertEquals('active', $result['status']);
    $this->assertEquals('Pro', $result['plan_name']);
}
```

## Related Documentation

- [Stripe Test Plan](STRIPE_TEST_PLAN.md) - Comprehensive test scenarios
- [Stripe Integration Guide](STRIPE_INTEGRATION.md) - Setup and configuration
- [Test Plan](TEST_PLAN.md) - Overall testing strategy

## Troubleshooting

### Issue: Plans not found

**Solution**: Make sure `DefaultPlansSeeder` runs first:

```php
$this->call(DefaultPlansSeeder::class);
```

### Issue: Duplicate key errors

**Solution**: The seeder uses `firstOrCreate()` to prevent duplicates. If you still see errors, check your database constraints.

### Issue: Stripe IDs conflict with real data

**Solution**: Use a separate database for testing, or change the test ID prefixes in the seeder.
