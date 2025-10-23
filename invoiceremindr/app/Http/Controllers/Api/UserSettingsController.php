<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserSettingsController extends Controller
{
    /**
     * Get user profile.
     */
    public function profile(Request $request)
    {
        $user = $request->user();
        
        return response()->json([
            'name' => $user->name,
            'email' => $user->email,
            'timezone' => $user->timezone ?? 'UTC',
            'language' => $user->language ?? 'en',
            'smtp_from_address' => $user->smtp_from_address,
            'smtp_from_name' => $user->smtp_from_name,
            'company_name' => $user->company_name,
        ]);
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $request->user()->id,
            'timezone' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:10',
        ]);

        $user = $request->user();
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'timezone' => $request->timezone ?? 'UTC',
            'language' => $request->language ?? 'en',
        ]);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'timezone' => $user->timezone,
                'language' => $user->language,
            ]
        ]);
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => ['required', 'string', 'confirmed', Password::min(8)],
        ]);

        $user = $request->user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Current password is incorrect',
                'errors' => [
                    'current_password' => ['Current password is incorrect']
                ]
            ], 422);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json([
            'message' => 'Password updated successfully'
        ]);
    }

    /**
     * Update company information.
     */
    public function updateCompany(Request $request)
    {
        $request->validate([
            'company_name' => 'nullable|string|max:255',
            'smtp_from_address' => 'nullable|email|max:255',
            'smtp_from_name' => 'nullable|string|max:255',
        ]);

        $user = $request->user();
        $user->update([
            'company_name' => $request->company_name,
            'smtp_from_address' => $request->smtp_from_address,
            'smtp_from_name' => $request->smtp_from_name,
        ]);

        return response()->json([
            'message' => 'Company information updated successfully',
            'company_name' => $user->company_name,
            'smtp_from_address' => $user->smtp_from_address,
            'smtp_from_name' => $user->smtp_from_name,
        ]);
    }
}
