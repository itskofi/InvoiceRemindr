<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\ReminderSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Storage::fake('local');
    }

    public function test_user_can_validate_csv_file()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";
        $csvContent .= "Jane Smith,jane@example.com,INV-2024-002,2024-01-16,2024-02-16,2500.50,USD\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/validate', [
                             'csv_file' => $file,
                         ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'valid',
                    'errors',
                    'preview',
                    'total_rows',
                    'valid_rows',
                ])
                ->assertJson([
                    'valid' => true,
                    'total_rows' => 2,
                    'valid_rows' => 2,
                ]);
    }

    public function test_csv_validation_detects_missing_headers()
    {
        $csvContent = "wrong_header1,wrong_header2\n";
        $csvContent .= "value1,value2\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/validate', [
                             'csv_file' => $file,
                         ]);

        $response->assertStatus(200)
                ->assertJson([
                    'valid' => false,
                ])
                ->assertJsonStructure([
                    'errors' => [
                        'headers',
                    ],
                ]);
    }

    public function test_csv_validation_detects_invalid_data()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,invalid-email,INV-2024-001,invalid-date,2024-02-15,invalid-amount,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/validate', [
                             'csv_file' => $file,
                         ]);

        $response->assertStatus(200)
                ->assertJson([
                    'valid' => false,
                ])
                ->assertJsonStructure([
                    'errors' => [
                        'row_2',
                    ],
                ]);
    }

    public function test_user_can_execute_csv_import()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";
        $csvContent .= "Jane Smith,jane@example.com,INV-2024-002,2024-01-16,2024-02-16,2500.50,USD\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/execute', [
                             'csv_file' => $file,
                         ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'imported_clients' => 2,
                    'imported_invoices' => 2,
                    'skipped_invoices' => 0,
                ]);

        $this->assertDatabaseHas('clients', [
            'user_id' => $this->user->id,
            'email' => 'john@example.com',
        ]);

        $this->assertDatabaseHas('clients', [
            'user_id' => $this->user->id,
            'email' => 'jane@example.com',
        ]);

        $this->assertDatabaseHas('invoices', [
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-2024-001',
        ]);

        $this->assertDatabaseHas('invoices', [
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-2024-002',
        ]);
    }

    public function test_csv_import_handles_duplicate_clients()
    {
        // Create existing client
        Client::factory()->create([
            'user_id' => $this->user->id,
            'email' => 'john@example.com',
        ]);

        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/execute', [
                             'csv_file' => $file,
                         ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'imported_clients' => 0, // No new clients
                    'imported_invoices' => 1,
                ]);

        // Should still have only one client
        $this->assertEquals(1, Client::where('user_id', $this->user->id)->count());
    }

    public function test_csv_import_handles_duplicate_invoices()
    {
        // Create existing invoice
        $client = Client::factory()->create(['user_id' => $this->user->id]);
        Invoice::factory()->create([
            'user_id' => $this->user->id,
            'client_id' => $client->id,
            'invoice_number' => 'INV-2024-001',
        ]);

        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/execute', [
                             'csv_file' => $file,
                         ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'imported_invoices' => 0,
                    'skipped_invoices' => 1,
                ]);

        // Should still have only one invoice
        $this->assertEquals(1, Invoice::where('user_id', $this->user->id)->count());
    }

    public function test_csv_import_creates_audit_log()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/execute', [
                             'csv_file' => $file,
                         ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->user->id,
            'action' => 'import_success',
        ]);
    }

    public function test_csv_import_handles_reminder_schedule_reference()
    {
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $this->user->id,
            'name' => 'Custom Schedule',
        ]);

        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency,reminder_schedule_name\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR,Custom Schedule\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/execute', [
                             'csv_file' => $file,
                         ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('invoices', [
            'user_id' => $this->user->id,
            'reminder_schedule_id' => $reminderSchedule->id,
        ]);
    }

    public function test_csv_import_handles_invalid_reminder_schedule()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency,reminder_schedule_name\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR,Non-existent Schedule\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/execute', [
                             'csv_file' => $file,
                         ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'imported_invoices' => 0,
                    'skipped_invoices' => 1,
                ]);
    }

    public function test_csv_import_requires_authentication()
    {
        $file = UploadedFile::fake()->createWithContent('test.csv', 'test');

        $response = $this->postJson('/api/import/validate', [
            'csv_file' => $file,
        ]);

        $response->assertStatus(401);
    }

    public function test_csv_import_requires_file()
    {
        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/validate', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['csv_file']);
    }

    public function test_csv_import_requires_csv_file()
    {
        $file = UploadedFile::fake()->create('test.txt', 100);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/import/validate', [
                             'csv_file' => $file,
                         ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['csv_file']);
    }
}
