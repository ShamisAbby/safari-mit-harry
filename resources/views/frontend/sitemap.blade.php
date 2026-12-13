<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@php
    $static = [
        [url('/'), '1.0'],
        [url('/tansania-safaris'), '0.9'],
        [url('/tansania-safaris/tagesausfluege'), '0.9'],
        [url('/tansania-safaris/mehrtaegige-safaris'), '0.9'],
        [url('/ueber-uns'), '0.7'],
        [url('/kontakt'), '0.6'],
    ];
@endphp
@foreach($static as [$loc, $prio])
    <url>
        <loc>{{ $loc }}</loc>
@if($lastTourUpdate)
        <lastmod>{{ $lastTourUpdate }}</lastmod>
@endif
        <priority>{{ $prio }}</priority>
    </url>
@endforeach
{{-- The Sansibar tours live on a separate domain (harrydeutscherreiseleiter.com).
     A sitemap may only list URLs on its own host, and /sansibar-touren is a
     redirect, so neither belongs here. --}}
@foreach($tours as $tour)
    <url>
        <loc>{{ url('/tour/' . $tour->slug) }}</loc>
        <lastmod>{{ $tour->updated_at->toAtomString() }}</lastmod>
        <priority>0.8</priority>
@php
        $imgs = collect([$tour->featured_image ? $tour->featured_image_url : null])
            ->merge($tour->galleries->map(fn ($g) => asset('storage/' . $g->image)))
            ->filter()->unique()->take(10);
@endphp
@foreach($imgs as $imgUrl)
        <image:image><image:loc>{{ $imgUrl }}</image:loc></image:image>
@endforeach
    </url>
@endforeach
</urlset>
