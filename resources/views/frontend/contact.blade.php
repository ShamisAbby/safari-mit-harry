@extends('layouts.frontend')

@section('title', 'Kontakt | Safari Mit Harry')
@section('meta_description', 'Kontaktieren Sie Safari Mit Harry für Ihre Traumreise nach Tansania und Sansibar. Wir beraten Sie gerne auf Deutsch.')

@push('head')
<style>
@media (max-width: 900px) {
    .contact-main-grid { grid-template-columns: 1fr !important; gap: 40px !important; }
}
@media (max-width: 640px) {
    .contact-form-box { padding: 24px !important; border-radius: 16px !important; }
    .contact-form-grid { grid-template-columns: 1fr !important; }
    .contact-section { padding: 60px 0 !important; }
    .contact-main-grid { padding: 0 16px !important; }
}
</style>
@endpush

@section('content')

<!-- Page Hero -->
{{-- Uses an own photo. The previous stock image showed a safari vehicle with a
     readable licence plate, so it was replaced. --}}
<section style="height:50vh;min-height:400px;position:relative;display:flex;align-items:center;justify-content:center;background-image:url('{{ asset('storage/tours/gallery/ngorongoro-02.jpeg') }}');background-size:cover;background-position:center;">
    <div style="position:absolute;inset:0;background:rgba(26,26,26,0.65);"></div>
    <div style="position:relative;z-index:1;text-align:center;padding:0 20px;">
        <div class="section-badge" style="color:rgba(255,255,255,0.7);display:block;text-align:center;padding-left:0;">Kontakt</div>
        <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(40px,6vw,72px);font-weight:700;color:white;margin-top:10px;">
            Sprechen Sie mit <em style="color:var(--safari-gold);">uns</em>
        </h1>
        <p style="color:rgba(255,255,255,0.75);font-size:17px;margin-top:16px;">Wir planen Ihren Traumurlaub – persönlich und auf Deutsch</p>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section" style="padding:100px 0;background:var(--safari-sand);">
    <div class="contact-main-grid" style="max-width:1300px;margin:0 auto;padding:0 30px;display:grid;grid-template-columns:1fr 1.5fr;gap:60px;align-items:start;">

        <!-- Left Info -->
        <div data-aos="fade-right">
            <div class="section-badge">Direkt kontaktieren</div>
            <h2 class="section-title" style="font-size:42px;">
                Ihr Weg zu uns
            </h2>
            <p style="font-size:15px;line-height:1.8;color:#666;margin-bottom:40px;">
                Haben Sie Fragen zu unseren Safari-Paketen oder möchten Sie ein individuelles Angebot erhalten? Wir sind für Sie da!
            </p>

            <!-- Contact Methods -->
            <div style="display:flex;flex-direction:column;gap:20px;">
                <div style="background:white;border-radius:16px;padding:24px;display:flex;align-items:center;gap:20px;box-shadow:0 5px 20px rgba(0,0,0,0.05);transition:all 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''">
                    <div style="width:56px;height:56px;background:rgba(31,77,58,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-phone" style="color:var(--safari-green);font-size:22px;"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-gold);margin-bottom:4px;">Telefon</div>
                        <a href="tel:{{ \App\Models\Setting::get('contact_phone') }}" style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--safari-dark);text-decoration:none;">
                            {{ \App\Models\Setting::get('contact_phone', '+255 700 000 000') }}
                        </a>
                    </div>
                </div>

                <div style="background:white;border-radius:16px;padding:24px;display:flex;align-items:center;gap:20px;box-shadow:0 5px 20px rgba(0,0,0,0.05);transition:all 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''">
                    <div style="width:56px;height:56px;background:rgba(37,211,102,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fab fa-whatsapp" style="color:#25D366;font-size:26px;"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-gold);margin-bottom:4px;">WhatsApp</div>
                        <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}" target="_blank" style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--safari-dark);text-decoration:none;">
                            Direkt schreiben
                        </a>
                    </div>
                </div>

                <div style="background:white;border-radius:16px;padding:24px;display:flex;align-items:center;gap:20px;box-shadow:0 5px 20px rgba(0,0,0,0.05);transition:all 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''">
                    <div style="width:56px;height:56px;background:rgba(212,160,23,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-envelope" style="color:var(--safari-gold);font-size:22px;"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-gold);margin-bottom:4px;">E-Mail</div>
                        <a href="mailto:{{ \App\Models\Setting::get('contact_email') }}" style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;color:var(--safari-dark);text-decoration:none;">
                            {{ \App\Models\Setting::get('contact_email', 'info@safari-mit-harry.de') }}
                        </a>
                    </div>
                </div>

                <div style="background:white;border-radius:16px;padding:24px;display:flex;align-items:center;gap:20px;box-shadow:0 5px 20px rgba(0,0,0,0.05);">
                    <div style="width:56px;height:56px;background:rgba(31,77,58,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-map-marker-alt" style="color:var(--safari-green);font-size:22px;"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-gold);margin-bottom:4px;">Büro</div>
                        <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;color:var(--safari-dark);">
                            {{ \App\Models\Setting::get('contact_address', 'Arusha, Tansania') }}
                        </div>
                    </div>
                </div>
            </div>

            {{--
                Social links.
                Each icon renders only when a real URL is stored in settings, and
                shows the profile name next to it so a visitor can see where the
                link goes before clicking. The whole block disappears when no
                profile is configured — an empty "Folgen Sie uns" heading with no
                links under it looks broken and invites placeholder URLs.
                Enter the official profiles under Admin → Settings.
            --}}
            @php
                $socials = collect([
                    ['key' => 'facebook_url',  'icon' => 'fab fa-facebook-f', 'label' => 'Facebook'],
                    ['key' => 'instagram_url', 'icon' => 'fab fa-instagram',  'label' => 'Instagram'],
                    ['key' => 'tiktok_url',    'icon' => 'fab fa-tiktok',     'label' => 'TikTok'],
                    ['key' => 'youtube_url',   'icon' => 'fab fa-youtube',    'label' => 'YouTube'],
                ])->map(fn ($s) => $s + ['url' => trim((string) \App\Models\Setting::get($s['key'], ''))])
                  ->filter(fn ($s) => $s['url'] !== '');
            @endphp
            @if($socials->isNotEmpty())
            <div style="margin-top:40px;">
                <p style="font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#888;margin-bottom:16px;">Folgen Sie uns</p>
                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    @foreach($socials as $s)
                    <a href="{{ $s['url'] }}" target="_blank" rel="noopener"
                       title="Safari Mit Harry auf {{ $s['label'] }}"
                       aria-label="Safari Mit Harry auf {{ $s['label'] }}"
                       style="display:inline-flex;align-items:center;gap:9px;background:var(--safari-sand);color:var(--safari-dark);border:none;text-decoration:none;padding:11px 18px;border-radius:50px;font-size:13px;font-weight:600;transition:all .25s;"
                       onmouseover="this.style.background='var(--safari-gold)'"
                       onmouseout="this.style.background='var(--safari-sand)'">
                        <i class="{{ $s['icon'] }}" style="font-size:16px;"></i> {{ $s['label'] }}
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Contact Form -->
        <div data-aos="fade-left">
            <div class="contact-form-box" style="background:white;border-radius:24px;padding:48px;box-shadow:0 10px 60px rgba(0,0,0,0.08);">
                <h3 style="font-family:'Cormorant Garamond',serif;font-size:32px;font-weight:700;color:var(--safari-dark);margin-bottom:8px;">
                    Nachricht senden
                </h3>
                <p style="font-size:14px;color:#888;margin-bottom:32px;">Wir antworten in der Regel innerhalb von 24 Stunden.</p>

                @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    @include('partials.antispam')
                    <div class="contact-form-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   placeholder="Ihr vollständiger Name"
                                   style="width:100%;padding:14px 18px;border:2px solid #f0f0f0;border-radius:12px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:all 0.3s;"
                                   onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">E-Mail *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   placeholder="ihre@email.de"
                                   style="width:100%;padding:14px 18px;border:2px solid #f0f0f0;border-radius:12px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:all 0.3s;"
                                   onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                        </div>
                    </div>
                    <div class="contact-form-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Telefon</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}"
                                   placeholder="+49 123 456789"
                                   style="width:100%;padding:14px 18px;border:2px solid #f0f0f0;border-radius:12px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:all 0.3s;"
                                   onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Betreff *</label>
                            <select name="subject" required
                                    style="width:100%;padding:14px 18px;border:2px solid #f0f0f0;border-radius:12px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:all 0.3s;background:white;"
                                    onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                                <option value="">Bitte wählen...</option>
                                <option {{ old('subject') == 'Safari-Anfrage' ? 'selected' : '' }}>Safari-Anfrage</option>
                                <option {{ old('subject') == 'Sansibar-Tour' ? 'selected' : '' }}>Sansibar-Tour</option>
                                <option {{ old('subject') == 'Preisanfrage' ? 'selected' : '' }}>Preisanfrage</option>
                                <option {{ old('subject') == 'Buchungsänderung' ? 'selected' : '' }}>Buchungsänderung</option>
                                <option {{ old('subject') == 'Allgemeine Frage' ? 'selected' : '' }}>Allgemeine Frage</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-bottom:24px;">
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Nachricht *</label>
                        <textarea name="message" rows="6" required
                                  placeholder="Beschreiben Sie Ihren Traumurlaub – Reisezeitraum, Anzahl der Personen, besondere Wünsche..."
                                  style="width:100%;padding:14px 18px;border:2px solid #f0f0f0;border-radius:12px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:all 0.3s;resize:vertical;"
                                  onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn-safari btn-green" style="width:100%;justify-content:center;font-size:14px;padding:16px 32px;">
                        <i class="fas fa-paper-plane"></i> Nachricht senden
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
@php
    $mapAddress  = \App\Models\Setting::get('contact_address', 'Sansibar, Tansania');
    $googleBizUrl = \App\Models\Setting::get('google_business_url');
