<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\ReminderSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->client = Client::factory()->create(['user_id' => $this->user->id]);
        $this->reminderSchedule = ReminderSchedule::factory()->create(['user_id' => $this->user->id]);
    }

    public function test_user_can_list_invoices()
    {
        Invoice::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson('/api/invoices');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'invoice_number',
                            'amount',
                            'client',
                            'reminder_schedule',
                        ],
                    ],
                ]);
    }

    public function test_user_can_create_invoice()
    {
        $invoiceData = [
            'client_id' => $this->client->id,
            'reminder_schedule_id' => $this->reminderSchedule->id,
            'invoice_number' => 'INV-2024-001',
            'invoice_date' => '2024-01-15',
            'due_date' => '2024-02-15',
            'amount' => 1500.00,
            'currency' => 'EUR',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/invoices', $invoiceData);

        $response->assertStatus(201)
                ->assertJson([
                    'invoice_number' => 'INV-2024-001',
                    'amount' => '1500.00',
                    'currency' => 'EUR',
                ]);

        $this->assertDatabaseHas('invoices', [
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-2024-001',
        ]);
    }

    public function test_user_can_view_invoice()
    {
        $invoice = Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson("/api/invoices/{$invoice->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                ]);
    }

    public function test_user_can_update_invoice()
    {
        $invoice = Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
        ]);

        $updateData = [
            'client_id' => $this->client->id,
            'reminder_schedule_id' => $this->reminderSchedule->id,
            'invoice_number' => 'INV-2024-002',
            'invoice_date' => '2024-01-16',
            'due_date' => '2024-02-16',
            'amount' => 2000.00,
            'currency' => 'USD',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson("/api/invoices/{$invoice->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'invoice_number' => 'INV-2024-002',
                    'amount' => '2000.00',
                ]);

        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'invoice_number' => 'INV-2024-002',
        ]);
    }

    public function test_user_can_delete_invoice()
    {
        $invoice = Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
        ]);

        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/invoices/{$invoice->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('invoices', [
            'id' => $invoice->id,
        ]);
    }

    public function test_user_can_mark_invoice_as_paid()
    {
        $invoice = Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'is_paid' => false,
        ]);

        $response = $this->actingAs($this->user)
                         ->patchJson("/api/invoices/{$invoice->id}/mark-paid");

        $response->assertStatus(200)
                ->assertJson([
                    'is_paid' => true,
                ]);

        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'is_paid' => true,
        ]);
    }

    public function test_user_cannot_mark_already_paid_invoice_as_paid()
    {
        $invoice = Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'is_paid' => true,
        ]);

        $response = $this->actingAs($this->user)
                         ->patchJson("/api/invoices/{$invoice->id}/mark-paid");

        $response->assertStatus(400)
                ->assertJson([
                    'message' => 'Invoice is already marked as paid',
                ]);
    }

    public function test_user_can_filter_invoices_by_payment_status()
    {
        Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'is_paid' => true,
        ]);

        Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'is_paid' => false,
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson('/api/invoices?is_paid=true');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
    }

    public function test_user_can_filter_overdue_invoices()
    {
        Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'due_date' => now()->subDays(5),
            'is_paid' => false,
        ]);

        Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'due_date' => now()->addDays(5),
            'is_paid' => false,
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson('/api/invoices?overdue=true');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
    }

    public function test_user_can_search_invoices()
    {
        Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'invoice_number' => 'INV-2024-001',
        ]);

        Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'invoice_number' => 'INV-2024-002',
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson('/api/invoices?search=INV-2024-001');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
    }

    public function test_user_cannot_access_other_users_invoices()
    {
        $otherUser = User::factory()->create();
        $otherClient = Client::factory()->create(['user_id' => $otherUser->id]);
        $otherInvoice = Invoice::factory()->create([
            'user_id' => $otherUser->id,
            'client_id' => $otherClient->id,
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson("/api/invoices/{$otherInvoice->id}");

        $response->assertStatus(403);
    }

    public function test_invoice_creation_requires_valid_client()
    {
        $invoiceData = [
            'client_id' => 999, // Non-existent client
            'invoice_number' => 'INV-2024-001',
            'invoice_date' => '2024-01-15',
            'due_date' => '2024-02-15',
            'amount' => 1500.00,
            'currency' => 'EUR',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/invoices', $invoiceData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['client_id']);
    }

    public function test_invoice_creation_requires_unique_invoice_number()
    {
        Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $this->client->id,
            'invoice_number' => 'INV-2024-001',
        ]);

        $invoiceData = [
            'client_id' => $this->client->id,
            'invoice_number' => 'INV-2024-001', // Duplicate
            'invoice_date' => '2024-01-15',
            'due_date' => '2024-02-15',
            'amount' => 1500.00,
            'currency' => 'EUR',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/invoices', $invoiceData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['invoice_number']);
    }

    public function test_invoice_creation_requires_due_date_after_invoice_date()
    {
        $invoiceData = [
            'client_id' => $this->client->id,
            'invoice_number' => 'INV-2024-001',
            'invoice_date' => '2024-02-15',
            'due_date' => '2024-01-15', // Before invoice date
            'amount' => 1500.00,
            'currency' => 'EUR',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/invoices', $invoiceData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['due_date']);
    }
}
