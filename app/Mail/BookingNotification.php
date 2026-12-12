<?php

namespace App\Mail;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking) {}

    public function build()
    {
        $pdf = Pdf::loadView('emails.receipt-booking', ['booking' => $this->booking])
            ->setPaper('a4', 'portrait');

        return $this->subject('New Booking: ' . $this->booking->booking_ref)
            ->view('emails.booking-notification')
            ->attachData($pdf->output(), 'Booking-Receipt-' . $this->booking->booking_ref . '.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}
