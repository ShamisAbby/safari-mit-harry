@extends('layouts.frontend')
@section('nav_solid','1')   {{-- light page: keep the nav readable --}}
@section('title', 'Buchungsbestätigung | Safari Mit Harry')
@section('robots', 'noindex, follow')

@section('content')
<div style="padding-top:80px;background:#f8f6f3;min-height:100vh;display:flex;align-items:center;justify-content:center;padding-bottom:80px;">
<div style="max-width:700px;width:100%;padding:0 20px;">
    <div style="background:white;border-radius:24px;padding:60px;box-shadow:0 20px 80px rgba(0,0,0,0.1);text-align:center;">
        <!-- Success Icon -->
        <div style="width:90px;height:90px;background:rgba(31,77,58,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 30px;">
            <i class="fas fa-check" style="font-size:40px;color:var(--safari-green);"></i>
        </div>

        <div style="font-family:'Cormorant Garamond',serif;font-size:13px;letter-spacing:3px;text-transform:uppercase;color:var(--safari-gold);margin-bottom:16px;">
            Buchungsanfrage erhalten
        </div>

        <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(36px,4vw,52px);font-weight:700;color:var(--safari-dark);margin-bottom:16px;line-height:1.2;">
            Vielen Dank, <em style="color:var(--safari-green);">{{ $booking->first_name }}</em>!
        </h1>

        <p style="font-size:16px;line-height:1.8;color:#666;margin-bottom:36px;">
            Ihre Buchungsanfrage für <strong>{{ $booking->tour->title_de }}</strong> wurde erfolgreich übermittelt. Wir werden uns innerhalb von 24 Stunden bei Ihnen melden.
        </p>

        <!-- Booking Reference -->
        <div style="background:linear-gradient(135deg,var(--safari-green),var(--safari-green-light));border-radius:16px;padding:28px;margin-bottom:36px;color:white;">
            <div style="font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">Buchungsreferenz</div>
            <div style="font-family:'Cormorant Garamond',serif;font-size:36px;font-weight:700;letter-spacing:4px;">{{ $booking->booking_ref }}</div>
            <div style="font-size:13px;opacity:0.7;margin-top:8px;">Bitte notieren Sie diese Nummer</div>
        </div>

        <!-- Summary -->
        <div style="text-align:left;background:var(--safari-sand);border-radius:16px;padding:28px;margin-bottom:36px;">
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;margin-bottom:20px;">Buchungsübersicht</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-gold);margin-bottom:4px;">Tour</div>
                    <div style="font-size:15px;font-weight:600;">{{ $booking->tour->title_de }}</div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-gold);margin-bottom:4px;">Reisedatum</div>
                    <div style="font-size:15px;font-weight:600;">{{ $booking->travel_date->format('d.m.Y') }}</div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-gold);margin-bottom:4px;">Reisende</div>
                    <div style="font-size:15px;font-weight:600;">{{ $booking->adults }} Erwachsene @if($booking->children > 0), {{ $booking->children }} Kinder @endif</div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-gold);margin-bottom:4px;">Gesamtpreis</div>
                    <div style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;color:var(--safari-green);">€{{ number_format($booking->total_amount, 0) }}</div>
                </div>
            </div>
        </div>

        <!-- Next Steps -->
        <div style="text-align:left;margin-bottom:40px;">
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;margin-bottom:20px;">Nächste Schritte</h3>
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="display:flex;gap:16px;align-items:flex-start;">
                    <div style="width:36px;height:36px;background:var(--safari-gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;font-size:14px;color:var(--safari-dark);">1</div>
                    <div>
                        <div style="font-weight:700;color:var(--safari-dark);margin-bottom:4px;">Bestätigungs-E-Mail</div>
                        <div style="font-size:14px;color:#666;">Sie erhalten eine E-Mail an <strong>{{ $booking->email }}</strong> mit allen Details.</div>
                    </div>
                </div>
                <div style="display:flex;gap:16px;align-items:flex-start;">
                    <div style="width:36px;height:36px;background:var(--safari-gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;font-size:14px;color:var(--safari-dark);">2</div>
                    <div>
                        <div style="font-weight:700;color:var(--safari-dark);margin-bottom:4px;">Persönliche Beratung</div>
                        <div style="font-size:14px;color:#666;">Unser Team wird sich innerhalb von 24 Stunden mit Ihnen in Verbindung setzen.</div>
                    </div>
                </div>
                <div style="display:flex;gap:16px;align-items:flex-start;">
                    <div style="width:36px;height:36px;background:var(--safari-gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;font-size:14px;color:var(--safari-dark);">3</div>
                    <div>
                        <div style="font-weight:700;color:var(--safari-dark);margin-bottom:4px;">Safari starten!</div>
                        <div style="font-size:14px;color:#666;">Nach Bestätigung können Sie sich auf Ihr unvergessliches Abenteuer freuen!</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('home') }}" class="btn-safari btn-green">
                <i class="fas fa-home"></i> Zur Startseite
            </a>
            <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}?text=Hallo! Meine Buchungsreferenz ist: {{ $booking->booking_ref }}" class="btn-safari" target="_blank">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
        </div>
    </div>
</div>
</div>
@endsection
