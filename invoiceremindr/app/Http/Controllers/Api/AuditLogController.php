<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->user()->auditLogs()->with('loggable');

        // Apply filters
        if ($request->has('action')) {
            $query->where('action', $request->get('action'));
        }

        if ($request->has('loggable_type')) {
            $query->where('loggable_type', $request->get('loggable_type'));
        }

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(15);
        return response()->json($logs);
    }
}
