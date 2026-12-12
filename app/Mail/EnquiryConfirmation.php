<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnquiryConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Enquiry $enquiry) {}

    public function build()
    {
        return $this->subject('Anfrage bestätigt – ' . $this->enquiry->enquiry_ref . ' | Safari Mit Harry')
            ->view('emails.enquiry-confirmation');
    }
}
