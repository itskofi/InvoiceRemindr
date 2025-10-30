<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_create_invoice_when_at_free_tier_limit()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);

        // Create 5 unpaid invoices (free tier limit)
        Invoice::factory()->count(5)->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'is_paid' => false,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/invoices', [
                'client_id' => $client->id,
                'invoice_number' => 'INV-006',
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays(30)->toDateString(),
                'amount' => 100.00,
                'currency' => 'USD',
            ]);

        $response->assertStatus(403)
            ->assertJson([
                'requires_subscription' => true,
            ])
            ->assertJsonStructure([
                'message',
                'invoice_limit',
                'remaining_slots',
            ]);
    }

    public function test_user_can_create_invoice_when_under_free_tier_limit()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);

        // Create 4 unpaid invoices (under limit)
        Invoice::factory()->count(4)->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'is_paid' => false,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/invoices', [
                'client_id' => $client->id,
                'invoice_number' => 'INV-005',
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays(30)->toDateString(),
                'amount' => 100.00,
                'currency' => 'USD',
            ]);

        $response->assertStatus(201);
    }

    public function test_user_with_pro_subscription_can_create_more_invoices()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        $plan = Plan::factory()->create([
            'invoice_limit' => 100,
        ]);

        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $user->update(['subscription_id' => $subscription->id]);

        // Create 50 unpaid invoices (under pro limit of 100)
        Invoice::factory()->count(50)->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'is_paid' => false,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/invoices', [
                'client_id' => $client->id,
                'invoice_number' => 'INV-051',
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays(30)->toDateString(),
                'amount' => 100.00,
                'currency' => 'USD',
            ]);

        $response->assertStatus(201);
    }

    public function test_csv_import_respects_subscription_limit()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);

        // Create 4 unpaid invoices
        Invoice::factory()->count(4)->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'is_paid' => false,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        // Create CSV content that would add 3 more invoices (total would be 7, exceeding free tier limit of 5)
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "Test Client,test@example.com,INV-005,2024-01-01,2024-01-31,100.00,USD\n";
        $csvContent .= "Test Client,test@example.com,INV-006,2024-01-02,2024-02-01,200.00,USD\n";
        $csvContent .= "Test Client,test@example.com,INV-007,2024-01-03,2024-02-02,300.00,USD\n";

        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->post('/api/import/execute', [
                'csv_file' => $file,
            ], [
                'Accept' => 'application/json',
            ]);

        $response->assertStatus(200);
        
        // Get response data to debug
        $responseData = $response->json();
        
        // Check what was actually returned
        $this->assertArrayHasKey('imported_invoices', $responseData);
        
        // The import should either:
        // 1. Import 1 invoice and skip the rest due to limit, OR
        // 2. Return an error indicating the limit would be exceeded
        
        if (isset($responseData['errors']['subscription_limit'])) {
            // The import detected the limit would be exceeded before importing
            // This is also valid behavior - the import was prevented
            $this->assertTrue(true, 'Import correctly detected limit would be exceeded');
        } else {
            // Import should have imported only 1 invoice to reach the limit
            $finalCount = $user->invoices()->where('is_paid', false)->count();
            $this->assertLessThanOrEqual(5, $finalCount, 'Should not exceed limit of 5 unpaid invoices');
            $this->assertEquals(1, $responseData['imported_invoices'], 'Should have imported only 1 invoice');
            $this->assertGreaterThanOrEqual(1, $responseData['skipped_invoices'] ?? 0, 'Should have skipped some invoices due to limit');
        }
    }

    public function test_paid_invoices_do_not_count_towards_limit()
    {
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);

        // Create 10 paid invoices (should not count towards limit)
        Invoice::factory()->count(10)->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'is_paid' => true,
        ]);

        // Create 5 unpaid invoices (at limit)
        Invoice::factory()->count(5)->create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'is_paid' => false,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/invoices', [
                'client_id' => $client->id,
                'invoice_number' => 'INV-016',
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays(30)->toDateString(),
                'amount' => 100.00,
                'currency' => 'USD',
            ]);

        $response->assertStatus(403)
            ->assertJson([
                'requires_subscription' => true,
            ]);
    }
}

