@extends('layouts.frontend')
@section('title', 'Über Uns | Safari Mit Harry')
@section('meta_description', 'Lernen Sie Safari Mit Harry kennen – Ihr deutschsprachiger Safari-Experte für Tansania und Sansibar, seit ' . ($stats['founded'] ?? 2017) . ' im Einsatz.')

@push('head')
<style>
.about-stats-section {
    padding: 80px 0;
    background: var(--safari-sand);
}
.about-stats-header {
    text-align: center;
    margin-bottom: 50px;
}
.about-stats-grid {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 30px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 28px;
}
.about-stats-grid--3 { grid-template-columns: repeat(3, 1fr); }
.about-stats-grid--2 { grid-template-columns: repeat(2, 1fr); max-width: 860px; }
.about-stat-card {
    background: white;
    border: 2px solid var(--safari-gold);
    border-radius: 20px;
    padding: 44px 28px 36px;
    text-align: center;
    position: relative;
    box-shadow: 0 4px 24px rgba(212,160,23,0.10);
    transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
    overflow: hidden;
}
.about-stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--safari-gold), #f0c842);
    border-radius: 20px 20px 0 0;
}
.about-stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 48px rgba(212,160,23,0.22);
    border-color: var(--safari-green);
}
.about-stat-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 18px;
    background: rgba(212,160,23,0.10);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    color: var(--safari-gold);
    transition: background 0.3s;
}
.about-stat-card:hover .about-stat-icon {
    background: rgba(31,77,58,0.10);
    color: var(--safari-green);
}
.about-stat-number {
    font-family: 'Cormorant Garamond', serif;
    font-size: 62px;
    font-weight: 700;
    color: var(--safari-green);
    line-height: 1;
    margin-bottom: 10px;
}
.about-stat-suffix {
    color: var(--safari-gold);
    font-size: 40px;
}
.about-stat-label {
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #999;
}
@media (max-width: 900px) {
    .about-stats-grid, .about-stats-grid--3, .about-stats-grid--2 { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 520px) {
    .about-stats-grid, .about-stats-grid--3, .about-stats-grid--2 { grid-template-columns: 1fr; }
    .about-stat-number { font-size: 52px; }
}

@media (max-width: 900px) {
    .about-story-grid { grid-template-columns: 1fr !important; gap: 40px !important; }
    .about-mv-grid { grid-template-columns: 1fr !important; gap: 30px !important; }
    .about-values-grid { grid-template-columns: repeat(2, 1fr) !important; }
    .about-reviews-grid { grid-template-columns: repeat(2, 1fr) !important; }
    .about-gold-badge { bottom: -10px !important; left: 10px !important; }
    .about-image-wrap { padding-bottom: 30px !important; }
}
@media (max-width: 640px) {
    .about-story-grid { padding: 0 16px !important; }
    .about-mv-grid { padding: 0 16px !important; }
    .about-values-grid { grid-template-columns: 1fr !important; }
    .about-reviews-grid { grid-template-columns: 1fr !important; }
    .about-gold-badge { position: static !important; display: inline-block; margin-top: 20px; }
    .about-image-wrap { padding-bottom: 0 !important; }
    .about-image-wrap img { height: 320px !important; }
}
@media (max-width: 768px) {
    .about-section-pad { padding: 60px 0 !important; }
    .about-story-grid { padding: 0 16px !important; }
}

/* ── Reviews carousel (same step-slider as the homepage) ───────────── */
.ab-rev-carousel {
    overflow: hidden;
    position: relative;
    max-width: 1300px;
    margin: 0 auto;
    padding: 8px 30px 10px;
}
@media (max-width: 640px) {
    .ab-rev-carousel { padding-left: 16px; padding-right: 16px; }
}
.ab-rev-track {
    display: flex;
    gap: 30px;
    align-items: stretch;
    will-change: transform;
}
.ab-rev-card {
    flex-shrink: 0;               /* width set by JS */
    background: var(--safari-sand);
    border-radius: 16px;
    padding: 32px;
    position: relative;
    display: flex;
    flex-direction: column;
    height: 430px;                /* uniform height regardless of review length */
}
.ab-rev-quote {
    position: absolute; top: 16px; right: 24px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 70px; color: var(--safari-gold);
    opacity: 0.2; line-height: 1;
}
.ab-rev-text {
    font-size: 15px; line-height: 1.8; color: #555;
    font-style: italic; margin-bottom: 16px; flex: 1;
    min-height: 0;
    /* Clamp long reviews; "Mehr lesen" reveals the rest. */
    display: -webkit-box;
    -webkit-line-clamp: 7;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
/* Expanded: card keeps its size, the text scrolls inside */
.ab-rev-card.expanded .ab-rev-text {
    display: block;
    overflow-y: auto;
    padding-right: 6px;
}
.ab-rev-card.expanded .ab-rev-text::-webkit-scrollbar { width: 4px; }
.ab-rev-card.expanded .ab-rev-text::-webkit-scrollbar-thumb {
    background: rgba(0,0,0,.15); border-radius: 2px;
}
.ab-rev-more {
    display: none;                /* revealed by JS only when clipped */
    align-self: flex-start;
    background: none; border: none; padding: 0;
    margin-bottom: 18px;
    font-family: 'Montserrat', sans-serif;
    font-size: 12px; font-weight: 700;
    color: var(--safari-green);
    cursor: pointer; letter-spacing: .3px;
}
.ab-rev-more:hover { color: var(--safari-gold); }
.ab-rev-more.show { display: inline-block; }
.ab-rev-dots { display: flex; justify-content: center; gap: 8px; margin-top: 26px; }
.ab-rev-dot {
    width: 8px; height: 8px; border-radius: 50%;
    border: none; padding: 0; background: #d8d4cc;
    cursor: pointer; transition: all .3s;
}
.ab-rev-dot.active { background: var(--safari-gold); width: 22px; border-radius: 4px; }
</style>
@endpush

@section('content')
<!-- Hero -->
@php
    $aboutImg = fn($k,$d) => ($v=\App\Models\Setting::get($k,$d)) && !str_starts_with($v,'http') ? asset('storage/'.$v) : $v;
@endphp
<section style="height:60vh;min-height:450px;position:relative;display:flex;align-items:center;justify-content:center;background-image:url('{{ $aboutImg('img_about_hero',asset('storage/tours/gallery/ngorongoro-09.jpeg')) }}');background-size:cover;background-position:center;">
    <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(31,77,58,0.75),rgba(26,26,26,0.6));"></div>
    <div style="position:relative;z-index:1;text-align:center;padding:0 20px;">
        <div class="section-badge" style="color:rgba(255,255,255,0.7);display:block;text-align:center;padding-left:0;">Über uns</div>
        <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(44px,6vw,72px);font-weight:700;color:white;margin-top:10px;line-height:1.1;">
            {{ \App\Models\Setting::get('about_hero_title','Die Geschichte hinter Safari Mit Harry') }}
        </h1>
    </div>
</section>

<!-- Story Section -->
<section class="about-section-pad" style="padding:100px 0;background:white;">
    <div class="about-story-grid" style="max-width:1300px;margin:0 auto;padding:0 30px;display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center;">
        {{--
            Harry's story, told in his own words and first person.
            The defaults below are the real background (born and raised in
            Zanzibar, many years working in tourism). The previous copy invented
            a "fell in love with the Serengeti on his first trip" origin and an
            unverifiable "over 500 guests a year" figure; both are gone.
        --}}
        <div data-aos="fade-right">
            <div class="section-badge">{{ \App\Models\Setting::get('about_story_badge','Unsere Geschichte') }}</div>
            <h2 class="section-title">
                {{ \App\Models\Setting::get('about_story_title','Willkommen bei Safari Mit Harry') }}
            </h2>
            @php
                $storyParas = collect(['about_story_p1','about_story_p2','about_story_p3','about_story_p4','about_story_p5'])
                    ->map(fn ($k) => trim((string) \App\Models\Setting::get($k, '')))
                    ->filter()
                    ->values();
            @endphp
            @foreach($storyParas as $para)
            <p style="font-size:15px;line-height:1.9;color:#555;margin-bottom:{{ $loop->last ? '0' : '24px' }};">{{ $para }}</p>
            @endforeach

            @php
                $storyClosing   = trim((string) \App\Models\Setting::get('about_story_closing', ''));
                $storySignature = trim((string) \App\Models\Setting::get('about_story_signature', ''));
            @endphp
            @if($storyClosing || $storySignature)
            <div style="margin-top:32px;padding-top:26px;border-top:1px solid #eee;">
                @if($storyClosing)
                <p style="font-family:'Cormorant Garamond',serif;font-size:22px;line-height:1.6;color:var(--safari-dark);font-style:italic;margin-bottom:10px;">{{ $storyClosing }}</p>
                @endif
                @if($storySignature)
                <p style="font-size:13px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-gold);">{{ $storySignature }}</p>
                @endif
            </div>
            @endif
        </div>
        <div class="about-image-wrap" data-aos="fade-left" style="position:relative;">
            <img src="{{ $aboutImg('img_about_story',asset('storage/tours/gallery/tarangire-08.jpeg')) }}" alt="Safari Abenteuer" style="width:100%;height:500px;object-fit:cover;border-radius:20px;box-shadow:0 20px 60px rgba(0,0,0,0.15);" loading="lazy">
            <div class="about-gold-badge" style="position:absolute;bottom:-30px;left:-30px;background:var(--safari-gold);border-radius:16px;padding:24px 30px;box-shadow:0 10px 40px rgba(212,160,23,0.4);text-align:center;">
                <div style="font-family:'Cormorant Garamond',serif;font-size:52px;font-weight:700;color:var(--safari-dark);line-height:1;">{{ $stats['years'] }}+</div>
                <div style="font-size:12px;font-weight:700;letter-spacing:1px;color:var(--safari-dark);opacity:0.8;">JAHRE ERFAHRUNG</div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="about-section-pad" style="padding:100px 0;background:var(--safari-dark);position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background-image:url('{{ $aboutImg('img_about_bg','https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=1920&q=40') }}');background-size:cover;background-position:center;opacity:0.08;"></div>
    <div class="about-mv-grid" style="max-width:1300px;margin:0 auto;padding:0 30px;display:grid;grid-template-columns:1fr 1fr;gap:60px;position:relative;z-index:1;">
        <div data-aos="fade-right" style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:48px;">
            <div style="width:60px;height:60px;background:rgba(212,160,23,0.2);border-radius:16px;display:flex;align-items:center;justify-content:center;margin-bottom:24px;">
                <i class="fas fa-bullseye" style="font-size:26px;color:var(--safari-gold);"></i>
            </div>
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:36px;font-weight:700;color:white;margin-bottom:20px;">Unsere Mission</h3>
            <p style="font-size:15px;line-height:1.9;color:rgba(255,255,255,0.7);">
                {{ \App\Models\Setting::get('about_mission_text','Wir möchten deutschsprachigen Reisenden Tansania und Sansibar so zeigen, wie wir sie selbst kennen – persönlich geplant, ehrlich beraten und von Menschen begleitet, die hier zu Hause sind.') }}
            </p>
        </div>
        <div data-aos="fade-left" style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:48px;">
            <div style="width:60px;height:60px;background:rgba(212,160,23,0.2);border-radius:16px;display:flex;align-items:center;justify-content:center;margin-bottom:24px;">
                <i class="fas fa-eye" style="font-size:26px;color:var(--safari-gold);"></i>
            </div>
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:36px;font-weight:700;color:white;margin-bottom:20px;">Unsere Vision</h3>
            <p style="font-size:15px;line-height:1.9;color:rgba(255,255,255,0.7);">
                {{ \App\Models\Setting::get('about_vision_text','Ein deutschsprachiger Anbieter für individuelle Safaris in Tansania und private Touren auf Sansibar – mit klaren Angeboten, verlässlicher Organisation und echter Ortskenntnis.') }}
            </p>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="about-stats-section">
    <div class="about-stats-header" data-aos="fade-up">
        <div class="section-badge" style="display:block;text-align:center;padding-left:0;">Zahlen & Fakten</div>
        <h2 class="section-title" style="margin-top:8px;">Safari Mit Harry <em>in Zahlen</em></h2>
    </div>
    {{--
        Same treatment as the home page counters: real values, printed
        server-side, no `data-count` and therefore no "0+" before JS runs.
        Guest and country totals are removed because we cannot substantiate them.
    --}}
    {{-- No combined review total: Google and TripAdvisor are separate
         profiles and are shown separately in the reviews carousel below. --}}
    <div class="about-stats-grid about-stats-grid--2">
        <div class="about-stat-card" data-aos="fade-up" data-aos-delay="0">
            <div class="about-stat-icon"><i class="fas fa-route"></i></div>
            <div class="about-stat-number">{{ $stats['tours'] }}</div>
            <div class="about-stat-label">Safari- &amp; Sansibar-Touren</div>
        </div>
        <div class="about-stat-card" data-aos="fade-up" data-aos-delay="100">
            <div class="about-stat-icon"><i class="fas fa-award"></i></div>
            <div class="about-stat-number">{{ $stats['years'] }}</div>
            <div class="about-stat-label">Jahre Erfahrung</div>
        </div>
    </div>
</section>

<!-- Why Choose Us Values -->
<section style="padding:100px 0;background:var(--safari-sand);">
    <div style="max-width:1300px;margin:0 auto;padding:0 30px;">
        <div style="text-align:center;margin-bottom:60px;">
            <div class="section-badge" data-aos="fade-up">Unsere Werte</div>
            <h2 class="section-title" data-aos="fade-up" data-aos-delay="100">
                Was uns <em>auszeichnet</em>
            </h2>
        </div>
        <div class="about-values-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:30px;">
            @foreach([
                {{-- The six "Was uns wichtig ist" points, exactly as Harry describes them. --}}
                ['icon' => 'language', 'title' => 'Persönliche Beratung auf Deutsch', 'desc' => 'Wir planen Ihre Reise mit Ihnen auf Deutsch und beantworten Ihre Fragen persönlich. Keine Sprachbarriere, keine Missverständnisse.'],
                ['icon' => 'user-friends', 'title' => 'Private und individuell geplante Touren', 'desc' => 'Private Touren auf Sansibar und individuell zusammengestellte Safaris auf dem Festland – abgestimmt auf Ihre Wünsche, Ihr Tempo und Ihr Budget.'],
                ['icon' => 'map-marked-alt', 'title' => 'Erfahrene lokale Guides und Partner', 'desc' => 'Wir arbeiten mit erfahrenen Fahrern, lokalen Partnern und deutschsprachigen Safari-Guides zusammen, die wir persönlich kennen.'],
                ['icon' => 'file-invoice', 'title' => 'Klare und transparente Angebote', 'desc' => 'Sie sehen von Anfang an, welche Leistungen im Preis enthalten sind und welche nicht. Keine versteckten Kosten.'],
                ['icon' => 'headset', 'title' => 'Persönliche Betreuung vor und während der Reise', 'desc' => 'Von der ersten Anfrage bis zur Rückreise haben Sie einen festen Ansprechpartner – auch vor Ort in Tansania.'],
                ['icon' => 'users', 'title' => 'Authentische Einblicke in Land, Leute und Kultur', 'desc' => 'Harry ist auf Sansibar geboren und aufgewachsen. Wir zeigen Ihnen unsere Heimat so, wie wir sie selbst kennen.'],
            ] as $idx => $value)
            <div style="background:white;border-radius:18px;padding:36px;box-shadow:0 5px 25px rgba(0,0,0,0.05);transition:all 0.3s;border-bottom:3px solid transparent;" data-aos="fade-up" data-aos-delay="{{ $idx * 80 }}" onmouseover="this.style.transform='translateY(-8px)';this.style.borderBottomColor='var(--safari-gold)';this.style.boxShadow='0 20px 50px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='';this.style.borderBottomColor='transparent';this.style.boxShadow='0 5px 25px rgba(0,0,0,0.05)'">
                <div style="width:56px;height:56px;background:rgba(212,160,23,0.1);border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                    <i class="fas fa-{{ $value['icon'] }}" style="font-size:24px;color:var(--safari-gold);"></i>
                </div>
                <h4 style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;color:var(--safari-dark);margin-bottom:12px;">{{ $value['title'] }}</h4>
                <p style="font-size:14px;line-height:1.8;color:#666;">{{ $value['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Reviews -->
@php
    $externalReviews = $externalReviews ?? collect();
    $googleUrl       = \App\Models\Setting::get('google_business_url');

    /* Merge imported Google/TripAdvisor reviews with reviews left on the site
       into a single list, so they scroll together in one row. External reviews
       lead (featured first), site reviews follow. */
    $allReviews = $externalReviews->map(fn($r) => (object) [
        'rating'   => $r->rating,
        'content'  => $r->content,
        'name'     => $r->author_name,
        'meta'     => trim(collect([$r->author_country, $r->review_date?->locale('de')->translatedFormat('F Y')])->filter()->implode(' · ')),
        'initials' => $r->initials,
        'platform' => $r->source_label,
        'is_google'=> $r->source === 'google',
        'url'      => $r->review_url ?: ($r->source === 'google' ? $googleUrl : null),
    ])->concat(
        $featuredReviews->map(fn($r) => (object) [
            'rating'   => $r->rating,
            'content'  => $r->content,
            'name'     => $r->reviewer_name,
            'meta'     => $r->reviewer_country ?: '',
            'initials' => mb_strtoupper(mb_substr($r->reviewer_name, 0, 1)),
            'platform' => null,
            'is_google'=> false,
            'url'      => null,
        ])
    );

    $avgAll = $allReviews->count() ? round($allReviews->avg('rating'), 1) : null;
@endphp
@if($allReviews->count() > 0)
<section style="padding:100px 0;background:white;">
    <div style="text-align:center;margin-bottom:50px;padding:0 30px;" data-aos="fade-up">
        <div class="section-badge" style="display:block;text-align:center;padding-left:0;">Gästestimmen</div>
        <h2 class="section-title" style="margin-top:8px;">Was unsere Gäste <em>über uns</em> sagen</h2>
        @if($avgAll)
        <div style="display:inline-flex;align-items:center;gap:12px;margin-top:18px;background:var(--safari-sand);padding:10px 20px;border-radius:50px;">
            <span style="color:var(--safari-gold);font-size:16px;letter-spacing:1px;">★★★★★</span>
            <span style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--safari-dark);">{{ number_format($avgAll,1) }}/5</span>
            <span style="font-size:12px;color:#888;">· {{ $allReviews->count() }} {{ $allReviews->count() === 1 ? 'Bewertung' : 'Bewertungen' }}</span>
        </div>
        @endif
    </div>

    <div class="ab-rev-carousel" id="ab-rev-carousel">
        <div class="ab-rev-track" id="ab-rev-track">
            @foreach($allReviews as $review)
            <div class="ab-rev-card">
                <div class="ab-rev-quote">"</div>
                <div style="color:var(--safari-gold);font-size:16px;margin-bottom:16px;">
                    @for($i=1;$i<=5;$i++)<i class="{{ $i<=$review->rating?'fas':'far' }} fa-star" style="font-size:14px;"></i>@endfor
                </div>
                <p class="ab-rev-text">"{{ $review->content }}"</p>
                <button type="button" class="ab-rev-more" data-more>Mehr lesen</button>
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:46px;height:46px;flex-shrink:0;border-radius:50%;background:var(--safari-green);display:flex;align-items:center;justify-content:center;color:white;font-family:'Cormorant Garamond',serif;font-size:17px;font-weight:700;">
                        {{ $review->initials }}
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:700;">{{ $review->name }}</div>
                        @if($review->meta)<div style="font-size:12px;color:#888;">{{ $review->meta }}</div>@endif
                    </div>
                    @if($review->platform)
                    <a @if($review->url) href="{{ $review->url }}" target="_blank" rel="noopener" @endif
                       style="flex-shrink:0;display:inline-flex;align-items:center;gap:5px;background:white;border:1px solid #e8e4dc;border-radius:50px;padding:5px 11px;font-size:11px;font-weight:700;color:#555;text-decoration:none;"
                       title="{{ $review->platform }}">
                        <i class="{{ $review->is_google ? 'fab fa-google' : 'fas fa-circle' }}"
                           style="{{ $review->is_google ? 'color:#4285f4;' : 'font-size:7px;color:#00aa6c;' }}"></i>
                        {{ $review->platform }}
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="ab-rev-dots" id="ab-rev-dots"></div>

    @if($googleUrl)
    <div style="text-align:center;margin-top:34px;" data-aos="fade-up">
        <a href="{{ $googleUrl }}" target="_blank" rel="noopener" class="btn-safari" style="display:inline-flex;">
            <i class="fab fa-google"></i> Alle Bewertungen auf Google
        </a>
    </div>
    @endif
</section>
@endif

<!-- CTA -->
<section style="padding:100px 0;background:linear-gradient(135deg,var(--safari-green),var(--safari-green-light));text-align:center;">
    <div style="max-width:700px;margin:0 auto;padding:0 30px;" data-aos="fade-up">
        <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(36px,4vw,56px);font-weight:700;color:white;margin-bottom:20px;">
            {{ \App\Models\Setting::get('about_cta_title','Bereit für Ihr Abenteuer?') }}
        </h2>
        <p style="font-size:16px;color:rgba(255,255,255,0.8);line-height:1.7;margin-bottom:36px;">
            {{ \App\Models\Setting::get('about_cta_text','Kontaktieren Sie uns noch heute und lassen Sie uns gemeinsam Ihre perfekte Safari planen.') }}
        </p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ route('contact') }}" class="btn-safari">
                <i class="fas fa-envelope"></i> Anfrage senden
            </a>
            <a href="{{ route('safaris') }}" class="btn-safari-outline">
                <i class="fas fa-binoculars"></i> Touren ansehen
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
/* ── Reviews step-slider (same behaviour as the homepage carousel) ── */
(function () {
    var carousel = document.getElementById('ab-rev-carousel');
    var track    = document.getElementById('ab-rev-track');
    var dotsWrap = document.getElementById('ab-rev-dots');
    if (!carousel || !track) return;

    var GAP = 30;
    var origCards = Array.prototype.slice.call(track.children);
    if (!origCards.length) return;

    var clones = [], perView = 1, cardW = 0, idx = 0, busy = false, timer = null;

    function getPerView() {
        if (window.innerWidth >= 1024) return 3;
        if (window.innerWidth >= 640)  return 2;
        return 1;
    }
    function isStatic() { return origCards.length <= getPerView(); }

    function buildDots() {
        if (!dotsWrap) return;
        dotsWrap.innerHTML = '';
        if (isStatic()) return;
        origCards.forEach(function (_, i) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'ab-rev-dot' + (i === 0 ? ' active' : '');
            b.setAttribute('aria-label', 'Bewertung ' + (i + 1));
            b.addEventListener('click', function () { goTo(i); restart(); });
            dotsWrap.appendChild(b);
        });
    }

    function syncDots() {
        if (!dotsWrap) return;
        var real = ((idx % origCards.length) + origCards.length) % origCards.length;
        Array.prototype.forEach.call(dotsWrap.children, function (d, i) {
            d.classList.toggle('active', i === real);
        });
    }

    function setup() {
        clones.forEach(function (c) { c.parentNode && c.parentNode.removeChild(c); });
        clones = [];

        perView = getPerView();
        var cs  = window.getComputedStyle(carousel);
        var pad = parseFloat(cs.paddingLeft) + parseFloat(cs.paddingRight);
        cardW   = (carousel.clientWidth - pad - GAP * (perView - 1)) / perView;

        origCards.forEach(function (c) { c.style.width = cardW + 'px'; });

        if (!isStatic()) {
            origCards.forEach(function (c) {
                var cl = c.cloneNode(true);
                cl.setAttribute('aria-hidden', 'true');
                cl.style.width = cardW + 'px';
                track.appendChild(cl);
                clones.push(cl);
            });
        }

        idx = 0; busy = false;
        track.style.transition = 'none';
        track.style.transform  = 'translateX(0)';
        buildDots();
        refreshMoreButtons();
    }

    /* Show "Mehr lesen" only where the text is actually cut off (clones included) */
    function refreshMoreButtons() {
        Array.prototype.forEach.call(track.children, function (card) {
            var txt = card.querySelector('.ab-rev-text');
            var btn = card.querySelector('[data-more]');
            if (!txt || !btn) return;
            card.classList.remove('expanded');
            btn.textContent = 'Mehr lesen';
            btn.classList.toggle('show', txt.scrollHeight > txt.clientHeight + 2);
        });
    }

    track.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-more]');
        if (!btn) return;
        var card = btn.closest('.ab-rev-card');
        if (!card) return;
        var open = card.classList.toggle('expanded');
        btn.textContent = open ? 'Weniger anzeigen' : 'Mehr lesen';
        stop();   /* pause auto-scroll while reading */
    });

    function step() { return cardW + GAP; }

    function goTo(i) {
        if (busy || isStatic()) return;
        busy = true;
        idx = i;
        track.style.transition = 'transform 0.6s cubic-bezier(0.25,0.46,0.45,0.94)';
        track.style.transform  = 'translateX(' + (-idx * step()) + 'px)';
        setTimeout(function () {
            if (idx >= origCards.length) {
                track.style.transition = 'none';
                idx = 0;
                track.style.transform = 'translateX(0)';
            }
            busy = false;
            syncDots();
        }, 620);
        syncDots();
    }

    function next()    { goTo(idx + 1); }
    /* Don't auto-advance while a review is expanded for reading. */
    function hasExpanded() { return !!track.querySelector('.ab-rev-card.expanded'); }
    function start()   { if (!isStatic() && !hasExpanded()) timer = setInterval(next, 5000); }
    function stop()    { clearInterval(timer); }
    function restart() { stop(); start(); }

    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', start);

    var startX = 0;
    carousel.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; stop(); }, { passive: true });
    carousel.addEventListener('touchend', function (e) {
        var dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 50) { dx < 0 ? next() : goTo(idx - 1 < 0 ? origCards.length - 1 : idx - 1); }
        start();
    });

    var rto;
    window.addEventListener('resize', function () {
        clearTimeout(rto);
        rto = setTimeout(function () { stop(); setup(); start(); }, 250);
    });

    setup();
    start();
})();
</script>
@endpush
