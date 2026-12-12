@extends('layouts.frontend')

@section('title', 'Safari Mit Harry | Luxus Tansania Safari & Sansibar Touren')
@section('meta_description', 'Planen Sie Ihre Traumreise nach Tansania mit Safari Mit Harry – Ihrem deutschsprachigen Safari-Experten. Serengeti, Ngorongoro, Sansibar. Jetzt anfragen!')

@push('head')
<style>
/* ════════════════════════════════════════════════
   HERO
════════════════════════════════════════════════ */
.hero {
    position: relative;
    height: 100vh;
    min-height: 680px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.hero-slider { position: absolute; inset: 0; }

.hero-slide {
    position: absolute; inset: 0;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: opacity 1.2s ease-in-out;
    /* Ken Burns zoom while active */
    transform: scale(1.08);
}

.hero-slide.active {
    opacity: 1;
    transform: scale(1);
    transition: opacity 1.2s ease-in-out, transform 6s ease-out;
}

.hero-overlay {
    position: absolute; inset: 0;
    background:
        linear-gradient(to bottom, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0) 30%),
        linear-gradient(to top,    rgba(0,0,0,0.72) 0%, rgba(0,0,0,0.10) 55%);
}

/* Slide counter  top left */
.hero-slide-counter {
    position: absolute;
    top: 100px;
    left: 40px;
    z-index: 20;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
    animation: fadeIn 1s 1s both;
}
.slide-number {
    font-family: 'Cormorant Garamond', serif;
    font-size: 48px;
    font-weight: 300;
    color: white;
    line-height: 1;
    opacity: 0.6;
}
.slide-label {
    font-family: 'Montserrat', sans-serif;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.5);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 160px;
}

/* Main content */
.hero-content {
    position: relative;
    z-index: 10;
    text-align: center;
    padding: 0 20px;
    max-width: 860px;
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding-bottom: 60px;
    margin-top: 50px;
}

.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--safari-gold);
    margin-bottom: 24px;
    animation: fadeInDown 0.8s 0.4s both;
}
.hero-eyebrow::before,
.hero-eyebrow::after {
    content: '';
    width: 30px;
    height: 1px;
    background: var(--safari-gold);
    opacity: 0.7;
}

.hero-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(44px, 7vw, 88px);
    font-weight: 600;
    color: white;
    line-height: 1.08;
    margin-bottom: 22px;
    letter-spacing: -1px;
    animation: fadeInUp 0.9s 0.6s both;
}
.hero-title em { font-style: italic; color: var(--safari-gold); font-weight: 400; }

.hero-subtitle {
    font-family: 'Montserrat', sans-serif;
    font-size: clamp(15px, 1.8vw, 18px);
    color: rgba(255,255,255,0.78);
    line-height: 1.75;
    margin-bottom: 36px;
    font-weight: 300;
    max-width: 600px;
    animation: fadeInUp 0.9s 0.8s both;
}

/* Quick request form  inside hero at the bottom */
.hero-form-wrap {
    width: 100%;
    max-width: 760px;
    animation: fadeInUp 0.9s 1s both;
}

.hero-form {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr auto;
    gap: 0;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.22);
    border-radius: 14px;
    overflow: hidden;
}

.hero-form-field {
    padding: 14px 20px;
    border-right: 1px solid rgba(255,255,255,0.15);
    text-align: left;
}
.hero-form-field:last-of-type { border-right: none; }

.hero-form-field label {
    display: block;
    font-family: 'Montserrat', sans-serif;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--safari-gold);
    margin-bottom: 5px;
}

.hero-form-field select,
.hero-form-field input {
    background: transparent;
    border: none;
    outline: none;
    color: white;
    font-family: 'Montserrat', sans-serif;
    font-size: 14px;
    font-weight: 500;
    width: 100%;
    cursor: pointer;
}
.hero-form-field select option { color: #1a1a1a; background: white; }
.hero-form-field input::placeholder { color: rgba(255,255,255,0.6); }
.hero-form-field input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1) opacity(0.6);
}

/* ── Custom counter widget ── */
.hero-counter {
    display: flex;
    align-items: center;
    gap: 12px;
    color: white;
    font-family: 'Montserrat', sans-serif;
    font-size: 14px;
    font-weight: 500;
}
.hero-counter-btn {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    border: 1.5px solid rgba(255,255,255,0.45);
    background: rgba(255,255,255,0.12);
    color: white;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    flex-shrink: 0;
    padding: 0;
    user-select: none;
}
.hero-counter-btn:hover {
    background: var(--safari-gold);
    border-color: var(--safari-gold);
    color: var(--safari-dark);
}
.hero-counter-btn:active { transform: scale(0.9); }
.hero-counter-val {
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
    min-width: 90px;
}

.hero-form-btn {
    background: var(--safari-gold);
    color: var(--safari-dark);
    border: none;
    padding: 0 28px;
    font-family: 'Montserrat', sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}
.hero-form-btn:hover { background: white; }

/* Dots  right side */
.hero-dots {
    position: absolute;
    right: 36px;
    top: 50%;
    transform: translateY(-50%);
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 20;
}
.hero-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: rgba(255,255,255,0.35);
    border: none; cursor: pointer;
    transition: all 0.35s;
}
.hero-dot.active {
    background: var(--safari-gold);
    height: 22px;
    border-radius: 3px;
}

/* Scroll line  left side */
.hero-scroll-line {
    position: absolute;
    left: 40px;
    bottom: 40px;
    z-index: 20;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    animation: fadeIn 1s 2s both;
}
.hero-scroll-line span {
    writing-mode: vertical-rl;
    font-family: 'Montserrat', sans-serif;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.45);
}
.hero-scroll-line::after {
    content: '';
    width: 1px; height: 50px;
    background: linear-gradient(to bottom, rgba(212,160,23,0.7), transparent);
}

@keyframes fadeInDown { from { opacity:0; transform:translateY(-20px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeInUp   { from { opacity:0; transform:translateY(28px);  } to { opacity:1; transform:translateY(0); } }
@keyframes fadeIn     { from { opacity:0; } to { opacity:1; } }

/* ════════════════════════════════════════════════
   TRUST BAR
════════════════════════════════════════════════ */
.trust-bar {
    background: var(--safari-dark);
    padding: 20px 0;
}
/* Five items on a single row.
   `nowrap` + `flex:1` lets each item shrink to share the width evenly instead
   of overflowing and dropping the last one onto a second line; `min-width:0`
   is what actually permits a flex item to shrink below its content width. */
.trust-inner {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 24px;
    display: flex;
    align-items: stretch;
    justify-content: center;
    gap: 0;
    flex-wrap: nowrap;
}
.trust-item {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 11px;
    padding: 10px 22px;
    flex: 1 1 0;
    min-width: 0;
    border-right: 1px solid rgba(255,255,255,0.1);
}
.trust-item:last-child { border-right: none; }
.trust-item > div { min-width: 0; }
.trust-stars { color: #fbbf24; font-size: 13px; letter-spacing: 1px; white-space: nowrap; }
.trust-score { font-family: 'Cormorant Garamond', serif; font-size: 21px; font-weight: 700; color: white; white-space: nowrap; }
.trust-label { font-family: 'Montserrat', sans-serif; font-size: 11px; color: rgba(255,255,255,0.55); line-height: 1.4; }
.trust-icon { font-size: 21px; flex-shrink: 0; }

/* Tighten progressively rather than wrapping, so the row survives down to tablet. */
@media (max-width: 1240px) {
    .trust-item  { padding: 10px 14px; gap: 9px; }
    .trust-score { font-size: 19px; }
    .trust-label { font-size: 10px; }
    .trust-icon  { font-size: 19px; }
}
@media (max-width: 1040px) {
    .trust-item  { padding: 9px 10px; gap: 7px; }
    .trust-score { font-size: 17px; }
    .trust-label { font-size: 9.5px; line-height: 1.35; }
    .trust-icon  { font-size: 17px; }
    .trust-stars { font-size: 11px; letter-spacing: 0; }
}

/* ════════════════════════════════════════════════
   DESTINATION CARDS (3 big cards)
════════════════════════════════════════════════ */
.destinations-hero {
    display: grid;
    grid-template-columns: 1.4fr 1fr 1fr;
    height: 520px;
}

.dest-hero-card {
    position: relative;
    overflow: hidden;
    cursor: pointer;
}
.dest-hero-card img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.7s cubic-bezier(0.25,0.46,0.45,0.94);
}
.dest-hero-card:hover img { transform: scale(1.07); }
.dest-hero-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.82) 0%, rgba(0,0,0,0.1) 60%);
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 36px 32px;
    transition: all 0.4s;
}
.dest-hero-card:hover .dest-hero-overlay {
    background: linear-gradient(to top, rgba(31,77,58,0.9) 0%, rgba(0,0,0,0.2) 60%);
}
.dest-hero-tag {
    font-family: 'Montserrat', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--safari-gold);
    margin-bottom: 10px;
}
.dest-hero-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 36px;
    font-weight: 700;
    color: white;
    margin-bottom: 10px;
    line-height: 1.1;
}
.dest-hero-sub {
    font-family: 'Montserrat', sans-serif;
    font-size: 12px;
    color: rgba(255,255,255,0.7);
    margin-bottom: 22px;
    line-height: 1.5;
}
.dest-hero-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: white;
    border-bottom: 1px solid rgba(255,255,255,0.4);
    padding-bottom: 2px;
    text-decoration: none;
    transition: all 0.3s;
    width: fit-content;
}
.dest-hero-card:hover .dest-hero-btn {
    color: var(--safari-gold);
    border-bottom-color: var(--safari-gold);
    gap: 14px;
}

