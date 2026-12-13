<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>@yield('title', 'Safari Mit Harry | Luxus Tansania Safari & Sansibar Touren')</title>
    <meta name="description" content="@yield('meta_description', 'Erleben Sie die Magie Afrikas mit Safari Mit Harry. Luxus Safaris in der Serengeti, Ngorongoro und traumhafte Sansibar Touren.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Tansania Safari, Sansibar Urlaub, Serengeti Safari, Ngorongoro, Afrika Luxus Safari')">
    {{-- Pages that should not appear in Google set @section('robots', 'noindex, follow'). --}}
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="alternate" hreflang="de" href="@yield('canonical', url()->current())">
    <link rel="alternate" hreflang="x-default" href="@yield('canonical', url()->current())">

    @php
        $gscVerify  = trim((string) \App\Models\Setting::get('google_site_verification', ''));
        $bingVerify = trim((string) \App\Models\Setting::get('bing_site_verification', ''));
    @endphp
    @if($gscVerify)<meta name="google-site-verification" content="{{ $gscVerify }}">@endif
    @if($bingVerify)<meta name="msvalidate.01" content="{{ $bingVerify }}">@endif

    <!-- Open Graph / social previews -->
    @php $ogImage = trim($__env->yieldContent('og_image')) ?: asset('images/og-safari.jpg'); @endphp
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', 'Safari Mit Harry')">
    <meta property="og:description" content="@yield('og_description', 'Luxus Tansania Safari & Sansibar Touren')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="@yield('og_title', 'Safari Mit Harry')">
    <meta property="og:site_name" content="Safari Mit Harry">
    <meta property="og:locale" content="de_DE">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'Safari Mit Harry')">
    <meta name="twitter:description" content="@yield('og_description', 'Luxus Tansania Safari & Sansibar Touren')">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Favicon -->
    @php
        $faviconVal = \App\Models\Setting::get('site_favicon', '');
        $faviconUrl = $faviconVal ? (str_starts_with($faviconVal,'http') ? $faviconVal : asset('storage/'.$faviconVal)) : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/x-icon" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">

    {{-- Organisation schema.
         Built from stored settings so the rating can never drift from what the
         trust bar shows. aggregateRating is emitted ONLY when we hold real
         review figures: a fabricated rating is a manual-action risk, and Google
         requires the same rating to be visible on the page. --}}
    @php
        $schemaGCount  = (int) \App\Models\Setting::get('google_count', 0);
        $schemaGRating = (float) \App\Models\Setting::get('google_rating', 0);
        $schemaSame    = array_values(array_filter([
            \App\Models\Setting::get('google_business_url'),
            \App\Models\Setting::get('tripadvisor_url'),
            \App\Models\Setting::get('facebook_url'),
            \App\Models\Setting::get('instagram_url'),
        ]));
        $schemaOrg = [
            '@context'    => 'https://schema.org',
            '@type'       => 'TravelAgency',
            '@id'         => url('/').'#organisation',
            'name'        => 'Safari Mit Harry',
            'url'         => url('/'),
            'description' => 'Deutschsprachiger Anbieter für individuelle Safaris in Tansania und private Touren auf Sansibar.',
            'image'       => asset('images/og-safari.jpg'),
            'priceRange'  => '€€-€€€',
            'areaServed'  => [
                ['@type' => 'Country', 'name' => 'Tansania'],
                ['@type' => 'Place',   'name' => 'Sansibar'],
            ],
            'knowsLanguage' => ['de', 'en', 'sw'],
        ];
        if ($logo = \App\Models\Setting::get('site_logo')) {
            $schemaOrg['logo'] = str_starts_with($logo, 'http') ? $logo : asset('storage/'.$logo);
        }
        if ($tel = \App\Models\Setting::get('contact_phone')) {
            $schemaOrg['telephone'] = $tel;
        }
        if ($mail = \App\Models\Setting::get('contact_email')) {
            $schemaOrg['email'] = $mail;
        }
        if ($schemaSame) {
            $schemaOrg['sameAs'] = $schemaSame;
        }
        if ($schemaGCount > 0 && $schemaGRating > 0) {
            $schemaOrg['aggregateRating'] = [
                '@type'       => 'AggregateRating',
                'ratingValue' => number_format($schemaGRating, 1, '.', ''),
                'reviewCount' => $schemaGCount,
                'bestRating'  => '5',
                'worstRating' => '1',
            ];
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaOrg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode([
        '@context'   => 'https://schema.org',
        '@type'      => 'WebSite',
        '@id'        => url('/').'#website',
        'name'       => 'Safari Mit Harry',
        'url'        => url('/'),
        'inLanguage' => 'de-DE',
        'publisher'  => ['@id' => url('/').'#organisation'],
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => url('/suche').'?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    {{-- Google Analytics 4 with Consent Mode v2 (DSGVO): nothing is stored and
         no analytics cookies are set until the visitor accepts the banner. --}}
    @php $ga4 = trim((string) \App\Models\Setting::get('google_analytics', '')); @endphp
    @if(preg_match('/^G-[A-Z0-9]+$/i', $ga4))
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){ dataLayer.push(arguments); }
        gtag('consent', 'default', {
            ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
            analytics_storage: 'denied', wait_for_update: 500
        });
        try { if (localStorage.getItem('smh_consent') === 'granted') {
            gtag('consent', 'update', { analytics_storage: 'granted' });
        } } catch (e) {}
        gtag('js', new Date());
        gtag('config', @json($ga4), { anonymize_ip: true });
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4 }}"></script>
    @endif

    {{-- Per-page breadcrumb trail, supplied by the page via @section('breadcrumbs'). --}}
    @hasSection('breadcrumb_json')
    <script type="application/ld+json">@yield('breadcrumb_json')</script>
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

    <!-- Main CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $c = fn($k,$d) => \App\Models\Setting::get($k,$d);
        // Derive rgba from hex for --safari-dark-80
        $darkHex = ltrim($c('color_dark','#1A1A1A'),'#');
        $dr=hexdec(substr($darkHex,0,2)); $dg=hexdec(substr($darkHex,2,2)); $db=hexdec(substr($darkHex,4,2));
    @endphp
    <style>
        :root {
            --safari-green:       {{ $c('color_green','#1F4D3A') }};
            --safari-green-light: {{ $c('color_green_light','#2D6B52') }};
            --safari-gold:        {{ $c('color_gold','#D4A017') }};
            --safari-gold-light:  {{ $c('color_gold_light','#E8B84B') }};
            --safari-sand:        {{ $c('color_sand','#E9DFC8') }};
            --safari-sand-dark:   {{ $c('color_sand_dark','#D5C9AD') }};
            --safari-white:       {{ $c('color_white','#FFFFFF') }};
            --safari-dark:        {{ $c('color_dark','#1A1A1A') }};
            --safari-dark-80:     rgba({{ $dr }},{{ $dg }},{{ $db }},0.8);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Montserrat', sans-serif;
            color: var(--safari-dark);
            background: #fff;
            /* MUST be `clip`, not `hidden`. Per spec, `overflow-x: hidden` forces
               overflow-y to compute to `auto` (writing `visible` does not override
               this), which makes <body> a scroll container and silently breaks
               position:sticky for every descendant. `clip` blocks horizontal
               scrolling without creating a scroll container, so sticky keeps working. */
            overflow-x: clip;
            overflow-y: visible;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cormorant Garamond', serif;
        }

        /* ===== NAVIGATION ===== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            transition: all 0.4s ease;
            /* 8px (was 20px) so the logo can be ~84px tall inside the same
               100px bar. Height is unchanged — only the padding gives way. */
            padding: 8px 0;
            height: 100px;
        }

        .navbar.scrolled {
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
            padding: 8px 0;
        }

        /* Always-solid variant for pages with no dark hero behind the nav. */
        .navbar.navbar-solid {
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
            padding: 8px 0;
        }

        .navbar.scrolled .nav-logo,
        .navbar.scrolled .nav-link,
        .navbar.navbar-solid .nav-logo,
        .navbar.navbar-solid .nav-link {
            color: var(--safari-dark) !important;
        }

        .navbar.scrolled .nav-link:hover,
        .navbar.navbar-solid .nav-link:hover {
            color: var(--safari-gold) !important;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 700;
            color: white;
            text-decoration: none;
            letter-spacing: 1px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }

        .nav-logo span {
            color: var(--safari-gold);
        }

        /* Logo image.
           The bar keeps its 100px height; the logo is enlarged by reclaiming the
           navbar's own vertical padding instead (20px → 8px), so the mark grows
           from 48px to 84px without the header getting any taller. */
        .nav-logo-img {
            height: 84px;
            max-width: 300px;
            width: auto;
            object-fit: contain;
            display: block;
            transition: height 0.3s ease;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 35px;
            list-style: none;
        }

        /* Mobile-only elements  hidden on desktop */
        .mobile-nav-header { display: none; }
        .mobile-nav-cta-wrap { display: none; }
        .mobile-nav-icon { display: none; }

        .nav-link {
            font-family: 'Montserrat', sans-serif;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--safari-gold);
            transition: width 0.3s;
        }

        .nav-link:hover::after { width: 100%; }
        .nav-link:hover { color: var(--safari-gold) !important; }

        .dropdown { position: relative; }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 220px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s;
            padding: 10px 0;
            border-top: 3px solid var(--safari-gold);
            list-style: none;
        }

        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu a {
            display: block;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 500;
            color: var(--safari-dark);
            text-decoration: none;
            transition: all 0.2s;
            letter-spacing: 0.5px;
        }

        .dropdown-menu a:hover {
            background: var(--safari-sand);
            color: var(--safari-green);
            padding-left: 28px;
        }

        .nav-cta {
            background: var(--safari-gold);
            color: var(--safari-dark) !important;
            padding: 10px 24px !important;
            border-radius: 50px;
            font-weight: 700 !important;
            letter-spacing: 1px;
            transition: all 0.3s !important;
        }

        .nav-cta:hover {
            background: var(--safari-green) !important;
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212,160,23,0.4);
        }

        .nav-cta::after { display: none !important; }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 5px;
        }

        .hamburger span {
            display: block;
            width: 28px;
            height: 2px;
            background: white;
            transition: all 0.3s;
            border-radius: 2px;
        }

        .navbar.scrolled .hamburger span,
        .navbar.navbar-solid .hamburger span { background: var(--safari-dark); }

        /* ===== BUTTONS ===== */
        .btn-safari {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 32px;
            background: var(--safari-gold);
            color: var(--safari-dark);
            font-family: 'Montserrat', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 50px;
            border: 2px solid var(--safari-gold);
            cursor: pointer;
            transition: all 0.35s;
        }

        .btn-safari:hover {
            background: transparent;
            color: var(--safari-gold);
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(212,160,23,0.4);
        }

        .btn-safari-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 30px;
            background: transparent;
            color: white;
            font-family: 'Montserrat', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 50px;
            border: 2px solid rgba(255,255,255,0.7);
            cursor: pointer;
            transition: all 0.35s;
        }

        .btn-safari-outline:hover {
            background: white;
            color: var(--safari-dark);
            transform: translateY(-3px);
        }

        .btn-green {
            background: var(--safari-green);
            color: white;
            border-color: var(--safari-green);
        }

        .btn-green:hover {
            background: transparent;
            color: var(--safari-green);
        }

        /* ===== SECTION STYLES ===== */
        .section-badge {
            display: inline-block;
            font-family: 'Montserrat', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--safari-gold);
            margin-bottom: 16px;
            position: relative;
            padding-left: 40px;
        }

        .section-badge::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 1px;
            background: var(--safari-gold);
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(36px, 5vw, 58px);
            font-weight: 700;
            line-height: 1.15;
            color: var(--safari-dark);
            margin-bottom: 20px;
        }

        .section-title span { color: var(--safari-gold); }
        .section-title em { font-style: italic; color: var(--safari-green); }

        .section-desc {
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            line-height: 1.8;
            color: #666;
            max-width: 600px;
        }

        /* ===== TOUR CARD ===== */
        .tour-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
        }

        .tour-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 60px rgba(0,0,0,0.15);
        }

        .tour-card-image {
            position: relative;
            overflow: hidden;
            height: 250px;
        }

        .tour-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .tour-card:hover .tour-card-image img {
            transform: scale(1.08);
        }

        .tour-card-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background: var(--safari-gold);
            color: var(--safari-dark);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 50px;
        }

        .tour-card-wishlist {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 38px;
            height: 38px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .tour-card-wishlist:hover { background: white; transform: scale(1.1); }
        .tour-card-wishlist.active { color: #e74c3c; }

        .tour-card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
            height: 100px;
        }

        .tour-card-body {
            padding: 22px;
        }

        .tour-card-category {
            font-size: 11px;
            font-weight: 600;
            color: var(--safari-green);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .tour-card-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--safari-dark);
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .tour-card-meta {
            display: flex;
            gap: 16px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .tour-card-meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #888;
            font-weight: 500;
        }

        .tour-card-meta-item i { color: var(--safari-gold); font-size: 13px; }

        .tour-card-rating {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 16px;
        }

        .stars { color: var(--safari-gold); font-size: 14px; }

        .tour-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 16px;
            border-top: 1px solid #f0f0f0;
        }

        .tour-card-price {
            font-family: 'Cormorant Garamond', serif;
        }

        .tour-card-price .from { font-size: 11px; color: #888; font-family: 'Montserrat'; }
        .tour-card-price .amount { font-size: 26px; font-weight: 700; color: var(--safari-green); }
        .tour-card-price .currency { font-size: 14px; color: #888; }
        .tour-card-price .per { font-size: 11px; color: #888; font-family: 'Montserrat'; }

        /* ===== GOLD DIVIDER ===== */
        .gold-divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 20px 0;
        }

        .gold-divider::before,
        .gold-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--safari-gold), transparent);
        }

        .gold-divider i { color: var(--safari-gold); font-size: 18px; }

        /* ===== FLOATING WHATSAPP ===== */
        .floating-whatsapp {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
            width: 60px;
            height: 60px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 30px rgba(37,211,102,0.5);
            text-decoration: none;
            animation: whatsapp-pulse 2s infinite;
            transition: all 0.3s;
        }

        .floating-whatsapp:hover {
            transform: scale(1.1) translateY(-3px);
            box-shadow: 0 15px 40px rgba(37,211,102,0.6);
        }

        .floating-whatsapp i { color: white; font-size: 28px; }

        /* ===== FLOATING EMAIL (sits directly above WhatsApp) ===== */
        .floating-email {
            position: fixed;
            bottom: 102px;          /* 30px base + 60px button + 12px gap */
            right: 30px;
            z-index: 999;
            width: 60px;
            height: 60px;
            background: var(--safari-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 30px rgba(212,160,23,0.45);
            text-decoration: none;
            transition: all 0.3s;
        }

        .floating-email:hover {
            transform: scale(1.1) translateY(-3px);
            box-shadow: 0 15px 40px rgba(212,160,23,0.6);
        }

        .floating-email i { color: var(--safari-dark); font-size: 25px; }

        /* Keep both buttons usable on small screens */
        @media (max-width: 560px) {
            .floating-whatsapp { width: 54px; height: 54px; bottom: 20px; right: 20px; }
            .floating-whatsapp i { font-size: 25px; }
            .floating-email { width: 54px; height: 54px; bottom: 84px; right: 20px; }
            .floating-email i { font-size: 22px; }
        }

        @keyframes whatsapp-pulse {
            0% { box-shadow: 0 0 0 0 rgba(37,211,102,0.6); }
            70% { box-shadow: 0 0 0 20px rgba(37,211,102,0); }
            100% { box-shadow: 0 0 0 0 rgba(37,211,102,0); }
        }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--safari-dark);
            color: rgba(255,255,255,0.8);
            padding: 80px 0 30px;
            position: relative;
            overflow: hidden;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(to right, var(--safari-green), var(--safari-gold), var(--safari-green));
        }

        .footer-grid {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 60px;
        }

        .footer-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
        }

        .footer-logo span { color: var(--safari-gold); }

        .footer-desc {
            font-size: 14px;
            line-height: 1.8;
            color: rgba(255,255,255,0.6);
            margin-bottom: 24px;
        }

        .footer-social {
            display: flex;
            gap: 12px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 16px;
            transition: all 0.3s;
        }

        .social-icon:hover {
            background: var(--safari-gold);
            border-color: var(--safari-gold);
            color: var(--safari-dark);
            transform: translateY(-3px);
        }

        .footer-heading {
            font-family: 'Montserrat', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--safari-gold);
            margin-bottom: 24px;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            font-size: 14px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links a:hover {
            color: var(--safari-gold);
            padding-left: 6px;
        }

        .footer-contact-item {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            color: rgba(255,255,255,0.6);
            line-height: 1.6;
        }

        .footer-contact-item i {
            color: var(--safari-gold);
            margin-top: 3px;
            width: 18px;
            flex-shrink: 0;
        }

        .footer-legal {
            max-width: 1400px;
            margin: 60px auto 0;
            padding: 26px 30px 0;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            font-size: 13px;
            color: rgba(255,255,255,0.25);
        }
        .footer-legal a {
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-legal a:hover { color: var(--safari-gold); }

        .footer-bottom {
            max-width: 1400px;
            margin: 0 auto;
            padding: 22px 30px 0;
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: rgba(255,255,255,0.4);
        }

        /* ===== SCROLL TO TOP ===== */
        /* Stacks above the email button, which itself sits above WhatsApp. */
        .scroll-top {
            position: fixed;
            bottom: 174px;
            right: 37px;
            z-index: 998;
            width: 46px;
            height: 46px;
            background: var(--safari-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            border: none;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(31,77,58,0.4);
        }

        .scroll-top.visible {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top:hover { background: var(--safari-gold); transform: translateY(-3px); }

        @media (max-width: 560px) {
            .scroll-top { bottom: 146px; right: 26px; width: 42px; height: 42px; }
        }

        /* ===== LOADING ANIMATION ===== */
        #page-loader {
            position: fixed;
            inset: 0;
            background: var(--safari-dark);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            transition: opacity 0.6s, visibility 0.6s;
        }

        #page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 36px;
            font-weight: 700;
            color: white;
            animation: loader-pulse 1.5s ease-in-out infinite;
        }

        .loader-logo span { color: var(--safari-gold); }

        .loader-bar {
            width: 200px;
            height: 2px;
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
            overflow: hidden;
        }

        .loader-progress {
            height: 100%;
            background: linear-gradient(to right, var(--safari-green), var(--safari-gold));
            animation: loader-fill 1.5s ease forwards;
        }

        @keyframes loader-pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }

        @keyframes loader-fill {
            from { width: 0; }
            to { width: 100%; }
        }

        /* ===== NEWSLETTER BANNER ===== */
        .newsletter-section {
            background: linear-gradient(135deg, var(--safari-green) 0%, var(--safari-green-light) 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .newsletter-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(212,160,23,0.1);
            border-radius: 50%;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 40px; }
            .nav-menu { gap: 20px; }
        }

        @media (max-width: 560px) {
            .newsletter-section { padding: 50px 0; }
            .newsletter-pill-form {
                flex-direction: column !important;
                border-radius: 16px !important;
                overflow: visible !important;
            }
            .newsletter-pill-form > div {
                padding: 14px 20px !important;
                border-right: none !important;
                border-bottom: 1px solid #f0f0f0;
            }
            .newsletter-pill-form > button {
                margin: 0 !important;
                border-radius: 0 0 14px 14px !important;
                padding: 16px 28px !important;
                justify-content: center !important;
                width: 100%;
            }
        }

        /* The full desktop nav (logo + 5 uppercase items with wide letter
           spacing) needs ~1100px. Below that it overflowed the viewport and
           dragged the whole page into horizontal scroll, so the drawer now
           takes over at 1100px rather than the old 768px. */
        @media (max-width: 1100px) {
            .hamburger { display: flex; }

            /* ── Drawer panel ── */
            .nav-menu {
                position: fixed;
                top: 0;
                right: -100%;
                height: 100dvh;
                width: 82%;
                max-width: 360px;
                background: #0f1a13;
                flex-direction: column;
                align-items: stretch;
                padding: 0;
                gap: 0;
                transition: right 0.45s cubic-bezier(0.25,0.46,0.45,0.94);
                overflow-y: auto;
                z-index: 999;
                box-shadow: -16px 0 60px rgba(0,0,0,0.45);
            }
            .nav-menu.open { right: 0; }

            /* ── Drawer brand header ── */
            .mobile-nav-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 22px 24px;
                border-bottom: 1px solid rgba(255,255,255,0.08);
                background: rgba(255,255,255,0.03);
            }
            .mobile-nav-brand {
                font-family: 'Cormorant Garamond', serif;
                font-size: 22px;
                font-weight: 700;
                color: white;
                letter-spacing: 0.5px;
            }
            .mobile-nav-brand span { color: var(--safari-gold); }
            .mobile-nav-close {
                width: 34px;
                height: 34px;
                border-radius: 50%;
                background: rgba(255,255,255,0.08);
                border: 1px solid rgba(255,255,255,0.12);
                color: rgba(255,255,255,0.7);
                font-size: 16px;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s;
                flex-shrink: 0;
            }
            .mobile-nav-close:hover {
                background: rgba(255,255,255,0.15);
                color: white;
            }

            /* ── Nav links ── */
            .mobile-nav-icon { display: inline-block; width: 18px; color: var(--safari-gold); font-size: 12px; margin-right: 4px; }
            .nav-menu > li:not(.mobile-nav-header):not(.mobile-nav-cta-wrap) {
                border-bottom: 1px solid rgba(255,255,255,0.06);
            }
            .nav-link {
                color: rgba(255,255,255,0.82) !important;
                font-size: 13px !important;
                letter-spacing: 1.8px;
                padding: 17px 24px !important;
                width: 100%;
                display: flex !important;
                align-items: center;
                gap: 4px;
                transition: color 0.2s, background 0.2s, padding-left 0.2s;
                border-bottom: none !important;
            }
            .nav-link:hover {
                color: var(--safari-gold) !important;
                background: rgba(255,255,255,0.04);
                padding-left: 30px !important;
            }

            /* ── Dropdown submenu ── */
            .dropdown-menu {
                position: static;
                background: rgba(0,0,0,0.25);
                box-shadow: none;
                border: none;
                border-top: 1px solid rgba(255,255,255,0.06);
                opacity: 1;
                visibility: visible;
                transform: none;
                border-radius: 0;
                margin: 0;
                padding: 4px 0;
            }
            .dropdown-menu a {
                color: rgba(255,255,255,0.6) !important;
                font-size: 12px !important;
                padding: 12px 24px 12px 48px !important;
                letter-spacing: 1.2px;
            }
            .dropdown-menu a:hover { color: var(--safari-gold) !important; }

            /* ── CTA at bottom of drawer ── */
            .mobile-nav-cta-wrap {
                margin-top: auto;
                padding: 24px 24px 32px;
                border-top: 1px solid rgba(255,255,255,0.08);
                background: rgba(255,255,255,0.02);
            }
            .nav-cta {
                display: flex !important;
                align-items: center;
                justify-content: center;
                gap: 10px;
                white-space: nowrap;
                font-size: 13px !important;
                letter-spacing: 1.5px;
                padding: 15px 28px !important;
                width: 100%;
                box-sizing: border-box;
                border-radius: 50px !important;
                color: var(--safari-dark) !important;
                background: var(--safari-gold) !important;
                border-color: var(--safari-gold) !important;
            }
            .nav-cta:hover {
                background: white !important;
                color: var(--safari-dark) !important;
                transform: none;
            }

        }

        /* Footer keeps its two-column tablet layout until genuine phone
           widths  it was previously collapsed by the nav breakpoint. */
        @media (max-width: 768px) {
            .footer-grid { grid-template-columns: 1fr; gap: 30px; }
            .footer-bottom { flex-direction: column; gap: 10px; text-align: center; }
            .footer-legal { justify-content: center; text-align: center; }
            /* Scale the logo back on phones so it does not crowd the burger. */
            .nav-logo-img { height: 62px; max-width: 190px; }
        }
        @media (max-width: 420px) {
            .nav-logo-img { height: 54px; max-width: 150px; }
        }

        /* ══ HORIZONTAL OVERFLOW GUARD ════════════════════════════════
           overflow-x on <body> alone does not reliably clip  the viewport
           takes its overflow from <html>, so both need it. This is the
           backstop; the nav breakpoint above fixes the actual cause. */
        html { overflow-x: clip; overflow-y: visible; }
        body { max-width: 100%; }
        img, video, iframe, svg { max-width: 100%; }
        img, video { height: auto; }

        /* ===== ALERTS ===== */
        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: rgba(31,77,58,0.1);
            border: 1px solid rgba(31,77,58,0.3);
            color: var(--safari-green);
        }

        .alert-error {
            background: rgba(231,76,60,0.1);
            border: 1px solid rgba(231,76,60,0.3);
            color: #e74c3c;
        }
    </style>

    @stack('head')
