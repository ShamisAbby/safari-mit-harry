@extends('layouts.frontend')

@section('title', \App\Support\Seo::title($tour->seo_title_de ?? $tour->title_de))
@section('meta_description', \App\Support\Seo::description($tour->seo_description_de ?: $tour->overview_de))
@section('og_title', $tour->title_de)
@section('og_description', Str::limit(strip_tags((string) $tour->overview_de), 200))

@section('og_image', $tour->featured_image_url)
@section('og_type', 'product')

@push('head')
@php
    // TouristTrip for Google. The price is only published when it is also
    // shown on the page: price_hidden tours must not leak it to search engines.
    $tripSchema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'TouristTrip',
        '@id'         => route('tour.show', $tour->slug).'#trip',
        'name'        => $tour->title_de,
        'description' => \App\Support\Seo::description($tour->seo_description_de ?: $tour->overview_de, 300),
        'url'         => route('tour.show', $tour->slug),
        'image'       => [$tour->featured_image_url],
        'inLanguage'  => 'de-DE',
        'touristType' => ['Safari', 'Wildlife'],
        'provider'    => ['@id' => url('/').'#organisation'],
    ];
    if ($tour->location_de ?: $tour->location) {
        $tripSchema['itinerary'] = ['@type' => 'Place', 'name' => $tour->location_de ?: $tour->location, 'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'TZ']];
    }
    if (! $tour->price_hidden && (float) $tour->adult_price > 0) {
        $tripSchema['offers'] = [
            '@type'         => 'Offer',
            'price'         => number_format((float) $tour->adult_price, 2, '.', ''),
            'priceCurrency' => $tour->currency ?: 'EUR',
            'availability'  => 'https://schema.org/InStock',
            'url'           => route('tour.show', $tour->slug),
            'seller'        => ['@id' => url('/').'#organisation'],
        ];
    }
@endphp
<script type="application/ld+json">{!! json_encode($tripSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<style>
.tour-hero {
    height: 70vh;
    min-height: 500px;
    position: relative;
    display: flex;
    align-items: flex-end;
}

.tour-hero-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
}

.tour-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.85) 30%, rgba(0,0,0,0.2) 100%);
}

.tour-hero-content {
    position: relative;
    z-index: 10;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 30px 60px;
    width: 100%;
}

.tour-breadcrumb {
    display: flex;
    gap: 10px;
    align-items: center;
    font-size: 13px;
    color: rgba(255,255,255,0.7);
    margin-bottom: 20px;
}

.tour-breadcrumb a { color: rgba(255,255,255,0.7); text-decoration: none; }
.tour-breadcrumb a:hover { color: var(--safari-gold); }

.tour-detail-layout {
    max-width: 1400px;
    margin: 0 auto;
    padding: 60px 30px;
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 50px;
    align-items: start;
}

.tour-content-section {
    background: white;
    border-radius: 20px;
    padding: 36px;
    margin-bottom: 30px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.06);
}

.content-section-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 28px;
    font-weight: 700;
    color: var(--safari-dark);
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid var(--safari-sand);
    display: flex;
    align-items: center;
    gap: 12px;
}

.content-section-title i { color: var(--safari-gold); }

.inclusion-list {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    list-style: none;
}

.inclusion-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 14px;
    line-height: 1.5;
    color: #444;
}

.inclusion-item i { color: var(--safari-green); font-size: 14px; margin-top: 2px; flex-shrink: 0; }
.exclusion-item i { color: #e74c3c; }

/* Itinerary */
.itinerary-timeline {
    position: relative;
}

.itinerary-item {
    display: grid;
    grid-template-columns: 60px 1fr;
    gap: 20px;
    margin-bottom: 30px;
    position: relative;
}

.itinerary-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 29px;
    top: 60px;
    bottom: -30px;
    width: 2px;
    background: linear-gradient(to bottom, var(--safari-gold), transparent);
}

.itinerary-day {
    width: 60px;
    height: 60px;
    background: var(--safari-gold);
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--safari-dark);
    font-weight: 700;
    flex-shrink: 0;
    box-shadow: 0 5px 20px rgba(212,160,23,0.3);
}

.itinerary-day .day-label { font-size: 9px; letter-spacing: 1px; text-transform: uppercase; }
.itinerary-day .day-num { font-family: 'Cormorant Garamond', serif; font-size: 22px; line-height: 1; }

.itinerary-body h4 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px;
    font-weight: 700;
    color: var(--safari-dark);
    margin-bottom: 10px;
}

.itinerary-meta {
    display: flex;
    gap: 16px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.itinerary-meta-item {
    font-size: 12px;
    color: var(--safari-green);
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
}

.itinerary-body p {
    font-size: 14px;
    line-height: 1.8;
    color: #666;
}

/* Booking Sidebar */
.booking-sidebar {
    position: sticky;
    top: 90px;
    /* Do NOT add overflow/max-height here: `overflow-y: auto` forces overflow-x to
       compute to `auto` as well, which gave the panel an unwanted horizontal
       scrollbar and clipped its drop shadow. Plain sticky is what we want. */
}

.booking-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 50px rgba(0,0,0,0.12);
    border: 1px solid rgba(0,0,0,0.06);
}

.booking-card-header {
    background: linear-gradient(135deg, var(--safari-green), var(--safari-green-light));
    padding: 28px;
    color: white;
    text-align: center;
}

.booking-price {
    font-family: 'Cormorant Garamond', serif;
}

.booking-price .from { font-size: 13px; opacity: 0.8; }
.booking-price .amount { font-size: 52px; font-weight: 700; line-height: 1; }
.booking-price .per { font-size: 14px; opacity: 0.7; }

.booking-card-body { padding: 28px; }

.booking-form-field {
    margin-bottom: 16px;
}

.booking-form-field label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--safari-green);
    margin-bottom: 6px;
}

.booking-form-field input,
.booking-form-field select {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #f0f0f0;
    border-radius: 10px;
    font-family: 'Montserrat', sans-serif;
    font-size: 14px;
    outline: none;
    transition: all 0.3s;
}

.booking-form-field input:focus,
.booking-form-field select:focus {
    border-color: var(--safari-gold);
}

.price-breakdown {
    background: var(--safari-sand);
    border-radius: 12px;
    padding: 16px;
    margin: 20px 0;
}

.price-row {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    margin-bottom: 8px;
    color: #555;
}

.price-row.total {
    font-weight: 700;
    font-size: 16px;
    color: var(--safari-dark);
    border-top: 1px solid rgba(0,0,0,0.1);
    padding-top: 8px;
    margin-bottom: 0;
}

.price-row.total .amount { color: var(--safari-green); font-family: 'Cormorant Garamond', serif; font-size: 22px; }

/* ── Photo Gallery ── */
.photo-gallery { user-select: none; }

/* Main image */
.gallery-main {
    position: relative;
    border-radius: 14px;
    overflow: hidden;
    background: #111;
    aspect-ratio: 16 / 9;
    cursor: zoom-in;
}
.gallery-main img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
    transition: opacity 0.3s ease;
}
.gallery-main-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 12px;
    opacity: 0;
    transition: opacity 0.25s;
}
.gallery-main:hover .gallery-main-overlay { opacity: 1; }

.gallery-nav-btn {
    width: 42px; height: 42px;
    border-radius: 50%;
    background: rgba(255,255,255,0.88);
    backdrop-filter: blur(8px);
    border: none;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    color: var(--safari-dark);
    box-shadow: 0 4px 16px rgba(0,0,0,0.2);
    transition: all 0.2s;
}
.gallery-nav-btn:hover {
    background: var(--safari-gold);
    transform: scale(1.08);
}

.gallery-counter {
    position: absolute;
    bottom: 12px; right: 14px;
    background: rgba(0,0,0,0.55);
    color: white;
    font-family: 'Montserrat', sans-serif;
    font-size: 11px; font-weight: 600;
    padding: 4px 12px;
    border-radius: 50px;
    backdrop-filter: blur(6px);
    letter-spacing: 1px;
}

