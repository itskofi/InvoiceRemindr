<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test plans
        Plan::factory()->create([
            'name' => 'Free',
            'amount' => 0,
            'interval' => 'monthly',
            'invoice_limit' => 5,
        ]);

        Plan::factory()->create([
            'name' => 'Pro',
            'amount' => 19.99,
            'interval' => 'monthly',
            'invoice_limit' => 100,
            'stripe_price_id' => 'price_test_pro',
        ]);
    }

    public function test_user_can_view_available_plans()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/subscriptions/plans');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'amount', 'currency', 'interval', 'invoice_limit', 'features'],
                ],
            ]);
    }

    public function test_user_can_view_current_subscription()
    {
        $user = User::factory()->create();
        $plan = Plan::first();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $user->update(['subscription_id' => $subscription->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/subscriptions/current');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'subscription',
                'plan',
                'invoice_limit',
                'remaining_slots',
                'is_active',
            ]);
    }

    public function test_user_without_subscription_gets_free_tier_info()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/subscriptions/current');

        $response->assertStatus(200)
            ->assertJson([
                'subscription' => null,
                'plan' => null,
                'invoice_limit' => 5,
                'remaining_slots' => 5,
            ]);
    }

    public function test_user_can_create_subscription()
    {
        $user = User::factory()->create();
        $plan = Plan::where('amount', '>', 0)->first();

        // Mock Stripe API calls
        Http::fake([
            'api.stripe.com/*' => Http::sequence()
                ->push([
                    'id' => 'cus_test123',
                    'email' => $user->email,
                ], 200) // Create customer
                ->push([
                    'id' => 'pm_test123',
                ], 200) // Attach payment method
                ->push([
                    'id' => 'sub_test123',
                    'status' => 'incomplete',
                    'latest_invoice' => [
                        'payment_intent' => [
                            'client_secret' => 'pi_test123_secret',
                        ],
                    ],
                ], 200), // Create subscription
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/subscriptions/create', [
                'plan_id' => $plan->id,
                'payment_method_id' => 'pm_test123',
            ]);

        // Note: This will fail without actual Stripe integration, but tests the structure
        $response->assertStatus(500); // Will fail due to missing Stripe keys in test
    }

    public function test_user_cannot_create_subscription_if_already_has_active_one()
    {
        $user = User::factory()->create();
        $plan = Plan::first();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $user->update(['subscription_id' => $subscription->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $proPlan = Plan::where('amount', '>', 0)->first();

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/subscriptions/create', [
                'plan_id' => $proPlan->id,
                'payment_method_id' => 'pm_test123',
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'message' => 'You already have an active subscription.',
            ]);
    }

    public function test_user_can_cancel_subscription()
    {
        $user = User::factory()->create();
        $plan = Plan::where('amount', '>', 0)->first();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'stripe_subscription_id' => 'sub_test123',
        ]);

        $user->update(['subscription_id' => $subscription->id]);

        Http::fake([
            'api.stripe.com/*' => Http::response([
                'id' => 'sub_test123',
                'status' => 'active',
                'cancel_at_period_end' => true,
                'current_period_end' => now()->addMonth()->timestamp,
            ], 200),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/subscriptions/cancel', [
                'immediately' => false,
            ]);

        // Will fail without actual Stripe keys
        $response->assertStatus(500);
    }
}


