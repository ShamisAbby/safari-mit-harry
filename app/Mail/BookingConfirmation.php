<?php

namespace App\Mail;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking) {}

    public function build()
    {
        $pdf = Pdf::loadView('emails.receipt-booking', ['booking' => $this->booking])
            ->setPaper('a4', 'portrait');

        return $this->subject('Buchungsbestätigung – ' . $this->booking->booking_ref . ' | Safari Mit Harry')
            ->view('emails.booking-confirmation')
            ->attachData($pdf->output(), 'Buchungsbeleg-' . $this->booking->booking_ref . '.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}