.gallery-fullscreen-btn {
    position: absolute;
    top: 12px; right: 12px;
    width: 36px; height: 36px;
    border-radius: 8px;
    background: rgba(0,0,0,0.5);
    color: white;
    border: none;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px;
    backdrop-filter: blur(6px);
    opacity: 0;
    transition: opacity 0.25s;
}
.gallery-main:hover .gallery-fullscreen-btn { opacity: 1; }
.gallery-fullscreen-btn:hover { background: var(--safari-gold); color: var(--safari-dark); }

/* Thumbnail strip */
.gallery-thumbs {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 8px;
    margin-top: 10px;
}
.gallery-thumb {
    border-radius: 8px;
    overflow: hidden;
    aspect-ratio: 4/3;
    cursor: pointer;
    border: 2.5px solid transparent;
    transition: all 0.2s;
    position: relative;
}
.gallery-thumb img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s;
}
.gallery-thumb:hover img { transform: scale(1.06); }
.gallery-thumb.active {
    border-color: var(--safari-gold);
    box-shadow: 0 0 0 2px rgba(212,160,23,0.25);
}
.gallery-thumb-more {
    position: absolute; inset: 0;
    background: rgba(0,0,0,0.6);
    display: flex; align-items: center; justify-content: center;
    color: white;
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px; font-weight: 700;
}

/* ── Lightbox ── */
.gallery-lightbox {
    display: none;
    position: fixed; inset: 0;
    z-index: 999999;
    background: rgba(0,0,0,0.95);
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
    isolation: isolate; /* own stacking context, immune to ancestor z-index quirks */
}
.gallery-lightbox.open { display: flex; }

.lightbox-img-wrap {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-height: calc(100vh - 140px);
    position: relative;
    z-index: 1;
}
.lightbox-img-wrap img {
    max-width: 100%; max-height: 100%;
    border-radius: 8px;
    object-fit: contain;
    box-shadow: 0 20px 80px rgba(0,0,0,0.6);
    transition: opacity 0.25s;
    pointer-events: none; /* clicks pass through to the backdrop-close handler, never blocks the nav buttons */
}

.lightbox-close {
    position: fixed; top: 20px; right: 24px;
    width: 44px; height: 44px;
    border-radius: 50%;
    background: rgba(255,255,255,0.12);
    color: white; border: none; cursor: pointer;
    font-size: 18px;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s;
    backdrop-filter: blur(8px);
    z-index: 1000000;
    pointer-events: auto;
}
.lightbox-close:hover { background: var(--safari-gold); color: var(--safari-dark); }

.lightbox-prev, .lightbox-next {
    position: fixed; top: 50%; transform: translateY(-50%);
    z-index: 1000000;
    pointer-events: auto;
    width: 52px; height: 52px;
    border-radius: 50%;
    background: rgba(255,255,255,0.12);
    color: white; border: none; cursor: pointer;
    font-size: 18px;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s;
    backdrop-filter: blur(8px);
}
.lightbox-prev { left: 20px; }
.lightbox-next { right: 20px; }
.lightbox-prev:hover, .lightbox-next:hover { background: var(--safari-gold); color: var(--safari-dark); }

.lightbox-counter {
    color: rgba(255,255,255,0.6);
    font-family: 'Montserrat', sans-serif;
    font-size: 13px; letter-spacing: 2px;
    margin-top: 16px;
    text-align: center;
}

.lightbox-thumbs {
    display: flex; gap: 8px;
    margin-top: 14px;
    overflow-x: auto;
    max-width: 100%;
    padding-bottom: 4px;
}
.lightbox-thumb {
    width: 64px; height: 44px;
    border-radius: 6px;
    overflow: hidden;
    flex-shrink: 0;
    border: 2px solid transparent;
    cursor: pointer;
    transition: border-color 0.2s;
}
.lightbox-thumb img { width: 100%; height: 100%; object-fit: cover; }
.lightbox-thumb.active { border-color: var(--safari-gold); }

/* Accommodations */
.accommodation-card {
    border: 2px solid #f0f0f0;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 16px;
    transition: all 0.3s;
    cursor: pointer;
}

.accommodation-card.selected {
    border-color: var(--safari-gold);
    box-shadow: 0 5px 20px rgba(212,160,23,0.2);
}

.accommodation-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
}

.acc-category-badge {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 50px;
}

