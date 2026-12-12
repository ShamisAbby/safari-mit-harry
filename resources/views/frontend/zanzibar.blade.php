@extends('layouts.frontend')
@section('title', 'Sansibar Touren | Safari Mit Harry')
@section('meta_description', 'Entdecken Sie Sansibar mit Safari Mit Harry – Schnorcheln, Stone Town, Gewürzfarmen, Sonnenuntergang Dhau-Kreuzfahrten und mehr.')

@section('content')
<!-- Hero -->
<section style="height:70vh;min-height:500px;position:relative;display:flex;align-items:center;background-image:url('https://images.unsplash.com/photo-1599640842225-85d111c60e6b?w=1920&q=80');background-size:cover;background-position:center;">
    <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(31,77,58,0.7),rgba(26,26,26,0.5));"></div>
    <div style="position:relative;z-index:1;max-width:1400px;margin:0 auto;padding:0 30px;">
        <div class="section-badge" style="color:rgba(255,255,255,0.7);">Sansibar Touren</div>
        <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(44px,6vw,80px);font-weight:700;color:white;margin:12px 0 20px;line-height:1.1;">
            Sansibar –<br><em style="color:var(--safari-gold);">Inselparadies</em> im Indischen Ozean
        </h1>
        <p style="color:rgba(255,255,255,0.8);font-size:17px;line-height:1.7;max-width:600px;margin-bottom:36px;">
            Türkisfarbenes Wasser, weiße Sandstrände und eine faszinierende Geschichte – Sansibar ist der perfekte Abschluss für jede Tansania-Reise.
        </p>
        <a href="#touren" class="btn-safari">
            <i class="fas fa-umbrella-beach"></i> Touren entdecken
        </a>
    </div>
</section>

<!-- Features Bar -->
<section style="background:var(--safari-green);padding:30px 0;">
    <div style="max-width:1400px;margin:0 auto;padding:0 30px;display:flex;justify-content:space-around;flex-wrap:wrap;gap:20px;">
        @foreach([['fas fa-water','Türkisblaues Meer'],['fas fa-landmark','UNESCO Stone Town'],['fas fa-leaf','Gewürzfarm Touren'],['fas fa-fish','Mnemba Atoll Schnorcheln'],['fas fa-ship','Dhau Kreuzfahrten']] as $feature)
        <div style="display:flex;align-items:center;gap:12px;color:white;">
            <i class="{{ $feature[0] }}" style="color:var(--safari-gold);font-size:20px;"></i>
            <span style="font-size:14px;font-weight:600;letter-spacing:0.5px;">{{ $feature[1] }}</span>
        </div>
        @endforeach
    </div>
</section>

<!-- Tours -->
<section id="touren" style="padding:80px 0;background:#f8f6f3;">
    <div style="max-width:1400px;margin:0 auto;padding:0 30px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:50px;flex-wrap:wrap;gap:20px;">
            <div>
                <div class="section-badge">Sansibar Touren</div>
                <h2 class="section-title" style="margin-top:8px;">Unsere Sansibar-<em>Erlebnisse</em></h2>
            </div>
            <form method="GET" style="display:flex;gap:12px;">
                <select name="sort" onchange="this.form.submit()" style="padding:11px 18px;border:2px solid #f0f0f0;border-radius:50px;font-family:'Montserrat',sans-serif;font-size:13px;font-weight:600;outline:none;background:white;cursor:pointer;">
                    <option value="">Sortieren</option>
                    <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>Preis aufsteigend</option>
                    <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Preis absteigend</option>
                    <option value="rating" {{ request('sort')=='rating'?'selected':'' }}>Bewertung</option>
                </select>
            </form>
        </div>

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:30px;">
            @forelse($tours as $tour)
            <div class="tour-card" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                <div class="tour-card-image">
                    <img src="https://images.unsplash.com/photo-{{ ['1599640842225-85d111c60e6b','1504432842672-1a79f78e4084','1516026672322-bc52d61a55d5','1547471080-7cc2caa01a7e'][$loop->index % 4] }}?w=600&q=80"
                         alt="{{ $tour->title_de }}" loading="lazy">
                    <div class="tour-card-badge" style="background:var(--safari-green);color:white;">Sansibar</div>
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
                    <p style="font-size:13px;line-height:1.7;color:#888;margin-bottom:14px;">
                        {{ Str::limit($tour->overview_de, 120) }}
                    </p>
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
                        <div class="stars">@for($i=1;$i<=5;$i++)<i class="{{ $i<=round($tour->rating)?'fas':'far' }} fa-star"></i>@endfor</div>
                        <span style="font-size:12px;color:#888;">({{ $tour->review_count }})</span>
                    </div>
                    @endif
                    <div class="tour-card-footer">
                        <div class="tour-card-price">
                            <div class="from">ab</div>
                            <div><span class="amount">€{{ number_format($tour->adult_price, 0) }}</span><span class="per"> / Pers.</span></div>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <a href="{{ route('tour.show', $tour->slug) }}" class="btn-safari btn-green" style="padding:9px 18px;font-size:12px;">Details</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column:1/-1;text-align:center;padding:80px;color:#888;">
                <i class="fas fa-umbrella-beach" style="font-size:64px;opacity:0.2;display:block;margin-bottom:20px;"></i>
                <h3 style="font-family:'Cormorant Garamond',serif;font-size:32px;">Keine Touren verfügbar</h3>
            </div>
            @endforelse
        </div>

        @if($tours->hasPages())
        <div style="margin-top:60px;">{{ $tours->links() }}</div>
        @endif
    </div>
</section>

<!-- Zanzibar Info -->
<section style="padding:100px 0;background:var(--safari-dark);">
    <div style="max-width:1300px;margin:0 auto;padding:0 30px;text-align:center;">
        <div class="section-badge" style="color:rgba(255,255,255,0.6);" data-aos="fade-up">Über Sansibar</div>
        <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(36px,4vw,54px);font-weight:700;color:white;margin:10px 0 20px;" data-aos="fade-up" data-aos-delay="100">
            Die <em style="color:var(--safari-gold);">Gewürzinsel</em> des Indischen Ozeans
        </h2>
        <p style="color:rgba(255,255,255,0.7);font-size:16px;line-height:1.9;max-width:800px;margin:0 auto 60px;" data-aos="fade-up" data-aos-delay="150">
            Sansibar – bestehend aus den Hauptinseln Unguja und Pemba – ist ein Archipel vor der Küste Tansanias. Als ehmaliges Handelszentrum zwischen Afrika, Arabien und Indien verbindet die Insel eine reiche Geschichte mit atemberaubender Natur.
        </p>
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:30px;" data-aos="fade-up" data-aos-delay="200">
            @foreach([['fas fa-map-marker-alt','Lage','Ostafrika, Indischer Ozean'],['fas fa-thermometer-half','Klima','Tropisch, 25-32°C'],['fas fa-comments','Sprachen','Swahili & Arabisch'],['fas fa-flag','Status','Teil von Tansania']] as $info)
            <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:16px;padding:28px;transition:all 0.3s;" onmouseover="this.style.background='rgba(212,160,23,0.1)';this.style.borderColor='rgba(212,160,23,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.05)';this.style.borderColor='rgba(255,255,255,0.1)'">
                <i class="{{ $info[0] }}" style="font-size:28px;color:var(--safari-gold);margin-bottom:16px;display:block;"></i>
                <div style="font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.5);margin-bottom:8px;">{{ $info[1] }}</div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;color:white;">{{ $info[2] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
