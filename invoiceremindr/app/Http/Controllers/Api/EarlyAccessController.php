<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EarlyAccessSignup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EarlyAccessController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:early_access_signups,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $signup = EarlyAccessSignup::create([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email'),
            'agreed' => true,
            'agreed_at' => now(),
        ]);

        return response()->json(['message' => 'Danke! Du bist auf der Liste.'], 201);
    }

    public function count()
    {
        return response()->json([
            'count' => EarlyAccessSignup::count()
        ]);
    }
}
