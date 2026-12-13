@extends('layouts.frontend')
@section('title', ($query ? 'Suchergebnisse für "' . $query . '"' : 'Safari Suche') . ' | Safari Mit Harry')
@section('robots', 'noindex, follow')

@push('head')
<style>
/* ── Search header banner ─────────────────────────────────────── */
.search-header {
    background: linear-gradient(135deg, #0f1a13 0%, #1c2e1f 100%);
    padding: 100px 0 48px;
    position: relative;
    overflow: hidden;
}
.search-header::after {
    content: '';
    position: absolute;
    bottom: -1px; left: 0; right: 0;
    height: 48px;
    background: #f8f6f3;
    clip-path: ellipse(55% 100% at 50% 100%);
}
.search-header-inner {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 30px;
    position: relative;
    z-index: 1;
}
.search-header-label {
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--safari-gold);
    margin-bottom: 12px;
}
.search-header h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(28px, 4vw, 44px);
    font-weight: 700;
    color: white;
    margin-bottom: 28px;
    line-height: 1.2;
}
.search-header h1 em { color: var(--safari-gold); font-style: normal; }

/* ── Refinement bar ───────────────────────────────────────────── */
.search-refine-bar {
    background: white;
    border-radius: 60px;
    padding: 6px 6px 6px 22px;
    display: flex;
    align-items: center;
    gap: 10px;
    max-width: 620px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.25);
}
.search-refine-bar input[type="text"] {
    flex: 1;
    border: none;
    outline: none;
    font-family: 'Montserrat', sans-serif;
    font-size: 14px;
    color: var(--safari-dark);
    background: transparent;
    min-width: 0;
}
.search-refine-bar input::placeholder { color: #aaa; }
.search-refine-btn {
    background: var(--safari-gold);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 11px 26px;
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    cursor: pointer;
    white-space: nowrap;
    transition: background 0.2s;
}
.search-refine-btn:hover { background: var(--safari-green); }

/* ── Body ─────────────────────────────────────────────────────── */
.search-body {
    background: #f8f6f3;
    min-height: 60vh;
    padding: 48px 0 80px;
}
.search-body-inner {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 30px;
}

/* ── Toolbar ──────────────────────────────────────────────────── */
.search-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}
.search-count {
    font-family: 'Montserrat', sans-serif;
    font-size: 13px;
    color: #888;
}
.search-count strong { color: var(--safari-dark); font-weight: 700; }
.search-sort-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
}
.search-sort-label {
    font-family: 'Montserrat', sans-serif;
    font-size: 11px;
    font-weight: 600;
    color: #aaa;
    text-transform: uppercase;
    letter-spacing: 1px;
    white-space: nowrap;
}
.search-sort-select {
    border: 1.5px solid #e8e4dc;
    border-radius: 50px;
    padding: 7px 16px;
    font-family: 'Montserrat', sans-serif;
    font-size: 12px;
    color: var(--safari-dark);
    background: white;
    outline: none;
    cursor: pointer;
    appearance: none;
    padding-right: 30px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23aaa' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
}

/* ── Filter chips ─────────────────────────────────────────────── */
.search-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 32px;
}
.search-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: white;
    border: 1.5px solid #e0ddd6;
    border-radius: 50px;
    padding: 7px 16px;
    font-family: 'Montserrat', sans-serif;
    font-size: 12px;
    font-weight: 600;
    color: var(--safari-dark);
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
}
.search-chip i { color: var(--safari-gold); font-size: 11px; }
.search-chip-reset {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: transparent;
    border: 1.5px solid #e0ddd6;
    border-radius: 50px;
    padding: 7px 14px;
    font-family: 'Montserrat', sans-serif;
    font-size: 12px;
    font-weight: 600;
    color: #bbb;
    text-decoration: none;
    transition: all 0.2s;
}
.search-chip-reset:hover { border-color: #c0392b; color: #c0392b; }

/* ── Card grid ────────────────────────────────────────────────── */
.search-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
}
@media (max-width: 1100px) { .search-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px)  { .search-grid { grid-template-columns: 1fr; } }

