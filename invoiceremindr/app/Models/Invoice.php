<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'client_id',
        'reminder_schedule_id',
        'invoice_number',
        'invoice_date',
        'due_date',
        'amount',
        'currency',
        'description',
        'is_paid',
        'paid_at',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'amount' => 'decimal:2',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function reminderSchedule(): BelongsTo
    {
        return $this->belongsTo(ReminderSchedule::class);
    }

    public function remindersSent(): HasMany
    {
        return $this->hasMany(InvoiceReminderSent::class);
    }

    public function scopeOverdue($query)
    {
        return $query->where('is_paid', false)
                    ->where('due_date', '<', now());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('is_paid', false)
                    ->where('due_date', '>=', now())
                    ->where('due_date', '<=', now()->addDays(7));
    }
}
