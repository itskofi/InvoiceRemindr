<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use App\Services\StripeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class SubscriptionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected SubscriptionService $subscriptionService;
    protected $stripeServiceMock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stripeServiceMock = Mockery::mock(StripeService::class);
        $this->subscriptionService = new SubscriptionService($this->stripeServiceMock);
    }

    public function test_create_subscription()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create([
            'stripe_price_id' => 'price_test123',
        ]);

        $this->stripeServiceMock
            ->shouldReceive('createSubscription')
            ->once()
            ->with($user, $plan, 'pm_test123')
            ->andReturn([
                'subscription_id' => 'sub_test123',
                'client_secret' => 'pi_test123_secret',
            ]);

        // Note: createSubscription in StripeService calls getOrCreateCustomer internally,
        // but we're only mocking the createSubscription call here
        
        $subscription = $this->subscriptionService->createSubscription($user, $plan, 'pm_test123');

        $this->assertInstanceOf(Subscription::class, $subscription);
        $this->assertEquals($user->id, $subscription->user_id);
        $this->assertEquals($plan->id, $subscription->plan_id);
        $this->assertEquals('sub_test123', $subscription->stripe_subscription_id);
    }

    public function test_update_subscription_plan()
    {
        $user = User::factory()->create();
        $oldPlan = Plan::factory()->create();
        $newPlan = Plan::factory()->create([
            'stripe_price_id' => 'price_new123',
        ]);

        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $oldPlan->id,
            'stripe_subscription_id' => 'sub_test123',
        ]);

        $this->stripeServiceMock
            ->shouldReceive('updateSubscription')
            ->once()
            ->with('sub_test123', $newPlan);

        $updated = $this->subscriptionService->updateSubscription($subscription, $newPlan);

        $this->assertEquals($newPlan->id, $updated->plan_id);
    }

    public function test_cancel_subscription()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'stripe_subscription_id' => 'sub_test123',
            'status' => 'active',
        ]);

        $this->stripeServiceMock
            ->shouldReceive('cancelSubscription')
            ->once()
            ->with('sub_test123', false);

        $this->stripeServiceMock
            ->shouldReceive('retrieveSubscription')
            ->once()
            ->with('sub_test123')
            ->andReturn((object)[
                'current_period_end' => now()->addMonth()->timestamp,
            ]);

        $canceled = $this->subscriptionService->cancelSubscription($subscription, false);

        $this->assertNotNull($canceled->ends_at);
    }

    public function test_resume_subscription()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'stripe_subscription_id' => 'sub_test123',
            'status' => 'canceled',
            'ends_at' => now()->addDays(10),
        ]);

        $this->stripeServiceMock
            ->shouldReceive('resumeSubscription')
            ->once()
            ->with('sub_test123');

        $resumed = $this->subscriptionService->resumeSubscription($subscription);

        $this->assertNull($resumed->ends_at);
    }

    public function test_sync_subscription_status()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'stripe_subscription_id' => 'sub_test123',
            'status' => 'incomplete',
        ]);

        $stripeSubscription = (object)[
            'status' => 'active',
            'trial_end' => null,
            'cancel_at' => null,
            'cancel_at_period_end' => false,
            'current_period_end' => now()->addMonth()->timestamp,
        ];

        $this->stripeServiceMock
            ->shouldReceive('retrieveSubscription')
            ->once()
            ->with('sub_test123')
            ->andReturn($stripeSubscription);

        $synced = $this->subscriptionService->syncSubscriptionStatus($subscription);

        $this->assertEquals('active', $synced->status);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}