</head>
<body>

@php
    $siteLogoVal = \App\Models\Setting::get('site_logo', '');
    $siteLogoUrl = $siteLogoVal ? (str_starts_with($siteLogoVal,'http') ? $siteLogoVal : asset('storage/'.$siteLogoVal)) : '';
@endphp

<!-- Page Loader -->
<div id="page-loader">
    @if($siteLogoUrl)
    <img src="{{ $siteLogoUrl }}" alt="{{ \App\Models\Setting::get('site_name','Safari Mit Harry') }}"
         style="max-height:60px;max-width:200px;object-fit:contain;filter:brightness(0) invert(1);">
    @else
    <div class="loader-logo">Safari <span>Mit Harry</span></div>
    @endif
    <div class="loader-bar"><div class="loader-progress"></div></div>
    <p style="color:rgba(255,255,255,0.4); font-size:12px; letter-spacing:2px; text-transform:uppercase;">Laden...</p>
</div>

<!-- Floating Birds Animation -->
<div class="birds-container" style="position:fixed;top:0;left:0;right:0;height:100vh;pointer-events:none;z-index:0;overflow:hidden;">
    <svg class="birds" style="position:absolute;top:10%;left:-50px;animation:fly-birds 25s linear infinite;" width="40" height="15" viewBox="0 0 40 15">
        <path d="M0 8 Q5 0 10 8 Q15 15 20 8 Q25 0 30 8" fill="none" stroke="rgba(212,160,23,0.3)" stroke-width="1.5"/>
    </svg>
    <svg class="birds" style="position:absolute;top:20%;left:-30px;animation:fly-birds 35s linear infinite 5s;" width="30" height="12" viewBox="0 0 40 15">
        <path d="M0 8 Q5 0 10 8 Q15 15 20 8 Q25 0 30 8" fill="none" stroke="rgba(212,160,23,0.2)" stroke-width="1.5"/>
    </svg>
    <svg class="birds" style="position:absolute;top:5%;left:-60px;animation:fly-birds 30s linear infinite 10s;" width="25" height="10" viewBox="0 0 40 15">
        <path d="M0 8 Q5 0 10 8 Q15 15 20 8 Q25 0 30 8" fill="none" stroke="rgba(212,160,23,0.15)" stroke-width="1"/>
    </svg>
