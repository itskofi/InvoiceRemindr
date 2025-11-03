# Stripe Test Quick Implementation Guide

## Quick Command Reference

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage --min=90

# Run specific tests
php artisan test tests/Unit/StripeServiceTest.php
php artisan test tests/Feature/SubscriptionTest.php
php artisan test --filter test_user_can_create_subscription

# Run in parallel (faster)
php artisan test --parallel

# Stop on first failure (debugging)
php artisan test --stop-on-failure
```

## Test Template

### Feature Test Template
```php
<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test data
        $this->user = User::factory()->create();
        $this->plan = Plan::factory()->create([
            'amount' => 19.99,
            'stripe_price_id' => 'price_test123',
        ]);
        
        // Get auth token
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    /** @test */
    public function test_example_scenario()
    {
        // Mock Stripe API
        Http::fake([
            'api.stripe.com/*' => Http::response([
                'id' => 'test_123',
                'status' => 'success',
            ], 200),
        ]);

        // Make request
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/endpoint', [
                'param' => 'value',
            ]);

        // Assert response
        $response->assertStatus(200)
            ->assertJsonStructure(['data' => ['id']]);

        // Assert database
        $this->assertDatabaseHas('table_name', [
            'user_id' => $this->user->id,
        ]);
    }
}
```

### Unit Test Template
```php
<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\ExampleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class ExampleServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ExampleService $service;
    protected $dependencyMock;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock dependencies
        $this->dependencyMock = Mockery::mock(DependencyClass::class);
        $this->service = new ExampleService($this->dependencyMock);
    }

    /** @test */
    public function test_service_method()
    {
        // Arrange
        $user = User::factory()->create();
        
        $this->dependencyMock
            ->shouldReceive('method')
            ->once()
            ->with($user)
            ->andReturn('result');

        // Act
        $result = $this->service->method($user);

        // Assert
        $this->assertEquals('result', $result);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
```

## Common Test Patterns

### 1. Testing Authentication
```php
/** @test */
public function test_endpoint_requires_authentication()
{
    $response = $this->getJson('/api/endpoint');
    $response->assertStatus(401);
}

/** @test */
public function test_authenticated_user_can_access()
{
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->getJson('/api/endpoint');

    $response->assertStatus(200);
}
```

### 2. Testing Validation
```php
/** @test */
public function test_validation_fails_without_required_field()
{
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->postJson('/api/endpoint', [
            // Missing required field
        ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['field_name']);
}
```

### 3. Testing Database Changes
```php
/** @test */
public function test_creates_database_record()
{
    $user = User::factory()->create();
    
    // Perform action
    $subscription = $service->create($user);

    // Assert database
    $this->assertDatabaseHas('subscriptions', [
        'id' => $subscription->id,
        'user_id' => $user->id,
        'status' => 'active',
    ]);
}
```

### 4. Testing Exceptions
```php
/** @test */
public function test_throws_exception_on_error()
{
    $this->expectException(SomeException::class);
    $this->expectExceptionMessage('Error message');

    $service->methodThatThrows();
}
```

### 5. Mocking Stripe API
```php
/** @test */
public function test_with_mocked_stripe_api()
{
    Http::fake([
        'api.stripe.com/v1/customers' => Http::response([
            'id' => 'cus_test123',
            'email' => 'test@example.com',
        ], 200),
        'api.stripe.com/v1/subscriptions' => Http::response([
            'id' => 'sub_test123',
            'status' => 'active',
        ], 200),
        // Fallback for any other Stripe endpoints
        'api.stripe.com/*' => Http::response([], 404),
    ]);

    // Test code that calls Stripe API
}
```

### 6. Testing Webhooks
```php
/** @test */
public function test_webhook_with_valid_signature()
{
    $payload = json_encode([
        'id' => 'evt_test123',
        'type' => 'customer.subscription.updated',
        'data' => [
            'object' => [
                'id' => 'sub_test123',
                'status' => 'active',
            ],
        ],
    ]);

    $timestamp = time();
    $secret = config('stripe.webhook.secret');
    $signedPayload = $timestamp . '.' . $payload;
    $signature = hash_hmac('sha256', $signedPayload, $secret);

    $response = $this->withHeaders([
        'Stripe-Signature' => "t={$timestamp},v1={$signature}",
        'Content-Type' => 'application/json',
    ])->postJson('/api/webhooks/stripe', json_decode($payload, true));

    $response->assertStatus(200);
}
```

## Stripe Test Cards

```php
// Always use test mode keys
config(['stripe.secret_key' => 'sk_test_...']);

// Test card numbers
'4242424242424242'  // Successful payment
'4000002500003155'  // Requires 3D Secure
'4000000000000002'  // Declined
'4000000000009995'  // Insufficient funds
'4000000000000069'  // Expired card
'4000000000000127'  // Incorrect CVC

// Expiry: Any future date (e.g., 12/25)
// CVC: Any 3 digits (e.g., 123)
// ZIP: Any valid zip (e.g., 12345)
```

## Common Assertions

```php
// HTTP Response
$response->assertStatus(200);
$response->assertOk();
$response->assertCreated(); // 201
$response->assertNoContent(); // 204
$response->assertUnauthorized(); // 401
$response->assertForbidden(); // 403
$response->assertNotFound(); // 404
$response->assertUnprocessable(); // 422

// JSON Response
$response->assertJson(['key' => 'value']);
$response->assertJsonStructure(['data' => ['id', 'name']]);
$response->assertJsonPath('data.id', 123);
$response->assertJsonCount(5, 'data');

// JSON Validation
$response->assertJsonValidationErrors(['field']);
$response->assertJsonMissingValidationErrors(['field']);

// Database
$this->assertDatabaseHas('table', ['column' => 'value']);
$this->assertDatabaseMissing('table', ['column' => 'value']);
$this->assertDatabaseCount('table', 5);

// Models
$this->assertEquals('value', $model->attribute);
$this->assertTrue($model->isActive());
$this->assertInstanceOf(ClassName::class, $object);
$this->assertNull($value);
$this->assertNotNull($value);
$this->assertCount(5, $collection);
$this->assertEmpty($collection);
```

## Debugging Tests

### 1. Dump Response
```php
$response->dump(); // Print response
$response->dumpHeaders(); // Print headers
$response->dd(); // Dump and die
```

### 2. Dump Database
```php
$this->assertDatabaseHas('users', ['id' => $user->id]);
// If fails, check what's actually in database:
dd(User::all());
dd(User::find($user->id));
```

### 3. Check Logs
```php
use Illuminate\Support\Facades\Log;

Log::info('Debug info', ['data' => $data]);

// Check storage/logs/laravel.log
```

### 4. Use Ray (if installed)
```php
ray($variable);
ray()->table($array);
ray()->json($data);
```

## Common Issues & Solutions

### Issue: Test database not refreshing
```php
// Solution: Ensure trait is used
use Illuminate\Foundation\Testing\RefreshDatabase;

class MyTest extends TestCase
{
    use RefreshDatabase; // This line
}
```

### Issue: Stripe API actually being called
```php
// Solution: Mock HTTP requests
use Illuminate\Support\Facades\Http;

protected function setUp(): void
{
    parent::setUp();
    
    // Mock ALL Stripe requests
    Http::fake([
        'api.stripe.com/*' => Http::response([/* ... */], 200),
    ]);
}
```

### Issue: Authentication not working
```php
// Solution: Create token correctly
$user = User::factory()->create();
$token = $user->createToken('test-token')->plainTextToken;

$response = $this->withHeader('Authorization', "Bearer $token")
    ->getJson('/api/endpoint');
```

### Issue: Validation errors not showing
```php
// Solution: Use assertJsonValidationErrors
$response->assertStatus(422)
    ->assertJsonValidationErrors(['field_name']);

// Or dump to see actual errors
$response->dump();
```

## Test Coverage Tips

### 1. Test All Paths
```php
// Test success
public function test_success_case() { /* ... */ }

// Test failure
public function test_failure_case() { /* ... */ }

// Test edge cases
public function test_edge_case_empty_input() { /* ... */ }
public function test_edge_case_null_value() { /* ... */ }
public function test_edge_case_maximum_value() { /* ... */ }
```

### 2. Test Permissions
```php
// Unauthenticated
public function test_unauthenticated_denied() { /* ... */ }

// Wrong user
public function test_cannot_access_other_users_data() { /* ... */ }

// Correct user
public function test_can_access_own_data() { /* ... */ }
```

### 3. Test State Transitions
```php
public function test_incomplete_to_active() { /* ... */ }
public function test_active_to_canceled() { /* ... */ }
public function test_canceled_to_active() { /* ... */ }
public function test_active_to_past_due() { /* ... */ }
```

## CI/CD Integration

### GitHub Actions Example
```yaml
name: Tests

on: [push, pull_request]

jobs:
  tests:
    runs-on: ubuntu-latest
    
    steps:
      - uses: actions/checkout@v2
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: 8.2
          extensions: mbstring, pdo_sqlite
          
      - name: Install Dependencies
        run: composer install
        
      - name: Run Tests
        run: php artisan test --parallel
        env:
          STRIPE_KEY: ${{ secrets.STRIPE_TEST_KEY }}
          STRIPE_SECRET: ${{ secrets.STRIPE_TEST_SECRET }}
          
      - name: Check Coverage
        run: php artisan test --coverage --min=90
```

## Quick Win Tests (Easy to Implement)

### 1. Model Method Tests
```php
public function test_plan_is_free_method()
{
    $freePlan = Plan::factory()->create(['amount' => 0]);
    $paidPlan = Plan::factory()->create(['amount' => 19.99]);

    $this->assertTrue($freePlan->isFree());
    $this->assertFalse($paidPlan->isFree());
}
```

### 2. Validation Tests
```php
public function test_requires_plan_id()
{
    $response = $this->postJson('/api/subscriptions/create', [
        // Missing plan_id
        'payment_method_id' => 'pm_test123',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['plan_id']);
}
```

### 3. Authentication Tests
```php
public function test_requires_authentication()
{
    $response = $this->getJson('/api/subscriptions/current');
    $response->assertStatus(401);
}
```

## Checklist for Complete Test Coverage

- [ ] Unit Tests
  - [ ] StripeService (all methods)
  - [ ] SubscriptionService (all methods)
  - [ ] PaymentService (all methods)
  - [ ] Model methods (all custom methods)

- [ ] Feature Tests
  - [ ] SubscriptionController (all endpoints)
  - [ ] PaymentMethodController (all endpoints)
  - [ ] BillingController (all endpoints)
  - [ ] WebhookController (all events)

- [ ] Integration Tests
  - [ ] Complete subscription flow
  - [ ] Payment failure and recovery
  - [ ] Plan upgrades and downgrades
  - [ ] Cancellation and resumption

- [ ] Edge Cases
  - [ ] Invalid Stripe data
  - [ ] Missing Stripe objects
  - [ ] Concurrent operations
  - [ ] Webhook replay attacks
  - [ ] API timeouts and errors

- [ ] Security Tests
  - [ ] Authentication required
  - [ ] Authorization (own data only)
  - [ ] Webhook signature verification
  - [ ] Input validation

## Summary

This guide provides quick reference templates and patterns for implementing the remaining Stripe tests. Focus on:

1. **High-value tests first**: Authentication, validation, happy paths
2. **Use templates**: Adapt the provided templates for your specific tests
3. **Mock appropriately**: Always mock Stripe API in tests
4. **Test systematically**: Work through the checklist
5. **Measure progress**: Run coverage reports regularly

**Target:** 90%+ test coverage across all Stripe integration components.
