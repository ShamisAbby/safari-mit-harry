@extends('layouts.frontend')
@section('nav_solid','1')   {{-- light page: keep the nav readable --}}
@section('title', 'Buchen: ' . $tour->title_de . ' | Safari Mit Harry')
@section('robots', 'noindex, follow')

@push('head')
<style>
@media (max-width: 1024px) {
    .booking-outer-grid { grid-template-columns: 1fr !important; }
    .booking-summary-sticky { position: static !important; }
}
@media (max-width: 640px) {
    .booking-form-box { padding: 24px !important; border-radius: 16px !important; }
    .booking-fields-grid { grid-template-columns: 1fr !important; }
    .booking-travel-grid { grid-template-columns: 1fr !important; }
    .booking-page-wrap { padding: 40px 16px !important; }
}
</style>
@endpush

@section('content')
@php
    $childAgeRange = trim((string) \App\Models\Setting::get('child_age_range', ''));
@endphp
<div style="padding-top:80px;background:#f8f6f3;min-height:100vh;">
<div class="booking-page-wrap" style="max-width:1100px;margin:0 auto;padding:60px 30px;">
    <!-- Breadcrumb -->
    <div style="display:flex;gap:8px;align-items:center;font-size:13px;color:#888;margin-bottom:40px;">
        <a href="{{ route('home') }}" style="color:#888;text-decoration:none;">Startseite</a>
        <i class="fas fa-chevron-right" style="font-size:10px;"></i>
        <a href="{{ route('tour.show', $tour->slug) }}" style="color:#888;text-decoration:none;">{{ $tour->title_de }}</a>
        <i class="fas fa-chevron-right" style="font-size:10px;"></i>
        <span style="color:var(--safari-gold);">Buchung</span>
    </div>

    <div class="booking-outer-grid" style="display:grid;grid-template-columns:1fr 380px;gap:40px;align-items:start;">
        <!-- Booking Form -->
        <div class="booking-form-box" style="background:white;border-radius:24px;padding:48px;box-shadow:0 10px 50px rgba(0,0,0,0.08);">
            <h1 style="font-family:'Cormorant Garamond',serif;font-size:36px;font-weight:700;color:var(--safari-dark);margin-bottom:8px;">
                Jetzt buchen
            </h1>
            <p style="font-size:14px;color:#888;margin-bottom:36px;">{{ $tour->title_de }}</p>

            @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            </div>
            @endif

            <form action="{{ route('booking.store', $tour->slug) }}" method="POST">
                @csrf
                    @include('partials.antispam')

                <!-- Personal Details -->
                <h3 style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;color:var(--safari-dark);margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid var(--safari-sand);">
                    <i class="fas fa-user" style="color:var(--safari-gold);margin-right:10px;"></i> Persönliche Daten
                </h3>
                <div class="booking-fields-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Vorname *</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required style="width:100%;padding:13px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:border-color 0.3s;" onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Nachname *</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required style="width:100%;padding:13px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:border-color 0.3s;" onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                    </div>
                </div>
                <div class="booking-fields-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">E-Mail *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required style="width:100%;padding:13px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:border-color 0.3s;" onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Telefon *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required style="width:100%;padding:13px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:border-color 0.3s;" onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                    </div>
                </div>
                <div class="booking-fields-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:32px;">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Nationalität</label>
                        <input type="text" name="nationality" value="{{ old('nationality') }}" style="width:100%;padding:13px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:border-color 0.3s;" onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Reisepassnummer</label>
                        <input type="text" name="passport_number" value="{{ old('passport_number') }}" style="width:100%;padding:13px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:border-color 0.3s;" onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                    </div>
                </div>

                <!-- Travel Details -->
                <h3 style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;color:var(--safari-dark);margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid var(--safari-sand);">
                    <i class="fas fa-calendar" style="color:var(--safari-gold);margin-right:10px;"></i> Reisedetails
                </h3>
                <div class="booking-travel-grid" style="display:grid;grid-template-columns:1.5fr 1fr 1fr;gap:20px;margin-bottom:20px;">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Reisedatum *</label>
                        <input type="date" name="travel_date" value="{{ old('travel_date') }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" style="width:100%;padding:13px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:border-color 0.3s;" onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Erwachsene *</label>
                        <select name="adults" id="adults" onchange="calcPrice()" style="width:100%;padding:13px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;background:white;">
                            @for($i = $tour->min_pax; $i <= min($tour->max_pax, 20); $i++)
                            <option value="{{ $i }}" {{ old('adults', 2) == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Kinder @if($childAgeRange)<span style="font-weight:400;text-transform:none;letter-spacing:0;color:#999;">({{ $childAgeRange }})</span>@endif</label>
                        <select name="children" id="children" onchange="calcPrice()" style="width:100%;padding:13px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;background:white;">
                            @for($i = 0; $i <= 10; $i++)
                            <option value="{{ $i }}" {{ old('children', 0) == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <!-- Accommodation -->
                @if($tour->accommodations->count() > 0)
                <div style="margin-bottom:32px;">
                    <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:12px;">
                        <i class="fas fa-hotel" style="margin-right:6px;"></i> Unterkunftsoption
                    </label>
                    @foreach($tour->accommodations as $acc)
                    <label style="display:flex;align-items:center;gap:14px;padding:16px;border:2px solid #f0f0f0;border-radius:12px;cursor:pointer;margin-bottom:10px;transition:all 0.3s;" onmouseover="this.style.borderColor='var(--safari-gold)'" onmouseout="if(!this.querySelector('input').checked) this.style.borderColor='#f0f0f0'">
                        <input type="radio" name="accommodation_id" value="{{ $acc->id }}" onchange="this.closest('label').style.borderColor='var(--safari-gold)';calcPrice()" style="width:18px;height:18px;accent-color:var(--safari-green);">
                        <div style="flex:1;">
                            <div style="font-weight:700;color:var(--safari-dark);font-family:'Cormorant Garamond',serif;font-size:18px;">{{ $acc->name }}</div>
                            <div style="font-size:12px;color:#888;">{{ $acc->room_type }} · {{ $acc->min_pax }}-{{ $acc->max_pax }} Personen</div>
                        </div>
                        <div style="text-align:right;">
                            @if($acc->price_per_person > 0)
                            <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;color:var(--safari-green);">+€{{ number_format($acc->price_per_person, 0) }}/Pers.</div>
                            @else
                            <div style="font-size:13px;font-weight:700;color:var(--safari-green);">Inklusive</div>
                            @endif
                        </div>
                    </label>
                    @endforeach
                </div>
                @endif

                <!-- Special Requests -->
                <div style="margin-bottom:32px;">
                    <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:8px;">Besondere Wünsche</label>
                    <textarea name="special_requests" rows="3" style="width:100%;padding:13px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;transition:border-color 0.3s;resize:vertical;" onfocus="this.style.borderColor='var(--safari-gold)'" onblur="this.style.borderColor='#f0f0f0'" placeholder="Ernährungseinschränkungen, Allergien, besondere Anlässe...">{{ old('special_requests') }}</textarea>
                </div>

                <button type="submit" class="btn-safari btn-green" style="width:100%;justify-content:center;font-size:15px;padding:17px 32px;">
                    <i class="fas fa-check-circle"></i> Buchungsanfrage senden
                </button>

                <p style="font-size:12px;color:#aaa;text-align:center;margin-top:16px;">
                    <i class="fas fa-lock" style="margin-right:4px;"></i> Ihre Daten werden sicher übertragen und nicht weitergegeben.
                </p>
            </form>
        </div>

        <!-- Summary Sidebar -->
        <div class="booking-summary-sticky" style="position:sticky;top:100px;">
            <div style="background:white;border-radius:20px;overflow:hidden;box-shadow:0 10px 50px rgba(0,0,0,0.1);">
                <div style="background:linear-gradient(135deg,var(--safari-green),var(--safari-green-light));padding:28px;color:white;">
                    <div style="font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">Sie buchen</div>
                    <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;line-height:1.3;">{{ $tour->title_de }}</div>
                    {{-- Two separate inline-flex chips: a long location no longer drags
                         the duration onto a second line or strands the separator. --}}
                    <div style="font-size:13px;opacity:0.85;margin-top:10px;display:flex;flex-wrap:wrap;align-items:center;gap:6px 14px;line-height:1.5;">
                        <span style="display:inline-flex;align-items:center;gap:6px;white-space:nowrap;">
                            <i class="fas fa-clock"></i> {{ $tour->duration_de }}
                        </span>
                        <span style="display:inline-flex;align-items:flex-start;gap:6px;">
                            <i class="fas fa-map-marker-alt" style="margin-top:3px;"></i>
                            <span>{{ $tour->location_de }}</span>
                        </span>
                    </div>
                </div>
                <div style="padding:24px;">
                    <div id="price-summary">
                        <div style="display:flex;justify-content:space-between;font-size:14px;color:#555;margin-bottom:10px;">
                            <span id="adult-label-booking">2 Erwachsene × €{{ number_format($tour->adult_price, 0) }}</span>
                            <span id="adult-subtotal">€{{ number_format($tour->adult_price * 2, 0) }}</span>
                        </div>
                        @if($tour->child_price > 0)
                        <div style="display:flex;justify-content:space-between;font-size:14px;color:#555;margin-bottom:10px;" id="child-row-booking">
                            <span id="child-label-booking">0 Kinder</span>
                            <span id="child-subtotal">€0</span>
                        </div>
                        @else
                        {{--
    Child pricing.
    When no child price is configured, the selector below would previously still
    let a guest add children and quietly price them at €0, producing a total the
    business cannot honour. We now say plainly that the child price is quoted on
    request, and state the age range, which was never defined anywhere on the
    site. Both come from settings so Harry can set them without a code change.
--}}
                        <p style="font-size:12.5px;line-height:1.65;color:#777;margin:0 0 10px;">
                            <i class="fas fa-circle-info" style="color:var(--safari-gold);margin-right:5px;"></i>
                            Kinderpreise{{ $childAgeRange ? ' ('.$childAgeRange.')' : '' }} nennen wir Ihnen auf Anfrage; sie sind unten noch nicht eingerechnet.
                        </p>
                        @endif
                        <div id="acc-row" style="display:none;display:flex;justify-content:space-between;font-size:14px;color:#555;margin-bottom:10px;">
                            <span>Unterkunft</span>
                            <span id="acc-subtotal">€0</span>
                        </div>
                        <div style="border-top:2px solid var(--safari-sand);padding-top:14px;margin-top:6px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <span style="font-weight:700;font-size:15px;">Gesamtpreis</span>
                                <span id="total-booking" style="font-family:'Cormorant Garamond',serif;font-size:30px;font-weight:700;color:var(--safari-green);">€{{ number_format($tour->adult_price * 2, 0) }}</span>
                            </div>
                        </div>
                    </div>

                    <div style="background:rgba(31,77,58,0.05);border-radius:12px;padding:16px;margin-top:20px;">
                        <div style="display:flex;flex-direction:column;gap:10px;">
                            <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:#555;">
                                <i class="fas fa-shield-alt" style="color:var(--safari-green);width:16px;"></i>
                                Keine Vorkasse nötig
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:#555;">
                                <i class="fas fa-headset" style="color:var(--safari-green);width:16px;"></i>
                                Persönliche Bestätigung innerhalb 24h
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:#555;">
                                <i class="fas fa-sync-alt" style="color:var(--safari-green);width:16px;"></i>
                                <span>Stornierung gemäß unseren
                                    <a href="{{ route('legal.agb') }}" style="color:var(--safari-green);text-decoration:underline;">Buchungsbedingungen</a>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="background:white;border-radius:20px;padding:24px;box-shadow:0 5px 20px rgba(0,0,0,0.06);margin-top:16px;text-align:center;">
                <p style="font-size:14px;color:#666;margin-bottom:16px;">Fragen zur Buchung?</p>
                <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}?text={{ urlencode('Hallo! Ich habe eine Frage zur Buchung von folgendem Paket:' . "\n\n" . $tour->title_de . "\n" . route('tour.show', $tour->slug)) }}" target="_blank" class="btn-safari btn-green" style="width:100%;justify-content:center;font-size:13px;">
                    <i class="fab fa-whatsapp"></i> WhatsApp Chat
                </a>
            </div>
        </div>
    </div>
</div>
</div>

@endsection

@push('scripts')
<script>
const adultPrice = {{ $tour->adult_price }};
const childPrice = {{ $tour->child_price }};
let accommodationPrice = 0;
let accommodationPax = 1;

function calcPrice() {
    const adults = parseInt(document.getElementById('adults').value) || 1;
    const children = parseInt(document.getElementById('children').value) || 0;
    const adultSubtotal = adults * adultPrice;
    const childSubtotal = children * childPrice;
    const accSubtotal = accommodationPrice * (adults + children);
    const total = adultSubtotal + childSubtotal + accSubtotal;

    document.getElementById('adult-label-booking').textContent = adults + ' Erwachsene × €' + adultPrice.toFixed(0);
    document.getElementById('adult-subtotal').textContent = '€' + adultSubtotal.toFixed(0);

    const childRow = document.getElementById('child-row-booking');
    if (childRow) {
        document.getElementById('child-label-booking').textContent = children + ' Kinder × €' + childPrice.toFixed(0);
        document.getElementById('child-subtotal').textContent = '€' + childSubtotal.toFixed(0);
    }

    document.getElementById('total-booking').textContent = '€' + total.toFixed(0);
}

document.querySelectorAll('input[name=accommodation_id]').forEach(radio => {
    radio.addEventListener('change', function() {
        const priceEl = this.closest('label').querySelector('[data-acc-price]');
        // Use data from PHP-rendered values
        calcPrice();
    });
});
</script>
@endpush
