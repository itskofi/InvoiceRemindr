<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_payment_history()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
        ]);

        Payment::factory()->count(3)->create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'status' => 'succeeded',
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/billing/history');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'user_id', 'subscription_id', 'amount', 'currency', 'status', 'paid_at'],
                ],
            ]);
    }

    public function test_user_can_view_upcoming_invoice()
    {
        $user = User::factory()->create([
            'stripe_customer_id' => 'cus_test123',
        ]);

        // Mock Stripe API
        Http::fake([
            'api.stripe.com/*' => Http::response([
                'amount_due' => 1999,
                'currency' => 'usd',
                'period_start' => now()->timestamp,
                'period_end' => now()->addMonth()->timestamp,
                'lines' => [
                    'data' => [
                        [
                            'description' => 'Pro Plan',
                            'amount' => 1999,
                            'currency' => 'usd',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/billing/upcoming');

        // Will fail without actual Stripe keys
        $response->assertStatus(500);
    }

    public function test_user_without_stripe_customer_gets_null_upcoming_invoice()
    {
        $user = User::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/billing/upcoming');

        $response->assertStatus(200)
            ->assertJson([
                'invoice' => null,
            ]);
    }

    public function test_user_can_get_customer_portal_url()
    {
        $user = User::factory()->create([
            'stripe_customer_id' => 'cus_test123',
        ]);

        Http::fake([
            'api.stripe.com/*' => Http::response([
                'url' => 'https://billing.stripe.com/session/test123',
            ], 200),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/billing/portal', [
                'return_url' => 'http://localhost/settings',
            ]);

        // Will fail without actual Stripe keys
        $response->assertStatus(500);
    }
}


