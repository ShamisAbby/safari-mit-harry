<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmation;
use App\Mail\BookingNotification;
use App\Mail\ContactNotification;
use App\Mail\EnquiryConfirmation;
use App\Mail\EnquiryNotification;
use App\Mail\NewsletterNotification;
use App\Mail\ReviewNotification;
use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Every website form must reach info@safarimitharry.com, also when the
 * notification address in Settings points somewhere else.
 */
class TeamMailTest extends TestCase
{
    use RefreshDatabase;

    private const OFFICE = 'info@safarimitharry.com';

    private Tour $tour;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->seed();
        $this->tour = Tour::where('is_active', true)->firstOrFail();
        // A different inbox chosen in Settings must not replace the office one
        Setting::set('notification_email', 'harry@example.com');
    }

    /** Fields the anti-spam check expects from a real visitor. */
    private function human(array $data): array
    {
        return $data + ['website' => '', '_form_ts' => Crypt::encryptString((string) (time() - 30))];
    }

    private function assertTeamGot(string $mailable): void
    {
        Mail::assertSent($mailable, fn ($m) => $m->hasTo(self::OFFICE) && $m->hasTo('harry@example.com'));
    }

    public function test_booking_reaches_office_and_guest_copy_is_bcc(): void
    {
        $this->post(route('booking.store', $this->tour->slug), $this->human([
            'first_name' => 'Anna', 'last_name' => 'Müller', 'email' => 'anna@example.de',
            'phone' => '+49 170 1234567', 'travel_date' => now()->addMonth()->toDateString(),
            'adults' => 2, 'children' => 0,
        ]))->assertSessionHasNoErrors();

        $this->assertTeamGot(BookingNotification::class);
        Mail::assertSent(BookingConfirmation::class, fn ($m) => $m->hasTo('anna@example.de') && $m->hasBcc(self::OFFICE));
    }

    public function test_enquiry_reaches_office_and_guest_copy_is_bcc(): void
    {
        $this->post(route('enquiry.store', $this->tour->slug), $this->human([
            'first_name' => 'Jonas', 'last_name' => 'Weber', 'email' => 'jonas@example.de',
            'phone' => '+49 151 7654321', 'adults' => 2, 'children' => 1,
            'message' => 'Wir interessieren uns für diese Safari im Februar.',
        ]))->assertSessionHasNoErrors();

        $this->assertTeamGot(EnquiryNotification::class);
        Mail::assertSent(EnquiryConfirmation::class, fn ($m) => $m->hasTo('jonas@example.de') && $m->hasBcc(self::OFFICE));
    }

    public function test_contact_message_reaches_office(): void
    {
        $this->post(route('contact.store'), $this->human([
            'name' => 'Petra Schmidt', 'email' => 'petra@example.de', 'subject' => 'Allgemeine Frage',
            'message' => 'Wann ist die beste Reisezeit für eine Safari in Tansania?',
        ]))->assertSessionHasNoErrors();

        $this->assertTeamGot(ContactNotification::class);
    }

    public function test_review_reaches_office(): void
    {
        $this->post(route('review.store', $this->tour->id), $this->human([
            'reviewer_name' => 'Thomas Klein', 'reviewer_email' => 'thomas@example.de', 'rating' => 5,
            'content' => 'Eine wunderbare Safari, Harry war ein großartiger Guide.',
        ]))->assertSessionHasNoErrors();

        $this->assertTeamGot(ReviewNotification::class);
    }

    public function test_new_newsletter_signup_reaches_office_once(): void
    {
        $data = $this->human(['email' => 'leser@example.de']);
        $this->post(route('newsletter.store'), $data)->assertSessionHasNoErrors();
        $this->post(route('newsletter.store'), $this->human(['email' => 'leser@example.de']));

        $this->assertTeamGot(NewsletterNotification::class);
        Mail::assertSent(NewsletterNotification::class, 1);
    }

    public function test_office_is_used_when_settings_address_is_missing_or_the_same(): void
    {
        Setting::set('notification_email', '');
        Setting::set('contact_email', self::OFFICE);
        $this->assertSame([self::OFFICE], \App\Support\TeamMail::recipients());
    }
}