/* ════════════════════════════════════════════════
   INTRO STATEMENT
════════════════════════════════════════════════ */
.intro-section {
    padding: 80px 30px;
    text-align: center;
    max-width: 820px;
    margin: 0 auto;
}
.intro-section h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(34px, 4vw, 52px);
    font-weight: 600;
    color: var(--safari-dark);
    line-height: 1.25;
    margin-bottom: 20px;
}
.intro-section h2 em { font-style: italic; color: var(--safari-green); }
.intro-section p {
    font-family: 'Montserrat', sans-serif;
    font-size: 16px;
    color: #666;
    line-height: 1.85;
}

/* ════════════════════════════════════════════════
   AS SEEN IN
════════════════════════════════════════════════ */
.seen-in {
    padding: 30px 0 60px;
    border-top: 1px solid #f0ece3;
    border-bottom: 1px solid #f0ece3;
}
.seen-in-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 30px;
    display: flex;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
    justify-content: center;
}
.seen-in-label {
    font-family: 'Montserrat', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: #aaa;
    white-space: nowrap;
}
.seen-in-logos {
    display: flex;
    align-items: center;
    gap: 44px;
    flex-wrap: wrap;
    justify-content: center;
}
.seen-in-logo {
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px;
    font-weight: 700;
    color: #ccc;
    letter-spacing: 1px;
    transition: color 0.3s;
    white-space: nowrap;
}
.seen-in-logo:hover { color: var(--safari-green); }

/* ════════════════════════════════════════════════
   POPULAR ITINERARIES
════════════════════════════════════════════════ */
.tours-section { padding: 90px 0 100px; background: white; }

.tours-section-header {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 30px;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 50px;
}

/* ── Step-slide carousel (JS-driven) ── */
.tours-carousel {
    overflow: hidden;
    position: relative;
    margin: 0 120px;
    padding: 8px 0 28px;
}
@media (max-width: 768px) {
    .tours-carousel { margin: 0 16px !important; }
}
.tours-track {
    display: flex;
    gap: 26px;
    will-change: transform;
    /* transition injected by JS */
}
.tours-carousel .tour-card {
    flex-shrink: 0;
    /* width set by JS based on viewport */
}

/* Tour card  inspired by africasafaritrips.com */
.tour-card {
    border-radius: 14px;
    overflow: hidden;
    background: white;
    box-shadow: 0 2px 20px rgba(0,0,0,0.08);
    transition: all 0.4s cubic-bezier(0.25,0.46,0.45,0.94);
    display: flex;
    flex-direction: column;
}
.tour-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.14);
}
.tour-card-img {
    position: relative;
    height: 240px;
    overflow: hidden;
}
.tour-card-img img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}
.tour-card:hover .tour-card-img img { transform: scale(1.06); }

.tour-card-price-tag {
    position: absolute;
    top: 16px;
    left: 16px;
    background: var(--safari-dark);
    color: white;
    font-family: 'Montserrat', sans-serif;
    font-size: 12px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 50px;
    backdrop-filter: blur(10px);
}
.tour-card-price-tag span { color: var(--safari-gold); }

.tour-card-wishlist {
    position: absolute;
    top: 14px; right: 14px;
    width: 36px; height: 36px;
    border-radius: 50%;
    background: rgba(255,255,255,0.9);
    display: flex; align-items: center; justify-content: center;
    border: none; cursor: pointer;
    transition: all 0.25s;
    color: #ccc;
    backdrop-filter: blur(10px);
}
.tour-card-wishlist:hover { background: white; color: #e74c3c; transform: scale(1.1); }
.tour-card-wishlist.active { color: #e74c3c; }

.tour-card-body {
    padding: 22px 24px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.tour-card-meta {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 10px;
}
.tour-card-dest {
    font-family: 'Montserrat', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--safari-green);
}
.tour-card-duration {
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    color: #aaa;
    display: flex;
    align-items: center;
    gap: 4px;
}
.tour-card-duration i { font-size: 10px; }

.tour-card-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px;
    font-weight: 700;
    color: var(--safari-dark);
    line-height: 1.3;
    margin-bottom: 10px;
    flex: 1;
}
.tour-card-title a { text-decoration: none; color: inherit; }
.tour-card-title a:hover { color: var(--safari-green); }

.tour-card-excerpt {
    font-family: 'Montserrat', sans-serif;
    font-size: 13px;
    color: #888;
    line-height: 1.65;
    margin-bottom: 18px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.tour-card-rating {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 16px;
}
.tour-card-stars { color: #fbbf24; font-size: 12px; }
.tour-card-reviews { font-family: 'Montserrat', sans-serif; font-size: 11px; color: #aaa; }

.tour-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 16px;
    border-top: 1px solid #f3f3f3;
}
.tour-from { font-family: 'Montserrat', sans-serif; font-size: 10px; color: #aaa; text-transform: uppercase; letter-spacing: 1px; }
.tour-price {
    font-family: 'Cormorant Garamond', serif;
    font-size: 28px;
    font-weight: 700;
    color: var(--safari-green);
    line-height: 1;
}
.tour-price-per { font-family: 'Montserrat', sans-serif; font-size: 11px; color: #aaa; }

.tour-discover-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--safari-dark);
    text-decoration: none;
    padding: 10px 20px;
    border: 1.5px solid #e0e0e0;
    border-radius: 50px;
    transition: all 0.3s;
}
.tour-discover-btn:hover {
    background: var(--safari-green);
    border-color: var(--safari-green);
    color: white;
}

/* ════════════════════════════════════════════════
   WHY US  4 feature blocks
════════════════════════════════════════════════ */
.why-section {
    padding: 90px 0;
    background: var(--safari-green);
    position: relative;
    overflow: hidden;
}
.why-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M0 0h80v80H0z'/%3E%3C/g%3E%3C/svg%3E");
}
.why-inner {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 30px;
    position: relative;
}
.why-top {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    margin-bottom: 70px;
}
.why-features-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1px;
    background: rgba(255,255,255,0.1);
    border-radius: 16px;
    overflow: hidden;
}
.why-feature {
    background: rgba(255,255,255,0.05);
    padding: 36px 28px;
    text-align: center;
    transition: background 0.3s;
}
.why-feature:hover { background: rgba(255,255,255,0.1); }
.why-feature-icon {
    width: 56px; height: 56px;
    border-radius: 14px;
    background: rgba(212,160,23,0.15);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 18px;
}
.why-feature-icon i { font-size: 22px; color: var(--safari-gold); }
.why-feature h4 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px;
    font-weight: 700;
    color: white;
    margin-bottom: 10px;
}
.why-feature p {
    font-family: 'Montserrat', sans-serif;
    font-size: 12px;
    color: rgba(255,255,255,0.6);
    line-height: 1.7;
}