.acc-standard { background: #e8f5e9; color: #2e7d32; }
.acc-deluxe { background: #fff3e0; color: #e65100; }
.acc-luxury { background: rgba(212,160,23,0.1); color: var(--safari-gold); }

/* ── Global containment: prevent any child from blowing out the viewport ── */
.tour-page-wrap {
    overflow-x: clip;
    overflow-y: visible; /* without this, the browser silently computes overflow-y:auto
                             (per spec, when only one axis is non-visible), which turns
                             this element into a scroll container and breaks the
                             booking sidebar's position:sticky further down the page. */
    max-width: 100vw;
}
.tour-content-section {
    box-sizing: border-box;
    max-width: 100%;
}
.tour-hero-content,
.tour-detail-layout {
    box-sizing: border-box;
}
/* Break long German compound words everywhere */
.tour-page-wrap *,
.tour-hero-content * {
    word-break: break-word;
    overflow-wrap: break-word;
}

/* ═══ TABLET ═══ */
@media (max-width: 1024px) {
    .tour-detail-layout {
        grid-template-columns: 1fr !important;
        padding: 40px 20px;
        gap: 30px;
    }
    .booking-sidebar { position: static; }
    .inclusion-list { grid-template-columns: 1fr !important; }
    .inc-exc-grid { grid-template-columns: 1fr !important; gap: 24px !important; }
    .review-form-grid { grid-template-columns: 1fr !important; }
    .related-tours-grid { grid-template-columns: repeat(2, 1fr) !important; }
    .tour-content-section { padding: 28px; max-width: 100%; }
}

/* ═══ MOBILE ═══ */
@media (max-width: 768px) {
    /* Hero */
    .tour-hero { height: 55vh; min-height: 340px; }
    .tour-hero-content { padding: 0 16px 36px; width: 100%; box-sizing: border-box; }
    .tour-breadcrumb { font-size: 11px; gap: 6px; flex-wrap: wrap; margin-bottom: 12px; max-width: 100%; overflow: hidden; }
    .tour-breadcrumb span { max-width: calc(100vw - 60px); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: inline-block; }
    .tour-hero-content h1 { margin-bottom: 12px; font-size: clamp(26px, 6vw, 44px) !important; }
    .tour-hero-content > div:last-child { gap: 12px !important; flex-wrap: wrap !important; }

    /* Layout  aggressive containment */
    .tour-detail-layout { padding: 16px !important; gap: 16px; width: 100% !important; box-sizing: border-box !important; }
    .tour-content-section {
        padding: 18px 14px !important;
        border-radius: 14px !important;
        margin-bottom: 14px !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        overflow: hidden;
    }
    .content-section-title { font-size: 22px; margin-bottom: 16px; padding-bottom: 12px; }

    /* Itinerary */
    .itinerary-item { grid-template-columns: 50px 1fr; gap: 14px; margin-bottom: 24px; }
    .itinerary-day { width: 50px; height: 50px; }
    .itinerary-day .day-num { font-size: 18px; }
    .itinerary-item:not(:last-child)::after { left: 24px; top: 50px; }
    .itinerary-body h4 { font-size: 18px; }
    .itinerary-body p { font-size: 13px; }
    .itinerary-meta { gap: 10px; }

    /* Inclusions */
    .inc-exc-grid { grid-template-columns: 1fr !important; gap: 20px !important; }
    .inclusion-list { grid-template-columns: 1fr !important; }
    .inclusion-item { font-size: 13px; }

    /* Gallery */
    .gallery-thumbs { grid-template-columns: repeat(4, 1fr) !important; gap: 6px; }

    /* Accommodations */
    .accommodation-header {
        flex-wrap: wrap;
        gap: 10px;
    }
    .accommodation-header > div:last-child { width: 100%; text-align: left !important; }

    /* Booking card */
    .booking-card { border-radius: 16px; }
    .booking-card-header { padding: 20px; }
    .booking-price .amount { font-size: 40px; }
    .booking-card-body { padding: 20px 16px; }
    .booking-form-field input,
    .booking-form-field select { padding: 11px 14px; font-size: 13px; }

    /* Reviews */
    .review-form-grid { grid-template-columns: 1fr !important; }
    .related-tours-grid { grid-template-columns: 1fr !important; }

    /* Hero meta badges – wrap cleanly */
    .tour-hero-content > div[style*="display:flex;gap:24px"] {
        gap: 12px !important;
        flex-wrap: wrap !important;
    }
    .tour-hero-content > div[style*="display:flex;align-items:center;gap:12px"] {
        flex-wrap: wrap !important;
        gap: 8px !important;
    }

    /* Review summary */
    .tour-content-section > div[style*="display:flex;align-items:center;gap:30px"] {
        flex-direction: column !important;
        gap: 16px !important;
        align-items: flex-start !important;
    }

    /* FAQ */
    .tour-content-section button[style*="font-size:19px"] {
        font-size: 16px !important;
    }
}

/* Booking pax grid stays 2-col on mobile since both fields are short */
@media (max-width: 400px) {
    .booking-pax-grid { grid-template-columns: 1fr !important; }
}

/* ═══ EXTRA SMALL ═══ */
@media (max-width: 400px) {
    .tour-detail-layout { padding: 16px 10px; }
    .tour-content-section { padding: 16px 12px; }
    .gallery-thumbs { grid-template-columns: repeat(3, 1fr) !important; }
    .booking-price .amount { font-size: 36px; }
    .itinerary-item { grid-template-columns: 44px 1fr; gap: 10px; }
    .itinerary-day { width: 44px; height: 44px; }
}

/* ═══════════════════════════════════════════════
   RELATED TOURS  same card + carousel as home
═══════════════════════════════════════════════ */
.related-section { padding: 80px 0 100px; background: white; }
.related-section-header {
    max-width: 1300px;
    margin: 0 auto 50px;
    padding: 0 30px;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
}
@media (max-width: 768px) {
    .related-section { padding: 50px 0 60px; }
    .related-section-header { flex-direction: column; align-items: flex-start; gap: 16px; padding: 0 16px; margin-bottom: 30px; }
}

/* Carousel (same as home) */
.related-carousel { overflow: hidden; position: relative; margin: 0 80px; padding: 8px 0 28px; }
.related-track   { display: flex; gap: 26px; will-change: transform; }
.related-carousel .tour-card { flex-shrink: 0; }
@media (max-width: 768px) { .related-carousel { margin: 0 14px; } }

/* Card styles (identical to home) */
.tour-card {
    border-radius: 14px; overflow: hidden; background: white;
    box-shadow: 0 2px 20px rgba(0,0,0,0.08);
    transition: all 0.4s cubic-bezier(0.25,0.46,0.45,0.94);
    display: flex; flex-direction: column;
}
.tour-card:hover { transform: translateY(-8px); box-shadow: 0 20px 50px rgba(0,0,0,0.14); }
.tour-card-img { position: relative; height: 240px; overflow: hidden; }
.tour-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; display: block; }
.tour-card:hover .tour-card-img img { transform: scale(1.06); }
.tour-card-price-tag {
    position: absolute; top: 16px; left: 16px;
    background: var(--safari-dark); color: white;
    font-family: 'Montserrat',sans-serif; font-size: 12px; font-weight: 700;
    padding: 6px 14px; border-radius: 50px; backdrop-filter: blur(10px);
}
.tour-card-price-tag span { color: var(--safari-gold); }
.tour-card-wishlist {
    position: absolute; top: 14px; right: 14px;
    width: 36px; height: 36px; border-radius: 50%;
    background: rgba(255,255,255,0.9);
    display: flex; align-items: center; justify-content: center;
    border: none; cursor: pointer; color: #ccc;
    transition: all 0.25s; backdrop-filter: blur(10px);
}
.tour-card-wishlist:hover { background: white; color: #e74c3c; transform: scale(1.1); }
.tour-card-wishlist.active { color: #e74c3c; }
.tour-card-body { padding: 22px 24px; flex: 1; display: flex; flex-direction: column; }
.tour-card-meta { display: flex; align-items: center; gap: 14px; margin-bottom: 10px; }
.tour-card-dest { font-family: 'Montserrat',sans-serif; font-size: 10px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--safari-green); }
.tour-card-duration { font-family: 'Montserrat',sans-serif; font-size: 11px; color: #aaa; display: flex; align-items: center; gap: 4px; }
.tour-card-duration i { font-size: 10px; }
.tour-card-title { font-family: 'Cormorant Garamond',serif; font-size: 22px; font-weight: 700; color: var(--safari-dark); line-height: 1.3; margin-bottom: 10px; flex: 1; }
.tour-card-title a { text-decoration: none; color: inherit; }
.tour-card-title a:hover { color: var(--safari-green); }
.tour-card-excerpt { font-family: 'Montserrat',sans-serif; font-size: 13px; color: #888; line-height: 1.65; margin-bottom: 18px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.tour-card-rating { display: flex; align-items: center; gap: 6px; margin-bottom: 16px; }
.tour-card-stars { color: #fbbf24; font-size: 12px; }
.tour-card-reviews { font-family: 'Montserrat',sans-serif; font-size: 11px; color: #aaa; }
.tour-card-footer { display: flex; align-items: center; justify-content: space-between; padding-top: 16px; border-top: 1px solid #f3f3f3; }
.tour-from { font-family: 'Montserrat',sans-serif; font-size: 10px; color: #aaa; text-transform: uppercase; letter-spacing: 1px; }
.tour-price { font-family: 'Cormorant Garamond',serif; font-size: 28px; font-weight: 700; color: var(--safari-green); line-height: 1; }
.tour-price-per { font-family: 'Montserrat',sans-serif; font-size: 11px; color: #aaa; }
.tour-discover-btn {
    display: inline-flex; align-items: center; gap: 7px;
    font-family: 'Montserrat',sans-serif; font-size: 11px; font-weight: 700;
    letter-spacing: 1.5px; text-transform: uppercase;
    color: var(--safari-dark); text-decoration: none;
    padding: 10px 20px; border: 1.5px solid #e0e0e0; border-radius: 50px;
    transition: all 0.3s;
}
.tour-discover-btn:hover { background: var(--safari-green); border-color: var(--safari-green); color: white; }
</style>
@endpush

@section('content')
@php
    // ── BreadcrumbList + FAQPage ────────────────────────────────────────────
    // Breadcrumbs give Google the "Startseite > Tansania Safaris > <tour>" trail
    // shown under the result instead of a bare URL. FAQPage is emitted only when
    // the tour actually has FAQs rendered on the page, which Google requires.
    $isDay  = optional($tour->category)->slug === 'tagesausfluege';
    $crumbs = [
        ['Startseite', route('home')],
        ['Tansania Safaris', route('safaris')],
        [$isDay ? 'Tagesausflüge' : 'Mehrtägige Safaris',
         $isDay ? route('safaris.daytrips') : route('safaris.multiday')],
        [$tour->title_de, route('tour.show', $tour->slug)],
    ];
    $breadcrumbJson = json_encode([
        '@context' => 'https://schema.org',
        '@type'    => 'BreadcrumbList',
        'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'name'     => $c[0],
            'item'     => $c[1],
        ])->all(),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    $faqJson = null;
    if ($tour->faqs->count() > 0) {
        $faqJson = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'FAQPage',
            'mainEntity' => $tour->faqs->map(fn ($f) => [
                '@type' => 'Question',
                'name'  => $f->question_de ?? $f->question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => strip_tags((string) ($f->answer_de ?? $f->answer)),
                ],
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
@endphp
<script type="application/ld+json">{!! $breadcrumbJson !!}</script>
@if($faqJson)
<script type="application/ld+json">{!! $faqJson !!}</script>
@endif

@php
    // Child age range, e.g. "2–11 Jahre". Empty until Harry defines it,
    // in which case nothing is claimed about children's ages.
    $childAgeRange = trim((string) \App\Models\Setting::get('child_age_range', ''));
@endphp
<!-- Hero -->
<section class="tour-hero">
    <div class="tour-hero-bg"
         style="background-image: url('{{ $tour->featured_image ? asset('storage/'.$tour->featured_image) : asset('storage/tours/gallery/ngorongoro-05.jpeg') }}');">
    </div>
    <div class="tour-hero-overlay"></div>

    <div class="tour-hero-content">
        <div class="tour-breadcrumb">
            <a href="{{ route('home') }}">Startseite</a>
            <i class="fas fa-chevron-right" style="font-size:10px;"></i>
            @if(optional($tour->category)->type === 'zanzibar')
                <a href="https://harrydeutscherreiseleiter.com/" target="_blank" rel="noopener">Sansibar Touren</a>
            @else
                <a href="{{ route('safaris') }}">Tansania Safaris</a>
            @endif
            <i class="fas fa-chevron-right" style="font-size:10px;"></i>
            <span style="color:var(--safari-gold);">{{ $tour->title_de }}</span>
        </div>

        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
            <span style="background:var(--safari-gold);color:var(--safari-dark);font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:5px 14px;border-radius:50px;">
                {{ optional($tour->category)->name_de }}
            </span>
            @if($tour->rating > 0)
            <span style="color:var(--safari-gold);font-size:14px;">★ {{ number_format($tour->rating, 1) }}</span>
            <span style="color:rgba(255,255,255,0.6);font-size:13px;">({{ $tour->review_count }} Bewertungen)</span>
            @endif
        </div>

        <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(36px,5vw,64px);font-weight:700;color:white;line-height:1.15;margin-bottom:20px;">
            {{ $tour->title_de }}
        </h1>

        <div style="display:flex;gap:24px;flex-wrap:wrap;">
            <span style="color:rgba(255,255,255,0.8);font-size:14px;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-clock" style="color:var(--safari-gold);"></i> {{ $tour->duration_de }}
            </span>
            <span style="color:rgba(255,255,255,0.8);font-size:14px;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-map-marker-alt" style="color:var(--safari-gold);"></i> {{ $tour->location_de }}
            </span>
            <span style="color:rgba(255,255,255,0.8);font-size:14px;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-users" style="color:var(--safari-gold);"></i> {{ $tour->min_pax }}-{{ $tour->max_pax }} Personen
            </span>
            {{-- Guide language, stated per tour. Hidden when not yet confirmed,
                 so an unset tour never implies a German-speaking guide. --}}
            @if($tour->guide_language_label)
            <span style="color:rgba(255,255,255,0.8);font-size:14px;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-language" style="color:var(--safari-gold);"></i> Guide-Sprache: {{ $tour->guide_language_label }}
            </span>
            @endif
        </div>
    </div>
</section>

<!-- Main Layout -->
<div class="tour-page-wrap" style="background:#f8f6f3;">
<div class="tour-detail-layout">
    <!-- Left Column -->
    <div>
        <!-- ═══ PHOTO GALLERY ══════════════════════════════════ -->
        @if($tour->galleries->count() > 0)
        @php
            $galleryImages = $tour->galleries->sortBy('sort_order')->values();
            $totalGallery  = $galleryImages->count();
            $thumbsShown   = min(5, $totalGallery);
        @endphp
        <div class="tour-content-section" data-aos="fade-up">
            <h2 class="content-section-title">
                <i class="fas fa-images"></i> Galerie
                <span style="font-family:'Montserrat',sans-serif;font-size:13px;font-weight:500;color:#94a3b8;margin-left:auto;">
                    {{ $totalGallery }} {{ $totalGallery === 1 ? 'Foto' : 'Fotos' }}
                </span>
            </h2>

            <div class="photo-gallery" id="photo-gallery">

                {{-- ── Main large image ── --}}
                <div class="gallery-main" id="gallery-main" onclick="openLightbox(currentGalleryIdx)">
                    <img id="gallery-main-img"
                         src="{{ asset('storage/'.$galleryImages[0]->image) }}"
                         alt="{{ $galleryImages[0]->caption ?? $tour->title_de }}"
                         loading="eager">

                    {{-- Navigation arrows --}}
                    <div class="gallery-main-overlay">
                        <button class="gallery-nav-btn" onclick="event.stopPropagation(); changeGallery(-1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="gallery-nav-btn" onclick="event.stopPropagation(); changeGallery(1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>

                    {{-- Fullscreen button --}}
                    <button class="gallery-fullscreen-btn" onclick="event.stopPropagation(); openLightbox(currentGalleryIdx)" title="Vollbild">
                        <i class="fas fa-expand"></i>
                    </button>

                    {{-- Counter --}}
                    <div class="gallery-counter" id="gallery-counter">1 / {{ $totalGallery }}</div>
                </div>

                {{-- ── Thumbnail strip ── --}}
                <div class="gallery-thumbs">
                    @foreach($galleryImages->take($thumbsShown) as $i => $gallery)
                    <div class="gallery-thumb {{ $i === 0 ? 'active' : '' }}"
                         id="thumb-{{ $i }}"
                         onclick="goToGallery({{ $i }})">
                        <img {!! \App\Support\Img::attrs($gallery->image, '(max-width: 768px) 100vw, 50vw') !!}
                             alt="{{ $gallery->caption ?? ($tour->title_de . ' – Foto ' . ($i + 1)) }}"
                             loading="lazy">
                        {{-- Show "+N" badge on last thumb if more images exist --}}
                        @if($i === $thumbsShown - 1 && $totalGallery > $thumbsShown)
                        <div class="gallery-thumb-more">+{{ $totalGallery - $thumbsShown }}</div>
                        @endif
                    </div>
                    @endforeach
                </div>

                {{-- View All strip link (if many images) --}}
                @if($totalGallery > $thumbsShown)
                <div style="text-align:right;margin-top:8px;">
                    <button onclick="openLightbox(0)" style="background:none;border:none;cursor:pointer;font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;color:var(--safari-green);letter-spacing:0.5px;display:inline-flex;align-items:center;gap:6px;">
                        Alle {{ $totalGallery }} Fotos ansehen <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                @endif
            </div>

            {{-- Hidden image data for JS --}}
            <script type="application/json" id="gallery-data">
            @json($galleryImages->map(fn($g) => ['src' => asset('storage/'.$g->image), 'caption' => $g->caption ?? $tour->title_de]))
            </script>
        </div>

        {{-- ═══ LIGHTBOX ══════════════════════════════════════ --}}
        <div class="gallery-lightbox" id="gallery-lightbox">
            <button class="lightbox-close" onclick="closeLightbox()"><i class="fas fa-times"></i></button>
            <button class="lightbox-prev" onclick="lightboxNav(-1)"><i class="fas fa-chevron-left"></i></button>
            <button class="lightbox-next" onclick="lightboxNav(1)"><i class="fas fa-chevron-right"></i></button>

            <div class="lightbox-img-wrap">
                <img id="lightbox-img" src="" alt="">
            </div>

            <div class="lightbox-counter" id="lightbox-counter">1 / {{ $totalGallery }}</div>

            <div class="lightbox-thumbs" id="lightbox-thumbs">
                @foreach($galleryImages as $i => $gallery)
                <div class="lightbox-thumb {{ $i === 0 ? 'active' : '' }}" id="ltb-thumb-{{ $i }}" onclick="goToLightbox({{ $i }})">
                    <img src="{{ asset('storage/'.$gallery->image) }}" alt="" loading="lazy">
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Overview -->
        <div class="tour-content-section" data-aos="fade-up">
            <h2 class="content-section-title"><i class="fas fa-info-circle"></i> Überblick</h2>
            <div style="font-size:15px;line-height:1.9;color:#555;">
                {!! nl2br(e($tour->overview_de)) !!}
            </div>
        </div>

        <!-- Itinerary -->
        @if($tour->itineraries->count() > 0)
        <div class="tour-content-section" data-aos="fade-up">
            <h2 class="content-section-title"><i class="fas fa-map-marked-alt"></i> Reiseprogramm</h2>
            <div class="itinerary-timeline">
                @foreach($tour->itineraries as $itinerary)
                <div class="itinerary-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                    <div class="itinerary-day">
                        <span class="day-label">Tag</span>
                        <span class="day-num">{{ $itinerary->day_number }}</span>
                    </div>
                    <div class="itinerary-body">
                        <h4>{{ $itinerary->title_de ?? $itinerary->title }}</h4>
                        @if($itinerary->meals || $itinerary->accommodation)
                        <div class="itinerary-meta">
                            @if($itinerary->meals)
                            <span class="itinerary-meta-item"><i class="fas fa-utensils"></i> {{ $itinerary->meals }}</span>
                            @endif
                            @if($itinerary->accommodation)
                            <span class="itinerary-meta-item"><i class="fas fa-bed"></i> {{ $itinerary->accommodation }}</span>
                            @endif
                        </div>
                        @endif
                        <p>{{ $itinerary->description_de ?? $itinerary->description }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Inclusions & Exclusions -->
        @if($tour->inclusions->count() > 0 || $tour->exclusions->count() > 0)
        <div class="tour-content-section" data-aos="fade-up">
            <div class="inc-exc-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:40px;flex-wrap:wrap;">
                @if($tour->inclusions->count() > 0)
                <div>
                    <h3 style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;color:var(--safari-green);margin-bottom:20px;">
                        <i class="fas fa-check-circle"></i> Inklusive
                    </h3>
                    <ul class="inclusion-list" style="grid-template-columns:1fr;">
                        @foreach($tour->inclusions as $inc)
                        <li class="inclusion-item">
                            <i class="fas fa-check"></i>
                            <span>{{ $inc->item_de }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @if($tour->exclusions->count() > 0)
                <div>
                    <h3 style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;color:#e74c3c;margin-bottom:20px;">
                        <i class="fas fa-times-circle"></i> Nicht inbegriffen
                    </h3>
                    <ul class="inclusion-list" style="grid-template-columns:1fr;">
                        @foreach($tour->exclusions as $exc)
                        <li class="inclusion-item exclusion-item">
                            <i class="fas fa-times"></i>
                            <span>{{ $exc->item_de }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Accommodations -->
        @if($tour->accommodations->count() > 0)
        <div class="tour-content-section" data-aos="fade-up">
            {{-- Day trips have no overnight stay, so this block lists safari options
                 (shared vs. private, guide language) rather than accommodations. --}}
            @php $isDayTrip = optional($tour->category)->slug === 'tagesausfluege'; @endphp
            <h2 class="content-section-title">
                <i class="fas fa-{{ $isDayTrip ? 'car-side' : 'hotel' }}"></i>
                {{ $isDayTrip ? 'Safari-Optionen' : 'Unterkünfte' }}
            </h2>
            @foreach($tour->accommodations as $acc)
            <div class="accommodation-card" onclick="selectAccommodation({{ $acc->id }}, {{ $acc->price_per_person }}, this)">
                <div class="accommodation-header">
                    <input type="radio" name="accommodation_display" value="{{ $acc->id }}" style="margin:0;" @if($loop->first) checked @endif>
                    <div style="flex:1;">
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
                            <strong style="font-family:'Cormorant Garamond',serif;font-size:20px;">{{ $acc->name }}</strong>
                            <span class="acc-category-badge acc-{{ $acc->category }}">
                                {{ $acc->category === 'luxury' ? 'Luxus' : ($acc->category === 'deluxe' ? 'Deluxe' : 'Standard') }}
                            </span>
                        </div>
                        <div style="font-size:13px;color:#666;">
                            {{ $acc->room_type }} · {{ $acc->min_pax }}-{{ $acc->max_pax }} Personen
                        </div>
                        @if($acc->description_de)
                        <p style="font-size:13px;color:#888;margin-top:6px;">{{ $acc->description_de }}</p>
                        @endif
                    </div>
                    <div style="text-align:right;">
                        @if($acc->price_per_person > 0)
                        <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--safari-green);">
                            +€{{ number_format($acc->price_per_person, 0) }}
                        </div>
                        <div style="font-size:11px;color:#888;">/ Person</div>
                        @else
                        <div style="font-size:13px;font-weight:700;color:var(--safari-green);">Inklusive</div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- FAQs -->
        @if($tour->faqs->count() > 0)
        <div class="tour-content-section" data-aos="fade-up">
            <h2 class="content-section-title"><i class="fas fa-question-circle"></i> Häufige Fragen</h2>
            @foreach($tour->faqs as $faq)
            <div style="border-bottom:1px solid #f0f0f0;padding:16px 0;">
                <button onclick="this.nextElementSibling.style.display=this.nextElementSibling.style.display==='block'?'none':'block';this.querySelector('i').classList.toggle('fa-plus');this.querySelector('i').classList.toggle('fa-minus');"
                        style="width:100%;background:none;border:none;display:flex;justify-content:space-between;align-items:center;cursor:pointer;font-family:'Cormorant Garamond',serif;font-size:19px;font-weight:700;color:var(--safari-dark);text-align:left;gap:12px;">
                    {{ $faq->question_de ?? $faq->question }}
                    <i class="fas fa-plus" style="color:var(--safari-gold);flex-shrink:0;"></i>
                </button>
                <div style="display:none;padding-top:12px;font-size:14px;line-height:1.8;color:#666;">
                    {{ $faq->answer_de ?? $faq->answer }}
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Reviews -->
        @if($tour->approvedReviews->count() > 0)
        <div class="tour-content-section" data-aos="fade-up">
            @php $tdGoogle = \App\Models\Setting::get('google_business_url'); @endphp
            <h2 class="content-section-title">
                <i class="fas fa-star"></i> Bewertungen
                @if($tdGoogle)
                <a href="{{ $tdGoogle }}" target="_blank" rel="noopener"
                   style="margin-left:auto;font-family:'Montserrat',sans-serif;font-size:12px;font-weight:600;color:#4285f4;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                    <i class="fab fa-google"></i> Auf Google ansehen
                </a>
                @endif
            </h2>

            <!-- Review Summary -->
            <div style="display:flex;align-items:center;gap:30px;padding:20px;background:var(--safari-sand);border-radius:14px;margin-bottom:30px;">
                <div style="text-align:center;">
                    <div style="font-family:'Cormorant Garamond',serif;font-size:64px;font-weight:700;color:var(--safari-green);line-height:1;">
                        {{ number_format($tour->rating, 1) }}
                    </div>
                    <div style="color:var(--safari-gold);font-size:20px;margin-bottom:4px;">
                        @for($i = 1; $i <= 5; $i++)<i class="{{ $i <= round($tour->rating) ? 'fas' : 'far' }} fa-star"></i>@endfor
                    </div>
                    <div style="font-size:12px;color:#888;">{{ $tour->review_count }} Bewertungen</div>
                </div>
                <div style="flex:1;">
                    @for($star = 5; $star >= 1; $star--)
                    @php $count = $tour->approvedReviews->where('rating', $star)->count(); $pct = $tour->review_count > 0 ? ($count / $tour->review_count * 100) : 0; @endphp
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
                        <span style="font-size:12px;width:16px;">{{ $star }}</span>
                        <i class="fas fa-star" style="color:var(--safari-gold);font-size:12px;"></i>
                        <div style="flex:1;height:6px;background:#e0e0e0;border-radius:3px;overflow:hidden;">
                            <div style="height:100%;width:{{ $pct }}%;background:var(--safari-gold);border-radius:3px;transition:width 1s;"></div>
                        </div>
                        <span style="font-size:12px;color:#888;width:20px;">{{ $count }}</span>
                    </div>
                    @endfor
                </div>
            </div>

            @foreach($tour->approvedReviews->take(5) as $review)
            <div style="padding:20px 0;border-bottom:1px solid #f0f0f0;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:44px;height:44px;border-radius:50%;background:var(--safari-green);display:flex;align-items:center;justify-content:center;color:white;font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:700;">
                            {{ strtoupper(substr($review->reviewer_name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:700;">{{ $review->reviewer_name }}</div>
                            @if($review->reviewer_country)
                            <div style="font-size:12px;color:#888;"><i class="fas fa-map-marker-alt" style="margin-right:4px;color:var(--safari-gold);"></i>{{ $review->reviewer_country }}</div>
                            @endif
                        </div>
                    </div>
                    <div style="color:var(--safari-gold);font-size:14px;">
                        @for($i = 1; $i <= 5; $i++)<i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>@endfor
                    </div>
                </div>
                @if($review->title)
                <h5 style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:700;margin-bottom:8px;">{{ $review->title }}</h5>
                @endif
                <p style="font-size:14px;line-height:1.7;color:#666;font-style:italic;">"{{ $review->content }}"</p>
                @if($review->created_at)
                <div style="font-size:11px;color:#aaa;margin-top:8px;">{{ $review->created_at->format('d.m.Y') }}</div>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <!-- Write Review -->
        <div class="tour-content-section" data-aos="fade-up">
            <h2 class="content-section-title"><i class="fas fa-pen"></i> Bewertung abgeben</h2>

            @if(session('review_success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('review_success') }}</div>
            @endif

            <form action="{{ route('review.store', $tour->id) }}" method="POST">
                @csrf
                    @include('partials.antispam')
                <div class="review-form-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:6px;">Name *</label>
                        <input type="text" name="reviewer_name" required style="width:100%;padding:12px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;" class="review-input">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:6px;">E-Mail *</label>
                        <input type="email" name="reviewer_email" required style="width:100%;padding:12px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;" class="review-input">
                    </div>
                </div>
                <div style="margin-bottom:16px;">
                    <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:6px;">Bewertung *</label>
                    <div style="display:flex;gap:8px;">
                        @for($star = 1; $star <= 5; $star++)
                        <label style="cursor:pointer;">
                            <input type="radio" name="rating" value="{{ $star }}" required style="display:none;">
                            <i class="far fa-star" style="font-size:28px;color:var(--safari-gold);transition:all 0.2s;" onmouseover="hoverStars({{ $star }})" onmouseout="resetStars()"></i>
                        </label>
                        @endfor
                    </div>
                </div>
                <div style="margin-bottom:16px;">
                    <label style="display:block;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--safari-green);margin-bottom:6px;">Ihre Bewertung *</label>
                    <textarea name="content" rows="4" required style="width:100%;padding:12px 16px;border:2px solid #f0f0f0;border-radius:10px;font-family:'Montserrat',sans-serif;font-size:14px;outline:none;resize:vertical;" placeholder="Teilen Sie Ihre Erfahrungen mit anderen Reisenden..."></textarea>
                </div>
                <button type="submit" class="btn-safari btn-green" style="width:100%;justify-content:center;">
                    <i class="fas fa-paper-plane"></i> Bewertung absenden
                </button>
            </form>
        </div>
    </div>

    <!-- Booking Sidebar -->
    <div class="booking-sidebar">
        <div class="booking-card" data-aos="fade-left">
            <div class="booking-card-header">
                @if($tour->price_hidden)
                    {{-- Price on request --}}
                    <div class="booking-price">
                        <div class="from">Preis auf Anfrage</div>
                        <div style="font-size:28px;font-weight:700;line-height:1;color:var(--safari-gold);">
                            <i class="fas fa-tag" style="font-size:24px;"></i>
                        </div>
                        <div class="per">Individuelles Angebot</div>
                    </div>
                @else
                    {{-- Price visible --}}
                    <div class="booking-price">
                        <div class="from">Ab pro Person</div>
                        <div class="amount">€{{ number_format($tour->adult_price, 0) }}</div>
                        <div class="per">{{ $tour->currency }} / Erwachsener</div>
                    </div>
                    @if($tour->child_price > 0)
                    <div style="margin-top:8px;font-size:14px;opacity:0.8;">
                        Kinder: €{{ number_format($tour->child_price, 0) }} / Kind
                    </div>
                    @endif
                @endif
            </div>

            <div class="booking-card-body">
                @if($tour->price_hidden)
                    {{-- ENQUIRY ONLY --}}
                    <div style="text-align:center;padding:8px 0 16px;">
                        <p style="font-size:14px;color:#666;line-height:1.6;margin-bottom:20px;">
                            Dieser Preis wird individuell für Ihre Gruppe berechnet. Senden Sie uns eine Anfrage und erhalten Sie innerhalb von 24 Stunden ein maßgeschneidertes Angebot.
                        </p>
                        <a href="{{ route('enquiry.create', $tour->slug) }}" class="btn-safari" style="width:100%;justify-content:center;text-decoration:none;margin-bottom:12px;display:flex;">
                            <i class="fas fa-envelope"></i> Jetzt Anfragen
                        </a>
                        <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}?text={{ urlencode('Hallo! Ich möchte ein Angebot für folgendes Paket anfragen:' . "\n\n" . $tour->title_de . "\n" . route('tour.show', $tour->slug)) }}"
                           target="_blank" style="display:flex;align-items:center;justify-content:center;gap:8px;background:#25D366;color:white;text-decoration:none;padding:12px;border-radius:50px;font-weight:700;font-size:14px;">
                            <i class="fab fa-whatsapp" style="font-size:18px;"></i> Per WhatsApp anfragen
                        </a>
                    </div>
                    <div style="background:rgba(212,160,23,0.08);border:1px solid rgba(212,160,23,0.2);border-radius:10px;padding:14px 16px;margin-top:4px;">
                        <div style="display:flex;flex-direction:column;gap:9px;">
                            <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#555;">
                                <i class="fas fa-check-circle" style="color:var(--safari-green);width:16px;"></i>Persönliche Beratung auf Deutsch
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#555;">
                                <i class="fas fa-check-circle" style="color:var(--safari-green);width:16px;"></i>Antwort innerhalb von 24 Stunden
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#555;">
                                <i class="fas fa-check-circle" style="color:var(--safari-green);width:16px;"></i>Unverbindlich & kostenlos
                            </div>
                        </div>
                    </div>
                @else
                    {{-- BOOKING + ENQUIRY --}}
                    <form action="{{ route('booking.create', $tour->slug) }}" method="GET">
                        <div class="booking-form-field">
                            <label><i class="fas fa-calendar" style="margin-right:6px;"></i> Reisedatum</label>
                            <input type="date" name="date" min="{{ date('Y-m-d') }}" id="sidebar-date">
                        </div>

                        <div class="booking-pax-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div class="booking-form-field">
                                <label>Erwachsene</label>
                                <select name="adults" id="adults-count" onchange="updatePrice()">
                                    @for($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="booking-form-field">
                                <label>Kinder @if($childAgeRange)<span style="font-weight:400;color:#999;">({{ $childAgeRange }})</span>@endif</label>
                                <select name="children" id="children-count" onchange="updatePrice()">
                                    <option value="0">0</option>
                                    @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        {{--
    Child pricing.
    When no child price is configured, the selector below would previously still
    let a guest add children and quietly price them at €0, producing a total the
    business cannot honour. We now say plainly that the child price is quoted on
    request, and state the age range, which was never defined anywhere on the
    site. Both come from settings so Harry can set them without a code change.
--}}
                        @unless($tour->child_price > 0)
                        <p style="font-size:12.5px;line-height:1.65;color:#777;background:var(--safari-sand);border-radius:10px;padding:11px 14px;margin:0 0 14px;">
                            <i class="fas fa-circle-info" style="color:var(--safari-gold);margin-right:6px;"></i>
                            Für Kinder{{ $childAgeRange ? ' ('.$childAgeRange.')' : '' }} nennen wir Ihnen den Preis gerne auf Anfrage –
                            er ist im oben angezeigten Gesamtpreis noch nicht enthalten.
                        </p>
                        @endunless

                        <div class="price-breakdown" id="price-breakdown">
                            <div class="price-row">
                                <span id="adult-label">1 Erwachsener × €{{ number_format($tour->adult_price, 0) }}</span>
                                <span id="adult-total">€{{ number_format($tour->adult_price, 0) }}</span>
                            </div>
                            <div class="price-row" id="child-row" style="{{ $tour->child_price > 0 ? '' : 'display:none;' }}">
                                <span id="child-label">Kinder × €{{ number_format($tour->child_price, 0) }}</span>
                                <span id="child-total">€0</span>
                            </div>
                            <div class="price-row total">
                                <span>Gesamtpreis</span>
                                <span class="amount" id="total-price">€{{ number_format($tour->adult_price, 0) }}</span>
                            </div>
                        </div>

                        {{-- Primary: Book Online --}}
                        <a href="{{ route('booking.create', $tour->slug) }}" class="btn-safari btn-green" style="width:100%;justify-content:center;text-decoration:none;margin-bottom:10px;display:flex;">
                            <i class="fas fa-calendar-check"></i> Jetzt Online Buchen
                        </a>
                    </form>

                    {{-- Secondary: Enquiry --}}
                    <a href="{{ route('enquiry.create', $tour->slug) }}" class="btn-safari-outline" style="width:100%;justify-content:center;text-decoration:none;color:var(--safari-green);border-color:var(--safari-green);margin-bottom:10px;display:flex;align-items:center;gap:8px;padding:12px 20px;border-radius:50px;font-size:14px;font-weight:700;border:2px solid var(--safari-green);text-align:center;">
                        <i class="fas fa-envelope"></i> Unverbindlich anfragen
                    </a>

                    <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}?text={{ urlencode('Hallo! Ich interessiere mich für folgendes Paket:' . "\n\n" . $tour->title_de . "\n" . route('tour.show', $tour->slug)) }}"
                       target="_blank" style="display:flex;align-items:center;justify-content:center;gap:8px;background:#25D366;color:white;text-decoration:none;padding:11px;border-radius:50px;font-weight:700;font-size:13px;">
                        <i class="fab fa-whatsapp" style="font-size:17px;"></i> Per WhatsApp anfragen
                    </a>

                    {{--
                        Reassurance list. Reworded to match what actually happens:
                        the form sends a non-binding request (no online payment
                        is taken), and cancellation is governed by the booking
                        conditions rather than being unconditionally free.
                    --}}
                    <div style="margin-top:18px;padding-top:18px;border-top:1px solid #f0f0f0;">
                        <div style="display:flex;flex-direction:column;gap:10px;">
                            <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:#666;">
                                <i class="fas fa-shield-alt" style="color:var(--safari-green);width:16px;"></i>
                                Unverbindliche Anfrage – keine Zahlung online
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:#666;">
                                <i class="fas fa-sync-alt" style="color:var(--safari-green);width:16px;"></i>
                                <span>Stornierung gemäß unseren
                                    <a href="{{ route('legal.agb') }}" style="color:var(--safari-green);text-decoration:underline;">Buchungsbedingungen</a>
                                </span>
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:#666;">
                                <i class="fas fa-headset" style="color:var(--safari-green);width:16px;"></i>
                                Persönliche Beratung auf Deutsch
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tour Info Card -->
        <div style="background:white;border-radius:20px;padding:24px;box-shadow:0 5px 30px rgba(0,0,0,0.06);margin-top:20px;" data-aos="fade-left" data-aos-delay="100">
            <h4 style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;margin-bottom:20px;">Tour-Details</h4>
            <div style="display:flex;flex-direction:column;gap:14px;">
                <div style="display:flex;justify-content:space-between;padding-bottom:14px;border-bottom:1px solid #f0f0f0;">
                    <span style="font-size:13px;color:#888;display:flex;align-items:center;gap:8px;"><i class="fas fa-clock" style="color:var(--safari-gold);width:16px;"></i> Dauer</span>
                    <span style="font-size:14px;font-weight:600;">{{ $tour->duration_de }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:14px;border-bottom:1px solid #f0f0f0;">
                    <span style="font-size:13px;color:#888;display:flex;align-items:center;gap:8px;"><i class="fas fa-map-marker-alt" style="color:var(--safari-gold);width:16px;"></i> Ort</span>
                    <span style="font-size:14px;font-weight:600;text-align:right;max-width:180px;">{{ $tour->location_de }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:14px;border-bottom:1px solid #f0f0f0;">
                    <span style="font-size:13px;color:#888;display:flex;align-items:center;gap:8px;"><i class="fas fa-users" style="color:var(--safari-gold);width:16px;"></i> Personen</span>
                    <span style="font-size:14px;font-weight:600;">{{ $tour->min_pax }}-{{ $tour->max_pax }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;{{ ($tour->guide_language_label || $tour->tour_type_label) ? 'padding-bottom:14px;border-bottom:1px solid #f0f0f0;' : '' }}">
                    <span style="font-size:13px;color:#888;display:flex;align-items:center;gap:8px;"><i class="fas fa-tag" style="color:var(--safari-gold);width:16px;"></i> Kategorie</span>
                    <span style="font-size:14px;font-weight:600;">{{ optional($tour->category)->name_de }}</span>
                </div>
                @if($tour->tour_type_label)
                <div style="display:flex;justify-content:space-between;gap:12px;{{ $tour->guide_language_label ? 'padding-bottom:14px;border-bottom:1px solid #f0f0f0;' : '' }}">
                    <span style="font-size:13px;color:#888;display:flex;align-items:center;gap:8px;flex-shrink:0;"><i class="fas fa-user-friends" style="color:var(--safari-gold);width:16px;"></i> Tour-Art</span>
                    <span style="font-size:14px;font-weight:600;text-align:right;">{{ $tour->tour_type_label }}</span>
                </div>
                @endif
                @if($tour->guide_language_label)
                <div style="display:flex;justify-content:space-between;gap:12px;">
                    <span style="font-size:13px;color:#888;display:flex;align-items:center;gap:8px;flex-shrink:0;"><i class="fas fa-language" style="color:var(--safari-gold);width:16px;"></i> Guide-Sprache</span>
                    <span style="font-size:14px;font-weight:600;text-align:right;">{{ $tour->guide_language_label }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Related Tours -->
@if($relatedTours->count() > 0)
<section class="related-section">
    <div class="related-section-header" data-aos="fade-up">
        <div>
            <div class="section-badge">Weitere Reisen</div>
            <h2 class="section-title">Ähnliche <em>Touren</em></h2>
        </div>
        <a href="{{ route('safaris') }}" class="tour-discover-btn">
            Alle Safaris <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="related-carousel">
        <div class="related-track" id="related-track">
            @php
            $fallback = asset('storage/tours/gallery/serengeti-06.jpeg');
            $relImages = [
                'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=600&q=80',
                'https://images.unsplash.com/photo-1534177616072-ef7dc120449d?w=600&q=80',
                asset('storage/tours/gallery/serengeti-06.jpeg'),
                'https://images.unsplash.com/photo-1612892483236-52d32a0e0ac1?w=600&q=80',
                'https://images.unsplash.com/photo-1504432842672-1a79f78e4084?w=600&q=80',
                'https://images.unsplash.com/photo-1599640842225-85d111c60e6b?w=600&q=80',
            ];
            @endphp
            @foreach($relatedTours as $related)
            <div class="tour-card">
                <div class="tour-card-img">
                    <img {!! \App\Support\Img::attrs($related->featured_image ?: 'tours/gallery/serengeti-06.jpeg', '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 33vw') !!}
                         alt="{{ $related->title_de }}" loading="lazy">
                    <div class="tour-card-price-tag">
                        ab <span>€{{ number_format($related->adult_price, 0) }}</span> / Person
                    </div>
                    <button class="tour-card-wishlist" onclick="toggleWishlist({{ $related->id }}, this)" title="Zur Wunschliste">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="tour-card-body">
                    <div class="tour-card-meta">
                        <span class="tour-card-dest">{{ $related->location_de }}</span>
                        <span class="tour-card-duration"><i class="fas fa-clock"></i> {{ $related->duration_de }}</span>
                    </div>
                    <div class="tour-card-title">
                        <a href="{{ route('tour.show', $related->slug) }}">{{ $related->title_de }}</a>
                    </div>
                    <div class="tour-card-excerpt">{{ Str::limit(strip_tags($related->overview_de), 110) }}</div>
                    @if($related->rating > 0)
                    <div class="tour-card-rating">
                        <div class="tour-card-stars">
                            @for($i=1;$i<=5;$i++)<i class="{{ $i<=round($related->rating)?'fas':'far' }} fa-star"></i>@endfor
                        </div>
                        <span class="tour-card-reviews">{{ number_format($related->rating,1) }} ({{ $related->review_count }})</span>
                    </div>
                    @endif
                    <div class="tour-card-footer">
                        <div>
                            <div class="tour-from">Ab pro Person</div>
                            <div style="display:flex;align-items:baseline;gap:4px;">
                                <span class="tour-price">€{{ number_format($related->adult_price, 0) }}</span>
                                <span class="tour-price-per">EUR</span>
                            </div>
                        </div>
                        <a href="{{ route('tour.show', $related->slug) }}" class="tour-discover-btn">
                            Entdecken <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
</div>

@endsection

@push('scripts')
<script>
// ═══════════════════════════════════════════════════════
// PHOTO GALLERY
// ═══════════════════════════════════════════════════════
(function () {
    var dataEl = document.getElementById('gallery-data');
    if (!dataEl) return;

    var IMAGES = JSON.parse(dataEl.textContent);
    var total  = IMAGES.length;

    window.currentGalleryIdx = 0;

    var mainImg     = document.getElementById('gallery-main-img');
    var counterEl   = document.getElementById('gallery-counter');
    var lightbox    = document.getElementById('gallery-lightbox');
    var lightboxImg = document.getElementById('lightbox-img');
    var ltbCounter  = document.getElementById('lightbox-counter');

    /* ── Main gallery navigation ── */
    window.goToGallery = function (idx) {
        idx = ((idx % total) + total) % total;
        window.currentGalleryIdx = idx;

        // Update main image
        if (mainImg) {
            mainImg.style.opacity = '0';
            setTimeout(function () {
                mainImg.src = IMAGES[idx].src;
                mainImg.alt = IMAGES[idx].caption;
                mainImg.style.opacity = '1';
            }, 150);
        }

        // Counter
        if (counterEl) counterEl.textContent = (idx + 1) + ' / ' + total;

        // Thumbnails
        document.querySelectorAll('.gallery-thumb').forEach(function (t, i) {
            t.classList.toggle('active', i === idx);
        });
    };

    window.changeGallery = function (dir) {
        window.goToGallery(window.currentGalleryIdx + dir);
    };

    /* ── Lightbox ── */
    var ltbIdx = 0;

    window.openLightbox = function (idx) {
        ltbIdx = ((idx % total) + total) % total;
        _updateLightbox();
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.closeLightbox = function () {
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
    };

    window.lightboxNav = function (dir) {
        ltbIdx = ((ltbIdx + dir + total) % total);
        _updateLightbox();
    };

    window.goToLightbox = function (idx) {
        ltbIdx = idx;
        _updateLightbox();
    };

    function _updateLightbox() {
        if (lightboxImg) {
            lightboxImg.style.opacity = '0';
            setTimeout(function () {
                lightboxImg.src = IMAGES[ltbIdx].src;
                lightboxImg.alt = IMAGES[ltbIdx].caption;
                lightboxImg.style.opacity = '1';
            }, 150);
        }
        if (ltbCounter) ltbCounter.textContent = (ltbIdx + 1) + ' / ' + total;

        document.querySelectorAll('.lightbox-thumb').forEach(function (t, i) {
            t.classList.toggle('active', i === ltbIdx);
        });

        // Scroll active lightbox thumb into view
        var activeThumb = document.getElementById('ltb-thumb-' + ltbIdx);
        if (activeThumb) activeThumb.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
    }

    /* ── Keyboard navigation ── */
    document.addEventListener('keydown', function (e) {
        if (!lightbox.classList.contains('open')) return;
        if (e.key === 'ArrowLeft')  window.lightboxNav(-1);
        if (e.key === 'ArrowRight') window.lightboxNav(1);
        if (e.key === 'Escape')     window.closeLightbox();
    });

    /* ── Click backdrop to close ── */
    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) window.closeLightbox();
    });

    /* ── Swipe support on lightbox ── */
    var touchStartX = 0;
    lightbox.addEventListener('touchstart', function (e) { touchStartX = e.touches[0].clientX; });
    lightbox.addEventListener('touchend',   function (e) {
        var dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 50) window.lightboxNav(dx < 0 ? 1 : -1);
    });

})();

// Price Calculator
const adultPrice = {{ $tour->adult_price }};
const childPrice = {{ $tour->child_price }};

function updatePrice() {
    const adults = parseInt(document.getElementById('adults-count').value);
    const children = parseInt(document.getElementById('children-count').value);
    const adultTotal = adults * adultPrice;
    const childTotal = children * childPrice;
    const total = adultTotal + childTotal;

    document.getElementById('adult-label').textContent = adults + ' Erwachsene × €' + adultPrice.toFixed(0);
    document.getElementById('adult-total').textContent = '€' + adultTotal.toFixed(0);

    if (childPrice > 0) {
        document.getElementById('child-row').style.display = 'flex';
        document.getElementById('child-label').textContent = children + ' Kinder × €' + childPrice.toFixed(0);
        document.getElementById('child-total').textContent = '€' + childTotal.toFixed(0);
    }

    document.getElementById('total-price').textContent = '€' + total.toFixed(0);
}

// Accommodation selection
function selectAccommodation(id, price, el) {
    document.querySelectorAll('.accommodation-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input[type=radio]').checked = true;
}

// Star Rating
function hoverStars(num) {
    document.querySelectorAll('.fa-star').forEach((star, i) => {
        star.classList.toggle('fas', i < num);
        star.classList.toggle('far', i >= num);
    });
}

function resetStars() {
    const checked = document.querySelector('input[name=rating]:checked');
    const value = checked ? parseInt(checked.value) : 0;
    document.querySelectorAll('.fa-star').forEach((star, i) => {
        star.classList.toggle('fas', i < value);
        star.classList.toggle('far', i >= value);
    });
}

document.querySelectorAll('input[name=rating]').forEach((input, idx) => {
    input.addEventListener('change', () => {
        document.querySelectorAll('.fa-star').forEach((star, i) => {
            star.classList.toggle('fas', i <= idx);
            star.classList.toggle('far', i > idx);
        });
    });
});

/* ── Related-tours step-slider (same logic as home) ── */
(function () {
    var carousel = document.querySelector('.related-carousel');
    var track    = document.getElementById('related-track');
    if (!carousel || !track) return;

    var GAP = 26;
    var origCards = Array.prototype.slice.call(track.children);
    if (!origCards.length) return;

    var clones = [], perView = 1, cardW = 0, idx = 0, busy = false, timer = null;

    function getPerView() { return window.innerWidth >= 768 ? 3 : 1; }

    function setup() {
        clones.forEach(function (c) { c.parentNode && c.parentNode.removeChild(c); });
        clones = [];
        perView = getPerView();
        cardW   = (carousel.offsetWidth - GAP * (perView - 1)) / perView;
        origCards.forEach(function (c) { c.style.width = cardW + 'px'; });
        origCards.forEach(function (c) {
            var cl = c.cloneNode(true);
            cl.setAttribute('aria-hidden', 'true');
            cl.style.width = cardW + 'px';
            track.appendChild(cl);
            clones.push(cl);
        });
        idx = 0; busy = false;
        track.style.transition = 'none';
        track.style.transform  = 'translateX(0)';
    }

    function step() { return cardW + GAP; }

    function next() {
        if (busy) return;
        busy = true; idx++;
        track.style.transition = 'transform 0.65s cubic-bezier(0.25,0.46,0.45,0.94)';
        track.style.transform  = 'translateX(' + (-idx * step()) + 'px)';
        setTimeout(function () {
            if (idx >= origCards.length) {
                track.style.transition = 'none';
                idx = 0;
                track.style.transform = 'translateX(0)';
            }
            busy = false;
        }, 700);
    }

    function startTimer() { stopTimer(); timer = setInterval(next, 3000); }
    function stopTimer()  { clearInterval(timer); }

    carousel.addEventListener('mouseenter', stopTimer);
    carousel.addEventListener('mouseleave', startTimer);

    setup(); startTimer();

    var rto;
    window.addEventListener('resize', function () {
        clearTimeout(rto);
        rto = setTimeout(function () { stopTimer(); setup(); startTimer(); }, 250);
    });
})();

/* ── Sticky sidebar ────────────────────────────────────────────
   Plain CSS `position: sticky` (see .booking-sidebar rule above)
   keeps the booking card pinned at TOP_GAP while the page scrolls.
   A previous JS version dynamically overrode `top` on every scroll
   event to let tall sidebars "slide"  that fought with the
   browser's native sticky behavior and made the card feel like it
   wasn't sticking at all. Removed in favor of the simple, reliable
   CSS-only approach. ───────────────────────────────────────────── */
</script>
@endpush
