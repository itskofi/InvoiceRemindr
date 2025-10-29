<?php

namespace App\Listeners;

use App\Mail\RegistrationConfirmation;
use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Verified $event): void
    {
        // Send welcome email after successful email verification
        // Only send once - Laravel's event system should only fire this once per verification
        Mail::to($event->user->email)->send(new RegistrationConfirmation($event->user));
    }
}

