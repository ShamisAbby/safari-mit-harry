<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /** Must match the <option>s of the subject select in frontend/contact.blade.php. */
    public const SUBJECTS = ['Safari-Anfrage', 'Sansibar-Tour', 'Preisanfrage', 'Buchungsänderung', 'Allgemeine Frage'];

    public function index()
    {
        return view('frontend.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'subject' => ['required', 'string', \Illuminate\Validation\Rule::in(self::SUBJECTS)],
            'message' => 'required|string|max:3000',
        ]);

        // Same sender + same text within 24 hours: treat as a resend, store once.
        $duplicate = ContactMessage::where('email', $validated['email'])
            ->where('message', $validated['message'])
            ->where('created_at', '>=', now()->subDay())
            ->exists();
        if ($duplicate) {
            return back()->with('success', 'Ihre Nachricht wurde erfolgreich gesendet! Wir melden uns bald bei Ihnen.');
        }

        $message = ContactMessage::create($validated);

        // Previously the message was only stored in the database  nobody was
        // notified, so a contact request could sit unread indefinitely.
        // Settings address + always info@safarimitharry.com
        $notifyTo = \App\Support\TeamMail::recipients();

        try {
            \Mail::to($notifyTo)->send(new \App\Mail\ContactNotification($message));
        } catch (\Exception $e) {
            \Log::error('Contact mail failed for message #'.$message->id.': '.$e->getMessage());
        }

        return back()->with('success', 'Ihre Nachricht wurde erfolgreich gesendet! Wir melden uns bald bei Ihnen.');
    }

    public function newsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:150',
        ]);

        $subscriber = NewsletterSubscriber::updateOrCreate(
            ['email' => $request->email],
            ['name' => $request->name, 'is_active' => true, 'confirmed_at' => now()]
        );

        // Only new sign-ups are announced, not someone signing up twice
        if ($subscriber->wasRecentlyCreated) {
            try {
                \Mail::to(\App\Support\TeamMail::recipients())->send(new \App\Mail\NewsletterNotification($subscriber));
            } catch (\Exception $e) {
                \Log::error('Newsletter mail failed for '.$subscriber->email.': '.$e->getMessage());
            }
        }

        return back()->with('newsletter_success', 'Vielen Dank! Sie haben sich erfolgreich für unseren Newsletter angemeldet.');
    }
}
