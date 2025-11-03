<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Plan;
use App\Services\StripeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

/**
 * StripeService Unit Tests
 * 
 * Note: These tests mock the Stripe SDK to avoid making real API calls.
 * For integration tests with actual Stripe API, see Feature/StripeIntegrationTest.php
 */
class StripeServiceCompleteTest extends TestCase
{
    use RefreshDatabase;

    protected StripeService $stripeService;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Set Stripe configuration
        config(['stripe.secret_key' => 'sk_test_fake_key']);
        
        $this->stripeService = new StripeService();
    }

    /** @test */
    public function test_get_or_create_customer_returns_existing_customer()
    {
        $user = User::factory()->create([
            'stripe_customer_id' => 'cus_existing123',
        ]);

        $customerId = $this->stripeService->getOrCreateCustomer($user);

        $this->assertEquals('cus_existing123', $customerId);
        // Should not have changed
        $this->assertEquals('cus_existing123', $user->fresh()->stripe_customer_id);
    }

    /** @test */
    public function test_stripe_not_configured_throws_exception()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Stripe secret key is not configured.');

        config(['stripe.secret_key' => null]);
        
        $service = new StripeService();
        
        // Try to access the Stripe client (will trigger initialization)
        $reflection = new \ReflectionClass($service);
        $method = $reflection->getMethod('getStripe');
        $method->setAccessible(true);
        $method->invoke($service);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
