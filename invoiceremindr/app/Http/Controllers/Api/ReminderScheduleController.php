<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReminderSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReminderScheduleController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $schedules = $request->user()->reminderSchedules()->with('offsets')->paginate(15);
        return response()->json($schedules);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'default_send_time' => 'nullable|date_format:H:i:s',
            'skip_weekends' => 'boolean',
            'offsets' => 'required|array|min:1',
            'offsets.*.day_offset' => 'required|integer',
            'offsets.*.template_type' => 'required|string|in:before_due,on_due,overdue',
            'offsets.*.send_time' => 'nullable|date_format:H:i:s',
        ]);

        // If this is set as default, unset other defaults
        if ($request->boolean('is_default')) {
            $request->user()->reminderSchedules()->update(['is_default' => false]);
        }

        $schedule = $request->user()->reminderSchedules()->create([
            'name' => $request->name,
            'description' => $request->description,
            'is_default' => $request->boolean('is_default'),
            'is_active' => $request->boolean('is_active', true),
            'default_send_time' => $request->input('default_send_time', '09:00:00'),
            'skip_weekends' => $request->boolean('skip_weekends', false),
        ]);

        // Create offsets
        foreach ($request->offsets as $offset) {
            $schedule->offsets()->create($offset);
        }

        return response()->json($schedule->load('offsets'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, ReminderSchedule $reminderSchedule)
    {
        // Check if schedule belongs to user
        if ($reminderSchedule->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        
        return response()->json($reminderSchedule->load('offsets'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReminderSchedule $reminderSchedule)
    {
        // Check if schedule belongs to user
        if ($reminderSchedule->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'default_send_time' => 'nullable|date_format:H:i:s',
            'skip_weekends' => 'boolean',
            'offsets' => 'sometimes|required|array|min:1',
            'offsets.*.day_offset' => 'required|integer',
            'offsets.*.template_type' => 'required|string|in:before_due,on_due,overdue',
            'offsets.*.send_time' => 'nullable|date_format:H:i:s',
        ]);

        // If this is set as default, unset other defaults
        if ($request->boolean('is_default')) {
            $request->user()->reminderSchedules()->where('id', '!=', $reminderSchedule->id)->update(['is_default' => false]);
        }

        $reminderSchedule->update($request->only([
            'name',
            'description',
            'is_default',
            'is_active',
            'default_send_time',
            'skip_weekends',
        ]));

        // Update offsets if provided
        if ($request->has('offsets')) {
            // Delete existing offsets and create new ones
            $reminderSchedule->offsets()->delete();
            foreach ($request->offsets as $offset) {
                $reminderSchedule->offsets()->create($offset);
            }
        }

        return response()->json($reminderSchedule->load('offsets'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, ReminderSchedule $reminderSchedule)
    {
        // Check if schedule belongs to user
        if ($reminderSchedule->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // Cannot delete default schedule
        if ($reminderSchedule->is_default) {
            return response()->json([
                'message' => 'Cannot delete the default reminder schedule'
            ], 400);
        }
        
        $reminderSchedule->delete();

        return response()->json(null, 204);
    }
}