/* ════════════════════════════════════════════════
   TESTIMONIALS
════════════════════════════════════════════════ */
.testimonials-section {
    padding: 90px 0;
    background: var(--safari-sand);
    overflow: hidden;
}

.testi-header {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 30px;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 50px;
}

.testi-grid {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 30px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

/* ── Testimonial carousel (same step-slider pattern as the tours row) ── */
.testi-carousel {
    overflow: hidden;
    position: relative;
    max-width: 1300px;
    margin: 0 auto;
    padding: 8px 30px 10px;
}
@media (max-width: 640px) {
    /* Narrower gutters so a single card still fills the width nicely */
    .testi-carousel { padding-left: 16px; padding-right: 16px; }
}
.testi-track {
    display: flex;
    gap: 24px;
    will-change: transform;
    align-items: stretch;
    /* transition injected by JS */
}
.testi-track .testi-card {
    flex-shrink: 0;          /* width set by JS */
    display: flex;
    flex-direction: column;
    height: 430px;           /* uniform card height regardless of review length */
}
.testi-track .testi-text {
    flex: 1;
    min-height: 0;
    /* Clamp long reviews; the "Mehr lesen" button reveals the rest. */
    display: -webkit-box;
    -webkit-line-clamp: 7;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
/* Expanded: card keeps its size, the text area scrolls internally */
.testi-track .testi-card.expanded .testi-text {
    display: block;
    overflow-y: auto;
    padding-right: 6px;
}
.testi-track .testi-card.expanded .testi-text::-webkit-scrollbar { width: 4px; }
.testi-track .testi-card.expanded .testi-text::-webkit-scrollbar-thumb {
    background: rgba(0,0,0,.15); border-radius: 2px;
}
.testi-more {
    display: none;                 /* revealed by JS only when text is clipped */
    align-self: flex-start;
    background: none;
    border: none;
    padding: 0;
    margin-top: -6px;
    font-family: 'Montserrat', sans-serif;
    font-size: 12px;
    font-weight: 700;
    color: var(--safari-green);
    cursor: pointer;
    letter-spacing: .3px;
}
.testi-more:hover { color: var(--safari-gold); }
.testi-more.show { display: inline-block; }

/* Dots */
.testi-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 26px;
}
.testi-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    border: none;
    padding: 0;
    background: #d8d4cc;
    cursor: pointer;
    transition: all .3s;
}
.testi-dot.active { background: var(--safari-gold); width: 22px; border-radius: 4px; }