@endphp
<section style="position:relative;">
    {{-- Embed is driven by the address setting (was previously hardcoded to Arusha,
         which did not match the business location). --}}
    <iframe
        src="https://www.google.com/maps?q={{ urlencode($mapAddress) }}&output=embed"
        width="100%" height="450" style="border:0;display:block;"
        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        title="Standort {{ $mapAddress }}">
    </iframe>

    @if($googleBizUrl)
    <div style="position:absolute;left:50%;bottom:24px;transform:translateX(-50%);z-index:2;display:flex;gap:12px;flex-wrap:wrap;justify-content:center;padding:0 16px;">
        <a href="{{ $googleBizUrl }}" target="_blank" rel="noopener"
           style="display:inline-flex;align-items:center;gap:9px;background:white;color:var(--safari-dark);text-decoration:none;padding:13px 24px;border-radius:50px;font-family:'Montserrat',sans-serif;font-size:13px;font-weight:700;box-shadow:0 8px 30px rgba(0,0,0,0.22);">
            <i class="fab fa-google" style="color:#4285f4;font-size:15px;"></i> Auf Google Maps ansehen
        </a>
        <a href="{{ $googleBizUrl }}" target="_blank" rel="noopener"
           style="display:inline-flex;align-items:center;gap:9px;background:var(--safari-gold);color:var(--safari-dark);text-decoration:none;padding:13px 24px;border-radius:50px;font-family:'Montserrat',sans-serif;font-size:13px;font-weight:700;box-shadow:0 8px 30px rgba(212,160,23,0.35);">
            <i class="fas fa-star" style="font-size:14px;"></i> Bewerten Sie uns auf Google
        </a>
    </div>
    @endif
</section>

@endsection
