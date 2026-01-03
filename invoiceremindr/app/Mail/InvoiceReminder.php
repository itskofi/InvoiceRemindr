<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceReminder extends Mailable
{
    use Queueable, SerializesModels;

    public $subject;
    public $body;
    public $replyToAddress;
    public $replyToName;

    /**
     * Create a new message instance.
     *
     * @param string $subject Email subject
     * @param string $body Email body content
     * @param string|null $replyToAddress Reply-To email address (user's email)
     * @param string|null $replyToName Reply-To name (user's name)
     */
    public function __construct(string $subject, string $body, ?string $replyToAddress = null, ?string $replyToName = null)
    {
        $this->subject = $subject;
        $this->body = $body;
        $this->replyToAddress = $replyToAddress;
        $this->replyToName = $replyToName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $envelope = new Envelope(
            subject: $this->subject,
        );

        // Set Reply-To header if provided
        // This allows replies to go to the user's email instead of the platform email
        if ($this->replyToAddress) {
            $envelope->replyTo([
                new Address($this->replyToAddress, $this->replyToName ?? '')
            ]);
        }

        return $envelope;
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            htmlString: nl2br(e($this->body)),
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
