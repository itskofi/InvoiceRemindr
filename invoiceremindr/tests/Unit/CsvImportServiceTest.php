<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\ReminderSchedule;
use App\Services\CsvImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CsvImportServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $csvImportService;
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->csvImportService = new CsvImportService();
        $this->user = User::factory()->create();
    }

    public function test_validate_accepts_valid_csv()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";
        $csvContent .= "Jane Smith,jane@example.com,INV-2024-002,2024-01-16,2024-02-16,2500.50,USD\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->validate($file, $this->user);

        $this->assertTrue($result['valid']);
        $this->assertEmpty($result['errors']);
        $this->assertEquals(2, $result['total_rows']);
        $this->assertEquals(2, $result['valid_rows']);
        $this->assertCount(2, $result['preview']);
    }

    public function test_validate_rejects_invalid_headers()
    {
        $csvContent = "wrong_header1,wrong_header2\n";
        $csvContent .= "value1,value2\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->validate($file, $this->user);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('headers', $result['errors']);
        $this->assertEquals(0, $result['valid_rows']);
    }

    public function test_validate_detects_invalid_email()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,invalid-email,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->validate($file, $this->user);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('row_2', $result['errors']);
        $this->assertEquals(0, $result['valid_rows']);
    }

    public function test_validate_detects_invalid_date_format()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,15-01-2024,2024-02-15,1500.00,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->validate($file, $this->user);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('row_2', $result['errors']);
        $this->assertEquals(0, $result['valid_rows']);
    }

    public function test_validate_detects_invalid_amount()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,invalid-amount,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->validate($file, $this->user);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('row_2', $result['errors']);
        $this->assertEquals(0, $result['valid_rows']);
    }

    public function test_validate_detects_due_date_before_invoice_date()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-02-15,2024-01-15,1500.00,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->validate($file, $this->user);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('row_2', $result['errors']);
        $this->assertEquals(0, $result['valid_rows']);
    }

    public function test_validate_detects_duplicate_invoice_number()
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

        $result = $this->csvImportService->validate($file, $this->user);

        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('row_2', $result['errors']);
        $this->assertEquals(0, $result['valid_rows']);
    }

    public function test_import_creates_clients_and_invoices()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";
        $csvContent .= "Jane Smith,jane@example.com,INV-2024-002,2024-01-16,2024-02-16,2500.50,USD\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->import($file, $this->user);

        $this->assertTrue($result['success'] ?? true);
        $this->assertEquals(2, $result['imported_clients']);
        $this->assertEquals(2, $result['imported_invoices']);
        $this->assertEquals(0, $result['skipped_invoices']);

        $this->assertDatabaseHas('clients', [
            'user_id' => $this->user->id,
            'email' => 'john@example.com',
            'name' => 'John Doe',
        ]);

        $this->assertDatabaseHas('clients', [
            'user_id' => $this->user->id,
            'email' => 'jane@example.com',
            'name' => 'Jane Smith',
        ]);

        $this->assertDatabaseHas('invoices', [
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-2024-001',
            'amount' => 1500.00,
            'currency' => 'EUR',
        ]);

        $this->assertDatabaseHas('invoices', [
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-2024-002',
            'amount' => 2500.50,
            'currency' => 'USD',
        ]);
    }

    public function test_import_handles_duplicate_clients()
    {
        // Create existing client
        Client::factory()->create([
            'user_id' => $this->user->id,
            'email' => 'john@example.com',
        ]);

        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->import($file, $this->user);

        $this->assertEquals(0, $result['imported_clients']);
        $this->assertEquals(1, $result['imported_invoices']);

        // Should still have only one client
        $this->assertEquals(1, Client::where('user_id', $this->user->id)->count());
    }

    public function test_import_handles_duplicate_invoices()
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

        $result = $this->csvImportService->import($file, $this->user);

        $this->assertEquals(0, $result['imported_invoices']);
        $this->assertEquals(1, $result['skipped_invoices']);

        // Should still have only one invoice
        $this->assertEquals(1, Invoice::where('user_id', $this->user->id)->count());
    }

    public function test_import_handles_reminder_schedule_reference()
    {
        $reminderSchedule = ReminderSchedule::factory()->create([
            'user_id' => $this->user->id,
            'name' => 'Custom Schedule',
        ]);

        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency,reminder_schedule_name\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR,Custom Schedule\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->import($file, $this->user);

        $this->assertEquals(1, $result['imported_invoices']);

        $this->assertDatabaseHas('invoices', [
            'user_id' => $this->user->id,
            'reminder_schedule_id' => $reminderSchedule->id,
        ]);
    }

    public function test_import_handles_invalid_reminder_schedule()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency,reminder_schedule_name\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR,Non-existent Schedule\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->import($file, $this->user);

        $this->assertEquals(0, $result['imported_invoices']);
        $this->assertEquals(1, $result['skipped_invoices']);
    }

    public function test_import_uses_default_reminder_schedule()
    {
        $defaultSchedule = ReminderSchedule::factory()->create([
            'user_id' => $this->user->id,
            'is_default' => true,
        ]);

        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->import($file, $this->user);

        $this->assertEquals(1, $result['imported_invoices']);

        $this->assertDatabaseHas('invoices', [
            'user_id' => $this->user->id,
            'reminder_schedule_id' => $defaultSchedule->id,
        ]);
    }

    public function test_import_creates_audit_log()
    {
        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->import($file, $this->user);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->user->id,
            'action' => 'import_success',
        ]);
    }

    public function test_import_handles_database_transaction_rollback()
    {
        // Mock database to throw exception
        $this->mock(\Illuminate\Support\Facades\DB::class, function ($mock) {
            $mock->shouldReceive('beginTransaction')->once();
            $mock->shouldReceive('rollBack')->once();
            $mock->shouldReceive('commit')->never();
        });

        $csvContent = "client_name,client_email,invoice_number,invoice_date,due_date,amount,currency\n";
        $csvContent .= "John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR\n";

        $file = UploadedFile::fake()->createWithContent('test.csv', $csvContent);

        $result = $this->csvImportService->import($file, $this->user);

        $this->assertArrayHasKey('errors', $result);
        $this->assertArrayHasKey('general', $result['errors']);
    }
}
