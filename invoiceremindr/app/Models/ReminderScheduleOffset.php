<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReminderScheduleOffset extends Model
{
    protected $fillable = [
        'reminder_schedule_id',
        'day_offset',
        'template_type',
    ];

    public function reminderSchedule(): BelongsTo
    {
        return $this->belongsTo(ReminderSchedule::class);
    }
}
