<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactMessage $contactMessage) {}

    public function build()
    {
        return $this->subject('Neue Kontaktanfrage: ' . $this->contactMessage->subject)
            // Replying in the mail client goes straight to the visitor.
            ->replyTo($this->contactMessage->email, $this->contactMessage->name)
            ->view('emails.contact-notification');
    }
}
