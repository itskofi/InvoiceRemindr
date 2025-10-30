<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessStripeWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $eventType,
        public array $eventData
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // This job can be used for async webhook processing if needed
        // Currently, webhooks are handled synchronously in WebhookController
        // But this provides flexibility for future async processing
        
        Log::info('Processing Stripe webhook', [
            'type' => $this->eventType,
            'data' => $this->eventData,
        ]);
    }
}


