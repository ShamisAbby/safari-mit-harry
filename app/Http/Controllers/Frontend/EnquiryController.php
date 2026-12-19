<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\EnquiryConfirmation;
use App\Mail\EnquiryNotification;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    public function create(string $slug)
    {
        $tour = Tour::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('frontend.enquiry', compact('tour'));
    }

    public function store(Request $request, string $slug)
    {
        $tour = Tour::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $validated = $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => 'required|email|max:255',
            'phone'       => 'required|string|max:30',
            'nationality' => 'nullable|string|max:100',
            'travel_date' => 'nullable|date|after:today',
            'adults'      => 'required|integer|min:1|max:50',
            'children'    => 'required|integer|min:0|max:50',
            'message'     => 'nullable|string|max:2000',
        ]);

        $enquiry = Enquiry::create(array_merge($validated, ['tour_id' => $tour->id]));

        // Settings address + always info@safarimitharry.com
        $notifyTo = \App\Support\TeamMail::recipients();

        try {
            // Team alert first: a typo in the guest's address must not stop it
            Mail::to($notifyTo)->send(new EnquiryNotification($enquiry));
            Mail::to($enquiry->email)->bcc(\App\Support\TeamMail::OFFICE)->send(new EnquiryConfirmation($enquiry));
        } catch (\Exception $e) {
            \Log::error('Enquiry mail failed for '.$enquiry->enquiry_ref.': '.$e->getMessage());
        }

        return redirect()->route('enquiry.confirmation', $enquiry->enquiry_ref);
    }

    public function confirmation(string $ref)
    {
        $enquiry = Enquiry::where('enquiry_ref', $ref)->with('tour')->firstOrFail();

        return view('frontend.enquiry-confirmation', compact('enquiry'));
    }
}
