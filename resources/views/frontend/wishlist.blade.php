@extends('layouts.frontend')
@section('nav_solid','1')   {{-- light page: keep the nav readable --}}
@section('title', 'Meine Wunschliste | Safari Mit Harry')
@section('robots', 'noindex, follow')

@section('content')
<div style="padding-top:80px;background:#f8f6f3;min-height:80vh;">
<div style="max-width:1400px;margin:0 auto;padding:60px 30px;">
    <div class="section-badge">Wunschliste</div>
    <h1 style="font-family:'Cormorant Garamond',serif;font-size:48px;font-weight:700;margin:10px 0 40px;">
        Meine <em style="color:var(--safari-gold);">Lieblingstouren</em>
    </h1>

    @if($tours->isEmpty())
    <div style="text-align:center;padding:80px;background:white;border-radius:20px;">
        <i class="far fa-heart" style="font-size:64px;color:#e2e8f0;margin-bottom:20px;display:block;"></i>
        <h3 style="font-family:'Cormorant Garamond',serif;font-size:32px;margin-bottom:12px;">Ihre Wunschliste ist leer</h3>
        <p style="color:#888;margin-bottom:24px;">Speichern Sie Ihre Lieblingstouren mit dem Herz-Symbol auf jeder Tour-Karte.</p>
        <a href="{{ route('safaris') }}" class="btn-safari btn-green">Touren entdecken</a>
    </div>
    @else
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:30px;">
        @foreach($tours as $tour)
        <div class="tour-card">
            <div class="tour-card-image">
                <img {!! \App\Support\Img::attrs($tour->featured_image ?: 'tours/gallery/serengeti-06.jpeg', '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 33vw') !!} alt="{{ $tour->title_de }}" loading="lazy">
                <div class="tour-card-badge">{{ $tour->category->name_de }}</div>
                <button class="tour-card-wishlist active" onclick="toggleWishlist({{ $tour->id }}, this)">
                    <i class="fas fa-heart"></i>
                </button>
            </div>
            <div class="tour-card-body">
                <h3 class="tour-card-title">
                    <a href="{{ route('tour.show', $tour->slug) }}" style="text-decoration:none;color:inherit;">{{ $tour->title_de }}</a>
                </h3>
                <div class="tour-card-meta">
                    <span class="tour-card-meta-item"><i class="fas fa-clock"></i> {{ $tour->duration_de }}</span>
                </div>
                <div class="tour-card-footer">
                    <div class="tour-card-price">
                        <div class="from">ab</div>
                        <div><span class="amount">€{{ number_format($tour->adult_price, 0) }}</span></div>
                    </div>
                    <a href="{{ route('booking.create', $tour->slug) }}" class="btn-safari btn-green" style="padding:9px 18px;font-size:12px;">Buchen</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
</div>
@endsection
