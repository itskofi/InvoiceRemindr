<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Plan;
use App\Services\StripeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;
use Stripe\StripeClient;
use Stripe\Customer;
use Stripe\Subscription;
use Stripe\PaymentMethod;
use Stripe\Collection;
use Stripe\Invoice;
use Stripe\BillingPortal\Session;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\InvalidRequestException;
use Stripe\Exception\RateLimitException;
use Stripe\Exception\CardException;

class StripeServiceTest extends TestCase
{
    use RefreshDatabase;

    protected StripeService $stripeService;
    protected $stripeClientMock;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Set Stripe configuration
        config(['stripe.secret_key' => 'sk_test_fake_key']);
        
        $this->stripeService = new StripeService();
    }

    protected function getStripeClientMock()
    {
        $mock = Mockery::mock(StripeClient::class);
        
        // Use reflection to inject the mock
        $reflection = new \ReflectionClass($this->stripeService);
        $property = $reflection->getProperty('stripe');
        $property->setAccessible(true);
        $property->setValue($this->stripeService, $mock);
        
        return $mock;
    }

    /** @test */
    public function test_get_or_create_customer_creates_new_customer()
    {
        $user = User::factory()->create([
            'stripe_customer_id' => null,
        ]);

        $stripeMock = $this->getStripeClientMock();
        
        $customerMock = Mockery::mock();
        $customerMock->id = 'cus_test123';
        
        $customerServiceMock = Mockery::mock();
        $customerServiceMock->shouldReceive('create')
            ->once()
            ->with([
                'email' => $user->email,
                'name' => $user->name,
                'metadata' => [
                    'user_id' => $user->id,
                ],
            ])
            ->andReturn($customerMock);
        
        $stripeMock->customers = $customerServiceMock;

        $customerId = $this->stripeService->getOrCreateCustomer($user);

        $this->assertEquals('cus_test123', $customerId);
        $this->assertEquals('cus_test123', $user->fresh()->stripe_customer_id);
    }

    /** @test */
    public function test_get_or_create_customer_returns_existing_customer()
    {
        $user = User::factory()->create([
            'stripe_customer_id' => 'cus_existing123',
        ]);

        $customerId = $this->stripeService->getOrCreateCustomer($user);

        $this->assertEquals('cus_existing123', $customerId);
    }

    /** @test */
    public function test_get_or_create_customer_handles_api_error()
    {
        $this->expectException(InvalidRequestException::class);
        
        $user = User::factory()->create([
            'stripe_customer_id' => null,
        ]);

        $stripeMock = $this->getStripeClientMock();
        
        $customerServiceMock = Mockery::mock();
        $customerServiceMock->shouldReceive('create')
            ->once()
            ->andThrow(new InvalidRequestException('API Error'));
        
        $stripeMock->customers = $customerServiceMock;

        $this->stripeService->getOrCreateCustomer($user);
    }

    /** @test */
    public function test_create_subscription_success()
    {
        $user = User::factory()->create([
            'stripe_customer_id' => 'cus_test123',
        ]);
        $plan = Plan::factory()->create([
            'stripe_price_id' => 'price_test123',
        ]);

        $stripeMock = $this->getStripeClientMock();

        // Mock payment method attach
        $paymentMethodMock = Mockery::mock();
        $paymentMethodServiceMock = Mockery::mock();
        $paymentMethodServiceMock->shouldReceive('attach')
            ->once()
            ->with('pm_test123', ['customer' => 'cus_test123'])
            ->andReturn($paymentMethodMock);
        $stripeMock->paymentMethods = $paymentMethodServiceMock;

        // Mock customer update
        $customerServiceMock = Mockery::mock();
        $customerServiceMock->shouldReceive('update')
            ->once()
            ->with('cus_test123', [
                'invoice_settings' => [
                    'default_payment_method' => 'pm_test123',
                ],
            ])
            ->andReturn(Mockery::mock());
        $stripeMock->customers = $customerServiceMock;

        // Mock subscription creation
        $paymentIntentMock = Mockery::mock();
        $paymentIntentMock->client_secret = 'pi_test_secret';
        
        $latestInvoiceMock = Mockery::mock();
        $latestInvoiceMock->payment_intent = $paymentIntentMock;
        
        $subscriptionMock = Mockery::mock();
        $subscriptionMock->id = 'sub_test123';
        $subscriptionMock->latest_invoice = $latestInvoiceMock;

        $subscriptionServiceMock = Mockery::mock();
        $subscriptionServiceMock->shouldReceive('create')
            ->once()
            ->andReturn($subscriptionMock);
        $stripeMock->subscriptions = $subscriptionServiceMock;

        $result = $this->stripeService->createSubscription($user, $plan, 'pm_test123');

        $this->assertEquals('sub_test123', $result['subscription_id']);
        $this->assertEquals('pi_test_secret', $result['client_secret']);
    }

    /** @test */
    public function test_create_subscription_with_3d_secure()
    {
        $user = User::factory()->create(['stripe_customer_id' => 'cus_test123']);
        $plan = Plan::factory()->create(['stripe_price_id' => 'price_test123']);

        $stripeMock = $this->getStripeClientMock();

        $paymentMethodServiceMock = Mockery::mock();
        $paymentMethodServiceMock->shouldReceive('attach')->andReturn(Mockery::mock());
        $stripeMock->paymentMethods = $paymentMethodServiceMock;

        $customerServiceMock = Mockery::mock();
        $customerServiceMock->shouldReceive('update')->andReturn(Mockery::mock());
        $stripeMock->customers = $customerServiceMock;

        $paymentIntentMock = Mockery::mock();
        $paymentIntentMock->client_secret = 'pi_test_secret_3ds';
        
        $latestInvoiceMock = Mockery::mock();
        $latestInvoiceMock->payment_intent = $paymentIntentMock;
        
        $subscriptionMock = Mockery::mock();
        $subscriptionMock->id = 'sub_test123';
        $subscriptionMock->latest_invoice = $latestInvoiceMock;

        $subscriptionServiceMock = Mockery::mock();
        $subscriptionServiceMock->shouldReceive('create')->andReturn($subscriptionMock);
        $stripeMock->subscriptions = $subscriptionServiceMock;

        $result = $this->stripeService->createSubscription($user, $plan, 'pm_test123');

        $this->assertEquals('pi_test_secret_3ds', $result['client_secret']);
    }

    /** @test */
    public function test_create_subscription_handles_card_declined()
    {
        $this->expectException(CardException::class);

        $user = User::factory()->create(['stripe_customer_id' => 'cus_test123']);
        $plan = Plan::factory()->create(['stripe_price_id' => 'price_test123']);

        $stripeMock = $this->getStripeClientMock();

        $paymentMethodServiceMock = Mockery::mock();
        $paymentMethodServiceMock->shouldReceive('attach')
            ->andThrow(new CardException('Your card was declined.', null, null));
        $stripeMock->paymentMethods = $paymentMethodServiceMock;

        $this->stripeService->createSubscription($user, $plan, 'pm_test123');
    }

    /** @test */
    public function test_update_subscription_plan()
    {
        $plan = Plan::factory()->create(['stripe_price_id' => 'price_new123']);

        $stripeMock = $this->getStripeClientMock();

        $subscriptionMock = Mockery::mock();
        $subscriptionMock->items = Mockery::mock();
        $subscriptionMock->items->data = [
            (object)['id' => 'si_test123'],
        ];

        $subscriptionServiceMock = Mockery::mock();
        $subscriptionServiceMock->shouldReceive('retrieve')
            ->once()
            ->with('sub_test123')
            ->andReturn($subscriptionMock);

        $subscriptionServiceMock->shouldReceive('update')
            ->once()
            ->with('sub_test123', [
                'items' => [
                    [
                        'id' => 'si_test123',
                        'price' => 'price_new123',
                    ],
                ],
                'proration_behavior' => 'create_prorations',
            ])
            ->andReturn($subscriptionMock);

        $stripeMock->subscriptions = $subscriptionServiceMock;

        $this->stripeService->updateSubscription('sub_test123', $plan);

        $this->assertTrue(true); // If we get here, the test passed
    }

    /** @test */
    public function test_update_subscription_handles_invalid_subscription()
    {
        $this->expectException(ApiErrorException::class);

        $plan = Plan::factory()->create(['stripe_price_id' => 'price_new123']);

        $stripeMock = $this->getStripeClientMock();

        $subscriptionServiceMock = Mockery::mock();
        $subscriptionServiceMock->shouldReceive('retrieve')
            ->once()
            ->andThrow(new InvalidRequestException('No such subscription'));
        $stripeMock->subscriptions = $subscriptionServiceMock;

        $this->stripeService->updateSubscription('sub_invalid', $plan);
    }

    /** @test */
    public function test_cancel_subscription_immediately()
    {
        $stripeMock = $this->getStripeClientMock();

        $subscriptionServiceMock = Mockery::mock();
        $subscriptionServiceMock->shouldReceive('cancel')
            ->once()
            ->with('sub_test123')
            ->andReturn(Mockery::mock());
        $stripeMock->subscriptions = $subscriptionServiceMock;

        $this->stripeService->cancelSubscription('sub_test123', true);

        $this->assertTrue(true);
    }

    /** @test */
    public function test_cancel_subscription_at_period_end()
    {
        $stripeMock = $this->getStripeClientMock();

        $subscriptionServiceMock = Mockery::mock();
        $subscriptionServiceMock->shouldReceive('update')
            ->once()
            ->with('sub_test123', ['cancel_at_period_end' => true])
            ->andReturn(Mockery::mock());
        $stripeMock->subscriptions = $subscriptionServiceMock;

        $this->stripeService->cancelSubscription('sub_test123', false);

        $this->assertTrue(true);
    }

    /** @test */
    public function test_resume_subscription()
    {
        $stripeMock = $this->getStripeClientMock();

        $subscriptionServiceMock = Mockery::mock();
        $subscriptionServiceMock->shouldReceive('update')
            ->once()
            ->with('sub_test123', ['cancel_at_period_end' => false])
            ->andReturn(Mockery::mock());
        $stripeMock->subscriptions = $subscriptionServiceMock;

        $this->stripeService->resumeSubscription('sub_test123');

        $this->assertTrue(true);
    }

    /** @test */
    public function test_retrieve_subscription()
    {
        $stripeMock = $this->getStripeClientMock();

        $subscriptionMock = Mockery::mock();
        $subscriptionMock->id = 'sub_test123';
        $subscriptionMock->status = 'active';

        $subscriptionServiceMock = Mockery::mock();
        $subscriptionServiceMock->shouldReceive('retrieve')
            ->once()
            ->with('sub_test123')
            ->andReturn($subscriptionMock);
        $stripeMock->subscriptions = $subscriptionServiceMock;

        $subscription = $this->stripeService->retrieveSubscription('sub_test123');

        $this->assertEquals('sub_test123', $subscription->id);
        $this->assertEquals('active', $subscription->status);
    }

    /** @test */
    public function test_get_payment_methods()
    {
        $stripeMock = $this->getStripeClientMock();

        $paymentMethod1 = (object)[
            'id' => 'pm_test1',
            'type' => 'card',
        ];
        $paymentMethod2 = (object)[
            'id' => 'pm_test2',
            'type' => 'card',
        ];

        $collectionMock = Mockery::mock();
        $collectionMock->data = [$paymentMethod1, $paymentMethod2];

        $paymentMethodServiceMock = Mockery::mock();
        $paymentMethodServiceMock->shouldReceive('all')
            ->once()
            ->with([
                'customer' => 'cus_test123',
                'type' => 'card',
            ])
            ->andReturn($collectionMock);
        $stripeMock->paymentMethods = $paymentMethodServiceMock;

        $methods = $this->stripeService->getPaymentMethods('cus_test123');

        $this->assertCount(2, $methods);
        $this->assertEquals('pm_test1', $methods[0]->id);
        $this->assertEquals('pm_test2', $methods[1]->id);
    }

    /** @test */
    public function test_get_payment_methods_empty_list()
    {
        $stripeMock = $this->getStripeClientMock();

        $collectionMock = Mockery::mock();
        $collectionMock->data = [];

        $paymentMethodServiceMock = Mockery::mock();
        $paymentMethodServiceMock->shouldReceive('all')
            ->once()
            ->andReturn($collectionMock);
        $stripeMock->paymentMethods = $paymentMethodServiceMock;

        $methods = $this->stripeService->getPaymentMethods('cus_test123');

        $this->assertCount(0, $methods);
    }

    /** @test */
    public function test_set_default_payment_method()
    {
        $stripeMock = $this->getStripeClientMock();

        $customerServiceMock = Mockery::mock();
        $customerServiceMock->shouldReceive('update')
            ->once()
            ->with('cus_test123', [
                'invoice_settings' => [
                    'default_payment_method' => 'pm_test123',
                ],
            ])
            ->andReturn(Mockery::mock());
        $stripeMock->customers = $customerServiceMock;

        $this->stripeService->setDefaultPaymentMethod('cus_test123', 'pm_test123');

        $this->assertTrue(true);
    }

    /** @test */
    public function test_set_default_payment_method_invalid_payment_method()
    {
        $this->expectException(ApiErrorException::class);

        $stripeMock = $this->getStripeClientMock();

        $customerServiceMock = Mockery::mock();
        $customerServiceMock->shouldReceive('update')
            ->once()
            ->andThrow(new InvalidRequestException('No such payment method'));
        $stripeMock->customers = $customerServiceMock;

        $this->stripeService->setDefaultPaymentMethod('cus_test123', 'pm_invalid');
    }

    /** @test */
    public function test_detach_payment_method()
    {
        $stripeMock = $this->getStripeClientMock();

        $paymentMethodServiceMock = Mockery::mock();
        $paymentMethodServiceMock->shouldReceive('detach')
            ->once()
            ->with('pm_test123')
            ->andReturn(Mockery::mock());
        $stripeMock->paymentMethods = $paymentMethodServiceMock;

        $this->stripeService->detachPaymentMethod('pm_test123');

        $this->assertTrue(true);
    }

    /** @test */
    public function test_create_portal_session()
    {
        $stripeMock = $this->getStripeClientMock();

        $sessionMock = Mockery::mock();
        $sessionMock->url = 'https://billing.stripe.com/session/test123';

        $billingPortalMock = Mockery::mock();
        $sessionsServiceMock = Mockery::mock();
        $sessionsServiceMock->shouldReceive('create')
            ->once()
            ->with([
                'customer' => 'cus_test123',
                'return_url' => 'https://example.com/return',
            ])
            ->andReturn($sessionMock);
        $billingPortalMock->sessions = $sessionsServiceMock;
        $stripeMock->billingPortal = $billingPortalMock;

        $url = $this->stripeService->createPortalSession('cus_test123', 'https://example.com/return');

        $this->assertEquals('https://billing.stripe.com/session/test123', $url);
    }

    /** @test */
    public function test_get_upcoming_invoice()
    {
        $stripeMock = $this->getStripeClientMock();

        $invoiceMock = Mockery::mock();
        $invoiceMock->amount_due = 1999;
        $invoiceMock->currency = 'usd';

        $invoiceServiceMock = Mockery::mock();
        $invoiceServiceMock->shouldReceive('retrieveUpcoming')
            ->once()
            ->with(['customer' => 'cus_test123'])
            ->andReturn($invoiceMock);
        $stripeMock->invoices = $invoiceServiceMock;

        $invoice = $this->stripeService->getUpcomingInvoice('cus_test123');

        $this->assertEquals(1999, $invoice->amount_due);
        $this->assertEquals('usd', $invoice->currency);
    }

    /** @test */
    public function test_get_upcoming_invoice_no_subscription()
    {
        $this->expectException(ApiErrorException::class);

        $stripeMock = $this->getStripeClientMock();

        $invoiceServiceMock = Mockery::mock();
        $invoiceServiceMock->shouldReceive('retrieveUpcoming')
            ->once()
            ->andThrow(new InvalidRequestException('No upcoming invoices'));
        $stripeMock->invoices = $invoiceServiceMock;

        $this->stripeService->getUpcomingInvoice('cus_test123');
    }

    /** @test */
    public function test_stripe_not_configured()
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

    /** @test */
    public function test_stripe_rate_limit_error()
    {
        $this->expectException(RateLimitException::class);

        $stripeMock = $this->getStripeClientMock();

        $customerServiceMock = Mockery::mock();
        $customerServiceMock->shouldReceive('create')
            ->once()
            ->andThrow(new RateLimitException('Too many requests'));
        $stripeMock->customers = $customerServiceMock;

        $user = User::factory()->create(['stripe_customer_id' => null]);
        $this->stripeService->getOrCreateCustomer($user);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
