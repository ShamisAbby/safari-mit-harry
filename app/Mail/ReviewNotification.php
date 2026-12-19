<?php

namespace App\Mail;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReviewNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Review $review) {}

    public function build()
    {
        return $this->subject('Neue Bewertung ('.$this->review->rating.'/5) wartet auf Freigabe')
            ->replyTo($this->review->reviewer_email, $this->review->reviewer_name)
            ->view('emails.review-notification');
    }
}
