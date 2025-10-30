<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Subscription;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Services\StripeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    protected PaymentService $paymentService;
    protected $stripeServiceMock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stripeServiceMock = Mockery::mock(StripeService::class);
        $this->paymentService = new PaymentService($this->stripeServiceMock);
    }

    public function test_record_successful_payment()
    {
        $user = User::factory()->create();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
        ]);

        $paymentData = [
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'payment_intent_id' => 'pi_test123',
            'invoice_id' => 'in_test123',
            'amount' => 19.99,
            'currency' => 'USD',
            'metadata' => ['invoice_number' => 'INV-001'],
        ];

        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(function ($callback) {
                return $callback();
            });

        $payment = $this->paymentService->recordPayment($paymentData);

        $this->assertInstanceOf(Payment::class, $payment);
        $this->assertEquals($user->id, $payment->user_id);
        $this->assertEquals($subscription->id, $payment->subscription_id);
        $this->assertEquals('succeeded', $payment->status);
        $this->assertNotNull($payment->paid_at);
    }

    public function test_record_failed_payment()
    {
        $user = User::factory()->create();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
        ]);

        $paymentData = [
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'payment_intent_id' => 'pi_test123',
            'amount' => 19.99,
            'currency' => 'USD',
            'metadata' => ['error' => 'Card declined'],
        ];

        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(function ($callback) {
                return $callback();
            });

        $payment = $this->paymentService->recordFailedPayment($paymentData);

        $this->assertInstanceOf(Payment::class, $payment);
        $this->assertEquals('failed', $payment->status);
        $this->assertNull($payment->paid_at);
    }

    public function test_get_payment_history()
    {
        $user = User::factory()->create();
        
        Payment::factory()->count(5)->create([
            'user_id' => $user->id,
            'status' => 'succeeded',
        ]);

        Payment::factory()->count(3)->create([
            'user_id' => $user->id,
            'status' => 'failed',
        ]);

        $history = $this->paymentService->getPaymentHistory($user, 10);

        // Should return all payments for the user, not just succeeded ones
        $this->assertCount(8, $history); // All payments
        $this->assertTrue($history->every(fn ($payment) => $payment->user_id === $user->id));
    }

    public function test_update_payment_status()
    {
        $user = User::factory()->create();
        $payment = Payment::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
            'paid_at' => null,
        ]);

        $updated = $this->paymentService->updatePaymentStatus($payment, 'succeeded');

        $this->assertEquals('succeeded', $updated->status);
        $this->assertNotNull($updated->paid_at);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}

