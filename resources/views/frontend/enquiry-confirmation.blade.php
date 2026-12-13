@extends('layouts.frontend')
@section('nav_solid','1')   {{-- light page: keep the nav readable --}}
@section('title', 'Anfrage eingegangen | Safari Mit Harry')
@section('robots', 'noindex, follow')

@section('content')
<section style="min-height:70vh;display:flex;align-items:center;justify-content:center;background:var(--safari-sand);padding:80px 20px;">
    <div style="max-width:640px;width:100%;text-align:center;" data-aos="fade-up">

        <!-- Success Icon -->
        <div style="width:90px;height:90px;background:rgba(31,77,58,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 28px;">
            <i class="fas fa-envelope-open-text" style="font-size:38px;color:var(--safari-green);"></i>
        </div>

        <div class="section-badge" style="display:block;text-align:center;padding-left:0;margin-bottom:12px;">Anfrage eingegangen</div>
        <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(32px,4vw,52px);font-weight:700;color:var(--safari-dark);margin-bottom:16px;line-height:1.1;">
            Vielen Dank, <em style="color:var(--safari-green);">{{ $enquiry->first_name }}!</em>
        </h1>
        <p style="font-size:16px;color:#666;line-height:1.7;margin-bottom:32px;">
            Ihre Anfrage für <strong>{{ $enquiry->tour->title_de }}</strong> ist bei uns eingegangen. Wir melden uns innerhalb von <strong>24 Stunden</strong> mit einem persönlichen Angebot.
        </p>

        <!-- Reference Box -->
        <div style="background:var(--safari-green);border-radius:16px;padding:24px 32px;margin-bottom:32px;">
            <div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.7);margin-bottom:8px;">Ihre Anfrage-Referenz</div>
            <div style="font-family:'Cormorant Garamond',serif;font-size:36px;font-weight:700;color:var(--safari-gold);letter-spacing:3px;">{{ $enquiry->enquiry_ref }}</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.6);margin-top:6px;">Bitte bewahren Sie diese Nummer auf</div>
        </div>

        <!-- Summary -->
        <div style="background:white;border-radius:16px;padding:28px;margin-bottom:32px;text-align:left;box-shadow:0 4px 20px rgba(0,0,0,0.06);">
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;margin-bottom:16px;color:var(--safari-dark);">Zusammenfassung Ihrer Anfrage</h3>
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid #f0ece3;">
                    <span style="font-size:13px;color:#888;">Tour</span>
                    <span style="font-size:14px;font-weight:600;color:var(--safari-dark);">{{ $enquiry->tour->title_de }}</span>
                </div>
                @if($enquiry->travel_date)
                <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid #f0ece3;">
                    <span style="font-size:13px;color:#888;">Reisedatum</span>
                    <span style="font-size:14px;font-weight:600;">{{ $enquiry->travel_date->format('d.m.Y') }}</span>
                </div>
                @endif
                <div style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid #f0ece3;">
                    <span style="font-size:13px;color:#888;">Reisende</span>
                    <span style="font-size:14px;font-weight:600;">{{ $enquiry->adults }} Erwachsene{{ $enquiry->children > 0 ? ', ' . $enquiry->children . ' Kinder' : '' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#888;">Status</span>
                    <span style="font-size:13px;font-weight:700;background:rgba(212,160,23,0.15);color:#92400e;padding:4px 12px;border-radius:20px;">Neu eingegangen</span>
                </div>
            </div>
        </div>

        <!-- Next Steps -->
        <div style="background:white;border-radius:16px;padding:28px;margin-bottom:32px;text-align:left;box-shadow:0 4px 20px rgba(0,0,0,0.06);">
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;margin-bottom:16px;color:var(--safari-dark);">Was passiert als nächstes?</h3>
            <div style="display:flex;flex-direction:column;gap:16px;">
                @foreach([
                    ['icon' => 'envelope', 'text' => 'Sie erhalten sofort eine Bestätigungs-E-Mail mit Ihrer Referenznummer.'],
                    ['icon' => 'user-tie', 'text' => 'Unser Team prüft Ihre Anfrage und erstellt ein maßgeschneidertes Angebot.'],
                    ['icon' => 'comments', 'text' => 'Wir melden uns innerhalb von 24 Stunden per E-Mail oder Telefon.'],
                ] as $step)
                <div style="display:flex;align-items:flex-start;gap:14px;">
                    <div style="width:40px;height:40px;background:rgba(212,160,23,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-{{ $step['icon'] }}" style="color:var(--safari-gold);font-size:15px;"></i>
                    </div>
                    <p style="font-size:14px;color:#555;line-height:1.6;margin:8px 0 0;">{{ $step['text'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('home') }}" class="btn-safari-outline" style="text-decoration:none;">
                <i class="fas fa-home"></i> Zur Startseite
            </a>
            <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}"
               target="_blank" class="btn-safari" style="background:#25D366;border-color:#25D366;text-decoration:none;">
                <i class="fab fa-whatsapp"></i> WhatsApp öffnen
            </a>
        </div>
    </div>
</section>
@endsection
