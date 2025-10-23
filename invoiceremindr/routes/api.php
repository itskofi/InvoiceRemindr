<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Authentication routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Dashboard routes
    Route::prefix('dashboard')->group(function () {
        Route::get('/stats', function () {
            // TODO: Implement dashboard stats
            return response()->json(['message' => 'Dashboard stats endpoint']);
        });
        Route::get('/recent-activity', function () {
            // TODO: Implement recent activity
            return response()->json(['message' => 'Recent activity endpoint']);
        });
        Route::get('/overdue-invoices', function () {
            // TODO: Implement overdue invoices
            return response()->json(['message' => 'Overdue invoices endpoint']);
        });
    });

    // Clients routes
    Route::apiResource('clients', \App\Http\Controllers\Api\ClientController::class);

    // Invoices routes
    Route::apiResource('invoices', \App\Http\Controllers\Api\InvoiceController::class);
    Route::patch('/invoices/{invoice}/mark-paid', [\App\Http\Controllers\Api\InvoiceController::class, 'markPaid']);

    // Import routes
    Route::prefix('import')->group(function () {
        Route::post('/validate', [\App\Http\Controllers\Api\ImportController::class, 'validate']);
        Route::post('/execute', [\App\Http\Controllers\Api\ImportController::class, 'execute']);
    });

    // Reminder schedules routes
    Route::apiResource('reminder-schedules', \App\Http\Controllers\Api\ReminderScheduleController::class);

    // Email templates routes
    Route::apiResource('email-templates', \App\Http\Controllers\Api\EmailTemplateController::class);
    Route::post('/email-templates/preview', [\App\Http\Controllers\Api\EmailTemplateController::class, 'preview']);

    // User settings routes
    Route::prefix('settings')->group(function () {
        // Profile
        Route::get('/profile', [\App\Http\Controllers\Api\UserSettingsController::class, 'profile']);
        Route::put('/profile', [\App\Http\Controllers\Api\UserSettingsController::class, 'updateProfile']);
        
        // Password
        Route::put('/password', [\App\Http\Controllers\Api\UserSettingsController::class, 'updatePassword']);
        
        // Company
        Route::put('/company', [\App\Http\Controllers\Api\UserSettingsController::class, 'updateCompany']);
        
        // SMTP
        Route::prefix('smtp')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\SmtpSettingsController::class, 'index']);
            Route::put('/', [\App\Http\Controllers\Api\SmtpSettingsController::class, 'update']);
            Route::post('/test', [\App\Http\Controllers\Api\SmtpSettingsController::class, 'test']);
        });
    });

    // Audit logs routes
    Route::get('/audit-logs', [\App\Http\Controllers\Api\AuditLogController::class, 'index']);
});
