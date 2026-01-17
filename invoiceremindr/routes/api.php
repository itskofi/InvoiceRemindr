<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EarlyAccessController;
use App\Http\Controllers\WebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public endpoint for early access signups
Route::post('/early-access', [EarlyAccessController::class, 'store']);
Route::get('/early-access/count', [EarlyAccessController::class, 'count']);

// Authentication routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');
    Route::delete('/account', [AuthController::class, 'deleteAccount'])->middleware('auth:sanctum');
});

// Email verification routes
Route::prefix('email')->group(function () {
    Route::post('/verification-notification', [\App\Http\Controllers\Api\EmailVerificationController::class, 'send'])->name('verification.send');
    Route::get('/verify', [\App\Http\Controllers\Api\EmailVerificationController::class, 'verify'])->name('verification.verify');
    Route::get('/verification-status', [\App\Http\Controllers\Api\EmailVerificationController::class, 'status'])->middleware('auth:sanctum')->name('verification.status');
});

// Password reset routes
Route::prefix('password')->group(function () {
    Route::post('/forgot', [\App\Http\Controllers\Api\PasswordResetController::class, 'sendResetLink']);
    Route::post('/reset', [\App\Http\Controllers\Api\PasswordResetController::class, 'reset']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Dashboard routes
    Route::prefix('dashboard')->group(function () {
        Route::get('/stats', [\App\Http\Controllers\Api\DashboardController::class, 'stats']);
        Route::get('/recent-activity', [\App\Http\Controllers\Api\DashboardController::class, 'recentActivity']);
        Route::get('/overdue-invoices', [\App\Http\Controllers\Api\DashboardController::class, 'overdueInvoices']);
        Route::get('/upcoming-reminders', [\App\Http\Controllers\Api\DashboardController::class, 'upcomingReminders']);
        Route::get('/reminder-effectiveness', [\App\Http\Controllers\Api\DashboardController::class, 'reminderEffectiveness']);
        Route::get('/revenue-trends', [\App\Http\Controllers\Api\DashboardController::class, 'revenueTrends']);
    });

    // Clients routes
    Route::apiResource('clients', \App\Http\Controllers\Api\ClientController::class);

    // Invoices routes
    Route::apiResource('invoices', \App\Http\Controllers\Api\InvoiceController::class);
    Route::patch('/invoices/{invoice}/mark-paid', [\App\Http\Controllers\Api\InvoiceController::class, 'markPaid']);
    Route::post('/invoices/{invoice}/send-reminder', [\App\Http\Controllers\Api\InvoiceController::class, 'sendReminder']);
    Route::post('/invoices/{invoice}/send-test-reminder', [\App\Http\Controllers\Api\InvoiceController::class, 'sendTestReminder']);
    Route::get('/invoices/{invoice}/email-preview', [\App\Http\Controllers\Api\InvoiceController::class, 'getEmailPreview']);
    Route::get('/invoices/{invoice}/reminders', [\App\Http\Controllers\Api\InvoiceController::class, 'getReminders']);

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
    Route::post('/email-templates/send-test', [\App\Http\Controllers\Api\EmailTemplateController::class, 'sendTest']);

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

    // Subscription routes
    Route::prefix('subscriptions')->group(function () {
        Route::get('/plans', [\App\Http\Controllers\Api\SubscriptionController::class, 'plans']);
        Route::get('/current', [\App\Http\Controllers\Api\SubscriptionController::class, 'current']);
        Route::post('/create', [\App\Http\Controllers\Api\SubscriptionController::class, 'create']);
        Route::post('/update', [\App\Http\Controllers\Api\SubscriptionController::class, 'update']);
        Route::post('/cancel', [\App\Http\Controllers\Api\SubscriptionController::class, 'cancel']);
        Route::post('/resume', [\App\Http\Controllers\Api\SubscriptionController::class, 'resume']);
    });

    // Payment method routes
    Route::prefix('payment-methods')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\PaymentMethodController::class, 'index']);
        Route::post('/{id}/default', [\App\Http\Controllers\Api\PaymentMethodController::class, 'setDefault']);
        Route::delete('/{id}', [\App\Http\Controllers\Api\PaymentMethodController::class, 'destroy']);
    });

    // Billing routes
    Route::prefix('billing')->group(function () {
        Route::get('/history', [\App\Http\Controllers\Api\BillingController::class, 'history']);
        Route::get('/upcoming', [\App\Http\Controllers\Api\BillingController::class, 'upcoming']);
        Route::post('/portal', [\App\Http\Controllers\Api\BillingController::class, 'portal']);
    });
});

// Webhook routes (no auth required, but signature verification)
Route::post('/webhooks/stripe', [WebhookController::class, 'handleStripeWebhook'])
    ->middleware('web');