.testi-card {
    background: white;
    border-radius: 16px;
    padding: 32px;
    position: relative;
    box-shadow: 0 2px 20px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
    gap: 16px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.testi-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.10);
}
.testi-quote-icon {
    position: absolute;
    top: 24px; right: 28px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 72px;
    line-height: 1;
    color: var(--safari-gold);
    opacity: 0.15;
    font-weight: 700;
}
.testi-stars { color: #fbbf24; font-size: 15px; }
.testi-text {
    font-family: 'Montserrat', sans-serif;
    font-size: 14px;
    color: #555;
    line-height: 1.8;
    font-style: italic;
    flex: 1;
}
.testi-tour {
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    font-weight: 600;
    color: var(--safari-green);
    letter-spacing: 0.5px;
}
.testi-author {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 16px;
    border-top: 1px solid #f0f0f0;
}
.testi-avatar {
    width: 46px; height: 46px;
    border-radius: 50%;
    background: var(--safari-green);
    display: flex; align-items: center; justify-content: center;
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px; font-weight: 700;
    color: white;
    flex-shrink: 0;
}
.testi-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 19px;
    font-weight: 700;
    color: var(--safari-dark);
    line-height: 1;
    margin-bottom: 4px;
}
.testi-meta {
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    color: #aaa;
    display: flex;
    align-items: center;
    gap: 6px;
}
.testi-platform {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 50px;
    letter-spacing: 0.5px;
    margin-left: auto;
}
.testi-platform.google { background: #f8f9fa; color: #4285f4; border: 1px solid #e8e8e8; }
.testi-platform.tripadvisor { background: #f8f9fa; color: #34e0a1; border: 1px solid #e8e8e8; }

/* ════════════════════════════════════════════════
   COUNTERS
════════════════════════════════════════════════ */
.counters-section {
    padding: 0;
    background: white;
    border-top: 1px solid #f0ece3;
    border-bottom: 1px solid #f0ece3;
}
.counters-grid {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 30px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
}
.counters-grid--3 { grid-template-columns: repeat(3, 1fr); }
.counters-grid--2 { grid-template-columns: repeat(2, 1fr); max-width: 900px; }
.counter-item {
    text-align: center;
    padding: 50px 30px;
    border-right: 1px solid #f0ece3;
    position: relative;
    overflow: hidden;
    transition: background 0.3s;
}
.counter-item:last-child { border-right: none; }
.counter-item:hover { background: var(--safari-sand); }
.counter-icon {
    font-size: 28px;
    color: var(--safari-gold);
    margin-bottom: 14px;
}
.counter-number {
    font-family: 'Cormorant Garamond', serif;
    font-size: 58px;
    font-weight: 700;
    color: var(--safari-green);
    line-height: 1;
    margin-bottom: 8px;
}
.counter-suffix { color: var(--safari-gold); font-size: 36px; }
.counter-label {
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #999;
}

/* ════════════════════════════════════════════════
   CTA DOUBLE BLOCK
════════════════════════════════════════════════ */
.cta-double {
    display: grid;
    grid-template-columns: 1fr 1fr;
    height: 420px;
}
.cta-block {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 60px;
}
.cta-block-bg {
    position: absolute; inset: 0;
    background-size: cover;
    background-position: center;
    transition: transform 0.7s ease;
}
.cta-block:hover .cta-block-bg { transform: scale(1.05); }
.cta-block-overlay {
    position: absolute; inset: 0;
    transition: background 0.4s;
}
.cta-block-content { position: relative; z-index: 10; }
.cta-block-eyebrow {
    font-family: 'Montserrat', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 14px;
}
.cta-block-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(28px, 3vw, 42px);
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 18px;
}
.cta-block-sub {
    font-family: 'Montserrat', sans-serif;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 28px;
    max-width: 360px;
}

/* ════════════════════════════════════════════════
   RESPONSIVE
════════════════════════════════════════════════ */
@media (max-width: 1100px) {
    .why-features-grid { grid-template-columns: repeat(2, 1fr); }
    .testi-grid { grid-template-columns: repeat(2, 1fr); }
    .destinations-hero { grid-template-columns: 1fr 1fr; height: auto; }
    .dest-hero-card { height: 340px; }
    .dest-hero-card:first-child { grid-column: span 2; }
}
@media (max-width: 768px) {
    .hero { padding-bottom: 0; min-height: 100vh; height: auto; }
    /* Push hero content below the fixed navbar and top-align it */
    .hero-content {
        padding-top: 110px;
        padding-bottom: 40px;
        justify-content: flex-start;
        width: 100%;
        box-sizing: border-box;
    }
    .hero-eyebrow { margin-bottom: 12px; font-size: 10px; letter-spacing: 2px; }
    .hero-eyebrow::before, .hero-eyebrow::after { width: 18px; }
    .hero-title { margin-bottom: 12px; letter-spacing: 0; }
    .hero-subtitle { margin-bottom: 18px; font-size: 14px; }
    /* 2-col form: adults | children on row 1, date full-width row 2, button full-width row 3 */
    .hero-form-wrap { padding: 0 4px; box-sizing: border-box; }
    .hero-form { grid-template-columns: 1fr 1fr; border-radius: 12px; }
    .hero-form-field { border-bottom: 1px solid rgba(255,255,255,0.1); padding: 10px 10px; border-right: none; }
    .hero-form-field:nth-child(1) { border-right: 1px solid rgba(255,255,255,0.1) !important; }
    .hero-form-field:nth-child(3) { grid-column: 1 / -1; }
    .hero-form-btn { grid-column: 1 / -1; padding: 14px 24px; justify-content: center; }
    /* Shrink counter widget so it fits inside a half-width column */
    .hero-counter { gap: 6px; }
    .hero-counter-btn { width: 24px; height: 24px; font-size: 16px; flex-shrink: 0; }
    .hero-counter-val { min-width: 0; font-size: 12px; white-space: nowrap; }
    .hero-form-field label { font-size: 9px; letter-spacing: 1.5px; margin-bottom: 4px; }
    .hero-dots, .hero-scroll-line, .hero-slide-counter { display: none; }
    .destinations-hero { grid-template-columns: 1fr; height: auto; }
    .dest-hero-card { height: 280px; }
    .dest-hero-card:first-child { grid-column: auto; }
    .testi-grid { grid-template-columns: 1fr; }
    .counters-grid, .counters-grid--3, .counters-grid--2 { grid-template-columns: repeat(2, 1fr); }
    .counter-item { border-bottom: 1px solid #f0ece3; }
    .why-features-grid { grid-template-columns: 1fr 1fr; }
    .why-top { grid-template-columns: 1fr; }
    .cta-double { grid-template-columns: 1fr; height: auto; }
    .cta-block { height: 360px; }
    /* Below tablet there is no room for five across — go back to wrapping,
       two per row, which is why `flex`/`min-width` are reset here. */
    .trust-inner { flex-wrap: wrap; }
    .trust-item {
        flex: 1 1 44%;
        justify-content: flex-start;
        padding: 12px 14px;
        border-right: none;
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }
    .trust-score { font-size: 19px; }
    .trust-label { font-size: 10.5px; }
    .trust-icon  { font-size: 19px; }
    .tours-section-header { flex-direction: column; align-items: flex-start; gap: 20px; }
    .testi-header { flex-direction: column; align-items: flex-start; gap: 16px; }
    .tours-section { padding: 60px 0 70px; }
    .why-section { padding: 60px 0; }
    .testimonials-section { padding: 60px 0; }
    .intro-section { padding: 50px 20px; }
    .dest-hero-overlay { padding: 20px 20px; }
    .dest-hero-name { font-size: 28px; }
    .why-feature { padding: 28px 20px; }
    .testi-card { padding: 24px; }
}

/* ── Tours CTA buttons ── */
.tours-cta-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    margin-top: 50px;
    flex-wrap: wrap;
}
.tours-cta-btn {
    white-space: nowrap;
}
@media (max-width: 768px) {
    .tours-cta-wrap {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 0 20px;
        margin-top: 36px;
    }
    .tours-cta-btn {
        justify-content: center;
        font-size: 12px !important;
        padding: 13px 24px !important;
        letter-spacing: 1px !important;
        white-space: nowrap;
    }
}

/* Extra-small phones: tighten further */
@media (max-width: 380px) {
    .hero-content { padding-top: 95px !important; }
    .hero-form-field { padding: 9px 8px !important; }
    .hero-form-field label { font-size: 8px !important; letter-spacing: 1px !important; }
    .hero-counter { gap: 4px !important; }
    .hero-counter-btn { width: 20px !important; height: 20px !important; font-size: 14px !important; }
    .hero-counter-val { font-size: 11px !important; }
}
</style>
@endpush

@section('content')

<!-- ══════════════════════════════════════════════
     HERO
══════════════════════════════════════════════ -->
<section class="hero">
    @php $heroSlides = \App\Models\HeroSlide::active()->get(); @endphp
    <div class="hero-slider" id="hero-slider">
        @forelse($heroSlides as $slide)
        <div class="hero-slide {{ $loop->first ? 'active' : '' }}"
             style="background-image:url('{{ $slide->image_url }}');background-position:center 50%;"></div>
        @empty
        <div class="hero-slide active" style="background-image:url('{{ asset('storage/tours/gallery/ngorongoro-05.jpeg') }}');background-position:center 50%;"></div>
        @endforelse
    </div>
    <div class="hero-overlay"></div>

    <!-- Slide counter -->
    <div class="hero-slide-counter" id="slide-counter">
        <div class="slide-number" id="slide-num">01</div>
        <div class="slide-label" id="slide-lbl">Safari Jeep · Serengeti</div>
    </div>

    <!-- Main content -->
    <div class="hero-content">
        <div class="hero-eyebrow">{{ \App\Models\Setting::get('home_hero_eyebrow','Individuelle Safaris in Tansania & private Touren auf Sansibar') }}</div>
        <h1 class="hero-title">
            {!! nl2br(e(\App\Models\Setting::get('home_hero_title','Ihr Traumurlaub in Tansania & Sansibar'))) !!}
        </h1>
        <p class="hero-subtitle">
            {{ \App\Models\Setting::get('home_hero_subtitle','Keine Vorkasse. Keine Verpflichtung. Kostenlose persönliche Beratung.') }}
        </p>

        <!-- Request form -->
        <div class="hero-form-wrap">
            <form action="{{ route('search') }}" method="GET" class="hero-form">
                <input type="hidden" name="q" value="">
                <div class="hero-form-field">
                    <label><i class="fas fa-user" style="margin-right:4px;"></i> Erwachsene</label>
                    <div class="hero-counter">
                        <button type="button" class="hero-counter-btn" onclick="heroAdjust('adults',-1)" aria-label="Weniger Erwachsene">−</button>
                        <span class="hero-counter-val" id="hero-adults-label">1 Erwachsener</span>
                        <button type="button" class="hero-counter-btn" onclick="heroAdjust('adults',1)" aria-label="Mehr Erwachsene">+</button>
                    </div>
                    <input type="hidden" name="adults" id="hero-adults" value="1">
                </div>
                <div class="hero-form-field">
                    <label><i class="fas fa-child" style="margin-right:4px;"></i> Kinder</label>
                    <div class="hero-counter">
                        <button type="button" class="hero-counter-btn" onclick="heroAdjust('children',-1)" aria-label="Weniger Kinder">−</button>
                        <span class="hero-counter-val" id="hero-children-label">0 Kinder</span>
                        <button type="button" class="hero-counter-btn" onclick="heroAdjust('children',1)" aria-label="Mehr Kinder">+</button>
                    </div>
                    <input type="hidden" name="children" id="hero-children" value="0">
                </div>
                <div class="hero-form-field">
                    <label><i class="fas fa-calendar" style="margin-right:4px;"></i> Reisedatum</label>
                    <input type="date" name="date" min="{{ date('Y-m-d') }}" placeholder="Wann reisen Sie?">
                </div>
                <button type="submit" class="hero-form-btn">
                    <i class="fas fa-paper-plane"></i> Anfragen
                </button>
            </form>
        </div>
    </div>

    <!-- Vertical slider dots (right side) -->
    <div class="hero-dots" id="hero-dots">
        <button class="hero-dot active" onclick="goToSlide(0)"></button>
        <button class="hero-dot" onclick="goToSlide(1)"></button>
        <button class="hero-dot" onclick="goToSlide(2)"></button>
        <button class="hero-dot" onclick="goToSlide(3)"></button>
        <button class="hero-dot" onclick="goToSlide(4)"></button>
    </div>

    <!-- Scroll line (left side) -->
    <div class="hero-scroll-line">
        <span>Scrollen</span>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     TRUST BAR
══════════════════════════════════════════════ -->
@php
    // Trust bar figures come from the two public review profiles, both stored
    // in settings so they match what a visitor sees if they click through:
    //  - Google      : google_rating / google_count
    //  - TripAdvisor : tripadvisor_rating / tripadvisor_count
    // These are deliberately NOT counted from the `google_reviews` table: that
    // table only holds the handful of reviews imported to show as cards below,
    // so counting rows reported 6 when the real profile has 61.
    $googleBiz    = \App\Models\Setting::get('google_business_url');
    $gCount       = (int) \App\Models\Setting::get('google_count', 0);
    $gRating      = (float) \App\Models\Setting::get('google_rating', 0) ?: null;
    $taUrl        = \App\Models\Setting::get('tripadvisor_url');
    $taCount      = (int) \App\Models\Setting::get('tripadvisor_count', 0);
    $taRating     = \App\Models\Setting::get('tripadvisor_rating');
    $starsFor     = fn ($v) => str_repeat('★', (int) round($v)) . str_repeat('☆', 5 - (int) round($v));
@endphp
<div class="trust-bar">
    <div class="trust-inner">
        @if($taCount > 0 && $taRating)
        <a class="trust-item" @if($taUrl) href="{{ $taUrl }}" target="_blank" rel="noopener" @endif
           style="text-decoration:none;color:inherit;{{ $taUrl ? 'cursor:pointer;' : '' }}"
           title="Unsere Bewertungen auf TripAdvisor ansehen">
            <i class="fas fa-star trust-icon" style="color:#fbbf24;"></i>
            <div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="trust-score">{{ number_format((float) $taRating, 1, ',', '.') }}</span>
                    <div class="trust-stars">{{ $starsFor($taRating) }}</div>
                </div>
                <div class="trust-label">TripAdvisor · {{ $taCount }} {{ $taCount === 1 ? 'Bewertung' : 'Bewertungen' }}</div>
            </div>
        </a>
        @endif
        @if($gCount > 0)
        <a class="trust-item" @if($googleBiz) href="{{ $googleBiz }}" target="_blank" rel="noopener" @endif
           style="text-decoration:none;color:inherit;{{ $googleBiz ? 'cursor:pointer;' : '' }}"
           title="Unsere Bewertungen auf Google ansehen">
            <i class="fab fa-google trust-icon" style="color:#4285f4;"></i>
            <div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="trust-score">{{ number_format($gRating, 1, ',', '.') }}</span>
                    <div class="trust-stars">{{ $starsFor($gRating) }}</div>
                </div>
                <div class="trust-label">Google · {{ $gCount }} {{ $gCount === 1 ? 'Bewertung' : 'Bewertungen' }}</div>
            </div>
        </a>
        @endif
        <div class="trust-item">
            <i class="fas fa-map-marked-alt trust-icon" style="color:var(--safari-gold);"></i>
            <div>
                <div class="trust-score" style="font-size:16px;line-height:1.2;">Lokal<br>vor Ort</div>
                <div class="trust-label">Harry ist auf Sansibar geboren und aufgewachsen</div>
            </div>
        </div>
        <div class="trust-item">
            <i class="fas fa-comments trust-icon" style="color:#10b981;"></i>
            <div>
                <div class="trust-score" style="font-size:16px;line-height:1.2;">Beratung<br>auf Deutsch</div>
                <div class="trust-label">Persönliche Planung in Ihrer Sprache</div>
            </div>
        </div>
        <div class="trust-item">
            <i class="fas fa-route trust-icon" style="color:#6ee7b7;"></i>
            <div>
                <div class="trust-score" style="font-size:16px;line-height:1.2;">Individuell<br>geplant</div>
                <div class="trust-label">Private Touren nach Ihren Wünschen</div>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════
     3 DESTINATION HERO CARDS
══════════════════════════════════════════════ -->
<div class="destinations-hero">
    <div class="dest-hero-card">
        @php $dImg=fn($k,$d)=>($v=\App\Models\Setting::get($k,$d))&&!str_starts_with($v,'http')?asset('storage/'.$v):$v; @endphp
        <img {!! \App\Support\Img::fromSetting('img_dest_serengeti', 'tours/gallery/ngorongoro-05.jpeg', '(max-width: 900px) 100vw, 33vw') !!} alt="Serengeti Safari" loading="lazy">
        <div class="dest-hero-overlay">
            <div class="dest-hero-tag"><i class="fas fa-paw" style="margin-right:6px;"></i>{{ \App\Models\Setting::get('home_dest_serengeti_tag','Nationalpark') }}</div>
            <div class="dest-hero-name">Serengeti</div>
            <div class="dest-hero-sub">{{ \App\Models\Setting::get('home_dest_serengeti_subtitle','Die Große Migration · 1,5 Mio. Gnus · Big Five Safari') }}</div>
            <a href="{{ route('safaris') }}" class="dest-hero-btn">Entdecken <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="dest-hero-card">
        <img {!! \App\Support\Img::fromSetting('img_dest_ngorongoro', 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=700&q=80', '(max-width: 900px) 100vw, 33vw') !!} alt="Ngorongoro Krater" loading="lazy">
        <div class="dest-hero-overlay">
            <div class="dest-hero-tag"><i class="fas fa-globe-africa" style="margin-right:6px;"></i>{{ \App\Models\Setting::get('home_dest_ngorongoro_tag','UNESCO Welterbe') }}</div>
            <div class="dest-hero-name">Ngorongoro</div>
            <div class="dest-hero-sub">{{ \App\Models\Setting::get('home_dest_ngorongoro_subtitle','Vulkankrater · Schwarzes Nashorn · Big Five') }}</div>
            <a href="{{ route('safaris') }}" class="dest-hero-btn">Entdecken <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="dest-hero-card">
        <img {!! \App\Support\Img::fromSetting('img_dest_zanzibar', 'https://images.unsplash.com/photo-1599640842225-85d111c60e6b?w=700&q=80', '(max-width: 900px) 100vw, 33vw') !!} alt="Sansibar" loading="lazy">
        <div class="dest-hero-overlay">
            <div class="dest-hero-tag"><i class="fas fa-umbrella-beach" style="margin-right:6px;"></i>{{ \App\Models\Setting::get('home_dest_zanzibar_tag','Inselparadies') }}</div>
            <div class="dest-hero-name">Sansibar</div>
            <div class="dest-hero-sub">{{ \App\Models\Setting::get('home_dest_zanzibar_subtitle','Weiße Strände · Gewürzinsel · Kultur') }}</div>
            <a href="https://harrydeutscherreiseleiter.com/" class="dest-hero-btn" target="_blank" rel="noopener">Entdecken <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════
     INTRO STATEMENT
══════════════════════════════════════════════ -->
<div style="background:white;">
    <div class="intro-section" data-aos="fade-up">
        <div class="section-badge" style="display:block;text-align:center;padding-left:0;margin-bottom:20px;">{{ \App\Models\Setting::get('home_intro_badge','Ihr Safari-Partner') }}</div>
        <h2>{{ \App\Models\Setting::get('home_intro_title','Ihr maßgeschneidertes Tansania-Abenteuer – persönlich geplant auf Deutsch') }}</h2>
        <p style="margin-top:20px;">
            {{ \App\Models\Setting::get('home_intro_text','Wir kennen Tansania wie unsere Westentasche. Von der Serengeti bis Sansibar, von luxuriösen Lodges bis zu authentischen Kulturerlebnissen – Safari Mit Harry plant Ihre Reise individuell, persönlich und in Ihrer Sprache. Keine Pauschalreisen, keine Kompromisse.') }}
        </p>
    </div>

    {{--
        "Bekannt aus" press strip.
        Renders ONLY when `home_seen_in` actually holds publications that have
        genuinely featured Safari Mit Harry. There is deliberately no default
        list: an unverified media mention is a trust claim, not decoration.
    --}}
    @php $seenIn = array_filter(array_map('trim', explode(',', (string) \App\Models\Setting::get('home_seen_in', '')))); @endphp
    @if(count($seenIn))
    <div class="seen-in" data-aos="fade-up">
        <div class="seen-in-inner">
            <span class="seen-in-label">Bekannt aus</span>
            <div class="seen-in-logos">
                @foreach($seenIn as $pub)
                <span class="seen-in-logo">{{ $pub }}</span>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

<!-- ══════════════════════════════════════════════
     POPULAR TOURS GRID
══════════════════════════════════════════════ -->
<section class="tours-section">
    <div class="tours-section-header">
        <div>
            <div class="section-badge" data-aos="fade-right">Beliebte Reisen</div>
            <h2 class="section-title" data-aos="fade-right" data-aos-delay="80">
                Unsere meistgebuchten <em>Safaris</em>
            </h2>
        </div>
        <a href="{{ route('safaris') }}" class="tour-discover-btn" data-aos="fade-left">
            Alle Reisen <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="tours-carousel">
    <div class="tours-track" id="tours-track">
        @php
        $heroImages = [
            'ngorongoro-krater-tagesausflug' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=600&q=80',
            'lake-manyara-tages-safari'      => 'https://images.unsplash.com/photo-1534177616072-ef7dc120449d?w=600&q=80',
            '6-tage-serengeti-ngorongoro-luxus-safari' => asset('storage/tours/gallery/serengeti-06.jpeg'),
            '10-tage-tansania-sansibar-kombi'=> 'https://images.unsplash.com/photo-1612892483236-52d32a0e0ac1?w=600&q=80',
            'sansibar-gewuerzfarm-stone-town'=> 'https://images.unsplash.com/photo-1504432842672-1a79f78e4084?w=600&q=80',
            'sansibar-mnemba-schnorcheln'    => 'https://images.unsplash.com/photo-1599640842225-85d111c60e6b?w=600&q=80',
        ];
        $fallback = asset('storage/tours/gallery/serengeti-06.jpeg');
        @endphp

        @forelse($featuredTours as $tour)
        <div class="tour-card">
            <div class="tour-card-img">
                <img {!! \App\Support\Img::attrs($tour->featured_image ?: 'tours/gallery/serengeti-06.jpeg', '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 33vw') !!}
                     alt="{{ $tour->title_de }}" loading="lazy">
                <div class="tour-card-price-tag">
                    ab <span>€{{ number_format($tour->adult_price, 0) }}</span> / Person
                </div>
                <button class="tour-card-wishlist" onclick="toggleWishlist({{ $tour->id }}, this)" title="Zur Wunschliste">
                    <i class="far fa-heart"></i>
                </button>
            </div>
            <div class="tour-card-body">
                <div class="tour-card-meta">
                    <span class="tour-card-dest">{{ $tour->location_de }}</span>
                    <span class="tour-card-duration"><i class="fas fa-clock"></i> {{ $tour->duration_de }}</span>
                </div>
                <div class="tour-card-title">
                    <a href="{{ route('tour.show', $tour->slug) }}">{{ $tour->title_de }}</a>
                </div>
                <div class="tour-card-excerpt">
                    {{ Str::limit($tour->overview_de, 120) }}
                </div>
                @if($tour->rating > 0)
                <div class="tour-card-rating">
                    <div class="tour-card-stars">
                        @for($i=1;$i<=5;$i++)<i class="{{ $i<=round($tour->rating)?'fas':'far' }} fa-star"></i>@endfor
                    </div>
                    <span class="tour-card-reviews">{{ number_format($tour->rating,1) }} ({{ $tour->review_count }} Bewertungen)</span>
                </div>
                @endif
                <div class="tour-card-footer">
                    <div>
                        <div class="tour-from">Ab pro Person</div>
                        <div style="display:flex;align-items:baseline;gap:4px;">
                            <span class="tour-price">€{{ number_format($tour->adult_price, 0) }}</span>
                            <span class="tour-price-per">EUR</span>
                        </div>
                    </div>
                    <a href="{{ route('tour.show', $tour->slug) }}" class="tour-discover-btn">
                        Entdecken <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:60px;color:#aaa;">
            <i class="fas fa-binoculars" style="font-size:48px;margin-bottom:16px;display:block;opacity:0.2;"></i>
            <p>Keine Touren verfügbar.</p>
        </div>
        @endforelse
    </div><!-- /.tours-track -->
    </div><!-- /.tours-carousel -->

    <!-- View all -->
    <div class="tours-cta-wrap" data-aos="fade-up">
        <a href="{{ route('safaris') }}" class="btn-safari btn-green tours-cta-btn">
            <i class="fas fa-binoculars"></i> Alle Tansania Safaris ansehen
        </a>
        <a href="https://harrydeutscherreiseleiter.com/" class="btn-safari tours-cta-btn" target="_blank" rel="noopener">
            <i class="fas fa-umbrella-beach"></i> Sansibar Touren
        </a>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     WHY US
══════════════════════════════════════════════ -->
<section class="why-section">
    <div class="why-inner">
        <div class="why-top">
            <div>
                <div class="section-badge" style="color:rgba(255,255,255,0.5);">Warum wir</div>
                <h2 class="section-title" style="color:white;font-size:clamp(34px,4vw,52px);">
                    Der Unterschied,<br>den Sie <em style="color:var(--safari-gold);">spüren werden</em>
                </h2>
                <p style="font-family:'Montserrat',sans-serif;font-size:15px;color:rgba(255,255,255,0.65);line-height:1.85;margin-top:16px;max-width:460px;">
                    Wir sind kein Massentourismusbüro. Jede Safari, die wir planen, ist einzigartig – abgestimmt auf Ihre Wünsche, Ihr Budget und Ihre Traumvorstellungen von Afrika.
                </p>
                <div style="margin-top:32px;">
                    <a href="{{ route('about') }}" class="btn-safari">
                        <i class="fas fa-arrow-right"></i> Mehr über uns
                    </a>
                </div>
            </div>
            <div>
                @php $whyImg=($v=\App\Models\Setting::get('img_why_us','tours/gallery/ngorongoro-05.jpeg'))&&!str_starts_with($v,'http')?asset('storage/'.$v):$v; @endphp
                <img src="{{ $whyImg }}"
                     alt="Gnu- und Zebraherden im Ngorongoro-Krater, Tansania"
                     style="width:100%;border-radius:16px;object-fit:cover;height:340px;box-shadow:0 20px 60px rgba(0,0,0,0.4);"
                     loading="lazy">
            </div>
        </div>

        <div class="why-features-grid" data-aos="fade-up">
            @foreach([
                ['icon'=>'language',    'title'=>'Beratung auf Deutsch', 'desc'=>'Planung und Betreuung auf Deutsch – von der ersten Anfrage bis zur Rückreise.'],
                ['icon'=>'user-friends','title'=>'Private Touren',       'desc'=>'Individuell geplante Safaris und private Touren auf Sansibar, ganz nach Ihren Wünschen.'],
                ['icon'=>'map-marked-alt','title'=>'Lokale Ortskenntnis','desc'=>'Harry ist auf Sansibar geboren und aufgewachsen – wir kennen Land, Leute und Kultur aus erster Hand.'],
                ['icon'=>'file-invoice','title'=>'Transparente Angebote','desc'=>'Klare Preise mit einer verständlichen Übersicht, welche Leistungen enthalten sind und welche nicht.'],
            ] as $f)
            <div class="why-feature">
                <div class="why-feature-icon">
                    <i class="fas fa-{{ $f['icon'] }}"></i>
                </div>
                <h4>{{ $f['title'] }}</h4>
                <p>{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════════════ -->
<section class="testimonials-section">
    <div class="testi-header">
        <div>
            <div class="section-badge" data-aos="fade-right">Echte Gäste · Echte Erlebnisse</div>
            <h2 class="section-title" data-aos="fade-right" data-aos-delay="80">
                Was unsere Gäste <em>berichten</em>
            </h2>
        </div>
        {{--
            Rating summary — each platform shown on its own line.
            There is deliberately no combined figure here: averaging two
            profiles with different review counts produces a number that
            appears nowhere public and cannot be checked by a visitor.
        --}}
        @php
            $rvGCount  = (int) \App\Models\Setting::get('google_count', 0);
            $rvGRate   = (float) \App\Models\Setting::get('google_rating', 0);
            $rvTaCount = (int) \App\Models\Setting::get('tripadvisor_count', 0);
            $rvTaRate  = (float) \App\Models\Setting::get('tripadvisor_rating', 0);
            $rvStars   = fn ($v) => str_repeat('★', (int) round($v)) . str_repeat('☆', 5 - (int) round($v));
        @endphp
        @if($rvGCount > 0 || $rvTaCount > 0)
        <div style="text-align:right;" data-aos="fade-left">
            @if($rvGCount > 0)
            <div style="display:flex;align-items:center;gap:8px;justify-content:flex-end;margin-bottom:4px;">
                <span style="color:#fbbf24;font-size:15px;">{{ $rvStars($rvGRate) }}</span>
                <span style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--safari-dark);">{{ number_format($rvGRate, 1, ',', '.') }}/5</span>
                <span style="font-family:'Montserrat',sans-serif;font-size:12px;color:#aaa;">Google · {{ $rvGCount }} {{ $rvGCount === 1 ? 'Bewertung' : 'Bewertungen' }}</span>
            </div>
            @endif
            @if($rvTaCount > 0)
            <div style="display:flex;align-items:center;gap:8px;justify-content:flex-end;">
                <span style="color:#fbbf24;font-size:15px;">{{ $rvStars($rvTaRate) }}</span>
                <span style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:var(--safari-dark);">{{ number_format($rvTaRate, 1, ',', '.') }}/5</span>
                <span style="font-family:'Montserrat',sans-serif;font-size:12px;color:#aaa;">TripAdvisor · {{ $rvTaCount }} {{ $rvTaCount === 1 ? 'Bewertung' : 'Bewertungen' }}</span>
            </div>
            @endif
        </div>
        @endif
    </div>

    @php
        $gBiz = \App\Models\Setting::get('google_business_url');

        /* Prefer imported Google/TripAdvisor reviews (featured first). Fall back to
           reviews left on the site itself if none have been imported yet. The
           platform badge now reflects the review's real source instead of being
           assigned by row position. */
        /* All visible reviews  the carousel scrolls through them. */
        $external = \App\Models\GoogleReview::visible()->orderByDesc('is_featured')->ordered()->get();

        $testimonials = $external->map(fn($r) => (object) [
            'rating'   => $r->rating,
            'title'    => null,
            'content'  => $r->content,
            'name'     => $r->author_name,
            'country'  => $r->author_country,
            'initials' => $r->initials,
            'tour'     => null,
            'platform' => $r->source_label,
            'is_google'=> $r->source === 'google',
            'url'      => $r->review_url ?: ($r->source === 'google' ? $gBiz : null),
        ]);

        if ($testimonials->isEmpty()) {
            $testimonials = $featuredReviews->map(fn($r) => (object) [
                'rating'   => $r->rating,
                'title'    => $r->title,
                'content'  => $r->content,
                'name'     => $r->reviewer_name,
                'country'  => $r->reviewer_country,
                'initials' => mb_strtoupper(mb_substr($r->reviewer_name, 0, 1)),
                'tour'     => $r->tour?->title_de,
                'platform' => null,
                'is_google'=> false,
                'url'      => null,
            ]);
        }
    @endphp

    <div class="testi-carousel" id="testi-carousel">
    <div class="testi-track" id="testi-track">
        @forelse($testimonials as $review)
        <div class="testi-card">
            <div class="testi-quote-icon">"</div>
            <div class="testi-stars">
                @for($i=1;$i<=5;$i++)<i class="{{ $i<=$review->rating?'fas':'far' }} fa-star"></i>@endfor
            </div>
            @if($review->title)
            <div style="font-family:'Cormorant Garamond',serif;font-size:19px;font-weight:700;color:var(--safari-dark);">
                {{ $review->title }}
            </div>
            @endif
            {{-- Full text: visually clamped by CSS, expandable via the button below --}}
            <div class="testi-text">"{{ $review->content }}"</div>
            <button type="button" class="testi-more" data-more>Mehr lesen</button>
            @if($review->tour)
            <div class="testi-tour"><i class="fas fa-route" style="margin-right:5px;"></i>{{ $review->tour }}</div>
            @endif
            <div class="testi-author">
                <div class="testi-avatar">{{ $review->initials }}</div>
                <div style="flex:1;">
                    <div class="testi-name">{{ $review->name }}</div>
                    <div class="testi-meta">
                        @if($review->country)
                        <i class="fas fa-map-marker-alt" style="font-size:10px;color:var(--safari-gold);"></i>
                        {{ $review->country }}
                        @endif
                    </div>
                </div>
                @if($review->platform)
                    @if($review->url)
                    <a class="testi-platform {{ $review->is_google ? 'google' : 'tripadvisor' }}"
                       href="{{ $review->url }}" target="_blank" rel="noopener"
                       style="text-decoration:none;" title="Auf {{ $review->platform }} ansehen">
                        <i class="{{ $review->is_google ? 'fab fa-google' : 'fas fa-circle' }}" @if(!$review->is_google) style="font-size:8px;" @endif></i> {{ $review->platform }}
                    </a>
                    @else
                    <div class="testi-platform {{ $review->is_google ? 'google' : 'tripadvisor' }}">
                        <i class="{{ $review->is_google ? 'fab fa-google' : 'fas fa-circle' }}" @if(!$review->is_google) style="font-size:8px;" @endif></i> {{ $review->platform }}
                    </div>
                    @endif
                @endif
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:40px;color:#aaa;width:100%;">Noch keine Bewertungen.</div>
        @endforelse
    </div><!-- /.testi-track -->
    </div><!-- /.testi-carousel -->

    <div class="testi-dots" id="testi-dots"></div>

    @php $googleReviewsUrl = \App\Models\Setting::get('google_business_url'); @endphp
    <div style="text-align:center;margin-top:44px;display:flex;gap:14px;justify-content:center;flex-wrap:wrap;" data-aos="fade-up">
        @if($googleReviewsUrl)
        <a href="{{ $googleReviewsUrl }}" target="_blank" rel="noopener" class="tour-discover-btn" style="display:inline-flex;">
            <i class="fab fa-google"></i> Bewertungen auf Google
        </a>
        @endif
        <a href="{{ route('about') }}" class="tour-discover-btn" style="display:inline-flex;">
            Alle Bewertungen lesen <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     COUNTERS
══════════════════════════════════════════════ -->
{{--
    Counters.
    Every figure below is derived from data we actually hold, and is printed
    server-side as plain text. There is no `data-count` attribute any more, so
    the numbers are already correct in the first painted frame — the old markup
    rendered a literal "0" and relied on JavaScript to count up to the real
    value, which is what produced the "0+" seen by visitors.
    Unverifiable vanity metrics (guest totals, countries of origin) have been
    dropped rather than estimated.
--}}
@php
    // No review counter here. Google (61) and TripAdvisor (7) are shown
    // separately in the trust bar and above the review cards; adding them into
    // a single figure would be a number that exists on neither platform.
    $cTours = \App\Models\Tour::where('is_active', true)->count();
    $cYears = (int) ($stats['years'] ?? 0);
@endphp
<section class="counters-section">
    <div class="counters-grid counters-grid--2">
        <div class="counter-item" data-aos="fade-up" data-aos-delay="0">
            <div class="counter-icon"><i class="fas fa-route"></i></div>
            <div class="counter-number">{{ $cTours }}</div>
            <div class="counter-label">Safari- &amp; Sansibar-Touren</div>
        </div>
        @if($cYears > 0)
        <div class="counter-item" data-aos="fade-up" data-aos-delay="100">
            <div class="counter-icon"><i class="fas fa-award"></i></div>
            <div class="counter-number">{{ $cYears }}</div>
            <div class="counter-label">Jahre Erfahrung</div>
        </div>
        @endif
    </div>
</section>

<!-- ══════════════════════════════════════════════
     CTA DOUBLE BLOCK
══════════════════════════════════════════════ -->
<div class="cta-double">
    <!-- CTA 1: Tailor-made trip -->
    <div class="cta-block">
        @php $cta1=($v=\App\Models\Setting::get('img_cta_1','https://images.unsplash.com/photo-1612892483236-52d32a0e0ac1?w=900&q=80'))&&!str_starts_with($v,'http')?asset('storage/'.$v):$v; @endphp
        <div class="cta-block-bg" style="background-image:url('{{ $cta1 }}');"></div>
        <div class="cta-block-overlay" style="background:linear-gradient(135deg,rgba(31,77,58,0.88),rgba(26,26,26,0.6));"></div>
        <div class="cta-block-content">
            <div class="cta-block-eyebrow" style="color:var(--safari-gold);">Maßgeschneidert</div>
            <div class="cta-block-title" style="color:white;">Planen Sie Ihre<br><em style="color:var(--safari-gold);font-style:italic;">individuelle Safari</em></div>
            <div class="cta-block-sub" style="color:rgba(255,255,255,0.75);">Kein Pauschalpaket. Wir gestalten Ihre Traumreise nach Ihren Wünschen – kostenlos und unverbindlich.</div>
            <a href="{{ route('contact') }}" class="btn-safari">
                <i class="fas fa-paper-plane"></i> Kostenlose Anfrage
            </a>
        </div>
    </div>

    <!-- CTA 2: WhatsApp -->
    <div class="cta-block">
        @php $cta2=($v=\App\Models\Setting::get('img_cta_2',asset('storage/tours/gallery/ngorongoro-05.jpeg')))&&!str_starts_with($v,'http')?asset('storage/'.$v):$v; @endphp
        <div class="cta-block-bg" style="background-image:url('{{ $cta2 }}');"></div>
        <div class="cta-block-overlay" style="background:linear-gradient(135deg,rgba(26,26,26,0.82),rgba(31,77,58,0.5));"></div>
        <div class="cta-block-content">
            <div class="cta-block-eyebrow" style="color:var(--safari-gold);">Direkt sprechen</div>
            <div class="cta-block-title" style="color:white;">Sprechen Sie mit<br><em style="color:var(--safari-gold);font-style:italic;">Ihrem Safari-Experten</em></div>
            <div class="cta-block-sub" style="color:rgba(255,255,255,0.75);">Unser deutschsprachiges Team steht Ihnen per WhatsApp, E-Mail oder Telefon zur Verfügung.</div>
            <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}?text=Hallo! Ich plane eine Safari in Tansania und möchte mehr erfahren."
               target="_blank" class="btn-safari" style="background:#25D366;border-color:#25D366;color:white;">
                <i class="fab fa-whatsapp"></i> WhatsApp schreiben
            </a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    var LABELS = [
        'Safari Jeep · Serengeti',
        'Löwen · Masai Mara',
        'Sansibar · Türkises Meer',
        'Elefanten · Serengeti',
        'Giraffen · Tansania'
    ];

    var current  = 0;
    var slides   = Array.prototype.slice.call(document.querySelectorAll('.hero-slide'));
    var dots     = Array.prototype.slice.call(document.querySelectorAll('.hero-dot'));
    var numEl    = document.getElementById('slide-num');
    var lblEl    = document.getElementById('slide-lbl');
    var total    = slides.length;

    if (total === 0) return; // nothing to do

    /* Public so onclick="goToSlide(n)" on buttons works */
    window.goToSlide = function (idx) {
        if (idx === current) return;

        /* Remove active from old slide */
        slides[current].classList.remove('active');
        if (dots[current]) dots[current].classList.remove('active');

        current = ((idx % total) + total) % total; // safe modulo

        /* Activate new slide */
        slides[current].classList.add('active');
        if (dots[current]) dots[current].classList.add('active');

        /* Update counter label */
        if (numEl) numEl.textContent = String(current + 1).padStart(2, '0');
        if (lblEl) lblEl.textContent = LABELS[current] || '';
    };

    /* Auto-advance every 5 s */
    var timer = setInterval(function () {
        window.goToSlide(current + 1);
    }, 5000);

    /* Pause on hover */
    var heroEl = document.querySelector('.hero');
    if (heroEl) {
        heroEl.addEventListener('mouseenter', function () { clearInterval(timer); });
        heroEl.addEventListener('mouseleave', function () {
            timer = setInterval(function () { window.goToSlide(current + 1); }, 5000);
        });
    }

})();

