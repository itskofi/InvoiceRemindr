<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class ClientController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->user()->clients()->withCount('invoices');

        // Add search functionality
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            });
        }

        // Add sorting functionality
        if ($request->has('sort')) {
            $sort = $request->input('sort');
            switch ($sort) {
                case 'name':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'created_at':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'created_at_desc':
                    $query->orderBy('created_at', 'asc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
        } else {
            $query->orderBy('name', 'asc');
        }

        $clients = $query->paginate(15);
        return response()->json($clients);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($request) {
                    $exists = Client::where('user_id', $request->user()->id)
                        ->where('email', $value)
                        ->exists();
                    if ($exists) {
                        $fail('A client with this email already exists.');
                    }
                },
            ],
            'phone' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'language' => 'required|string|in:en,de,fr,es',
            'notes' => 'nullable|string',
        ]);

        $client = $request->user()->clients()->create($request->all());

        // Log the activity
        AuditLog::create([
            'user_id' => $request->user()->id,
            'loggable_type' => Client::class,
            'loggable_id' => $client->id,
            'action' => 'client_created',
            'metadata' => [
                'name' => $client->name,
                'email' => $client->email,
            ],
        ]);

        return response()->json($client, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Client $client)
    {
        $this->authorize('view', $client);
        $client->load('invoices');
        return response()->json($client);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        $this->authorize('update', $client);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'language' => 'required|string|in:en,de,fr,es',
            'notes' => 'nullable|string',
        ]);

        $client->update($request->all());

        // Log the activity
        AuditLog::create([
            'user_id' => $request->user()->id,
            'loggable_type' => Client::class,
            'loggable_id' => $client->id,
            'action' => 'client_updated',
            'metadata' => [
                'name' => $client->name,
                'email' => $client->email,
            ],
        ]);

        return response()->json($client);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Client $client)
    {
        $this->authorize('delete', $client);
        
        // Log the activity with full client data before deletion
        AuditLog::create([
            'user_id' => $request->user()->id,
            'loggable_type' => Client::class,
            'loggable_id' => $client->id,
            'action' => 'client_deleted',
            'metadata' => [
                'name' => $client->name,
                'email' => $client->email,
                'company_name' => $client->company_name,
                'phone' => $client->phone,
            ],
        ]);
        
        $client->delete();

        return response()->json(null, 204);
    }
}
