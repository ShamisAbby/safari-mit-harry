<?php

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public NewsletterSubscriber $subscriber) {}

    public function build()
    {
        return $this->subject('Neue Newsletter-Anmeldung: '.$this->subscriber->email)
            ->replyTo($this->subscriber->email, $this->subscriber->name ?: null)
            ->view('emails.newsletter-notification');
    }
}
