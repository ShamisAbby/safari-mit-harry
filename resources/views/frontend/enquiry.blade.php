@extends('layouts.frontend')
@section('title', 'Reiseanfrage – ' . $tour->title_de . ' | Safari Mit Harry')
@section('robots', 'noindex, follow')
@section('meta_description', 'Senden Sie uns Ihre unverbindliche Anfrage für ' . $tour->title_de . '. Wir melden uns innerhalb von 24 Stunden.')

@push('head')
<style>
.enquiry-hero {
    height: 40vh;
    min-height: 300px;
    position: relative;
    display: flex;
    align-items: flex-end;
}
.enquiry-layout {
    max-width: 1100px;
    margin: 0 auto;
    padding: 60px 30px;
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 40px;
    align-items: start;
}
.enquiry-form-card {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.08);
}
.form-section-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px;
    font-weight: 700;
    color: var(--safari-dark);
    margin: 28px 0 16px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--safari-sand);
    display: flex;
    align-items: center;
    gap: 10px;
}
.form-section-title:first-child { margin-top: 0; }
.form-section-title i { color: var(--safari-gold); font-size: 18px; }
.enq-field { margin-bottom: 18px; }
.enq-field label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #555;
    margin-bottom: 7px;
}
.enq-field input,
.enq-field select,
.enq-field textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid #e5e0d8;
    border-radius: 10px;
    font-size: 15px;
    font-family: 'Montserrat', sans-serif;
    color: var(--safari-dark);
    background: #fafaf8;
    transition: border-color 0.2s, box-shadow 0.2s;
    box-sizing: border-box;
}
.enq-field input:focus,
.enq-field select:focus,
.enq-field textarea:focus {
    outline: none;
    border-color: var(--safari-gold);
    box-shadow: 0 0 0 3px rgba(212,160,23,0.12);
    background: white;
}
.enq-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.enquiry-sidebar-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 30px rgba(0,0,0,0.08);
    position: sticky;
    top: 100px;
}
.enquiry-sidebar-header {
    background: linear-gradient(135deg, var(--safari-green), #2D6B52);
    padding: 28px;
    color: white;
}
.enquiry-sidebar-body { padding: 24px; }
@media (max-width: 860px) {
    .enquiry-layout { grid-template-columns: 1fr; }
    .enquiry-sidebar-card { position: static; }
    .enq-grid-2 { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<!-- Hero -->
<section class="enquiry-hero">
    <div style="position:absolute;inset:0;background-image:url('{{ $tour->featured_image_url }}');background-size:cover;background-position:center;"></div>
    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.80) 40%,rgba(0,0,0,0.2));"></div>
    <div style="position:relative;z-index:10;max-width:1100px;margin:0 auto;padding:0 30px 40px;width:100%;">
        <div style="display:flex;gap:8px;align-items:center;font-size:13px;color:rgba(255,255,255,0.7);margin-bottom:12px;">
            <a href="{{ route('home') }}" style="color:rgba(255,255,255,0.7);text-decoration:none;">Home</a>
            <i class="fas fa-chevron-right" style="font-size:10px;"></i>
            <a href="{{ route('tour.show', $tour->slug) }}" style="color:rgba(255,255,255,0.7);text-decoration:none;">{{ $tour->title_de }}</a>
            <i class="fas fa-chevron-right" style="font-size:10px;"></i>
            <span style="color:var(--safari-gold);">Anfrage</span>
        </div>
        <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(28px,4vw,48px);font-weight:700;color:white;margin:0;">
            Unverbindliche <em style="color:var(--safari-gold);">Anfrage</em> senden
        </h1>
        <p style="color:rgba(255,255,255,0.8);margin-top:8px;font-size:15px;">{{ $tour->title_de }}</p>
    </div>
</section>

<div style="background:var(--safari-sand);padding-bottom:80px;">
    <div class="enquiry-layout">

        <!-- Form -->
        <div class="enquiry-form-card" data-aos="fade-up">
            <p style="font-size:15px;color:#666;line-height:1.7;margin-bottom:24px;padding-bottom:24px;border-bottom:2px solid var(--safari-sand);">
                Füllen Sie das Formular aus und wir erstellen Ihnen ein individuelles Angebot. <strong style="color:var(--safari-green);">Kein Risiko, keine Verpflichtung.</strong> Wir melden uns innerhalb von 24 Stunden.
            </p>

            @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fca5a5;border-radius:10px;padding:16px 20px;margin-bottom:24px;">
                <ul style="margin:0;padding-left:20px;color:#dc2626;font-size:14px;">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('enquiry.store', $tour->slug) }}" method="POST">
                @csrf
                    @include('partials.antispam')

                <div class="form-section-title"><i class="fas fa-user"></i> Ihre Kontaktdaten</div>
                <div class="enq-grid-2">
                    <div class="enq-field">
                        <label>Vorname *</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="z.B. Maria">
                    </div>
                    <div class="enq-field">
                        <label>Nachname *</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="z.B. Müller">
                    </div>
                </div>
                <div class="enq-grid-2">
                    <div class="enq-field">
                        <label>E-Mail-Adresse *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="ihre@email.de">
                    </div>
                    <div class="enq-field">
                        <label>Telefon / WhatsApp *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="+49 123 456789">
                    </div>
                </div>
                <div class="enq-field">
                    <label>Nationalität</label>
                    <input type="text" name="nationality" value="{{ old('nationality') }}" placeholder="z.B. Deutsch">
                </div>

                <div class="form-section-title"><i class="fas fa-calendar-alt"></i> Reiseinformationen</div>
                <div class="enq-grid-2">
                    <div class="enq-field">
                        <label>Gewünschtes Reisedatum</label>
                        <input type="date" name="travel_date" value="{{ old('travel_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    </div>
                    <div></div>
                </div>
                <div class="enq-grid-2">
                    <div class="enq-field">
                        <label>Erwachsene *</label>
                        <select name="adults" required>
                            @for($i = 1; $i <= 20; $i++)
                            <option value="{{ $i }}" {{ old('adults', 2) == $i ? 'selected' : '' }}>{{ $i }} Erwachsene{{ $i == 1 ? 'r' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="enq-field">
                        <label>Kinder (unter 12)</label>
                        <select name="children">
                            @for($i = 0; $i <= 10; $i++)
                            <option value="{{ $i }}" {{ old('children', 0) == $i ? 'selected' : '' }}>{{ $i }} {{ $i == 1 ? 'Kind' : 'Kinder' }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="form-section-title"><i class="fas fa-comment-alt"></i> Ihre Nachricht</div>
                <div class="enq-field">
                    <label>Wünsche, Fragen oder besondere Anforderungen</label>
                    <textarea name="message" rows="5" placeholder="Teilen Sie uns Ihre Wünsche mit – z.B. Unterkunftspräferenzen, besondere Anlässe, Diät-Anforderungen…">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn-safari" style="width:100%;justify-content:center;font-size:16px;padding:16px;">
                    <i class="fas fa-paper-plane"></i> Anfrage absenden
                </button>
                <p style="font-size:12px;color:#999;text-align:center;margin-top:12px;">
                    <i class="fas fa-lock" style="margin-right:4px;"></i> Ihre Daten werden sicher übertragen und nicht an Dritte weitergegeben.
                </p>
            </form>
        </div>

        <!-- Sidebar -->
        <div>
            <div class="enquiry-sidebar-card" data-aos="fade-left">
                <div class="enquiry-sidebar-header">
                    <div style="font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">Ihre Anfrage für</div>
                    <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;line-height:1.2;">{{ $tour->title_de }}</div>
                    @if($tour->duration_de)
                    <div style="margin-top:10px;font-size:13px;opacity:0.85;"><i class="fas fa-clock" style="margin-right:6px;"></i>{{ $tour->duration_de }}</div>
                    @endif
                    @if($tour->location_de)
                    <div style="margin-top:4px;font-size:13px;opacity:0.85;"><i class="fas fa-map-marker-alt" style="margin-right:6px;"></i>{{ $tour->location_de }}</div>
                    @endif
                </div>
                <div class="enquiry-sidebar-body">
                    <div style="background:rgba(212,160,23,0.1);border:1px solid rgba(212,160,23,0.3);border-radius:12px;padding:16px;margin-bottom:20px;text-align:center;">
                        <i class="fas fa-tag" style="color:var(--safari-gold);font-size:20px;margin-bottom:8px;display:block;"></i>
                        <div style="font-size:13px;color:#666;line-height:1.5;">Preis auf Anfrage – wir erstellen Ihnen ein maßgeschneidertes Angebot.</div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:12px;">
                        <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:#555;">
                            <i class="fas fa-check-circle" style="color:var(--safari-green);width:18px;"></i>
                            Persönliche Beratung auf Deutsch
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:#555;">
                            <i class="fas fa-check-circle" style="color:var(--safari-green);width:18px;"></i>
                            Individuelle Preisgestaltung
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:#555;">
                            <i class="fas fa-check-circle" style="color:var(--safari-green);width:18px;"></i>
                            Antwort innerhalb von 24 Stunden
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:#555;">
                            <i class="fas fa-check-circle" style="color:var(--safari-green);width:18px;"></i>
                            Unverbindlich & kostenlos
                        </div>
                    </div>
                    <div style="margin-top:20px;padding-top:20px;border-top:1px solid #f0ece3;">
                        <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}?text={{ urlencode('Hallo! Ich interessiere mich für folgendes Paket:' . "\n\n" . $tour->title_de . "\n" . route('tour.show', $tour->slug)) }}"
                           target="_blank"
                           style="display:flex;align-items:center;justify-content:center;gap:10px;background:#25D366;color:white;text-decoration:none;padding:12px;border-radius:10px;font-weight:700;font-size:14px;">
                            <i class="fab fa-whatsapp" style="font-size:20px;"></i> Direkt per WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
