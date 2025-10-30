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
        'description',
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
            
            // Add validation status to the row
            $rowWithStatus = $row;
            $rowWithStatus['valid'] = empty($rowErrors);
            $rowWithStatus['row_errors'] = $rowErrors;
            
            if (empty($rowErrors)) {
                $validRows++;
            } else {
                $errors["row_" . $rowNumber] = $rowErrors;
            }
            
            // Add to preview (include both valid and invalid rows for preview)
            $preview[] = $rowWithStatus;
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'preview' => array_slice($preview, 0, 10), // Show first 10 rows (valid and invalid)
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

        // Check subscription limit before importing
        $invoiceLimit = $user->invoiceLimit();
        $currentUnpaidCount = $user->invoices()->where('is_paid', false)->count();
        
        // Count how many valid invoices we're trying to import
        $validInvoicesToImport = 0;
        foreach ($data as $row) {
            $rowErrors = $this->validateRow($row, 0, $user, false);
            if (empty($rowErrors)) {
                // Check if invoice doesn't already exist
                $existingInvoice = $user->invoices()
                    ->where('invoice_number', $row['invoice_number'])
                    ->first();
                if (!$existingInvoice) {
                    $validInvoicesToImport++;
                }
            }
        }

        // Check if import would exceed limit
        if ($invoiceLimit !== PHP_INT_MAX && ($currentUnpaidCount + $validInvoicesToImport) > $invoiceLimit) {
            $remainingSlots = max(0, $invoiceLimit - $currentUnpaidCount);
            return [
                'imported_clients' => 0,
                'imported_invoices' => 0,
                'skipped_invoices' => 0,
                'errors' => [
                    'subscription_limit' => [
                        'You would exceed your invoice limit. You can import up to ' . $remainingSlots . ' more invoices. Please upgrade your subscription for higher limits.',
                        'Current unpaid: ' . $currentUnpaidCount,
                        'Trying to import: ' . $validInvoicesToImport,
                        'Limit: ' . $invoiceLimit,
                        'Remaining slots: ' . $remainingSlots,
                    ],
                ],
                'requires_subscription' => true,
                'invoice_limit' => $invoiceLimit,
                'remaining_slots' => $remainingSlots,
            ];
        }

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

                    // Check subscription limit before creating each invoice
                    if (!$user->canCreateInvoice()) {
                        $skippedInvoices++;
                        $errors["row_" . $rowNumber] = [
                            'subscription_limit' => ['Invoice limit reached. Please upgrade your subscription to import more invoices.']
                        ];
                        continue;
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
                    $invoiceData = [
                        'client_id' => $client->id,
                        'invoice_number' => $row['invoice_number'],
                        'invoice_date' => $row['invoice_date'],
                        'due_date' => $row['due_date'],
                        'amount' => $row['amount'],
                        'currency' => $row['currency'],
                        'reminder_schedule_id' => $reminderScheduleId,
                    ];
                    
                    // Add description if provided
                    if (!empty($row['description'])) {
                        $invoiceData['description'] = $row['description'];
                    }
                    
                    $user->invoices()->create($invoiceData);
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
        
        // Read file content and detect encoding
        $content = file_get_contents($file->getPathname());
        
        // Check if file contains HTML instead of CSV
        if (stripos($content, '<!DOCTYPE') !== false || stripos($content, '<html') !== false) {
            throw new \Exception('The uploaded file appears to be an HTML file, not a CSV file. Please ensure you upload a valid CSV file.');
        }
        
        // Convert to UTF-8 if needed
        if (!mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', mb_detect_encoding($content));
        }
        
        // Normalize line endings
        $content = str_replace(["\r\n", "\r"], "\n", $content);
        
        // Split into lines
        $lines = explode("\n", $content);
        
        if (empty($lines) || empty(trim($lines[0]))) {
            throw new \Exception('The CSV file is empty');
        }

        // Parse header row
        $header = str_getcsv(trim($lines[0]));
        
        if (!$header || empty($header[0])) {
            throw new \Exception('Could not read CSV header');
        }

        // Normalize headers (trim whitespace and remove BOM)
        $header = array_map(function($h) {
            // Remove UTF-8 BOM if present
            $h = trim($h);
            $h = str_replace("\xEF\xBB\xBF", '', $h);
            return $h;
        }, $header);
        
        // Debug: log the headers
        Log::info('CSV Headers:', $header);

        // Validate that all required columns are present
        $missingColumns = array_diff($this->expectedColumns, $header);
        if (!empty($missingColumns)) {
            throw new \Exception('Missing required columns: ' . implode(', ', $missingColumns) . '. Found: ' . implode(', ', $header));
        }

        // Read data rows
        for ($i = 1; $i < count($lines); $i++) {
            $line = trim($lines[$i]);
            
            // Skip empty lines
            if (empty($line)) {
                continue;
            }
            
            $row = str_getcsv($line);
            
            if (count($row) !== count($header)) {
                Log::warning("Row " . ($i + 1) . " has " . count($row) . " columns, expected " . count($header));
                continue; // Skip malformed rows
            }

            $rowData = array_combine($header, $row);
            
            // Trim all values
            $rowData = array_map(function($value) {
                return is_string($value) ? trim($value) : $value;
            }, $rowData);
            
            $data[] = $rowData;
        }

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
