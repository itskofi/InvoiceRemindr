<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReminderScheduleOffset extends Model
{
    use HasFactory;
    protected $fillable = [
        'reminder_schedule_id',
        'day_offset',
        'template_type',
        'send_time',
    ];

    public function reminderSchedule(): BelongsTo
    {
        return $this->belongsTo(ReminderSchedule::class);
    }
}