</div>

<style>
@keyframes fly-birds {
    from { left: -100px; }
    to { left: calc(100vw + 100px); }
}
</style>

<!-- Navigation -->
{{-- Pages without a dark hero image opt in with @section('nav_solid','1'),
     otherwise the white nav text is unreadable on their light background. --}}
@php $navSolid = trim($__env->yieldContent('nav_solid')) === '1'; @endphp
<nav class="navbar {{ $navSolid ? 'navbar-solid' : '' }}" id="navbar">
    <div class="nav-container">
        <a href="{{ route('home') }}" class="nav-logo">
            @if($siteLogoUrl)
                <img src="{{ $siteLogoUrl }}" alt="{{ \App\Models\Setting::get('site_name','Safari Mit Harry') }}"
                     class="nav-logo-img">
            @else
                Safari <span>Mit Harry</span>
            @endif
        </a>

        <ul class="nav-menu" id="nav-menu">
            <!-- Mobile drawer header (hidden on desktop) -->
            <li class="mobile-nav-header">
                <span class="mobile-nav-brand">Safari <span>Mit Harry</span></span>
                <button class="mobile-nav-close" onclick="toggleMenu()" aria-label="Menü schließen">✕</button>
            </li>

            <li><a href="{{ route('home') }}" class="nav-link"><i class="fas fa-home mobile-nav-icon"></i> Startseite</a></li>
            <li><a href="{{ route('about') }}" class="nav-link"><i class="fas fa-user mobile-nav-icon"></i> Über Uns</a></li>
            <li><a href="https://harrydeutscherreiseleiter.com/" class="nav-link" target="_blank" rel="noopener"><i class="fas fa-umbrella-beach mobile-nav-icon"></i> Sansibar Touren</a></li>
            <li class="dropdown">
                <a href="{{ route('safaris') }}" class="nav-link"><i class="fas fa-paw mobile-nav-icon"></i> Tansania Safaris ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('safaris.daytrips') }}"><i class="fas fa-sun" style="color:var(--safari-gold);margin-right:8px;"></i> Tagesausflüge</a></li>
                    <li><a href="{{ route('safaris.multiday') }}"><i class="fas fa-tent" style="color:var(--safari-gold);margin-right:8px;"></i> Mehrtägige Safaris</a></li>
                </ul>
            </li>
            <li><a href="{{ route('contact') }}" class="nav-link"><i class="fas fa-envelope mobile-nav-icon"></i> Kontakt</a></li>

            <!-- CTA at bottom of drawer -->
            <li class="mobile-nav-cta-wrap">
                <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '+255700000000')) }}" class="nav-link nav-cta" target="_blank"><i class="fab fa-whatsapp"></i> Jetzt Anfragen</a>
            </li>
        </ul>

        <div class="hamburger" id="hamburger" onclick="toggleMenu()">
            <span></span><span></span><span></span>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main>
    @yield('content')
