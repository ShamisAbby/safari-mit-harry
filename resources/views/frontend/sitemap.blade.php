<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ url('/ueber-uns') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ url('/tansania-safaris') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ url('/tansania-safaris/tagesausfluege') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ url('/tansania-safaris/mehrtaegige-safaris') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    {{-- The Sansibar tours live on a separate domain. A sitemap may only list
         URLs on its own host, and /sansibar-touren is a redirect, so neither
         belongs here. The link in the navigation is what passes authority. --}}
    <url>
        <loc>{{ url('/kontakt') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    @foreach($tours as $tour)
    <url>
        <loc>{{ url('/tour/' . $tour->slug) }}</loc>
        <lastmod>{{ $tour->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach
</urlset>
