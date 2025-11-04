<?php

namespace App\Mail;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionActivated extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public User $user,
        public Subscription $subscription
    ) {
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your ' . $this->subscription->plan->name . ' Subscription is Active! 🎉',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.subscription-activated',
            with: [
                'userName' => $this->user->name,
                'planName' => $this->subscription->plan->name,
                'planPrice' => $this->subscription->plan->display_price,
                'planFeatures' => $this->subscription->plan->features ?? [],
                'invoiceLimit' => $this->subscription->plan->invoice_limit,
                'billingInterval' => $this->subscription->plan->interval,
                'subscriptionDate' => $this->subscription->created_at->format('F j, Y'),
                'nextBillingDate' => $this->subscription->current_period_end?->format('F j, Y'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