</main>

<!-- Newsletter Section -->
@unless(request()->routeIs('contact'))
<section class="newsletter-section">
    <!-- Decorative blobs -->
    <div style="position:absolute;top:-80px;right:-80px;width:340px;height:340px;background:rgba(212,160,23,0.07);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;bottom:-60px;left:-60px;width:260px;height:260px;background:rgba(255,255,255,0.04);border-radius:50%;pointer-events:none;"></div>

    <div style="max-width:720px;margin:0 auto;padding:0 30px;text-align:center;position:relative;z-index:1;">

        <!-- Badge -->
        <div class="section-badge" style="color:rgba(255,255,255,0.55);display:block;text-align:center;padding-left:0;margin-bottom:18px;">
            Newsletter
        </div>

        <!-- Heading -->
        <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(34px,4.5vw,54px);font-weight:700;color:white;margin-bottom:14px;line-height:1.15;">
            Bleiben Sie auf dem <em style="color:var(--safari-gold);font-style:italic;">Laufenden</em>
        </h2>

        <!-- Subtext -->
        <p style="color:rgba(255,255,255,0.65);font-size:15px;line-height:1.75;margin-bottom:40px;max-width:540px;margin-left:auto;margin-right:auto;">
            Exklusive Safari-Angebote, Reisetipps und aktuelle News über Tansania direkt in Ihr Postfach  kostenlos und jederzeit kündbar.
        </p>

        @if(session('newsletter_success'))
        <!-- Success state -->
        <div style="display:inline-flex;align-items:center;gap:12px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.25);border-radius:14px;padding:18px 28px;color:white;font-family:'Montserrat',sans-serif;font-size:14px;font-weight:500;">
            <i class="fas fa-check-circle" style="color:var(--safari-gold);font-size:20px;"></i>
            {{ session('newsletter_success') }}
        </div>
        @else
        <!-- Form  single connected pill -->
        <form action="{{ route('newsletter.store') }}" method="POST" style="max-width:540px;margin:0 auto;">
            @csrf
                    @include('partials.antispam')
            <div class="newsletter-pill-form" style="display:flex;align-items:stretch;background:white;border-radius:60px;overflow:hidden;box-shadow:0 8px 40px rgba(0,0,0,0.18);">
                <div style="flex:1;display:flex;align-items:center;padding:0 22px;gap:10px;">
                    <i class="fas fa-envelope" style="color:#bbb;font-size:15px;flex-shrink:0;"></i>
                    <input
                        type="email"
                        name="email"
                        placeholder="Ihre E-Mail-Adresse"
                        required
                        style="flex:1;border:none;outline:none;font-family:'Montserrat',sans-serif;font-size:14px;color:#1a1a1a;background:transparent;padding:18px 0;min-width:0;">
                </div>
                <button
                    type="submit"
                    style="flex-shrink:0;background:var(--safari-gold);color:var(--safari-dark);border:none;border-radius:60px;padding:0 28px;font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer;display:flex;align-items:center;gap:8px;margin:5px;transition:background 0.25s;"
                    onmouseover="this.style.background='#c09015'"
                    onmouseout="this.style.background='var(--safari-gold)'">
                    <i class="fas fa-paper-plane"></i> Anmelden
                </button>
            </div>
            <p style="color:rgba(255,255,255,0.4);font-size:11px;margin-top:12px;font-family:'Montserrat',sans-serif;letter-spacing:0.5px;">
                <i class="fas fa-lock" style="margin-right:4px;"></i> Kein Spam. Jederzeit abmeldbar.
            </p>
        </form>
        @endif
    </div>
