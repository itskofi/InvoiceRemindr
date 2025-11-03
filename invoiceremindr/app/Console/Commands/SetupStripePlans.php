<?php

namespace App\Console\Commands;

use App\Models\Plan;
use Illuminate\Console\Command;
use Stripe\StripeClient;

class SetupStripePlans extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stripe:setup-plans';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Stripe products and prices for all plans';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $secretKey = config('stripe.secret_key');
        
        if (!$secretKey) {
            $this->error('Stripe secret key is not configured. Please set STRIPE_SECRET in your .env file.');
            return 1;
        }

        $stripe = new StripeClient($secretKey);

        $plans = Plan::whereNotNull('amount')
            ->where('amount', '>', 0)
            ->get();

        if ($plans->isEmpty()) {
            $this->warn('No paid plans found in database. Run the seeder first: php artisan db:seed --class=DefaultPlansSeeder');
            return 1;
        }

        $this->info('Creating Stripe products and prices...');
        $this->newLine();

        foreach ($plans as $plan) {
            $this->info("Processing: {$plan->name} ({$plan->interval})");

            // Check if product already exists
            if ($plan->stripe_product_id && $this->isValidStripeId($plan->stripe_product_id)) {
                $this->line("  - Product already exists: {$plan->stripe_product_id}");
                $productId = $plan->stripe_product_id;
            } else {
                // Create product
                try {
                    $product = $stripe->products->create([
                        'name' => $plan->name,
                        'description' => implode(', ', $plan->features),
                        'metadata' => [
                            'plan_id' => $plan->id,
                        ],
                    ]);
                    $productId = $product->id;
                    $this->info("  ✓ Created product: {$productId}");
                } catch (\Exception $e) {
                    $this->error("  ✗ Failed to create product: {$e->getMessage()}");
                    continue;
                }
            }

            // Check if price already exists
            if ($plan->stripe_price_id && $this->isValidStripeId($plan->stripe_price_id)) {
                $this->line("  - Price already exists: {$plan->stripe_price_id}");
                continue;
            }

            // Create price
            try {
                $price = $stripe->prices->create([
                    'product' => $productId,
                    'unit_amount' => (int)($plan->amount * 100), // Convert to cents
                    'currency' => strtolower($plan->currency),
                    'recurring' => [
                        'interval' => $plan->interval === 'annual' ? 'year' : 'month',
                    ],
                    'metadata' => [
                        'plan_id' => $plan->id,
                    ],
                ]);

                // Update plan with Stripe IDs
                $plan->update([
                    'stripe_product_id' => $productId,
                    'stripe_price_id' => $price->id,
                ]);

                $this->info("  ✓ Created price: {$price->id}");
                $this->line("  ✓ Updated plan in database");
            } catch (\Exception $e) {
                $this->error("  ✗ Failed to create price: {$e->getMessage()}");
                continue;
            }

            $this->newLine();
        }

        $this->newLine();
        $this->info('✓ Stripe setup completed!');
        $this->newLine();

        // Display updated plans
        $this->info('Updated Plans:');
        $this->table(
            ['ID', 'Name', 'Product ID', 'Price ID', 'Amount'],
            Plan::where('amount', '>', 0)->get()->map(function ($plan) {
                return [
                    $plan->id,
                    $plan->name,
                    $plan->stripe_product_id,
                    $plan->stripe_price_id,
                    '$' . number_format((float)$plan->amount, 2),
                ];
            })->toArray()
        );

        return 0;
    }

    /**
     * Check if a string looks like a valid Stripe ID
     */
    private function isValidStripeId($id): bool
    {
        return preg_match('/^(prod_|price_)[A-Za-z0-9]{14,}$/', $id);
    }
}
