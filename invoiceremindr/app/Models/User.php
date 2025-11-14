<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'timezone',
        'language',
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',
        'smtp_from_address',
        'smtp_from_name',
        'company_name',
        'stripe_customer_id',
        'subscription_id',
        'subscription_ends_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'smtp_password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'smtp_password' => 'encrypted',
            'subscription_ends_at' => 'datetime',
        ];
    }

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function reminderSchedules(): HasMany
    {
        return $this->hasMany(ReminderSchedule::class);
    }

    public function emailTemplates(): HasMany
    {
        return $this->hasMany(EmailTemplate::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Check if user has an active subscription
     */
    public function hasActiveSubscription(): bool
    {
        if (!$this->subscription) {
            return false;
        }

        // Subscription is active if status is active/trialing
        // AND either no end date OR end date is in the future
        return $this->subscription->isActive() && 
               (!$this->subscription->ends_at || $this->subscription->ends_at->isFuture());
    }

    /**
     * Check if user is on trial
     */
    public function onTrial(): bool
    {
        return $this->subscription && $this->subscription->onTrial();
    }

    /**
     * Get invoice limit based on subscription
     */
    public function invoiceLimit(): int
    {
        if ($this->hasActiveSubscription() && $this->subscription->plan) {
            return $this->subscription->plan->invoice_limit === -1 
                ? PHP_INT_MAX 
                : $this->subscription->plan->invoice_limit;
        }

        // Free tier limit - get from database
        $freePlan = Plan::where('name', 'Free')->first();
        return $freePlan ? $freePlan->invoice_limit : 5;
    }

    /**
     * Check if user can create more invoices
     */
    public function canCreateInvoice(): bool
    {
        $limit = $this->invoiceLimit();
        
        if ($limit === PHP_INT_MAX) {
            return true;
        }

        $unpaidCount = $this->invoices()
            ->where('is_paid', false)
            ->count();

        return $unpaidCount < $limit;
    }

    /**
     * Get remaining invoice slots
     */
    public function remainingInvoiceSlots(): int
    {
        $limit = $this->invoiceLimit();
        
        if ($limit === PHP_INT_MAX) {
            return PHP_INT_MAX;
        }

        $unpaidCount = $this->invoices()
            ->where('is_paid', false)
            ->count();

        return max(0, $limit - $unpaidCount);
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new \App\Notifications\CustomVerifyEmail);
    }
}
