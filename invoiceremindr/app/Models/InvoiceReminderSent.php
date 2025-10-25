<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceReminderSent extends Model
{
    use HasFactory;
    
    protected $table = 'invoice_reminders_sent';
    
    protected $fillable = [
        'invoice_id',
        'day_offset',
        'template_type',
        'sent_at',
        'email_to',
        'subject',
        'body',
        'status',
        'error_message',
        'is_manual',
        'reminder_description',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'is_manual' => 'boolean',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
