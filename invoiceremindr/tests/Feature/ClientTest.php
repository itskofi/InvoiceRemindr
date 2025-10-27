<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ClientTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test CLI-001 */
    public function test_user_can_create_client()
    {
        $clientData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+49123456789',
            'company_name' => 'Acme Corp',
            'address' => '123 Main St',
            'city' => 'Berlin',
            'state' => 'Berlin',
            'zip' => '10115',
            'country' => 'DE',
            'language' => 'de',
            'notes' => 'Important client',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/clients', $clientData);

        $response->assertStatus(201)
                ->assertJson([
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                    'language' => 'de',
                ]);

        $this->assertDatabaseHas('clients', [
            'user_id' => $this->user->id,
            'email' => 'john@example.com',
            'name' => 'John Doe',
        ]);
    }

    /** @test CLI-002 */
    public function test_user_can_list_clients()
    {
        Client::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson('/api/clients');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'email',
                            'company_name',
                            'language',
                        ],
                    ],
                ]);

        $this->assertCount(3, $response->json('data'));
    }

    /** @test CLI-003 */
    public function test_user_can_get_client_details_with_invoices()
    {
        $client = Client::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Invoice::factory()->count(2)->create([
            'user_id' => $this->user->id,
            'client_id' => $client->id,
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson("/api/clients/{$client->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'id' => $client->id,
                    'name' => $client->name,
                ])
                ->assertJsonStructure([
                    'id',
                    'name',
                    'email',
                    'invoices' => [
                        '*' => [
                            'id',
                            'invoice_number',
                            'amount',
                        ],
                    ],
                ]);
    }

    /** @test CLI-004 */
    public function test_user_can_update_client()
    {
        $client = Client::factory()->create([
            'user_id' => $this->user->id,
            'name' => 'Old Name',
            'email' => 'old@example.com',
        ]);

        $updateData = [
            'name' => 'New Name',
            'email' => 'new@example.com',
            'phone' => '+49987654321',
            'company_name' => 'New Corp',
            'language' => 'en',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson("/api/clients/{$client->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'name' => 'New Name',
                    'email' => 'new@example.com',
                ]);

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'name' => 'New Name',
            'email' => 'new@example.com',
        ]);
    }

    /** @test CLI-006 */
    public function test_user_can_set_client_language_preference()
    {
        $client = Client::factory()->create([
            'user_id' => $this->user->id,
            'language' => 'en',
        ]);

        $updateData = [
            'name' => $client->name,
            'email' => $client->email,
            'language' => 'de',
        ];

        $response = $this->actingAs($this->user)
                         ->putJson("/api/clients/{$client->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'language' => 'de',
                ]);

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'language' => 'de',
        ]);
    }

    /** @test CLI-007 */
    public function test_cannot_create_client_with_duplicate_email_for_same_user()
    {
        Client::factory()->create([
            'user_id' => $this->user->id,
            'email' => 'duplicate@example.com',
        ]);

        $clientData = [
            'name' => 'Another Client',
            'email' => 'duplicate@example.com', // Duplicate email
            'language' => 'en',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/clients', $clientData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }

    /** @test CLI-008 */
    public function test_user_can_only_access_their_own_clients()
    {
        $otherUser = User::factory()->create();
        $otherClient = Client::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        // Try to view other user's client
        $response = $this->actingAs($this->user)
                         ->getJson("/api/clients/{$otherClient->id}");

        $response->assertStatus(403);

        // Try to update other user's client
        $response = $this->actingAs($this->user)
                         ->putJson("/api/clients/{$otherClient->id}", [
                             'name' => 'Hacked Name',
                             'email' => 'hacked@example.com',
                         ]);

        $response->assertStatus(403);

        // Try to delete other user's client
        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/clients/{$otherClient->id}");

        $response->assertStatus(403);
    }

    /** @test */
    public function test_user_can_delete_client()
    {
        $client = Client::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/clients/{$client->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('clients', [
            'id' => $client->id,
        ]);
    }

    /** @test */
    public function test_client_creation_requires_valid_email()
    {
        $clientData = [
            'name' => 'John Doe',
            'email' => 'invalid-email',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/clients', $clientData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function test_client_creation_requires_valid_language()
    {
        $clientData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'language' => 'invalid',
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/clients', $clientData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['language']);
    }

    /** @test */
    public function test_user_can_search_clients()
    {
        Client::factory()->create([
            'user_id' => $this->user->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        Client::factory()->create([
            'user_id' => $this->user->id,
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
        ]);

        $response = $this->actingAs($this->user)
                         ->getJson('/api/clients?search=John');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('John Doe', $response->json('data')[0]['name']);
    }
}
