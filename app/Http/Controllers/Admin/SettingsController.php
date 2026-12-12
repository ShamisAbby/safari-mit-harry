<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        $groups = Setting::select('group')->distinct()->pluck('group');

        return view('admin.settings.index', compact('settings', 'groups'));
    }

    public function update(Request $request)
    {
        foreach ($request->settings ?? [] as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'Settings saved successfully!');
    }

    public function newsletter()
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(20);
        $stats = [
            'total' => NewsletterSubscriber::count(),
            'active' => NewsletterSubscriber::where('is_active', true)->count(),
        ];

        return view('admin.newsletter.index', compact('subscribers', 'stats'));
    }

    public function exportNewsletter(): StreamedResponse
    {
        $subscribers = NewsletterSubscriber::where('is_active', true)->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="newsletter-subscribers.csv"',
        ];

        $callback = function () use ($subscribers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Email', 'Confirmed At']);
            foreach ($subscribers as $s) {
                fputcsv($file, [$s->name, $s->email, $s->confirmed_at]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function messages()
    {
        $messages = ContactMessage::latest()->paginate(20);
        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    public function showMessage(ContactMessage $message)
    {
        $message->update(['is_read' => true]);
        return view('admin.messages.show', compact('message'));
    }

    public function markRead(ContactMessage $message)
    {
        $message->update(['is_read' => !$message->is_read]);
        return back()->with('success', 'Updated!');
    }

    public function destroyMessage(ContactMessage $message)
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message deleted.');
    }

    /**
     * Delete a hand-picked set of messages. Used by the checkbox selection
     * on the inbox, which is the practical way to clear a spam wave.
     */
    public function bulkDestroyMessages(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        $deleted = ContactMessage::whereIn('id', $data['ids'])->delete();

        return back()->with('success', $deleted.' message(s) deleted.');
    }
}