/* ── Card styles ──────────────────────────────────────────────── */
.s-card {
    border-radius: 16px;
    overflow: hidden;
    background: white;
    box-shadow: 0 2px 20px rgba(0,0,0,0.07);
    display: flex;
    flex-direction: column;
    transition: transform 0.4s cubic-bezier(0.25,0.46,0.45,0.94), box-shadow 0.4s;
}
.s-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,0.13); }
.s-card-img { position: relative; height: 220px; overflow: hidden; }
.s-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; display: block; }
.s-card:hover .s-card-img img { transform: scale(1.06); }
.s-card-badge {
    position: absolute; top: 14px; left: 14px;
    background: rgba(15,26,19,0.88); color: white;
    font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 700;
    padding: 5px 14px; border-radius: 50px;
    backdrop-filter: blur(8px);
}
.s-card-badge em { color: var(--safari-gold); font-style: normal; }
.s-card-category-badge {
    position: absolute; top: 14px; right: 14px;
    background: var(--safari-green); color: white;
    font-family: 'Montserrat', sans-serif; font-size: 10px; font-weight: 700;
    padding: 4px 11px; border-radius: 50px; letter-spacing: 0.5px;
    text-transform: uppercase;
}
.s-card-body { padding: 20px 22px; flex: 1; display: flex; flex-direction: column; }
.s-card-meta { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; flex-wrap: wrap; }
.s-card-dest {
    font-family: 'Montserrat', sans-serif; font-size: 10px; font-weight: 700;
    letter-spacing: 2px; text-transform: uppercase; color: var(--safari-green);
}
.s-card-dur {
    font-family: 'Montserrat', sans-serif; font-size: 11px; color: #bbb;
    display: flex; align-items: center; gap: 4px;
}
.s-card-title {
    font-family: 'Cormorant Garamond', serif; font-size: 20px; font-weight: 700;
    color: var(--safari-dark); line-height: 1.3; margin-bottom: 8px; flex: 1;
}
.s-card-title a { text-decoration: none; color: inherit; }
.s-card-title a:hover { color: var(--safari-green); }
.s-card-excerpt {
    font-family: 'Montserrat', sans-serif; font-size: 13px; color: #999;
    line-height: 1.6; margin-bottom: 16px;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.s-card-stars { display: flex; align-items: center; gap: 6px; margin-bottom: 14px; }
.s-card-stars-icons { color: #fbbf24; font-size: 11px; }
.s-card-stars-label { font-family: 'Montserrat', sans-serif; font-size: 11px; color: #bbb; }
.s-card-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding-top: 14px; border-top: 1px solid #f3f3f3;
}
.s-card-price-label { font-family: 'Montserrat', sans-serif; font-size: 10px; color: #bbb; text-transform: uppercase; letter-spacing: 1px; }
.s-card-price { display: flex; align-items: baseline; gap: 4px; }
.s-card-price-num { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 700; color: var(--safari-green); line-height: 1; }
.s-card-price-cur { font-family: 'Montserrat', sans-serif; font-size: 11px; color: #bbb; }
.s-card-btn {
    display: inline-flex; align-items: center; gap: 6px;
    font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 700;
    letter-spacing: 1.5px; text-transform: uppercase; color: var(--safari-dark);
    text-decoration: none; padding: 9px 18px;
    border: 1.5px solid #e0e0e0; border-radius: 50px; transition: all 0.3s;
    white-space: nowrap;
}
.s-card-btn:hover { background: var(--safari-green); border-color: var(--safari-green); color: white; }

/* ── Empty state ──────────────────────────────────────────────── */
.search-empty {
    text-align: center;
    padding: 80px 24px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 20px rgba(0,0,0,0.06);
}
.search-empty-icon { font-size: 60px; color: #ddd; margin-bottom: 20px; display: block; }
.search-empty h3 { font-family: 'Cormorant Garamond', serif; font-size: 30px; margin-bottom: 12px; color: var(--safari-dark); }
.search-empty p { color: #999; font-family: 'Montserrat', sans-serif; font-size: 13px; margin-bottom: 28px; }
.search-empty-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

/* ── Mobile adjustments ───────────────────────────────────────── */
@media (max-width: 768px) {
    .search-header { padding: 90px 0 44px; }
    .search-header-inner { padding: 0 16px; }
    .search-body-inner { padding: 0 16px; }
    .search-toolbar { flex-direction: column; align-items: flex-start; }
}
</style>
@endpush

@section('content')

{{-- ── Dark header banner ───────────────────────────────────────── --}}
<div class="search-header">
    <div class="search-header-inner">
        <div class="search-header-label">Safari Suche</div>
        @if($query)
        <h1>Ergebnisse für <em>"{{ $query }}"</em></h1>
        @else
        <h1>Passende <em>Safari-Pakete</em> finden</h1>
        @endif

        {{-- Refine search bar --}}
        <form action="{{ route('search') }}" method="GET" class="search-refine-bar">
            <input type="hidden" name="adults"   value="{{ $adults }}">
            <input type="hidden" name="children" value="{{ $children }}">
            <input type="hidden" name="date"     value="{{ $date }}">
            <i class="fas fa-search" style="color:#ccc;flex-shrink:0;"></i>
            <input type="text" name="q" placeholder="Stichwort suchen…" value="{{ $query }}">
            <button type="submit" class="search-refine-btn">Suchen</button>
        </form>
    </div>
</div>

{{-- ── Results body ─────────────────────────────────────────────── --}}
<div class="search-body">
<div class="search-body-inner">

    {{-- Active filter chips --}}
    @if($adults > 0 || $children > 0 || $date)
    <div class="search-chips">
        @if($adults > 0)
        <span class="search-chip">
            <i class="fas fa-user"></i>
            {{ $adults }} {{ $adults === 1 ? 'Erwachsener' : 'Erwachsene' }}
        </span>
        @endif
        @if($children > 0)
        <span class="search-chip">
            <i class="fas fa-child"></i>
            {{ $children }} {{ $children === 1 ? 'Kind' : 'Kinder' }}
        </span>
        @endif
        @if($date)
        <span class="search-chip">
            <i class="fas fa-calendar-alt"></i>
            {{ \Carbon\Carbon::parse($date)->format('d.m.Y') }}
        </span>
        @endif
        <a href="{{ route('search') }}" class="search-chip-reset">
            <i class="fas fa-times"></i> Zurücksetzen
        </a>
    </div>
    @endif

    {{-- Toolbar: count + sort --}}
    <div class="search-toolbar">
        <p class="search-count">
            <strong>{{ $tours->total() }}</strong>
            {{ $tours->total() === 1 ? 'Paket' : 'Pakete' }} gefunden
        </p>
        <div class="search-sort-wrap">
            <span class="search-sort-label">Sortieren:</span>
            <form action="{{ route('search') }}" method="GET" id="sort-form">
                <input type="hidden" name="q"        value="{{ $query }}">
                <input type="hidden" name="adults"   value="{{ $adults }}">
                <input type="hidden" name="children" value="{{ $children }}">
                <input type="hidden" name="date"     value="{{ $date }}">
                <select name="sort" class="search-sort-select" onchange="document.getElementById('sort-form').submit()">
                    <option value="">Empfohlen</option>
                    <option value="price_asc"  {{ request('sort') === 'price_asc'  ? 'selected' : '' }}>Preis: aufsteigend</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Preis: absteigend</option>
                    <option value="rating"     {{ request('sort') === 'rating'     ? 'selected' : '' }}>Beste Bewertung</option>
                    <option value="newest"     {{ request('sort') === 'newest'     ? 'selected' : '' }}>Neueste zuerst</option>
                </select>
            </form>
        </div>
    </div>

    @if($tours->isEmpty())
    {{-- Empty state --}}
    <div class="search-empty">
        <i class="fas fa-binoculars search-empty-icon"></i>
        <h3>Keine Pakete gefunden</h3>
        <p>Versuchen Sie andere Suchkriterien oder stöbern Sie durch alle unsere Touren.</p>
        <div class="search-empty-btns">
            <a href="{{ route('safaris') }}" class="btn-safari btn-green">Alle Safaris</a>
            <a href="{{ route('search') }}" class="btn-safari">Filter zurücksetzen</a>
        </div>
    </div>
    @else

    {{-- Cards grid --}}
    <div class="search-grid">
        @foreach($tours as $tour)
        <div class="s-card" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">

            <div class="s-card-img">
                <img {!! \App\Support\Img::attrs($tour->featured_image ?: 'tours/gallery/serengeti-06.jpeg', '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 33vw') !!}
                     alt="{{ $tour->title_de }}" loading="lazy">
                <div class="s-card-badge">ab <em>€{{ number_format($tour->adult_price, 0) }}</em> / Person</div>
                @if($tour->category)
                <div class="s-card-category-badge">{{ $tour->category->name_de ?? $tour->category->name }}</div>
                @endif
            </div>

            <div class="s-card-body">
                <div class="s-card-meta">
                    <span class="s-card-dest">{{ $tour->location_de }}</span>
                    <span class="s-card-dur"><i class="fas fa-clock"></i> {{ $tour->duration_de }}</span>
                    {{-- Guide language, per tour. Hidden when not yet confirmed. --}}
                    @if($tour->guide_language_short)
                    <span class="s-card-dur"><i class="fas fa-language"></i> {{ $tour->guide_language_short }}</span>
                    @endif
                </div>

                <div class="s-card-title">
                    <a href="{{ route('tour.show', $tour->slug) }}">{{ $tour->title_de }}</a>
                </div>

                <div class="s-card-excerpt">{{ Str::limit(strip_tags($tour->overview_de), 110) }}</div>

                @if($tour->rating > 0)
                <div class="s-card-stars">
                    <span class="s-card-stars-icons">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= round($tour->rating) ? 'fas' : 'far' }} fa-star"></i>
                        @endfor
                    </span>
                    <span class="s-card-stars-label">{{ number_format($tour->rating, 1) }} ({{ $tour->review_count }})</span>
                </div>
                @endif

                <div class="s-card-footer">
                    <div>
                        <div class="s-card-price-label">Ab pro Person</div>
                        <div class="s-card-price">
                            <span class="s-card-price-num">€{{ number_format($tour->adult_price, 0) }}</span>
                            <span class="s-card-price-cur">EUR</span>
                        </div>
                    </div>
                    <a href="{{ route('tour.show', $tour->slug) }}" class="s-card-btn">
                        Entdecken <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($tours->hasPages())
    <div style="margin-top:56px;">
        {{ $tours->appends(['q' => $query, 'adults' => $adults, 'children' => $children, 'date' => $date, 'sort' => request('sort')])->links() }}
    </div>
    @endif

    @endif

</div>
</div>
@endsection
