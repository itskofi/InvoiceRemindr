<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;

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
            'smtp_from_address' => $user->smtp_from_address,
            'smtp_from_name' => $user->smtp_from_name,
            // Don't return password for security
        ]);
    }

    /**
     * Update SMTP settings.
     */
    public function update(Request $request)
    {
        $user = $request->user();
        
        // Build validation rules dynamically
        // Make fields required only if not already set in database
        $validated = $request->validate([
            'smtp_host' => ($user->smtp_host ? 'sometimes|' : '') . 'required|string|max:255',
            'smtp_port' => ($user->smtp_port ? 'sometimes|' : '') . 'required|integer|min:1|max:65535',
            'smtp_username' => ($user->smtp_username ? 'sometimes|' : '') . 'required|email|max:255',
            'smtp_password' => 'nullable|string',
            'smtp_encryption' => ($user->smtp_encryption ? 'sometimes|' : '') . 'required|string|in:tls,ssl,none',
            'smtp_from_address' => ($user->smtp_from_address ? 'sometimes|' : '') . 'required|email|max:255',
            'smtp_from_name' => 'nullable|string|max:255',
        ]);

        $updateData = [];
        
        // Only update fields that are provided
        if (isset($validated['smtp_host'])) {
            $updateData['smtp_host'] = $validated['smtp_host'];
        }
        if (isset($validated['smtp_port'])) {
            $updateData['smtp_port'] = $validated['smtp_port'];
        }
        if (isset($validated['smtp_username'])) {
            $updateData['smtp_username'] = $validated['smtp_username'];
        }
        if (isset($validated['smtp_encryption'])) {
            $updateData['smtp_encryption'] = $validated['smtp_encryption'];
        }
        if (isset($validated['smtp_from_address'])) {
            $updateData['smtp_from_address'] = $validated['smtp_from_address'];
        }
        
        // Only update password if provided and not empty
        if ($request->has('smtp_password') && $request->filled('smtp_password')) {
            // Encrypt the password before storing
            $updateData['smtp_password'] = Crypt::encryptString($validated['smtp_password']);
        }
        
        if (isset($validated['smtp_from_name'])) {
            $updateData['smtp_from_name'] = $validated['smtp_from_name'];
        }
        
        $user->update($updateData);
        $user->refresh();

        return response()->json([
            'message' => 'SMTP settings updated successfully',
            'smtp_host' => $user->smtp_host,
            'smtp_port' => $user->smtp_port,
            'smtp_username' => $user->smtp_username,
            'smtp_encryption' => $user->smtp_encryption,
            'smtp_from_address' => $user->smtp_from_address,
            'smtp_from_name' => $user->smtp_from_name,
        ]);
    }

    /**
     * Test SMTP settings.
     */
    public function test(Request $request)
    {
        $user = $request->user();
        
        // Use provided settings or fall back to saved settings
        $testData = $request->validate([
            'test_email' => 'sometimes|required|email',
        ]);
        
        $smtp_host = $request->input('smtp_host', $user->smtp_host);
        $smtp_port = $request->input('smtp_port', $user->smtp_port);
        $smtp_username = $request->input('smtp_username', $user->smtp_username);
        // Decrypt stored password if using saved settings
        $smtp_password = $request->input('smtp_password');
        if (!$smtp_password && $user->smtp_password) {
            try {
                $smtp_password = Crypt::decryptString($user->smtp_password);
            } catch (\Exception $e) {
                // If decryption fails, use the value as-is (for backward compatibility)
                $smtp_password = $user->smtp_password;
            }
        }
        $smtp_encryption = $request->input('smtp_encryption', $user->smtp_encryption);
        $smtp_from_address = $request->input('smtp_from_address', $user->smtp_from_address);
        $smtp_from_name = $request->input('smtp_from_name', $user->smtp_from_name);
        
        $test_email = $request->input('test_email', $user->email);

        try {
            // Configure mail for this test
            Config::set('mail.mailers.smtp', [
                'transport' => 'smtp',
                'host' => $smtp_host,
                'port' => $smtp_port,
                'encryption' => $smtp_encryption === 'none' ? null : $smtp_encryption,
                'username' => $smtp_username,
                'password' => $smtp_password,
                'timeout' => null,
                'auth_mode' => null,
            ]);

            // Send test email
            Mail::raw('This is a test email from InvoiceRemindr.', function ($message) use ($test_email, $smtp_from_address, $smtp_from_name) {
                $message->to($test_email)
                        ->from($smtp_from_address, $smtp_from_name ?? 'InvoiceRemindr')
                        ->subject('InvoiceRemindr SMTP Test');
            });

            return response()->json([
                'message' => 'Test email sent successfully',
                'status' => 'success'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to send test email',
                'status' => 'error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
