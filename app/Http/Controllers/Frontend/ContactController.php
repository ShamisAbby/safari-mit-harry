<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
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
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:3000',
        ]);

        $message = ContactMessage::create($validated);

        // Previously the message was only stored in the database  nobody was
        // notified, so a contact request could sit unread indefinitely.
        $notifyTo = Setting::get('notification_email')
            ?: (Setting::get('contact_email') ?: config('app.admin_email'));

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

        NewsletterSubscriber::updateOrCreate(
            ['email' => $request->email],
            ['name' => $request->name, 'is_active' => true, 'confirmed_at' => now()]
        );

        return back()->with('newsletter_success', 'Vielen Dank! Sie haben sich erfolgreich für unseren Newsletter angemeldet.');
    }
}
