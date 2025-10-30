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
                'invoice_limit' => 5,
                'features' => [
                    'Up to 5 unpaid invoices',
                    'Email reminders',
                    'CSV import',
                    'Basic dashboard',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Pro',
                'stripe_price_id' => env('STRIPE_PRO_PRICE_ID', 'price_pro_monthly'),
                'stripe_product_id' => env('STRIPE_PRO_PRODUCT_ID', 'prod_pro'),
                'amount' => 19.99,
                'currency' => 'USD',
                'interval' => 'monthly',
                'invoice_limit' => 100,
                'features' => [
                    'Up to 100 unpaid invoices',
                    'Unlimited email reminders',
                    'CSV import',
                    'Advanced dashboard',
                    'Priority support',
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Pro Annual',
                'stripe_price_id' => env('STRIPE_PRO_ANNUAL_PRICE_ID', 'price_pro_annual'),
                'stripe_product_id' => env('STRIPE_PRO_ANNUAL_PRODUCT_ID', 'prod_pro_annual'),
                'amount' => 199.99,
                'currency' => 'USD',
                'interval' => 'annual',
                'invoice_limit' => 100,
                'features' => [
                    'Up to 100 unpaid invoices',
                    'Unlimited email reminders',
                    'CSV import',
                    'Advanced dashboard',
                    'Priority support',
                    'Save 17% annually',
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Business',
                'stripe_price_id' => env('STRIPE_BUSINESS_PRICE_ID', 'price_business_monthly'),
                'stripe_product_id' => env('STRIPE_BUSINESS_PRODUCT_ID', 'prod_business'),
                'amount' => 49.99,
                'currency' => 'USD',
                'interval' => 'monthly',
                'invoice_limit' => -1, // Unlimited
                'features' => [
                    'Unlimited invoices',
                    'Unlimited email reminders',
                    'CSV import',
                    'Advanced dashboard',
                    'Priority support',
                    'Custom integrations',
                    'Dedicated account manager',
                ],
                'is_active' => true,
                'sort_order' => 4,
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


