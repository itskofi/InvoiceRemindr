<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Models\User;

class EmailVerificationController extends Controller
{
    /**
     * Send email verification notification
     */
    public function send(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email already verified.',
            ], 400);
        }

        $user->sendEmailVerificationNotification();

        return response()->json([
            'message' => 'Verification link sent!',
        ]);
    }

    /**
     * Verify email address
     */
    public function verify(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'hash' => 'required|string',
            'expires' => 'required',
            'signature' => 'required|string',
        ]);

        $frontendUrl = config('app.frontend_url', 'http://localhost:5173');

        // Verify the signature is valid
        if (!$request->hasValidSignature()) {
            return redirect($frontendUrl . '/verify-email?status=invalid');
        }

        $user = User::findOrFail($request->id);

        if (!hash_equals((string) $request->hash, sha1($user->getEmailForVerification()))) {
            return redirect($frontendUrl . '/verify-email?status=invalid&email=' . urlencode($user->email));
        }

        if ($user->hasVerifiedEmail()) {
            return redirect($frontendUrl . '/verify-email?status=already-verified');
        }

        // Mark email as verified and fire the Verified event
        if ($user->markEmailAsVerified()) {
            // Fire the Verified event to trigger welcome email
            event(new Verified($user));
        }

        return redirect($frontendUrl . '/verify-email?status=success');
    }

    /**
     * Check verification status
     */
    public function status(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'verified' => $user->hasVerifiedEmail(),
            'email' => $user->email,
        ]);
    }
}

