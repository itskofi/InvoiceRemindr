<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CsvImportService
{
    protected $expectedColumns = [
        'client_name',
        'client_email',
        'invoice_number',
        'invoice_date',
        'due_date',
        'amount',
        'currency',
    ];

    public function validate(UploadedFile $file, User $user): array
    {
        $data = $this->parseCsv($file);
        $errors = [];
        $preview = [];
        $validRows = 0;

        foreach ($data as $rowIndex => $row) {
            $rowErrors = $this->validateRow($row, $rowIndex + 1, $user);
            
            if (empty($rowErrors)) {
                $validRows++;
                $preview[] = $row;
            } else {
                $errors["row_" . ($rowIndex + 1)] = $rowErrors;
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'preview' => array_slice($preview, 0, 10), // Show first 10 valid rows
            'total_rows' => count($data),
            'valid_rows' => $validRows,
        ];
    }

    public function import(UploadedFile $file, User $user): array
    {
        $data = $this->parseCsv($file);
        $importedClients = 0;
        $importedInvoices = 0;
        $skippedInvoices = 0;
        $errors = [];

        DB::transaction(function () use ($data, $user, &$importedClients, &$importedInvoices, &$skippedInvoices, &$errors) {
            foreach ($data as $rowIndex => $row) {
                try {
                    $rowErrors = $this->validateRow($row, $rowIndex + 1, $user);
                    
                    if (!empty($rowErrors)) {
                        $errors["row_" . ($rowIndex + 1)] = $rowErrors;
                        continue;
                    }

                    // Check if invoice already exists
                    $existingInvoice = $user->invoices()
                        ->where('invoice_number', $row['invoice_number'])
                        ->first();

                    if ($existingInvoice) {
                        $skippedInvoices++;
                        continue;
                    }

                    // Find or create client
                    $client = $user->clients()
                        ->where('email', $row['client_email'])
                        ->first();

                    if (!$client) {
                        $client = $user->clients()->create([
                            'name' => $row['client_name'],
                            'email' => $row['client_email'],
                            'language' => $user->language,
                        ]);
                        $importedClients++;
                    }

                    // Create invoice
                    $user->invoices()->create([
                        'client_id' => $client->id,
                        'invoice_number' => $row['invoice_number'],
                        'invoice_date' => $row['invoice_date'],
                        'due_date' => $row['due_date'],
                        'amount' => $row['amount'],
                        'currency' => $row['currency'],
                    ]);
                    $importedInvoices++;

                } catch (\Exception $e) {
                    $errors["row_" . ($rowIndex + 1)] = ['import' => ['Failed to import row: ' . $e->getMessage()]];
                    Log::error('CSV import error', [
                        'user_id' => $user->id,
                        'row' => $rowIndex + 1,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });

        // Create audit log
        $user->auditLogs()->create([
            'loggable_type' => 'import',
            'loggable_id' => 0,
            'action' => 'import_success',
            'metadata' => [
                'imported_clients' => $importedClients,
                'imported_invoices' => $importedInvoices,
                'skipped_invoices' => $skippedInvoices,
                'total_rows' => count($data),
            ],
        ]);

        return [
            'imported_clients' => $importedClients,
            'imported_invoices' => $importedInvoices,
            'skipped_invoices' => $skippedInvoices,
            'errors' => $errors,
        ];
    }

    protected function parseCsv(UploadedFile $file): array
    {
        $data = [];
        $handle = fopen($file->getPathname(), 'r');
        
        if (!$handle) {
            throw new \Exception('Could not open CSV file');
        }

        // Read header row
        $header = fgetcsv($handle);
        if (!$header) {
            throw new \Exception('CSV file is empty');
        }

        // Validate headers
        $missingColumns = array_diff($this->expectedColumns, $header);
        if (!empty($missingColumns)) {
            throw new \Exception('Missing required columns: ' . implode(', ', $missingColumns));
        }

        // Read data rows
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($header)) {
                continue; // Skip malformed rows
            }

            $data[] = array_combine($header, $row);
        }

        fclose($handle);
        return $data;
    }

    protected function validateRow(array $row, int $rowNumber, User $user): array
    {
        $errors = [];

        // Validate required fields
        foreach ($this->expectedColumns as $column) {
            if (empty($row[$column])) {
                $errors[$column] = ['The ' . $column . ' field is required.'];
            }
        }

        if (!empty($errors)) {
            return $errors;
        }

        // Validate email format
        if (!filter_var($row['client_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['client_email'] = ['The client_email must be a valid email address.'];
        }

        // Validate dates
        if (!strtotime($row['invoice_date'])) {
            $errors['invoice_date'] = ['The invoice_date must be a valid date.'];
        }

        if (!strtotime($row['due_date'])) {
            $errors['due_date'] = ['The due_date must be a valid date.'];
        }

        // Validate amount
        if (!is_numeric($row['amount']) || $row['amount'] <= 0) {
            $errors['amount'] = ['The amount must be a positive number.'];
        }

        // Validate currency
        if (strlen($row['currency']) !== 3) {
            $errors['currency'] = ['The currency must be a 3-character code.'];
        }

        // Check for duplicate invoice number
        $existingInvoice = $user->invoices()
            ->where('invoice_number', $row['invoice_number'])
            ->first();

        if ($existingInvoice) {
            $errors['invoice_number'] = ['An invoice with this number already exists.'];
        }

        return $errors;
    }
}
