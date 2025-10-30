<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_subscription_has_free_tier_limit()
    {
        $user = User::factory()->create();

        $this->assertEquals(5, $user->invoiceLimit());
        $this->assertFalse($user->hasActiveSubscription());
        $this->assertFalse($user->onTrial());
    }

    public function test_user_with_active_subscription_has_plan_limit()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create([
            'invoice_limit' => 100,
        ]);

        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $user->update(['subscription_id' => $subscription->id]);
        $user->refresh();

        $this->assertEquals(100, $user->invoiceLimit());
        $this->assertTrue($user->hasActiveSubscription());
    }

    public function test_user_with_unlimited_plan_has_max_limit()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create([
            'invoice_limit' => -1, // Unlimited
        ]);

        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $user->update(['subscription_id' => $subscription->id]);
        $user->refresh();

        $this->assertEquals(PHP_INT_MAX, $user->invoiceLimit());
        $this->assertTrue($user->canCreateInvoice());
    }

    public function test_user_can_create_invoice_if_under_limit()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create([
            'invoice_limit' => 10,
        ]);

        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $user->update(['subscription_id' => $subscription->id]);
        $user->refresh();

        // Create 5 unpaid invoices
        Invoice::factory()->count(5)->create([
            'user_id' => $user->id,
            'is_paid' => false,
        ]);

        $this->assertTrue($user->canCreateInvoice());
        $this->assertEquals(5, $user->remainingInvoiceSlots());
    }

    public function test_user_cannot_create_invoice_if_at_limit()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create([
            'invoice_limit' => 5,
        ]);

        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $user->update(['subscription_id' => $subscription->id]);
        $user->refresh();

        // Create 5 unpaid invoices (at limit)
        Invoice::factory()->count(5)->create([
            'user_id' => $user->id,
            'is_paid' => false,
        ]);

        $this->assertFalse($user->canCreateInvoice());
        $this->assertEquals(0, $user->remainingInvoiceSlots());
    }

    public function test_user_can_create_invoice_if_has_paid_invoices()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create([
            'invoice_limit' => 5,
        ]);

        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $user->update(['subscription_id' => $subscription->id]);
        $user->refresh();

        // Create 3 unpaid and 10 paid invoices
        Invoice::factory()->count(3)->create([
            'user_id' => $user->id,
            'is_paid' => false,
        ]);

        Invoice::factory()->count(10)->create([
            'user_id' => $user->id,
            'is_paid' => true,
        ]);

        $this->assertTrue($user->canCreateInvoice());
        $this->assertEquals(2, $user->remainingInvoiceSlots());
    }

    public function test_user_on_trial_returns_true()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();

        $subscription = Subscription::factory()->trialing()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
        ]);

        $user->update(['subscription_id' => $subscription->id]);
        $user->refresh();

        $this->assertTrue($user->onTrial());
    }

    public function test_user_with_canceled_subscription_has_free_tier_limit()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create([
            'invoice_limit' => 100,
        ]);

        $subscription = Subscription::factory()->canceled()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
        ]);

        $user->update(['subscription_id' => $subscription->id]);
        $user->refresh();

        // Canceled subscription should fall back to free tier
        $this->assertFalse($user->hasActiveSubscription());
        $this->assertEquals(5, $user->invoiceLimit());
    }
}