</section>
@endunless

<!-- Footer -->
<footer class="footer">
    <div class="footer-grid">
        <!-- Brand -->
        <div>
            @if($siteLogoUrl)
                <img src="{{ $siteLogoUrl }}" alt="{{ \App\Models\Setting::get('site_name','Safari Mit Harry') }}"
                     style="max-height:50px;max-width:180px;object-fit:contain;display:block;filter:brightness(0) invert(1);margin-bottom:4px;">
            @else
                <div class="footer-logo">Safari <span>Mit Harry</span></div>
            @endif
            <p class="footer-desc">
                Auf Sansibar geboren und aufgewachsen – Ihr deutschsprachiger Ansprechpartner für Safaris in Tansania und private Touren auf Sansibar.
            </p>
            <div class="footer-social">
                @if(\App\Models\Setting::get('facebook_url'))
                <a href="{{ \App\Models\Setting::get('facebook_url') }}" class="social-icon" target="_blank"><i class="fab fa-facebook-f"></i></a>
                @endif
                @if(\App\Models\Setting::get('instagram_url'))
                <a href="{{ \App\Models\Setting::get('instagram_url') }}" class="social-icon" target="_blank"><i class="fab fa-instagram"></i></a>
                @endif
                @if(\App\Models\Setting::get('tiktok_url'))
                <a href="{{ \App\Models\Setting::get('tiktok_url') }}" class="social-icon" target="_blank"><i class="fab fa-tiktok"></i></a>
                @endif
                @if(\App\Models\Setting::get('youtube_url'))
                <a href="{{ \App\Models\Setting::get('youtube_url') }}" class="social-icon" target="_blank"><i class="fab fa-youtube"></i></a>
                @endif
                @if(\App\Models\Setting::get('google_business_url'))
                <a href="{{ \App\Models\Setting::get('google_business_url') }}" class="social-icon" target="_blank" rel="noopener"
                   title="Bewertungen auf Google"><i class="fab fa-google"></i></a>
                @endif
                <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '')) }}" class="social-icon" target="_blank"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>

        <!-- Quick Links -->
        <div>
            <h4 class="footer-heading">Schnelllinks</h4>
            <ul class="footer-links">
                <li><a href="{{ route('home') }}">Startseite</a></li>
                <li><a href="{{ route('about') }}">Über Uns</a></li>
                <li><a href="https://harrydeutscherreiseleiter.com/" target="_blank" rel="noopener">Sansibar Touren</a></li>
                <li><a href="{{ route('safaris') }}">Tansania Safaris</a></li>
                <li><a href="{{ route('safaris.daytrips') }}">Tagesausflüge</a></li>
                <li><a href="{{ route('safaris.multiday') }}">Mehrtägige Safaris</a></li>
                <li><a href="{{ route('contact') }}">Kontakt</a></li>
            </ul>
        </div>

        <!-- Safari Destinations -->
        <div>
            <h4 class="footer-heading">Reiseziele</h4>
            <ul class="footer-links">
                <li><a href="#">Serengeti Nationalpark</a></li>
                <li><a href="#">Ngorongoro Krater</a></li>
                <li><a href="#">Tarangire Nationalpark</a></li>
                <li><a href="#">Lake Manyara</a></li>
                <li><a href="#">Kilimandscharo</a></li>
                <li><a href="#">Sansibar Strände</a></li>
                <li><a href="#">Stone Town</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div>
            <h4 class="footer-heading">Kontakt</h4>
            <div class="footer-contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <span>{{ \App\Models\Setting::get('contact_address', 'Arusha, Tansania') }}</span>
            </div>
            <div class="footer-contact-item">
                <i class="fas fa-phone"></i>
                <span>{{ \App\Models\Setting::get('contact_phone', '+255 700 000 000') }}</span>
            </div>
            <div class="footer-contact-item">
                <i class="fas fa-envelope"></i>
                <span>{{ \App\Models\Setting::get('contact_email', 'info@safari-mit-harry.de') }}</span>
            </div>
            <div class="footer-contact-item">
                <i class="fab fa-whatsapp"></i>
                <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '')) }}"
                   style="color:rgba(255,255,255,0.6);text-decoration:none;" target="_blank">
                    WhatsApp Anfrage
                </a>
            </div>
            <a href="{{ route('contact') }}" class="btn-safari btn-green" style="margin-top:20px;font-size:12px;padding:11px 24px;">
                <i class="fas fa-envelope"></i> Kontakt aufnehmen
            </a>
        </div>
    </div>

    {{-- Legal links. Required for a travel business selling into DE/AT/CH and
         previously absent from the footer entirely. --}}
    <div class="footer-legal">
        <a href="{{ route('legal.impressum') }}">Impressum</a>
        <span aria-hidden="true">·</span>
        <a href="{{ route('legal.datenschutz') }}">Datenschutz</a>
        <span aria-hidden="true">·</span>
        <a href="{{ route('legal.agb') }}">AGB &amp; Buchungsbedingungen</a>
        <span aria-hidden="true">·</span>
        <a href="{{ route('legal.widerruf') }}">Stornierungsbedingungen</a>
    </div>

    <div class="footer-bottom">
        <p>© {{ date('Y') }} Safari Mit Harry. Alle Rechte vorbehalten.</p>
        <p>Gestaltet mit ❤️ von <a href="https://shamisaziz.com" target="_blank" rel="noopener" style="color:var(--safari-gold);text-decoration:none;font-weight:600;transition:opacity 0.2s;" onmouseover="this.style.opacity='0.75'" onmouseout="this.style.opacity='1'">Shamis Aziz</a></p>
    </div>
