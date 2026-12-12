@extends('layouts.frontend')
@section('title', 'Tagesausflüge Tansania | Safari Mit Harry')
@section('meta_description', \App\Models\Setting::get('seo_desc_daytrips', 'Tagesausflüge ab Sansibar: Safari im Mikumi- oder Nyerere-Nationalpark, inklusive Flug und privaten Transfers.'))

@push('head')
<style>
.tours-listing-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}
.listing-section { padding: 80px 0; background: #f8f6f3; }
@media (max-width: 1100px) {
    .tours-listing-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .tours-listing-grid { grid-template-columns: 1fr; }
    .listing-section { padding: 50px 0; }
}
@media (max-width: 768px) {
    .listing-hero-content { padding: 0 16px 40px !important; }
}
</style>
@endpush

@section('content')
<section style="height:50vh;min-height:400px;position:relative;display:flex;align-items:flex-end;background-image:url('{{ asset('storage/tours/gallery/tarangire-08.jpeg') }}');background-size:cover;background-position:center;">
    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.8),rgba(0,0,0,0.2));"></div>
    <div class="listing-hero-content" style="position:relative;z-index:1;max-width:1400px;margin:0 auto;padding:0 30px 60px;width:100%;">
        <div class="section-badge" style="color:rgba(255,255,255,0.6);">Safari</div>
        <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(40px,5vw,68px);font-weight:700;color:white;margin:10px 0;line-height:1.1;">
            Tagesausflüge in <em style="color:var(--safari-gold);">Tansania</em>
        </h1>
        <p style="color:rgba(255,255,255,0.75);font-size:16px;">Unvergessliche Eintagessafaris – perfekt für Ihr erstes Wildniserlebnis</p>
    </div>
</section>
<section class="listing-section">
    <div style="max-width:1400px;margin:0 auto;padding:0 30px;">
        <div class="tours-listing-grid">
            @forelse($tours as $tour)
            <div class="tour-card" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                <div class="tour-card-image">
                    <img {!! \App\Support\Img::attrs($tour->featured_image ?: 'tours/gallery/'.['tarangire-08','lake-manyara-01','serengeti-06'][$loop->index % 3].'.jpeg', '(max-width: 640px) 100vw, (max-width: 1100px) 50vw, 33vw') !!} alt="{{ $tour->title_de }}" loading="lazy">
                    <div class="tour-card-badge">Tagesausflug</div>
                    <div class="tour-card-overlay"></div>
                </div>
                <div class="tour-card-body">
                    <h3 class="tour-card-title">
                        <a href="{{ route('tour.show', $tour->slug) }}" style="text-decoration:none;color:inherit;">{{ $tour->title_de }}</a>
                    </h3>
                    <div class="tour-card-meta">
                        <span class="tour-card-meta-item"><i class="fas fa-clock"></i> {{ $tour->duration_de }}</span>
                        <span class="tour-card-meta-item"><i class="fas fa-map-marker-alt"></i> {{ $tour->location_de }}</span>
                        {{-- Guide language, per tour. Hidden when not yet confirmed. --}}
                        @if($tour->guide_language_short)
                        <span class="tour-card-meta-item"><i class="fas fa-language"></i> {{ $tour->guide_language_short }}</span>
                        @endif
                    </div>
                    <div class="tour-card-footer">
                        <div class="tour-card-price">
                            <div class="from">ab</div>
                            <div><span class="amount">€{{ number_format($tour->adult_price, 0) }}</span><span class="per"> / Pers.</span></div>
                        </div>
                        <a href="{{ route('tour.show', $tour->slug) }}" class="btn-safari btn-green" style="padding:9px 18px;font-size:12px;">Details</a>
                    </div>
                </div>
            </div>
            @empty
            <p>Keine Tagesausflüge verfügbar.</p>
            @endforelse
        </div>
        @if($tours->hasPages())<div style="margin-top:40px;">{{ $tours->links() }}</div>@endif
    </div>
</section>
@endsection
