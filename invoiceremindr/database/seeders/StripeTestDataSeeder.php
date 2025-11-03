<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StripeTestDataSeeder extends Seeder
{
    /**
     * Seed test data for Stripe integration testing.
     * This seeder creates users with various subscription states and payment scenarios.
     */
    public function run(): void
    {
        // Ensure plans exist
        $this->call(DefaultPlansSeeder::class);

        $freePlan = Plan::where('name', 'Free')->first();
        $proPlan = Plan::where('name', 'Pro')->where('interval', 'monthly')->first();
        $proAnnualPlan = Plan::where('name', 'Pro Annual')->first();
        $businessPlan = Plan::where('name', 'Business')->first();

        // Test User 1: Active subscription with valid payment method
        $user1 = User::firstOrCreate(
            ['email' => 'active.subscriber@test.com'],
            [
                'name' => 'Active Subscriber',
                'password' => bcrypt('password'),
                'stripe_id' => 'cus_test_active_001',
                'email_verified_at' => now(),
            ]
        );

        if ($proPlan) {
            Subscription::firstOrCreate(
                ['user_id' => $user1->id, 'stripe_subscription_id' => 'sub_test_active_001'],
                [
                    'plan_id' => $proPlan->id,
                    'stripe_status' => 'active',
                    'stripe_price_id' => $proPlan->stripe_price_id,
                    'quantity' => 1,
                    'trial_ends_at' => null,
                    'ends_at' => null,
                    'current_period_start' => now()->startOfMonth(),
                    'current_period_end' => now()->endOfMonth(),
                ]
            );
        }

        // Test User 2: Subscription in trial period
        $user2 = User::firstOrCreate(
            ['email' => 'trial.user@test.com'],
            [
                'name' => 'Trial User',
                'password' => bcrypt('password'),
                'stripe_id' => 'cus_test_trial_001',
                'email_verified_at' => now(),
            ]
        );

        if ($businessPlan) {
            Subscription::firstOrCreate(
                ['user_id' => $user2->id, 'stripe_subscription_id' => 'sub_test_trial_001'],
                [
                    'plan_id' => $businessPlan->id,
                    'stripe_status' => 'trialing',
                    'stripe_price_id' => $businessPlan->stripe_price_id,
                    'quantity' => 1,
                    'trial_ends_at' => now()->addDays(14),
                    'ends_at' => null,
                    'current_period_start' => now(),
                    'current_period_end' => now()->addDays(14),
                ]
            );
        }

        // Test User 3: Past due subscription (payment failed)
        $user3 = User::firstOrCreate(
            ['email' => 'pastdue.user@test.com'],
            [
                'name' => 'Past Due User',
                'password' => bcrypt('password'),
                'stripe_id' => 'cus_test_pastdue_001',
                'email_verified_at' => now(),
            ]
        );

        if ($proPlan) {
            Subscription::firstOrCreate(
                ['user_id' => $user3->id, 'stripe_subscription_id' => 'sub_test_pastdue_001'],
                [
                    'plan_id' => $proPlan->id,
                    'stripe_status' => 'past_due',
                    'stripe_price_id' => $proPlan->stripe_price_id,
                    'quantity' => 1,
                    'trial_ends_at' => null,
                    'ends_at' => null,
                    'current_period_start' => now()->subMonth(),
                    'current_period_end' => now(),
                ]
            );
        }

        // Test User 4: Canceled subscription (ends at period end)
        $user4 = User::firstOrCreate(
            ['email' => 'canceled.user@test.com'],
            [
                'name' => 'Canceled User',
                'password' => bcrypt('password'),
                'stripe_id' => 'cus_test_canceled_001',
                'email_verified_at' => now(),
            ]
        );

        if ($proPlan) {
            Subscription::firstOrCreate(
                ['user_id' => $user4->id, 'stripe_subscription_id' => 'sub_test_canceled_001'],
                [
                    'plan_id' => $proPlan->id,
                    'stripe_status' => 'active',
                    'stripe_price_id' => $proPlan->stripe_price_id,
                    'quantity' => 1,
                    'trial_ends_at' => null,
                    'ends_at' => now()->addDays(15),
                    'current_period_start' => now()->startOfMonth(),
                    'current_period_end' => now()->endOfMonth(),
                ]
            );
        }

        // Test User 5: Free plan user (no subscription)
        User::firstOrCreate(
            ['email' => 'free.user@test.com'],
            [
                'name' => 'Free User',
                'password' => bcrypt('password'),
                'stripe_id' => null,
                'email_verified_at' => now(),
            ]
        );

        // Test User 6: Annual subscription
        $user6 = User::firstOrCreate(
            ['email' => 'annual.user@test.com'],
            [
                'name' => 'Annual Subscriber',
                'password' => bcrypt('password'),
                'stripe_id' => 'cus_test_annual_001',
                'email_verified_at' => now(),
            ]
        );

        if ($proAnnualPlan) {
            Subscription::firstOrCreate(
                ['user_id' => $user6->id, 'stripe_subscription_id' => 'sub_test_annual_001'],
                [
                    'plan_id' => $proAnnualPlan->id,
                    'stripe_status' => 'active',
                    'stripe_price_id' => $proAnnualPlan->stripe_price_id,
                    'quantity' => 1,
                    'trial_ends_at' => null,
                    'ends_at' => null,
                    'current_period_start' => now()->startOfYear(),
                    'current_period_end' => now()->addYear()->startOfYear(),
                ]
            );
        }

        // Test User 7: Incomplete subscription (payment requires action)
        $user7 = User::firstOrCreate(
            ['email' => 'incomplete.user@test.com'],
            [
                'name' => 'Incomplete User',
                'password' => bcrypt('password'),
                'stripe_id' => 'cus_test_incomplete_001',
                'email_verified_at' => now(),
            ]
        );

        if ($businessPlan) {
            Subscription::firstOrCreate(
                ['user_id' => $user7->id, 'stripe_subscription_id' => 'sub_test_incomplete_001'],
                [
                    'plan_id' => $businessPlan->id,
                    'stripe_status' => 'incomplete',
                    'stripe_price_id' => $businessPlan->stripe_price_id,
                    'quantity' => 1,
                    'trial_ends_at' => null,
                    'ends_at' => null,
                    'current_period_start' => now(),
                    'current_period_end' => now()->addMonth(),
                ]
            );
        }

        // Test User 8: User who upgraded from Pro to Business
        $user8 = User::firstOrCreate(
            ['email' => 'upgraded.user@test.com'],
            [
                'name' => 'Upgraded User',
                'password' => bcrypt('password'),
                'stripe_id' => 'cus_test_upgraded_001',
                'email_verified_at' => now(),
            ]
        );

        if ($businessPlan) {
            Subscription::firstOrCreate(
                ['user_id' => $user8->id, 'stripe_subscription_id' => 'sub_test_upgraded_001'],
                [
                    'plan_id' => $businessPlan->id,
                    'stripe_status' => 'active',
                    'stripe_price_id' => $businessPlan->stripe_price_id,
                    'quantity' => 1,
                    'trial_ends_at' => null,
                    'ends_at' => null,
                    'current_period_start' => now()->subDays(5),
                    'current_period_end' => now()->addDays(25),
                ]
            );
        }

        $this->command->info('✅ Stripe test data seeded successfully!');
        $this->command->info('');
        $this->command->info('Test Users Created:');
        $this->command->info('1. active.subscriber@test.com - Active Pro subscription');
        $this->command->info('2. trial.user@test.com - Business trial subscription');
        $this->command->info('3. pastdue.user@test.com - Past due subscription');
        $this->command->info('4. canceled.user@test.com - Canceled subscription (active until period end)');
        $this->command->info('5. free.user@test.com - Free plan (no subscription)');
        $this->command->info('6. annual.user@test.com - Annual Pro subscription');
        $this->command->info('7. incomplete.user@test.com - Incomplete subscription');
        $this->command->info('8. upgraded.user@test.com - Active Business subscription');
        $this->command->info('');
        $this->command->info('All test users have password: password');
    }
}