</footer>

<!-- Floating Email -->
{{-- These floating buttons are site-wide general contact. They deliberately carry
     NO package context, even on a tour page  the package-specific WhatsApp/email
     links live inside the booking card on the tour detail page. --}}
@php $floatingEmail = \App\Models\Setting::get('contact_email', 'info@safarimitharry.com'); @endphp
<a href="mailto:{{ $floatingEmail }}?subject={{ rawurlencode('Safari-Anfrage') }}"
   class="floating-email" title="E-Mail an {{ $floatingEmail }}" aria-label="E-Mail schreiben an {{ $floatingEmail }}">
    <i class="fas fa-envelope"></i>
</a>

<!-- Floating WhatsApp -->
<a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}?text=Hallo! Ich interessiere mich für eine Safari in Tansania."
   class="floating-whatsapp" target="_blank" title="WhatsApp Anfrage" aria-label="WhatsApp Anfrage senden">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Scroll to Top -->
<button class="scroll-top" id="scroll-top" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Mobile Menu Overlay -->
<div id="menu-overlay" onclick="toggleMenu()"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:998;"></div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Initialize AOS
    AOS.init({ duration: 800, once: true, easing: 'ease-out-cubic', offset: 80 });

    // Page Loader
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.getElementById('page-loader').classList.add('hidden');
        }, 1500);
    });

    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 80) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        // Scroll top button
        const scrollTop = document.getElementById('scroll-top');
        if (window.scrollY > 400) {
            scrollTop.classList.add('visible');
        } else {
            scrollTop.classList.remove('visible');
        }
    });

    // Mobile menu
    function toggleMenu() {
        const menu = document.getElementById('nav-menu');
        const overlay = document.getElementById('menu-overlay');
        const isOpen = menu.classList.contains('open');

        menu.classList.toggle('open');
        overlay.style.display = isOpen ? 'none' : 'block';
        document.body.style.overflow = isOpen ? '' : 'hidden';
    }

    // Wishlist toggle
    function toggleWishlist(tourId, btn) {
        fetch(`/wunschliste/${tourId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            }
        })
        .then(r => r.json())
        .then(data => {
            btn.classList.toggle('active', data.added);
            btn.querySelector('i').classList.toggle('fas', data.added);
            btn.querySelector('i').classList.toggle('far', !data.added);
        });
    }

    // Counter animation
    function animateCounters() {
        document.querySelectorAll('[data-count]').forEach(el => {
            const target = parseInt(el.dataset.count);
            let current = 0;
            const step = target / 60;
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    el.textContent = target;
                    clearInterval(timer);
                } else {
                    el.textContent = Math.floor(current);
                }
            }, 16);
        });
    }

    // Intersection observer for counters
    const countersSection = document.querySelector('.counters-section, .about-stats-section');
    if (countersSection) {
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    counterObserver.disconnect();
                }
            });
        }, { threshold: 0.3 });
        counterObserver.observe(countersSection);
    }
</script>

@if(preg_match('/^G-[A-Z0-9]+$/i', $ga4 ?? ''))
{{-- Cookie consent for Google Analytics (Consent Mode v2). --}}
<div id="smh-consent" role="dialog" aria-live="polite" aria-label="Cookie-Einstellungen" hidden
     style="position:fixed;left:16px;right:16px;bottom:16px;z-index:9998;max-width:560px;margin:0 auto;background:#fff;color:#1a1a1a;border-radius:16px;box-shadow:0 18px 50px rgba(0,0,0,.25);padding:18px 20px;font-family:Montserrat,sans-serif;">
    <p style="margin:0 0 12px;font-size:13.5px;line-height:1.55;">
        Wir möchten mit <strong>Google Analytics</strong> anonym messen, wie unsere Website genutzt wird, um sie zu verbessern.
        Das geschieht nur mit Ihrer Zustimmung. Mehr in der <a href="{{ route('legal.datenschutz') }}" style="color:#1F4D3A;text-decoration:underline;">Datenschutzerklärung</a>.
    </p>
    <div style="display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap;">
        <button type="button" data-consent="denied" style="padding:9px 16px;border-radius:10px;border:1px solid #d1d5db;background:#fff;font-weight:600;font-size:13px;cursor:pointer;">Ablehnen</button>
        <button type="button" data-consent="granted" style="padding:9px 18px;border-radius:10px;border:0;background:#1F4D3A;color:#fff;font-weight:600;font-size:13px;cursor:pointer;">Akzeptieren</button>
    </div>
</div>
<script>
(function () {
    var box = document.getElementById('smh-consent');
    var saved = null;
    try { saved = localStorage.getItem('smh_consent'); } catch (e) {}
    if (!saved) box.hidden = false;
    box.querySelectorAll('[data-consent]').forEach(function (b) {
        b.addEventListener('click', function () {
            var v = b.getAttribute('data-consent');
            try { localStorage.setItem('smh_consent', v); } catch (e) {}
            if (typeof gtag === 'function') gtag('consent', 'update', { analytics_storage: v });
            box.hidden = true;
        });
    });
})();
</script>
@endif

@stack('scripts')
</body>
</html>