/* ── Tours step-slider ── */
(function () {
    var carousel = document.querySelector('.tours-carousel');
    var track    = document.getElementById('tours-track');
    if (!carousel || !track) return;

    var GAP      = 26;
    var origCards = Array.prototype.slice.call(track.children);
    if (!origCards.length) return;

    var clones = [], perView = 1, cardW = 0, idx = 0, busy = false, timer = null;

    function getPerView() { return window.innerWidth >= 768 ? 4 : 1; }

    function setup() {
        /* remove old clones */
        clones.forEach(function (c) { c.parentNode && c.parentNode.removeChild(c); });
        clones = [];

        perView = getPerView();
        /* offsetWidth excludes margin, so this fills the carousel exactly */
        cardW   = (carousel.offsetWidth - GAP * (perView - 1)) / perView;

        origCards.forEach(function (c) { c.style.width = cardW + 'px'; });

        /* append one duplicate set for seamless wrap */
        origCards.forEach(function (c) {
            var cl = c.cloneNode(true);
            cl.setAttribute('aria-hidden', 'true');
            cl.style.width = cardW + 'px';
            track.appendChild(cl);
            clones.push(cl);
        });

        idx  = 0;
        busy = false;
        track.style.transition = 'none';
        track.style.transform  = 'translateX(0)';
    }

    function step() { return cardW + GAP; }

    function next() {
        if (busy) return;
        busy = true;
        idx++;

        track.style.transition = 'transform 0.65s cubic-bezier(0.25,0.46,0.45,0.94)';
        track.style.transform  = 'translateX(' + (-idx * step()) + 'px)';

        /* after slide finishes: if we entered clone territory, jump to real start */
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

    setup();
    startTimer();

    var rto;
    window.addEventListener('resize', function () {
        clearTimeout(rto);
        rto = setTimeout(function () { stopTimer(); setup(); startTimer(); }, 250);
    });
})();

/* ── Testimonial step-slider ──────────────────────────────────────────
   Mirrors the tours slider: clones one set of cards for a seamless wrap,
   auto-advances, pauses on hover, supports swipe and dot navigation.     */
(function () {
    var carousel = document.getElementById('testi-carousel');
    var track    = document.getElementById('testi-track');
    var dotsWrap = document.getElementById('testi-dots');
    if (!carousel || !track) return;

    var GAP = 24;
    var origCards = Array.prototype.slice.call(track.children).filter(function (c) {
        return c.classList && c.classList.contains('testi-card');
    });
    if (origCards.length === 0) return;

    var clones = [], perView = 1, cardW = 0, idx = 0, busy = false, timer = null;

    function getPerView() {
        if (window.innerWidth >= 1024) return 3;
        if (window.innerWidth >= 640)  return 2;
        return 1;
    }

    /* Nothing to scroll if everything already fits */
    function isStatic() { return origCards.length <= getPerView(); }

    function buildDots() {
        if (!dotsWrap) return;
        dotsWrap.innerHTML = '';
        if (isStatic()) return;
        origCards.forEach(function (_, i) {
            var b = document.createElement('button');
            b.className = 'testi-dot' + (i === 0 ? ' active' : '');
            b.type = 'button';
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
        /* Read the real padding rather than assuming it  it differs on mobile. */
        var cs   = window.getComputedStyle(carousel);
        var pad  = parseFloat(cs.paddingLeft) + parseFloat(cs.paddingRight);
        cardW    = (carousel.clientWidth - pad - GAP * (perView - 1)) / perView;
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

    /* Show "Mehr lesen" only on cards whose text is actually cut off.
       Runs after widths are set, and covers clones too. */
    function refreshMoreButtons() {
        Array.prototype.forEach.call(track.children, function (card) {
            var txt = card.querySelector('.testi-text');
            var btn = card.querySelector('[data-more]');
            if (!txt || !btn) return;
            card.classList.remove('expanded');
            btn.textContent = 'Mehr lesen';
            btn.classList.toggle('show', txt.scrollHeight > txt.clientHeight + 2);
        });
    }

    /* Delegated so cloned cards work without re-binding */
    track.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-more]');
        if (!btn) return;
        var card = btn.closest('.testi-card');
        if (!card) return;
        var open = card.classList.toggle('expanded');
        btn.textContent = open ? 'Weniger anzeigen' : 'Mehr lesen';
        stop();   /* don't slide away while the visitor is reading */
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

    function next() { goTo(idx + 1); }

    /* Don't auto-advance while a review is expanded for reading. */
    function hasExpanded() { return !!track.querySelector('.testi-card.expanded'); }
    function start() { if (!isStatic() && !hasExpanded()) timer = setInterval(next, 5000); }
    function stop()  { clearInterval(timer); }
    function restart() { stop(); start(); }

    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', start);

    /* Swipe */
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

window.heroAdjust = function (field, delta) {
    var min = field === 'adults' ? 1 : 0;
    var max = field === 'adults' ? 12 : 6;
    var hiddenEl = document.getElementById('hero-' + field);
    var valEl    = document.getElementById('hero-' + field + '-label');
    if (!hiddenEl || !valEl) return;
    var current = parseInt(hiddenEl.value, 10) || min;
    current = Math.max(min, Math.min(max, current + delta));
    hiddenEl.value = current;
    if (field === 'adults') {
        valEl.textContent = current + (current === 1 ? ' Erwachsener' : ' Erwachsene');
    } else {
        valEl.textContent = current === 0 ? '0 Kinder' : current + (current === 1 ? ' Kind' : ' Kinder');
    }
};
</script>
@endpush
