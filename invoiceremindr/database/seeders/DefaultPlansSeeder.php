<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class DefaultPlansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'stripe_price_id' => null,
                'stripe_product_id' => null,
                'amount' => 0,
                'currency' => 'USD',
                'interval' => 'monthly',
                'invoice_limit' => 2,
                'features' => [
                    'Up to 2 invoices per month',
                    '1 reminder schedule',
                    'Basic email templates',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Starter',
                'stripe_price_id' => env('STRIPE_STARTER_PRICE_ID', 'price_starter_monthly'),
                'stripe_product_id' => env('STRIPE_STARTER_PRODUCT_ID', 'prod_starter'),
                'amount' => 19.00,
                'currency' => 'USD',
                'interval' => 'monthly',
                'invoice_limit' => 5,
                'features' => [
                    'Up to 5 invoices per month',
                    '5 reminder schedules',
                    'Custom email templates',
                    'Email support',
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Pro',
                'stripe_price_id' => env('STRIPE_PRO_PRICE_ID', 'price_pro_monthly'),
                'stripe_product_id' => env('STRIPE_PRO_PRODUCT_ID', 'prod_pro'),
                'amount' => 49.00,
                'currency' => 'USD',
                'interval' => 'monthly',
                'invoice_limit' => -1,
                'features' => [
                    'Unlimited invoices',
                    'Unlimited schedules',
                    'Custom email templates',
                    'Priority support',
                    'CSV import',
                    'Analytics dashboard',
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $planData) {
            Plan::firstOrCreate(
                ['name' => $planData['name'], 'interval' => $planData['interval']],
                $planData
            );
        }
    }
}


