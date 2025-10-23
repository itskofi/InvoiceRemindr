<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

class SmtpSettingsController extends Controller
{
    /**
     * Get SMTP settings.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        return response()->json([
            'smtp_host' => $user->smtp_host,
            'smtp_port' => $user->smtp_port,
            'smtp_username' => $user->smtp_username,
            'smtp_encryption' => $user->smtp_encryption,
            // Don't return password for security
        ]);
    }

    /**
     * Update SMTP settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'smtp_host' => 'required|string|max:255',
            'smtp_port' => 'required|integer|min:1|max:65535',
            'smtp_username' => 'required|string|max:255',
            'smtp_password' => 'required|string',
            'smtp_encryption' => 'required|string|in:tls,ssl',
        ]);

        $user = $request->user();
        $user->update([
            'smtp_host' => $request->smtp_host,
            'smtp_port' => $request->smtp_port,
            'smtp_username' => $request->smtp_username,
            'smtp_password' => $request->smtp_password,
            'smtp_encryption' => $request->smtp_encryption,
        ]);

        return response()->json([
            'message' => 'SMTP settings updated successfully',
            'smtp_host' => $user->smtp_host,
            'smtp_port' => $user->smtp_port,
            'smtp_username' => $user->smtp_username,
            'smtp_encryption' => $user->smtp_encryption,
        ]);
    }

    /**
     * Test SMTP settings.
     */
    public function test(Request $request)
    {
        $request->validate([
            'smtp_host' => 'required|string|max:255',
            'smtp_port' => 'required|integer|min:1|max:65535',
            'smtp_username' => 'required|string|max:255',
            'smtp_password' => 'required|string',
            'smtp_encryption' => 'required|string|in:tls,ssl',
        ]);

        try {
            // Configure mail for this test
            Config::set('mail.mailers.smtp', [
                'transport' => 'smtp',
                'host' => $request->smtp_host,
                'port' => $request->smtp_port,
                'encryption' => $request->smtp_encryption,
                'username' => $request->smtp_username,
                'password' => $request->smtp_password,
                'timeout' => null,
                'auth_mode' => null,
            ]);

            // Send test email
            Mail::raw('This is a test email from InvoiceRemindr.', function ($message) use ($request) {
                $message->to($request->user()->email)
                        ->subject('InvoiceRemindr SMTP Test');
            });

            return response()->json([
                'message' => 'Test email sent successfully!',
                'status' => 'success'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to send test email: ' . $e->getMessage(),
                'status' => 'error'
            ], 400);
        }
    }
}
