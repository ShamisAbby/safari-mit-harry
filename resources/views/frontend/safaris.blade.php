@extends('layouts.frontend')
@section('title', 'Tansania Safaris | Safari Mit Harry')
@section('meta_description', 'Entdecken Sie unsere Tansania Safari-Pakete – Tagesausflüge und mehrtägige Safaris in der Serengeti, Ngorongoro und mehr.')

@push('head')
<style>
.tours-listing-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}
@media (max-width: 1100px) {
    .tours-listing-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .tours-listing-grid { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .safaris-filter-bar { gap: 10px !important; margin-bottom: 30px !important; }
    .safaris-filter-bar select { min-width: 140px !important; font-size: 12px !important; }
    .safaris-section { padding: 50px 0 !important; }
}
</style>
@endpush

@section('content')
<section style="height:55vh;min-height:420px;position:relative;display:flex;align-items:flex-end;background-image:url('{{ asset('storage/tours/gallery/serengeti-06.jpeg') }}');background-size:cover;background-position:center;">
    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.85) 40%,rgba(0,0,0,0.2));"></div>
    <div style="position:relative;z-index:1;max-width:1400px;margin:0 auto;padding:0 30px 60px;width:100%;">
        <div class="section-badge" style="color:rgba(255,255,255,0.6);">Tansania Safaris</div>
        <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(40px,5vw,68px);font-weight:700;color:white;margin:12px 0 20px;line-height:1.1;">
            Erleben Sie die <em style="color:var(--safari-gold);">wilde Natur</em> Tansanias
        </h1>
        <div style="display:flex;gap:24px;flex-wrap:wrap;">
            <a href="{{ route('safaris.daytrips') }}" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);padding:10px 20px;border-radius:50px;font-size:13px;font-weight:600;letter-spacing:1px;text-decoration:none;backdrop-filter:blur(10px);transition:all 0.3s;" onmouseover="this.style.background='var(--safari-gold)';this.style.color='var(--safari-dark)'" onmouseout="this.style.background='rgba(255,255,255,0.15)';this.style.color='white'">
                <i class="fas fa-sun"></i> Tagesausflüge
            </a>
            <a href="{{ route('safaris.multiday') }}" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);padding:10px 20px;border-radius:50px;font-size:13px;font-weight:600;letter-spacing:1px;text-decoration:none;backdrop-filter:blur(10px);transition:all 0.3s;" onmouseover="this.style.background='var(--safari-gold)';this.style.color='var(--safari-dark)'" onmouseout="this.style.background='rgba(255,255,255,0.15)';this.style.color='white'">
                <i class="fas fa-tent"></i> Mehrtägige Safaris
            </a>
        </div>
    </div>
</section>

<section class="safaris-section" style="padding:80px 0;background:#f8f6f3;">
    <div style="max-width:1400px;margin:0 auto;padding:0 30px;">
        <!-- Filters -->
        <form method="GET" class="safaris-filter-bar" style="display:flex;gap:16px;margin-bottom:50px;flex-wrap:wrap;align-items:center;">
            <div>
                <select name="category" onchange="this.form.submit()" style="padding:12px 20px;border:2px solid #f0f0f0;border-radius:50px;font-family:'Montserrat',sans-serif;font-size:13px;font-weight:600;outline:none;background:white;cursor:pointer;min-width:180px;">
                    <option value="">Alle Kategorien</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name_de }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="sort" onchange="this.form.submit()" style="padding:12px 20px;border:2px solid #f0f0f0;border-radius:50px;font-family:'Montserrat',sans-serif;font-size:13px;font-weight:600;outline:none;background:white;cursor:pointer;min-width:180px;">
                    <option value="">Sortieren</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Preis: aufsteigend</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Preis: absteigend</option>
                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Beste Bewertung</option>
                </select>
            </div>
            <span style="font-size:13px;color:#888;">{{ $tours->total() }} Touren gefunden</span>
        </form>

        @if($tours->isEmpty())
        <div style="text-align:center;padding:80px;color:#888;">
            <i class="fas fa-binoculars" style="font-size:64px;opacity:0.2;margin-bottom:20px;display:block;"></i>
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:32px;margin-bottom:10px;">Keine Touren gefunden</h3>
            <p>Versuchen Sie es mit anderen Filteroptionen.</p>
        </div>
        @else
        <div class="tours-listing-grid">
            @foreach($tours as $tour)
            <div class="tour-card" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                <div class="tour-card-image">
                    <img {!! \App\Support\Img::attrs($tour->featured_image ?: 'tours/gallery/'.['serengeti-06','ngorongoro-09','lake-manyara-01','tarangire-08'][$loop->index % 4].'.jpeg', '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 33vw') !!}
                         alt="{{ $tour->title_de }}" loading="lazy">
                    <div class="tour-card-badge">{{ $tour->category->name_de }}</div>
                    <button class="tour-card-wishlist" onclick="toggleWishlist({{ $tour->id }}, this)">
                        <i class="far fa-heart"></i>
                    </button>
                    <div class="tour-card-overlay"></div>
                </div>
                <div class="tour-card-body">
                    <div class="tour-card-category">{{ $tour->location_de }}</div>
                    <h3 class="tour-card-title">
                        <a href="{{ route('tour.show', $tour->slug) }}" style="text-decoration:none;color:inherit;">{{ $tour->title_de }}</a>
                    </h3>
                    <div class="tour-card-meta">
                        <span class="tour-card-meta-item"><i class="fas fa-clock"></i> {{ $tour->duration_de }}</span>
                        <span class="tour-card-meta-item"><i class="fas fa-users"></i> {{ $tour->min_pax }}-{{ $tour->max_pax }}</span>
                        {{-- Guide language, per tour. Hidden when not yet confirmed. --}}
                        @if($tour->guide_language_short)
                        <span class="tour-card-meta-item"><i class="fas fa-language"></i> {{ $tour->guide_language_short }}</span>
                        @endif
                    </div>
                    @if($tour->rating > 0)
                    <div class="tour-card-rating">
                        <div class="stars">
                            @for($i=1;$i<=5;$i++)<i class="{{ $i<=round($tour->rating)?'fas':'far' }} fa-star"></i>@endfor
                        </div>
                        <span style="font-size:12px;color:#888;">({{ $tour->review_count }})</span>
                    </div>
                    @endif
                    <div class="tour-card-footer">
                        <div class="tour-card-price">
                            <div class="from">ab</div>
                            <div><span class="amount">€{{ number_format($tour->adult_price, 0) }}</span><span class="per"> / Pers.</span></div>
                        </div>
                        <a href="{{ route('tour.show', $tour->slug) }}" class="btn-safari btn-green" style="padding:9px 18px;font-size:12px;">Details</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top:60px;">{{ $tours->links() }}</div>
        @endif
    </div>
</section>
@endsection
