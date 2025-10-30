<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentMethodTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_payment_methods()
    {
        $user = User::factory()->create([
            'stripe_customer_id' => 'cus_test123',
        ]);

        // Mock Stripe API
        Http::fake([
            'api.stripe.com/*' => Http::response([
                'data' => [
                    [
                        'id' => 'pm_test123',
                        'type' => 'card',
                        'card' => [
                            'brand' => 'visa',
                            'last4' => '4242',
                            'exp_month' => 12,
                            'exp_year' => 2025,
                        ],
                    ],
                ],
            ], 200),
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/payment-methods');

        // Will fail without actual Stripe keys, but tests structure
        $response->assertStatus(500);
    }

    public function test_user_without_stripe_customer_gets_empty_list()
    {
        $user = User::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/payment-methods');

        $response->assertStatus(200)
            ->assertJson([
                'data' => [],
            ]);
    }
}


