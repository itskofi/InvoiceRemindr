<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CsvImportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ImportController extends Controller
{
    protected $csvImportService;

    public function __construct(CsvImportService $csvImportService)
    {
        $this->csvImportService = $csvImportService;
    }

    /**
     * Validate CSV file and return preview.
     */
    public function validate(Request $request): JsonResponse
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv|max:2048',
        ]);

        try {
            $result = $this->csvImportService->validate($request->file('csv_file'), $request->user());
            
            return response()->json([
                'valid' => $result['valid'],
                'errors' => $result['errors'],
                'preview' => $result['preview'],
                'total_rows' => $result['total_rows'],
                'valid_rows' => $result['valid_rows'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'errors' => ['file' => ['Failed to process CSV file: ' . $e->getMessage()]],
                'preview' => [],
                'total_rows' => 0,
                'valid_rows' => 0,
            ], 200);
        }
    }

    /**
     * Execute CSV import.
     */
    public function execute(Request $request): JsonResponse
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv|max:2048',
        ]);

        try {
            $result = $this->csvImportService->import($request->file('csv_file'), $request->user());
            
            return response()->json([
                'success' => true,
                'imported_clients' => $result['imported_clients'],
                'imported_invoices' => $result['imported_invoices'],
                'skipped_invoices' => $result['skipped_invoices'],
                'errors' => $result['errors'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'imported_clients' => 0,
                'imported_invoices' => 0,
                'skipped_invoices' => 0,
                'errors' => [],
                'message' => 'Import failed: ' . $e->getMessage(),
            ], 200);
        }
    }
}
