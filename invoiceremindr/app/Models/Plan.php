<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'stripe_price_id',
        'stripe_product_id',
        'amount',
        'currency',
        'interval',
        'invoice_limit',
        'features',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'invoice_limit' => 'integer',
            'features' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Check if this is the free plan
     */
    public function isFree(): bool
    {
        return $this->amount == 0;
    }

    /**
     * Get display price
     */
    public function getDisplayPriceAttribute(): string
    {
        if ($this->isFree()) {
            return 'Free';
        }

        $symbol = $this->currency === 'USD' ? '$' : ($this->currency === 'EUR' ? '€' : $this->currency . ' ');
        $interval = $this->interval === 'monthly' ? '/month' : '/year';
        
        return $symbol . number_format($this->amount, 2) . $interval;
    }
}


