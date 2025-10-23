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

    protected $optionalColumns = [
        'reminder_schedule_name',
    ];

    public function validate(UploadedFile $file, User $user): array
    {
        try {
            $data = $this->parseCsv($file);
        } catch (\Exception $e) {
            // Check if it's a header validation error
            if (strpos($e->getMessage(), 'Missing required columns') !== false) {
                return [
                    'valid' => false,
                    'errors' => [
                        'headers' => [$e->getMessage()],
                    ],
                    'preview' => [],
                    'total_rows' => 0,
                    'valid_rows' => 0,
                ];
            }
            
            return [
                'valid' => false,
                'errors' => [
                    'file' => [$e->getMessage()],
                ],
                'preview' => [],
                'total_rows' => 0,
                'valid_rows' => 0,
            ];
        }

        $errors = [];
        $preview = [];
        $validRows = 0;

        foreach ($data as $rowIndex => $row) {
            // Row number is rowIndex + 2 because row 1 is the header
            $rowNumber = $rowIndex + 2;
            $rowErrors = $this->validateRow($row, $rowNumber, $user);
            
            if (empty($rowErrors)) {
                $validRows++;
                $preview[] = $row;
            } else {
                $errors["row_" . $rowNumber] = $rowErrors;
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
                // Row number is rowIndex + 2 because row 1 is the header
                $rowNumber = $rowIndex + 2;
                
                try {
                    // Validate row without checking for duplicates (we'll handle that separately)
                    $rowErrors = $this->validateRow($row, $rowNumber, $user, false);
                    
                    if (!empty($rowErrors)) {
                        $errors["row_" . $rowNumber] = $rowErrors;
                        continue;
                    }

                    // Check if invoice already exists
                    $existingInvoice = $user->invoices()
                        ->where('invoice_number', $row['invoice_number'])
                        ->first();

                    if ($existingInvoice) {
                        $skippedInvoices++;
                        continue; // Skip without adding to errors for duplicates
                    }

                    // Handle reminder schedule if provided
                    $reminderScheduleId = null;
                    if (!empty($row['reminder_schedule_name'])) {
                        $reminderSchedule = $user->reminderSchedules()
                            ->where('name', $row['reminder_schedule_name'])
                            ->first();
                        
                        if (!$reminderSchedule) {
                            $skippedInvoices++;
                            $errors["row_" . $rowNumber] = [
                                'reminder_schedule_name' => ['The specified reminder schedule does not exist.']
                            ];
                            continue;
                        }
                        
                        $reminderScheduleId = $reminderSchedule->id;
                    }

                    // Find or create client
                    $client = $user->clients()
                        ->where('email', $row['client_email'])
                        ->first();

                    if (!$client) {
                        $client = $user->clients()->create([
                            'name' => $row['client_name'],
                            'email' => $row['client_email'],
                            'language' => 'en', // Default language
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
                        'reminder_schedule_id' => $reminderScheduleId,
                    ]);
                    $importedInvoices++;

                } catch (\Exception $e) {
                    $errors["row_" . $rowNumber] = ['import' => ['Failed to import row: ' . $e->getMessage()]];
                    Log::error('CSV import error', [
                        'user_id' => $user->id,
                        'row' => $rowNumber,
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
            throw new \Exception('Failed to process CSV file: Could not open CSV file');
        }

        // Read header row
        $header = fgetcsv($handle);
        if (!$header || empty($header[0])) {
            fclose($handle);
            throw new \Exception('Failed to process CSV file: CSV file is empty');
        }

        // Validate headers
        $missingColumns = array_diff($this->expectedColumns, $header);
        if (!empty($missingColumns)) {
            fclose($handle);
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

    protected function validateRow(array $row, int $rowNumber, User $user, bool $checkDuplicates = true): array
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

        // Check for duplicate invoice number (only during validation phase, not import)
        if ($checkDuplicates) {
            $existingInvoice = $user->invoices()
                ->where('invoice_number', $row['invoice_number'])
                ->first();

            if ($existingInvoice) {
                $errors['invoice_number'] = ['An invoice with this number already exists.'];
            }
        }

        return $errors;
    }
}
