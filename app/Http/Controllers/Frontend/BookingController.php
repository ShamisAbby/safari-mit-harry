<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Setting;
use App\Models\Tour;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function create(string $slug)
    {
        $tour = Tour::where('slug', $slug)
            ->where('is_active', true)
            ->with('accommodations', 'galleries')
            ->firstOrFail();

        return view('frontend.booking', compact('tour'));
    }

    public function store(Request $request, string $slug)
    {
        $tour = Tour::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'nationality' => 'nullable|string|max:100',
            'passport_number' => 'nullable|string|max:50',
            'travel_date' => 'required|date|after:today',
            'adults' => 'required|integer|min:1|max:50',
            'children' => 'required|integer|min:0|max:50',
            'accommodation_id' => 'nullable|exists:tour_accommodations,id',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        $adults = (int) $validated['adults'];
        $children = (int) $validated['children'];
        $adultPrice = $tour->adult_price;
        $childPrice = $tour->child_price;

        $accommodationPrice = 0;
        if (!empty($validated['accommodation_id'])) {
            $accommodation = $tour->accommodations()->find($validated['accommodation_id']);
            if ($accommodation) {
                $accommodationPrice = $accommodation->price_per_person * ($adults + $children);
            }
        }

        $totalAmount = ($adultPrice * $adults) + ($childPrice * $children) + $accommodationPrice;

        $booking = Booking::create(array_merge($validated, [
            'tour_id' => $tour->id,
            'adult_price' => $adultPrice,
            'child_price' => $childPrice,
            'accommodation_price' => $accommodationPrice,
            'total_amount' => $totalAmount,
            'currency' => Setting::get('currency', 'USD'),
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]));

        // Guest confirmation + internal notification.
        // `notification_email` is dedicated to internal alerts so that changing the
        // public contact address can never silently reroute booking notifications.
        // Settings address + always info@safarimitharry.com
        $notifyTo = \App\Support\TeamMail::recipients();

        try {
            // Team alert first: a typo in the guest's address must not stop it
            Mail::to($notifyTo)->send(new \App\Mail\BookingNotification($booking));
            Mail::to($booking->email)->bcc(\App\Support\TeamMail::OFFICE)->send(new \App\Mail\BookingConfirmation($booking));
        } catch (\Exception $e) {
            // Never block the booking because mail failed  but do record why,
            // otherwise a misconfigured mailer fails completely silently.
            \Log::error('Booking mail failed for '.$booking->booking_ref.': '.$e->getMessage());
        }

        return redirect()->route('booking.confirmation', $booking->booking_ref);
    }

    public function confirmation(string $ref)
    {
        $booking = Booking::where('booking_ref', $ref)->with('tour')->firstOrFail();

        return view('frontend.booking-confirmation', compact('booking'));
    }
}
