# Comprehensive Stripe Testing Plan

## Overview

This document outlines a comprehensive testing strategy for the Stripe integration in InvoiceRemindr, covering all services, controllers, webhooks, and edge cases to ensure robust payment processing and subscription management.

## Table of Contents

1. [Testing Strategy](#testing-strategy)
2. [Test Categories](#test-categories)
3. [Unit Tests](#unit-tests)
4. [Feature/Integration Tests](#featureintegration-tests)
5. [Edge Cases & Error Scenarios](#edge-cases--error-scenarios)
6. [Test Data & Mocking](#test-data--mocking)
7. [Coverage Goals](#coverage-goals)

---

## Testing Strategy

### Principles

1. **Isolation**: Unit tests should mock external dependencies (Stripe API)
2. **Comprehensive Coverage**: Test happy paths, edge cases, and error scenarios
3. **Realistic Scenarios**: Feature tests should simulate real-world user flows
4. **Idempotency**: Tests should be repeatable and not depend on external state
5. **Performance**: Tests should run quickly to enable rapid development

### Test Pyramid

```
        /\
       /  \      E2E Tests (Few)
      /----\     - Complete subscription flows
     /      \    - Payment lifecycle tests
    /--------\   
   /  Feature \  Integration Tests (Some)
  /   Tests    \ - API endpoints
 /              \- Webhook handling
/--------------\
/   Unit Tests  \ Unit Tests (Many)
/               \- Service layer logic
----------------  - Model methods
                  - Helper functions
```

---

## Test Categories

### 1. Unit Tests

Test individual components in isolation with mocked dependencies.

**Coverage:**
- StripeService methods
- SubscriptionService methods
- PaymentService methods
- Model methods (Plan, Subscription, Payment)

### 2. Feature Tests

Test API endpoints and request/response cycles.

**Coverage:**
- SubscriptionController endpoints
- PaymentMethodController endpoints
- BillingController endpoints
- WebhookController event handling

### 3. Integration Tests

Test complete workflows with multiple components.

**Coverage:**
- Full subscription creation flow
- Payment method management
- Subscription upgrades/downgrades
- Cancellation and resumption flows

---

## Unit Tests

### StripeService Tests

**File:** `tests/Unit/StripeServiceTest.php`

#### Customer Management

1. ✅ **test_get_or_create_customer_creates_new_customer**
   - User without stripe_customer_id
   - Verify customer created in Stripe
   - Verify user updated with customer ID

2. ✅ **test_get_or_create_customer_returns_existing_customer**
   - User with existing stripe_customer_id
   - Verify no new customer created
   - Verify existing ID returned

3. ✅ **test_get_or_create_customer_handles_api_error**
   - Stripe API returns error
   - Verify exception thrown with meaningful message

#### Subscription Management

4. ✅ **test_create_subscription_success**
   - Valid user, plan, payment method
   - Verify subscription created with correct parameters
   - Verify payment method attached and set as default
   - Verify response includes subscription_id and client_secret

5. ✅ **test_create_subscription_with_3d_secure**
   - Payment requires authentication
   - Verify client_secret returned
   - Verify subscription status is 'incomplete'

6. ✅ **test_create_subscription_handles_card_declined**
   - Payment method declined
   - Verify appropriate exception thrown
   - Verify error message is user-friendly

7. ✅ **test_update_subscription_plan**
   - Valid subscription and new plan
   - Verify subscription updated with proration
   - Verify old item replaced with new price

8. ✅ **test_update_subscription_handles_invalid_subscription**
   - Non-existent subscription ID
   - Verify exception thrown

9. ✅ **test_cancel_subscription_immediately**
   - Cancel with immediately = true
   - Verify subscription cancelled immediately
   - Verify no end date set

10. ✅ **test_cancel_subscription_at_period_end**
    - Cancel with immediately = false
    - Verify cancel_at_period_end set to true
    - Verify subscription remains active until period end

11. ✅ **test_resume_subscription**
    - Cancelled subscription (cancel_at_period_end)
    - Verify cancel_at_period_end set to false
    - Verify subscription continues

12. ✅ **test_resume_subscription_fails_for_already_cancelled**
    - Subscription already fully cancelled
    - Verify appropriate error handling

13. ✅ **test_retrieve_subscription**
    - Valid subscription ID
    - Verify subscription object returned
    - Verify correct data structure

#### Payment Methods

14. ✅ **test_get_payment_methods**
    - Customer with multiple payment methods
    - Verify all methods returned
    - Verify correct data structure (card details)

15. ✅ **test_get_payment_methods_empty_list**
    - Customer with no payment methods
    - Verify empty array returned

16. ✅ **test_set_default_payment_method**
    - Valid customer and payment method IDs
    - Verify default payment method updated
    - Verify invoice_settings updated

17. ✅ **test_set_default_payment_method_invalid_payment_method**
    - Non-existent payment method ID
    - Verify exception thrown

18. ✅ **test_detach_payment_method**
    - Valid payment method ID
    - Verify method detached from customer
    - Verify method no longer returned in list

19. ✅ **test_detach_default_payment_method_fails**
    - Attempting to detach default payment method
    - Verify appropriate error handling

#### Billing Portal & Invoices

20. ✅ **test_create_portal_session**
    - Valid customer ID and return URL
    - Verify portal session URL returned
    - Verify URL is valid HTTPS

21. ✅ **test_get_upcoming_invoice**
    - Customer with active subscription
    - Verify invoice details returned
    - Verify amount, date, and line items correct

22. ✅ **test_get_upcoming_invoice_no_subscription**
    - Customer without subscription
    - Verify handles gracefully (no error)

#### Error Handling

23. ✅ **test_stripe_not_configured**
    - Missing STRIPE_SECRET environment variable
    - Verify meaningful exception thrown

24. ✅ **test_stripe_api_timeout**
    - Stripe API times out
    - Verify timeout handled gracefully

25. ✅ **test_stripe_rate_limit_error**
    - Stripe rate limit exceeded
    - Verify appropriate exception thrown

---

### SubscriptionService Tests

**File:** `tests/Unit/SubscriptionServiceTest.php`

#### Create Subscription

1. ✅ **test_create_subscription_success**
   - Valid user, plan, payment method
   - Verify transaction used
   - Verify subscription record created
   - Verify user updated with subscription_id

2. ✅ **test_create_subscription_rolls_back_on_stripe_error**
   - Stripe API fails during creation
   - Verify no subscription created in database
   - Verify transaction rolled back

3. ✅ **test_create_subscription_with_trial**
   - Plan with trial period
   - Verify trial_ends_at set correctly
   - Verify status is 'trialing'

4. ✅ **test_create_subscription_user_already_has_subscription**
   - User already has active subscription
   - Verify appropriate error handling in controller layer

#### Update Subscription

5. ✅ **test_update_subscription_plan**
   - Existing subscription and new plan
   - Verify plan_id updated
   - Verify Stripe subscription updated

6. ✅ **test_update_subscription_without_stripe_id**
   - Subscription without stripe_subscription_id
   - Verify exception thrown

7. ✅ **test_update_subscription_upgrade**
   - Upgrade from lower to higher plan
   - Verify proration handled correctly

8. ✅ **test_update_subscription_downgrade**
   - Downgrade from higher to lower plan
   - Verify proration handled correctly

#### Cancel Subscription

9. ✅ **test_cancel_subscription_immediately**
   - Cancel with immediately = true
   - Verify status updated to 'canceled'
   - Verify ends_at set to now

10. ✅ **test_cancel_subscription_at_period_end**
    - Cancel with immediately = false
    - Verify ends_at set to period end
    - Verify status remains active

11. ✅ **test_cancel_subscription_without_stripe_id**
    - Subscription without stripe_subscription_id
    - Verify exception thrown

#### Resume Subscription

12. ✅ **test_resume_subscription**
    - Cancelled subscription (ends_at set)
    - Verify ends_at cleared
    - Verify subscription reactivated

13. ✅ **test_resume_subscription_without_stripe_id**
    - Subscription without stripe_subscription_id
    - Verify exception thrown

#### Sync Subscription

14. ✅ **test_sync_subscription_status**
    - Subscription with changes in Stripe
    - Verify local status updated
    - Verify trial_ends_at and ends_at synced

15. ✅ **test_sync_subscription_handles_stripe_error**
    - Stripe API error during sync
    - Verify error logged
    - Verify subscription returned unchanged

16. ✅ **test_sync_subscription_without_stripe_id**
    - Subscription without stripe_subscription_id
    - Verify subscription returned unchanged (no error)

---

### PaymentService Tests

**File:** `tests/Unit/PaymentServiceTest.php`

#### Record Payment

1. ✅ **test_record_payment_success**
   - Valid payment data
   - Verify payment record created
   - Verify status = 'succeeded'
   - Verify paid_at set

2. ✅ **test_record_payment_with_metadata**
   - Payment with metadata
   - Verify metadata stored correctly

3. ✅ **test_record_payment_uses_transaction**
   - Verify DB transaction used
   - Verify rollback on error

#### Record Failed Payment

4. ✅ **test_record_failed_payment**
   - Failed payment data
   - Verify payment record created
   - Verify status = 'failed'
   - Verify paid_at is null

5. ✅ **test_record_failed_payment_with_error_metadata**
   - Failed payment with error details
   - Verify error metadata stored

#### Payment History

6. ✅ **test_get_payment_history**
   - User with multiple payments
   - Verify returns payments in descending order
   - Verify limit respected

7. ✅ **test_get_payment_history_empty**
   - User with no payments
   - Verify empty collection returned

8. ✅ **test_get_payment_history_only_user_payments**
   - Multiple users with payments
   - Verify only specific user's payments returned

#### Update Payment Status

9. ✅ **test_update_payment_status_to_succeeded**
   - Payment status pending → succeeded
   - Verify status updated
   - Verify paid_at set

10. ✅ **test_update_payment_status_to_failed**
    - Payment status pending → failed
    - Verify status updated
    - Verify paid_at cleared

---

### Model Tests

#### Plan Model Tests

**File:** `tests/Unit/PlanModelTest.php`

1. ✅ **test_is_free_method**
   - Plan with amount = 0
   - Verify isFree() returns true

2. ✅ **test_is_not_free_method**
   - Plan with amount > 0
   - Verify isFree() returns false

3. ✅ **test_display_price_attribute**
   - Various plans (free, monthly, annual)
   - Verify formatted price string correct

4. ✅ **test_subscriptions_relationship**
   - Plan with subscriptions
   - Verify relationship works

#### Subscription Model Tests

**File:** `tests/Unit/SubscriptionModelTest.php`

1. ✅ **test_is_active_method**
   - Active subscription
   - Verify isActive() returns true

2. ✅ **test_is_active_trialing**
   - Trialing subscription
   - Verify isActive() returns true

3. ✅ **test_is_not_active**
   - Cancelled/past_due subscription
   - Verify isActive() returns false

4. ✅ **test_on_trial_method**
   - Subscription in trial period
   - Verify onTrial() returns true

5. ✅ **test_not_on_trial_expired**
   - Trial period expired
   - Verify onTrial() returns false

6. ✅ **test_is_cancelled_method**
   - Cancelled subscription
   - Verify isCancelled() returns true

7. ✅ **test_relationships**
   - Verify user, plan, and payments relationships

#### Payment Model Tests

**File:** `tests/Unit/PaymentModelTest.php`

1. ✅ **test_is_successful_method**
   - Successful payment
   - Verify isSuccessful() returns true

2. ✅ **test_display_amount_attribute**
   - Various amounts and currencies
   - Verify formatted display string

3. ✅ **test_relationships**
   - Verify user and subscription relationships

---

## Feature/Integration Tests

### SubscriptionController Tests

**File:** `tests/Feature/SubscriptionControllerTest.php`

#### List Plans

1. ✅ **test_user_can_view_available_plans**
   - Authenticated user
   - Verify returns all active plans
   - Verify ordered correctly

2. ✅ **test_inactive_plans_not_included**
   - Plans with is_active = false
   - Verify not returned in list

3. ✅ **test_unauthenticated_user_cannot_view_plans**
   - No authentication
   - Verify 401 response

#### Current Subscription

4. ✅ **test_user_can_view_current_subscription**
   - User with active subscription
   - Verify subscription and plan returned
   - Verify invoice limits returned

5. ✅ **test_user_without_subscription_gets_free_tier_info**
   - User without subscription
   - Verify default free tier limits returned

6. ✅ **test_current_subscription_includes_trial_status**
   - User on trial
   - Verify on_trial flag correct

#### Create Subscription

7. ✅ **test_user_can_create_subscription**
   - Valid plan and payment method
   - Verify 201 response
   - Verify subscription created
   - Verify user updated

8. ✅ **test_create_subscription_with_3d_secure**
   - Payment requires confirmation
   - Verify client_secret returned
   - Verify requires_action = true

9. ✅ **test_create_subscription_invalid_payment_method**
   - Invalid payment method ID
   - Verify 500 response with error

10. ✅ **test_create_subscription_invalid_plan**
    - Non-existent plan ID
    - Verify 422 validation error

11. ✅ **test_create_subscription_missing_payment_method**
    - No payment_method_id provided
    - Verify 422 validation error

12. ✅ **test_user_cannot_create_duplicate_subscription**
    - User with existing active subscription
    - Verify 400 response

13. ✅ **test_create_subscription_stripe_api_error**
    - Stripe API returns error
    - Verify 500 response
    - Verify no subscription created

#### Update Subscription

14. ✅ **test_user_can_update_subscription_plan**
    - User with active subscription
    - Verify plan updated
    - Verify proration applied

15. ✅ **test_update_subscription_to_same_plan**
    - Update to current plan
    - Verify handled gracefully

16. ✅ **test_update_subscription_without_subscription**
    - User without subscription
    - Verify 404 response

17. ✅ **test_update_subscription_invalid_plan**
    - Non-existent plan ID
    - Verify 422 validation error

18. ✅ **test_update_subscription_stripe_error**
    - Stripe API error
    - Verify 500 response
    - Verify subscription unchanged

#### Cancel Subscription

19. ✅ **test_user_can_cancel_subscription**
    - Active subscription
    - Verify cancelled at period end
    - Verify ends_at set

20. ✅ **test_user_can_cancel_subscription_immediately**
    - immediately = true
    - Verify cancelled immediately
    - Verify ends_at = now

21. ✅ **test_cancel_subscription_without_subscription**
    - User without subscription
    - Verify 404 response

22. ✅ **test_cancel_already_cancelled_subscription**
    - Subscription already cancelled
    - Verify handled gracefully or error

#### Resume Subscription

23. ✅ **test_user_can_resume_subscription**
    - Cancelled subscription (before period end)
    - Verify ends_at cleared
    - Verify subscription active again

24. ✅ **test_resume_subscription_without_subscription**
    - User without subscription
    - Verify 404 response

25. ✅ **test_resume_subscription_after_period_ended**
    - Subscription ended
    - Verify appropriate error

---

### PaymentMethodController Tests

**File:** `tests/Feature/PaymentMethodControllerTest.php`

#### List Payment Methods

1. ✅ **test_user_can_list_payment_methods**
   - User with Stripe customer ID and payment methods
   - Verify all methods returned
   - Verify correct structure (brand, last4, etc.)

2. ✅ **test_user_without_stripe_customer_gets_empty_list**
   - User without stripe_customer_id
   - Verify empty array returned

3. ✅ **test_payment_methods_show_expiration**
   - Payment method with expiration date
   - Verify exp_month and exp_year included

4. ✅ **test_list_payment_methods_stripe_error**
   - Stripe API error
   - Verify 500 response

#### Set Default Payment Method

5. ✅ **test_user_can_set_default_payment_method**
   - Valid payment method ID
   - Verify 200 response
   - Verify success message

6. ✅ **test_set_default_invalid_payment_method**
   - Non-existent payment method ID
   - Verify 500 response

7. ✅ **test_set_default_without_stripe_customer**
   - User without stripe_customer_id
   - Verify 404 response

8. ✅ **test_set_default_payment_method_not_owned**
   - Payment method belongs to different customer
   - Verify 500 response

#### Remove Payment Method

9. ✅ **test_user_can_remove_payment_method**
   - Valid payment method ID
   - Verify 200 response
   - Verify method detached

10. ✅ **test_remove_invalid_payment_method**
    - Non-existent payment method ID
    - Verify 500 response

11. ✅ **test_remove_last_payment_method_with_active_subscription**
    - User has active subscription
    - Last payment method
    - Verify handled appropriately

12. ✅ **test_remove_default_payment_method**
    - Removing default payment method
    - Verify appropriate warning or error

---

### BillingController Tests

**File:** `tests/Feature/BillingControllerTest.php`

#### Payment History

1. ✅ **test_user_can_view_payment_history**
   - User with payment records
   - Verify all payments returned
   - Verify correct structure

2. ✅ **test_payment_history_only_shows_user_payments**
   - Multiple users with payments
   - Verify only current user's payments returned

3. ✅ **test_payment_history_respects_limit**
   - User with many payments
   - limit = 5
   - Verify only 5 returned

4. ✅ **test_payment_history_ordered_by_date**
   - Multiple payments
   - Verify newest first

5. ✅ **test_payment_history_empty**
   - User with no payments
   - Verify empty array returned

#### Upcoming Invoice

6. ✅ **test_user_can_view_upcoming_invoice**
   - User with active subscription
   - Verify invoice details returned
   - Verify amount, dates, line items

7. ✅ **test_upcoming_invoice_without_stripe_customer**
   - User without stripe_customer_id
   - Verify null invoice returned

8. ✅ **test_upcoming_invoice_no_subscription**
   - User without active subscription
   - Verify handled gracefully

9. ✅ **test_upcoming_invoice_stripe_error**
   - Stripe API error
   - Verify error field in response

10. ✅ **test_upcoming_invoice_includes_proration**
    - User recently changed plan
    - Verify proration line items included

#### Customer Portal

11. ✅ **test_user_can_get_portal_url**
    - Valid return_url provided
    - Verify portal URL returned

12. ✅ **test_portal_url_validation**
    - Invalid return_url
    - Verify 422 validation error

13. ✅ **test_portal_without_stripe_customer**
    - User without stripe_customer_id
    - Verify 404 response

14. ✅ **test_portal_stripe_error**
    - Stripe API error
    - Verify 500 response

---

### WebhookController Tests

**File:** `tests/Feature/WebhookControllerTest.php`

#### Signature Verification

1. ✅ **test_webhook_rejects_request_without_signature**
   - Request without Stripe-Signature header
   - Verify 400 response

2. ✅ **test_webhook_rejects_invalid_signature**
   - Request with incorrect signature
   - Verify 400 response
   - Verify error logged

3. ✅ **test_webhook_accepts_valid_signature**
   - Request with valid signature
   - Verify 200 response

4. ✅ **test_webhook_rejects_old_timestamp**
   - Signature timestamp outside tolerance
   - Verify 400 response

5. ✅ **test_webhook_without_secret_configured**
   - STRIPE_WEBHOOK_SECRET not set
   - Verify 500 response

#### Subscription Events

6. ✅ **test_webhook_handles_subscription_created**
   - customer.subscription.created event
   - Verify subscription record updated

7. ✅ **test_webhook_handles_subscription_updated**
   - customer.subscription.updated event
   - Verify status, trial_ends_at, ends_at updated

8. ✅ **test_webhook_handles_subscription_updated_to_active**
   - Status changed from incomplete to active
   - Verify user subscription_id updated

9. ✅ **test_webhook_handles_subscription_updated_to_past_due**
   - Status changed to past_due
   - Verify status updated

10. ✅ **test_webhook_handles_subscription_updated_to_canceled**
    - Status changed to canceled
    - Verify ends_at set

11. ✅ **test_webhook_handles_subscription_deleted**
    - customer.subscription.deleted event
    - Verify status = 'canceled'
    - Verify ends_at = now
    - Verify user subscription_id cleared

12. ✅ **test_webhook_subscription_event_not_found**
    - Event for non-existent subscription
    - Verify logged warning
    - Verify 200 response (acknowledge)

#### Invoice Events

13. ✅ **test_webhook_handles_invoice_payment_succeeded**
    - invoice.payment_succeeded event
    - Verify payment record created
    - Verify status = 'succeeded'

14. ✅ **test_webhook_invoice_payment_succeeded_activates_subscription**
    - First payment for incomplete subscription
    - Verify subscription status updated to 'active'

15. ✅ **test_webhook_handles_invoice_payment_failed**
    - invoice.payment_failed event
    - Verify failed payment recorded
    - Verify subscription status updated to 'past_due'

16. ✅ **test_webhook_invoice_payment_failed_includes_error**
    - Payment failure with error details
    - Verify error metadata stored

17. ✅ **test_webhook_invoice_event_for_unknown_subscription**
    - Invoice for non-existent subscription
    - Verify logged
    - Verify 200 response

#### Trial Events

18. ✅ **test_webhook_handles_trial_will_end**
    - customer.subscription.trial_will_end event
    - Verify event logged
    - (Optional) Verify notification sent

#### Payment Method Events

19. ✅ **test_webhook_handles_payment_method_attached**
    - payment_method.attached event
    - Verify event logged

#### Unknown Events

20. ✅ **test_webhook_ignores_unknown_event_types**
    - Unknown event type
    - Verify logged as unhandled
    - Verify 200 response

#### Race Conditions

21. ✅ **test_webhook_handles_duplicate_events**
    - Same event received twice
    - Verify idempotency
    - Verify no duplicate records

22. ✅ **test_webhook_handles_out_of_order_events**
    - Events received in wrong order
    - Verify handled correctly

---

## Edge Cases & Error Scenarios

### Authentication & Authorization

1. ✅ **test_unauthenticated_access_denied**
   - All protected endpoints
   - Verify 401 response

2. ✅ **test_user_cannot_access_other_users_subscription**
   - Attempt to access another user's data
   - Verify proper isolation

### Stripe API Errors

3. ✅ **test_handles_stripe_api_key_invalid**
   - Invalid API key
   - Verify meaningful error message

4. ✅ **test_handles_stripe_rate_limiting**
   - Rate limit error from Stripe
   - Verify appropriate retry logic or error

5. ✅ **test_handles_stripe_network_error**
   - Network connection failure
   - Verify graceful degradation

6. ✅ **test_handles_stripe_timeout**
   - API request timeout
   - Verify timeout error handled

### Payment Failures

7. ✅ **test_handles_card_declined**
   - Card declined error
   - Verify user-friendly error message

8. ✅ **test_handles_insufficient_funds**
   - Insufficient funds error
   - Verify appropriate messaging

9. ✅ **test_handles_expired_card**
   - Expired card error
   - Verify error details returned

10. ✅ **test_handles_incorrect_cvc**
    - Incorrect CVC code
    - Verify validation error

### 3D Secure

11. ✅ **test_handles_3d_secure_required**
    - Payment requires authentication
    - Verify client_secret returned
    - Verify front-end can complete flow

12. ✅ **test_handles_3d_secure_failure**
    - User fails 3D Secure authentication
    - Verify subscription not activated

### Subscription State Management

13. ✅ **test_handles_subscription_in_incomplete_state**
    - Subscription stuck in 'incomplete'
    - Verify appropriate handling

14. ✅ **test_handles_subscription_incomplete_expired**
    - Subscription expired before first payment
    - Verify cleaned up appropriately

15. ✅ **test_handles_past_due_subscription**
    - Subscription past_due
    - Verify access restrictions
    - Verify retry logic

### Proration

16. ✅ **test_handles_proration_on_upgrade**
    - Upgrade plan mid-cycle
    - Verify proration calculated correctly

17. ✅ **test_handles_proration_on_downgrade**
    - Downgrade plan mid-cycle
    - Verify proration calculated correctly

18. ✅ **test_handles_negative_proration**
    - Downgrade creates credit
    - Verify credit applied to next invoice

### Database Consistency

19. ✅ **test_ensures_transaction_rollback_on_error**
    - Stripe succeeds but database fails
    - Verify proper rollback

20. ✅ **test_handles_race_condition_in_subscription_creation**
    - Two simultaneous subscription creation requests
    - Verify only one created

### Edge Cases

21. ✅ **test_handles_zero_amount_invoice**
    - Invoice with $0 amount (coupon/credit)
    - Verify processed correctly

22. ✅ **test_handles_subscription_without_stripe_id**
    - Legacy subscription without Stripe ID
    - Verify operations fail gracefully

23. ✅ **test_handles_deleted_stripe_customer**
    - Customer deleted in Stripe but exists locally
    - Verify appropriate error handling

24. ✅ **test_handles_deleted_stripe_subscription**
    - Subscription deleted in Stripe but exists locally
    - Verify sync updates status

25. ✅ **test_handles_multiple_active_subscriptions**
    - User somehow has multiple active subscriptions
    - Verify appropriate resolution

### Validation

26. ✅ **test_validates_plan_id_required**
    - Create/update without plan_id
    - Verify 422 validation error

27. ✅ **test_validates_payment_method_id_required**
    - Create subscription without payment_method_id
    - Verify 422 validation error

28. ✅ **test_validates_return_url_format**
    - Invalid return_url for portal
    - Verify 422 validation error

### Concurrency

29. ✅ **test_handles_concurrent_subscription_updates**
    - Multiple simultaneous update requests
    - Verify last-write-wins or optimistic locking

30. ✅ **test_handles_webhook_during_api_operation**
    - Webhook received while API operation in progress
    - Verify data consistency

---

## Test Data & Mocking

### Stripe Mocking Strategies

#### Unit Tests

Use **Mockery** to mock StripeService:

```php
$stripeServiceMock = Mockery::mock(StripeService::class);
$stripeServiceMock->shouldReceive('createSubscription')
    ->once()
    ->with($user, $plan, 'pm_test123')
    ->andReturn([
        'subscription_id' => 'sub_test123',
        'client_secret' => 'pi_test_secret',
    ]);
```

#### Feature Tests

Use **HTTP::fake()** to mock Stripe API calls:

```php
Http::fake([
    'api.stripe.com/v1/customers' => Http::response([
        'id' => 'cus_test123',
        'email' => $user->email,
    ], 200),
    'api.stripe.com/v1/subscriptions' => Http::response([
        'id' => 'sub_test123',
        'status' => 'active',
    ], 200),
]);
```

### Test Stripe Cards

Use Stripe test card numbers:

```php
// Successful payment
'4242424242424242'

// Requires 3D Secure
'4000002500003155'

// Card declined
'4000000000000002'

// Insufficient funds
'4000000000009995'

// Expired card
'4000000000000069'

// Incorrect CVC
'4000000000000127'
```

### Database Factories

Use existing factories for test data:

```php
$user = User::factory()->create();
$plan = Plan::factory()->create([
    'amount' => 19.99,
    'stripe_price_id' => 'price_test123',
]);
$subscription = Subscription::factory()->create([
    'user_id' => $user->id,
    'plan_id' => $plan->id,
    'status' => 'active',
]);
$payment = Payment::factory()->create([
    'user_id' => $user->id,
    'subscription_id' => $subscription->id,
    'status' => 'succeeded',
]);
```

---

## Coverage Goals

### Minimum Coverage Targets

- **Unit Tests**: 95% line coverage
- **Feature Tests**: 90% line coverage
- **Overall**: 90% line coverage

### Priority Coverage Areas

1. **Critical Path** (100%):
   - Subscription creation
   - Payment processing
   - Webhook handling
   - Authentication/authorization

2. **High Priority** (95%):
   - Subscription management
   - Payment method handling
   - Error handling

3. **Medium Priority** (85%):
   - Billing portal
   - Invoice retrieval
   - Model methods

### Tools

- **PHPUnit**: Test runner
- **Mockery**: Mocking framework
- **Laravel HTTP**: HTTP request mocking
- **Laravel RefreshDatabase**: Database state management

---

## Running Tests

### All Tests

```bash
php artisan test
```

### Specific Test Suite

```bash
# Unit tests only
php artisan test --testsuite=Unit

# Feature tests only
php artisan test --testsuite=Feature

# Specific file
php artisan test tests/Unit/StripeServiceTest.php

# Specific test method
php artisan test --filter test_create_subscription_success
```

### With Coverage

```bash
# Generate coverage report
php artisan test --coverage

# Coverage with minimum threshold
php artisan test --coverage --min=90

# HTML coverage report
php artisan test --coverage-html coverage-report
```

### Continuous Integration

Add to CI pipeline (`.github/workflows/tests.yml`):

```yaml
- name: Run tests
  run: php artisan test --parallel

- name: Check coverage
  run: php artisan test --coverage --min=90
```

---

## Test Maintenance

### Best Practices

1. **Keep tests independent**: Each test should set up and tear down its own data
2. **Use descriptive names**: Test method names should clearly describe what they test
3. **Test one thing**: Each test should verify one specific behavior
4. **Avoid test interdependencies**: Tests should not rely on execution order
5. **Update tests with code**: When code changes, update related tests immediately
6. **Mock external services**: Don't make real Stripe API calls in tests
7. **Use factories**: Leverage database factories for consistent test data
8. **Clean up after tests**: Use RefreshDatabase trait to reset database state

### Debugging Failed Tests

```bash
# Run with verbose output
php artisan test --verbose

# Stop on first failure
php artisan test --stop-on-failure

# Debug specific test
php artisan test --filter test_name --verbose
```

---

## Summary

This comprehensive test plan covers:

- ✅ **130+ test scenarios** across unit, feature, and integration tests
- ✅ **All Stripe integration components**: Services, Controllers, Webhooks, Models
- ✅ **Edge cases**: Error handling, race conditions, validation, concurrency
- ✅ **Payment scenarios**: Success, failure, 3D Secure, proration
- ✅ **Subscription lifecycle**: Create, update, cancel, resume, sync
- ✅ **Security**: Authentication, authorization, signature verification
- ✅ **Data consistency**: Transactions, rollbacks, idempotency

The implementation of these tests will provide confidence that the Stripe integration is robust, reliable, and production-ready.
