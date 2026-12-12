<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | Safari Mit Harry CMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --admin-bg: #0f172a;
            --admin-sidebar: #1e293b;
            --admin-card: #ffffff;
            --admin-border: #e2e8f0;
            --admin-text: #1e293b;
            --admin-muted: #64748b;
            --admin-green: #1F4D3A;
            --admin-gold: #D4A017;
            --admin-blue: #3b82f6;
            --admin-red: #ef4444;
            --admin-orange: #f59e0b;
            --sidebar-w: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: var(--admin-text);
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .admin-sidebar {
            width: var(--sidebar-w);
            background: var(--admin-sidebar);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            overflow-y: auto;
            transition: all 0.3s;
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-logo {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-logo i { color: var(--admin-gold); }
        .sidebar-logo span { color: var(--admin-gold); }

        .sidebar-subtitle {
            font-size: 11px;
            color: rgba(255,255,255,0.4);
            margin-top: 4px;
            letter-spacing: 1px;
        }

        .sidebar-nav { padding: 16px 0; }

        .nav-section-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            padding: 16px 20px 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            position: relative;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,0.06);
            color: white;
        }

        .sidebar-link.active {
            background: rgba(212,160,23,0.12);
            color: var(--admin-gold);
            border-left-color: var(--admin-gold);
        }

        .sidebar-link i { width: 18px; text-align: center; font-size: 15px; }

        .sidebar-badge {
            margin-left: auto;
            background: var(--admin-red);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 50px;
        }

        /* ===== MAIN CONTENT ===== */
        .admin-main {
            margin-left: var(--sidebar-w);
            flex: 1;
            min-height: 100vh;
        }

        /* ===== TOP BAR ===== */
        .admin-topbar {
            background: white;
            border-bottom: 1px solid var(--admin-border);
            padding: 0 30px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--admin-text);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 8px;
            transition: background 0.2s;
        }

        .topbar-user:hover { background: #f8fafc; }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--admin-green);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }

        /* ===== CONTENT AREA ===== */
        .admin-content {
            padding: 30px;
        }

        /* ===== CARDS ===== */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--admin-text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-title i { color: var(--admin-gold); }

        .card-body { padding: 24px; }

        /* ===== STATS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            border-left: 4px solid var(--admin-gold);
            transition: all 0.2s;
        }

        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .stat-card:nth-child(2) { border-left-color: var(--admin-green); }
        .stat-card:nth-child(3) { border-left-color: var(--admin-blue); }
        .stat-card:nth-child(4) { border-left-color: var(--admin-red); }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 4px;
        }

        .stat-value {
            font-family: 'Poppins', sans-serif;
            font-size: 28px;
            font-weight: 700;
            line-height: 1;
        }

        .stat-label {
            font-size: 12px;
            color: var(--admin-muted);
            font-weight: 500;
        }

        .stat-change {
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .stat-change.up { color: #10b981; }
        .stat-change.down { color: var(--admin-red); }

        /* ===== TABLES ===== */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--admin-muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--admin-border);
        }

        .data-table td {
            padding: 14px 16px;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .data-table tr:hover td { background: #fafafa; }

        .data-table tr:last-child td { border-bottom: none; }

        /* ===== BADGES ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1d4ed8; }
        .badge-secondary { background: #f1f5f9; color: #475569; }
        .badge-gold { background: rgba(212,160,23,0.1); color: #92400e; }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-primary { background: var(--admin-green); color: white; }
        .btn-primary:hover { background: #163d2d; transform: translateY(-1px); }

        .btn-gold { background: var(--admin-gold); color: #1a1a1a; }
        .btn-gold:hover { background: #c09015; }

        .btn-outline { background: transparent; border: 1px solid var(--admin-border); color: var(--admin-text); }
        .btn-outline:hover { background: #f8fafc; }

        .btn-danger { background: var(--admin-red); color: white; }
        .btn-danger:hover { background: #dc2626; }

        .btn-sm { padding: 6px 12px; font-size: 12px; }
        .btn-xs { padding: 4px 10px; font-size: 11px; border-radius: 6px; }

        /* ===== FORMS ===== */
        .form-group { margin-bottom: 20px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--admin-text);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--admin-border);
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
            background: white;
        }

        .form-control:focus {
            border-color: var(--admin-gold);
            box-shadow: 0 0 0 3px rgba(212,160,23,0.1);
        }

        textarea.form-control { resize: vertical; min-height: 100px; }
        select.form-control { cursor: pointer; }

        /* ===== ALERTS ===== */
        .alert {
            padding: 13px 18px;
            border-radius: 8px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
        .alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        .alert-warning { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .page-title {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            font-weight: 700;
        }

        .page-subtitle {
            font-size: 14px;
            color: var(--admin-muted);
            margin-top: 4px;
        }

        /* ===== PAGINATION ===== */
        .pagination { display: flex; gap: 6px; margin-top: 20px; }

        /* ══════════════════════════════════════════════════════════════
           RESPONSIVE
           Note: most admin views set grid-template-columns as *inline*
           styles, which normal media queries cannot override. The
           attribute-selector rules below target those inline grids
           directly and therefore need !important. ══════════════════ */

        /* Backdrop behind the off-canvas sidebar */
        .sidebar-overlay {
            position: fixed; inset: 0; z-index: 90;
            background: rgba(15, 23, 42, .55);
            opacity: 0; visibility: hidden; transition: opacity .3s ease, visibility .3s ease;
        }
        .sidebar-overlay.show { opacity: 1; visibility: visible; }
        body.sidebar-open { overflow: hidden; }

        /* ── TABLET AND BELOW (≤1024px) ─────────────────────────────── */
        @media (max-width: 1024px) {
            .admin-sidebar { transform: translateX(-100%); box-shadow: 8px 0 40px rgba(0,0,0,.35); }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            #sidebar-toggle { display: inline-flex !important; align-items: center; justify-content: center; }

            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .admin-content { padding: 20px; }
            .admin-topbar { padding: 0 20px; }

            /* Asymmetric two-column layouts stack */
            [style*="grid-template-columns:2fr 1fr"],
            [style*="grid-template-columns:1fr 2fr"],
            [style*="grid-template-columns:3fr 2fr"],
            [style*="grid-template-columns:2fr 3fr"],
            [style*="grid-template-columns:1fr 380px"],
            [style*="grid-template-columns:1fr 360px"],
            [style*="grid-template-columns: 2fr 1fr"],
            [style*="grid-template-columns: 1fr 2fr"] { grid-template-columns: 1fr !important; }

            /* Wide equal grids halve */
            [style*="repeat(6,1fr)"], [style*="repeat(6, 1fr)"],
            [style*="repeat(5,1fr)"], [style*="repeat(5, 1fr)"],
            [style*="repeat(4,1fr)"], [style*="repeat(4, 1fr)"],
            [style*="grid-template-columns:1fr 1fr 1fr 1fr"],
            [style*="grid-template-columns:1fr 1fr 1fr"] { grid-template-columns: repeat(2, 1fr) !important; }
        }

        /* ── PHONES (≤640px) ────────────────────────────────────────── */
        @media (max-width: 640px) {
            .admin-sidebar { width: 82%; max-width: 320px; }
            .admin-content { padding: 16px; }
            .admin-topbar { height: 58px; padding: 0 14px; }
            .topbar-title { font-size: 15px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .topbar-actions { gap: 8px; }
            /* Keep only the avatar in the topbar  name/role and the
               "Frontend" link would otherwise push the row off-screen. */
            .topbar-user > div:not(.user-avatar) { display: none; }
            .topbar-user .fa-chevron-down { display: none; }
            .topbar-user { padding: 4px; }
            .topbar-actions > a.btn { display: none; }

            /* Collapse every inline grid to a single column … */
            [style*="grid-template-columns"] { grid-template-columns: 1fr !important; }
            /* … except thumbnail galleries, which stay 2-up */
            [style*="repeat(3,1fr)"], [style*="repeat(3, 1fr)"] { grid-template-columns: repeat(2, 1fr) !important; }

            .stats-grid { grid-template-columns: 1fr; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 14px; }
            .card-header { flex-wrap: wrap; gap: 10px; }
            .card-body { padding: 16px; }
            .page-title { font-size: 20px; }

            /* Buttons become comfortable tap targets */
            .btn { padding: 10px 16px; }
            .btn-sm { padding: 8px 14px; }
        }

        /* ══ TABLE OVERFLOW CONTAINMENT ═══════════════════════════════
           Only the table scrolls sideways  never the page.

           Grid and flex children default to min-width:auto, which lets a
           wide table push its container (and with it the whole document)
           wider than the viewport. Pinning min-width:0 down the chain is
           what actually stops the page scrolling; the scroll then happens
           inside the table's own wrapper instead. ══════════════════════ */
        .admin-main    { min-width: 0; max-width: 100%; overflow-x: clip; }
        .admin-content { min-width: 0; max-width: 100%; }
        .card          { min-width: 0; max-width: 100%; }
        .admin-content [style*="display:grid"] > *,
        .admin-content [style*="display:flex"] > * { min-width: 0; }

        /* The dedicated horizontal scroller around each table */
        .table-scroll,
        .admin-content [style*="overflow-x:auto"] {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            max-width: 100%;
        }
        .data-table { width: 100%; }

        /* Below desktop the table keeps a readable minimum width, which is
           what gives the wrapper something to scroll. */
        @media (max-width: 1024px) {
            .data-table { min-width: 640px; }
        }

        /* Long form controls must not overflow on small screens */
        @media (max-width: 640px) {
            .form-control, input, select, textarea { max-width: 100%; }
            img { max-width: 100%; height: auto; }
        }

        /* Toggle */
        .toggle { position: relative; display: inline-block; width: 42px; height: 24px; }
        .toggle input { display: none; }
        .toggle-slider { position: absolute; inset: 0; background: #cbd5e1; border-radius: 24px; cursor: pointer; transition: 0.3s; }
        .toggle-slider::before { content: ''; position: absolute; width: 18px; height: 18px; left: 3px; bottom: 3px; background: white; border-radius: 50%; transition: 0.3s; }
        .toggle input:checked + .toggle-slider { background: var(--admin-green); }
        .toggle input:checked + .toggle-slider::before { transform: translateX(18px); }
    </style>

    @stack('head')
</head>
<body>

<!-- Backdrop for the off-canvas sidebar on tablet / mobile -->
<div class="sidebar-overlay" id="sidebar-overlay" aria-hidden="true"></div>

<!-- Sidebar -->
<aside class="admin-sidebar" id="admin-sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
            @php
                $adminLogoVal = \App\Models\Setting::get('site_logo','');
                $adminLogoUrl = $adminLogoVal ? (str_starts_with($adminLogoVal,'http') ? $adminLogoVal : asset('storage/'.$adminLogoVal)) : '';
            @endphp
            @if($adminLogoUrl)
                <img src="{{ $adminLogoUrl }}" alt="{{ \App\Models\Setting::get('site_name','Safari Mit Harry') }}"
                     style="max-height:36px;max-width:150px;object-fit:contain;filter:brightness(0) invert(1);">
            @else
                <i class="fas fa-paw"></i>
                Safari <span>Admin</span>
            @endif
        </a>
        <div class="sidebar-subtitle">Content Management System</div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-title">Dashboard</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <a href="{{ route('admin.analytics') }}" class="sidebar-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i> Analytics
        </a>

        <div class="nav-section-title">Content</div>
        <a href="{{ route('admin.tours.index') }}" class="sidebar-link {{ request()->routeIs('admin.tours.*') ? 'active' : '' }}">
            <i class="fas fa-binoculars"></i> Tours
        </a>
        <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="fas fa-tags"></i> Categories
        </a>
        <a href="{{ route('admin.media.index') }}" class="sidebar-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
            <i class="fas fa-images"></i> Media Library
        </a>

        <div class="nav-section-title">Site Content</div>
        <a href="{{ route('admin.hero-slides.index') }}" class="sidebar-link {{ request()->routeIs('admin.hero-slides*') ? 'active' : '' }}">
            <i class="fas fa-sliders-h"></i> Hero Slider
        </a>
        <a href="{{ route('admin.content.images') }}" class="sidebar-link {{ request()->routeIs('admin.content.images*') ? 'active' : '' }}">
            <i class="fas fa-photo-video"></i> Site Images
        </a>
        <a href="{{ route('admin.content.home') }}" class="sidebar-link {{ request()->routeIs('admin.content.home*') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Home Page
        </a>
        <a href="{{ route('admin.content.about') }}" class="sidebar-link {{ request()->routeIs('admin.content.about*') ? 'active' : '' }}">
            <i class="fas fa-info-circle"></i> About Page
        </a>
        @php
            // Badge the Legal link while any of the four pages is still empty,
            // so the outstanding work stays visible in the sidebar.
            $legalPending = \App\Models\Setting::whereIn('key', ['legal_impressum','legal_datenschutz','legal_agb','legal_widerruf'])
                ->get()->filter(fn ($s) => trim((string) $s->value) !== '')->count();
            $legalPending = 4 - $legalPending;
        @endphp
        <a href="{{ route('admin.content.legal') }}" class="sidebar-link {{ request()->routeIs('admin.content.legal*') ? 'active' : '' }}">
            <i class="fas fa-scale-balanced"></i> Legal Pages
            @if($legalPending > 0)
            <span style="margin-left:auto;background:#d4a017;color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:50px;">{{ $legalPending }}</span>
            @endif
        </a>
        <a href="{{ route('admin.content.colors') }}" class="sidebar-link {{ request()->routeIs('admin.content.colors*') ? 'active' : '' }}">
            <i class="fas fa-palette"></i> Site Colors
        </a>

        <div class="nav-section-title">Bookings</div>
        <a href="{{ route('admin.bookings.index') }}" class="sidebar-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i> Bookings
            @php $pendingCount = \App\Models\Booking::where('status','pending')->count(); @endphp
            @if($pendingCount > 0)
            <span class="sidebar-badge">{{ $pendingCount }}</span>
            @endif
        </a>

        <div class="nav-section-title">Reviews & Messages</div>
        <a href="{{ route('admin.reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
            <i class="fas fa-star"></i> Reviews
            @php $pendingReviews = \App\Models\Review::where('is_approved',false)->count(); @endphp
            @if($pendingReviews > 0)
            <span class="sidebar-badge">{{ $pendingReviews }}</span>
            @endif
        </a>
        <a href="{{ route('admin.google-reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.google-reviews.*') ? 'active' : '' }}">
            <i class="fab fa-google"></i> Google Reviews
        </a>
        <a href="{{ route('admin.messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
            <i class="fas fa-envelope"></i> Messages
            @php $unreadCount = \App\Models\ContactMessage::where('is_read',false)->count(); @endphp
            @if($unreadCount > 0)
            <span class="sidebar-badge">{{ $unreadCount }}</span>
            @endif
        </a>

        <div class="nav-section-title">Admin</div>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Users
        </a>
        <a href="{{ route('admin.newsletter.index') }}" class="sidebar-link {{ request()->routeIs('admin.newsletter.*') ? 'active' : '' }}">
            <i class="fas fa-paper-plane"></i> Newsletter
        </a>
        <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="fas fa-cog"></i> Settings
        </a>

        <div style="padding: 20px; margin-top: 10px; border-top: 1px solid rgba(255,255,255,0.08);">
            <a href="{{ route('home') }}" target="_blank" class="sidebar-link" style="border-radius: 8px; padding: 10px 14px; background: rgba(255,255,255,0.04);">
                <i class="fas fa-external-link-alt"></i> View Website
            </a>
        </div>
    </nav>
</aside>

<!-- Main Content -->
<div class="admin-main">
    <!-- Topbar -->
    <header class="admin-topbar">
        <div style="display:flex;align-items:center;gap:12px;">
            <button type="button" id="sidebar-toggle" aria-label="Toggle menu" aria-expanded="false"
                    style="display:none;background:none;border:none;cursor:pointer;font-size:20px;color:var(--admin-text);padding:6px 4px;line-height:1;">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        </div>

        <div class="topbar-actions">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm">
                <i class="fas fa-eye"></i> Frontend
            </a>

            <div class="topbar-user" style="position:relative;" id="user-menu-trigger">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div style="font-size:13px;font-weight:600;">{{ auth()->user()->name }}</div>
                    <div style="font-size:11px;color:var(--admin-muted);">{{ auth()->user()->roles->first()?->name ?? 'Admin' }}</div>
                </div>
                <i class="fas fa-chevron-down" style="font-size:11px;color:var(--admin-muted);"></i>

                <div id="user-dropdown" style="display:none;position:absolute;top:100%;right:0;background:white;border:1px solid var(--admin-border);border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,0.1);padding:8px;min-width:160px;z-index:100;">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="display:flex;align-items:center;gap:8px;width:100%;padding:10px 14px;background:none;border:none;font-family:'Inter',sans-serif;font-size:13px;color:#ef4444;cursor:pointer;border-radius:6px;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='none'">
                            <i class="fas fa-sign-out-alt"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Content -->
    <div class="admin-content">
        @yield('content')
    </div>
</div>

<!-- ── Toast Notification System ─────────────────────────────────── -->
<div id="toast-container" style="position:fixed;top:24px;right:24px;z-index:99999;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>

<style>
.toast {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    background: white;
    border-radius: 12px;
    padding: 16px 18px;
    min-width: 300px;
    max-width: 420px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.14), 0 2px 8px rgba(0,0,0,0.08);
    pointer-events: all;
    position: relative;
    overflow: hidden;
    animation: toast-in 0.35s cubic-bezier(.21,1.02,.73,1) forwards;
    border-left: 4px solid transparent;
}
.toast.toast-success { border-left-color: #22c55e; }
.toast.toast-error   { border-left-color: #ef4444; }
.toast.toast-warning { border-left-color: #f59e0b; }
.toast.toast-info    { border-left-color: #3b82f6; }
.toast-icon { font-size: 18px; flex-shrink: 0; margin-top: 1px; }
.toast.toast-success .toast-icon { color: #22c55e; }
.toast.toast-error   .toast-icon { color: #ef4444; }
.toast.toast-warning .toast-icon { color: #f59e0b; }
.toast.toast-info    .toast-icon { color: #3b82f6; }
.toast-body { flex: 1; min-width: 0; }
.toast-title { font-size: 14px; font-weight: 700; color: #1e293b; line-height: 1.3; }
.toast-msg   { font-size: 13px; color: #64748b; margin-top: 2px; line-height: 1.4; }
.toast-close { background: none; border: none; cursor: pointer; color: #94a3b8; font-size: 16px; padding: 0; line-height: 1; flex-shrink: 0; }
.toast-close:hover { color: #475569; }
.toast-progress {
    position: absolute;
    bottom: 0; left: 0;
    height: 3px;
    background: currentColor;
    opacity: .25;
    animation: toast-progress 4s linear forwards;
}
.toast.toast-success .toast-progress { color: #22c55e; }
.toast.toast-error   .toast-progress { color: #ef4444; }
.toast.toast-warning .toast-progress { color: #f59e0b; }
.toast.toast-info    .toast-progress { color: #3b82f6; }
.toast.toast-out { animation: toast-out .3s ease forwards; }
@keyframes toast-in {
    from { opacity: 0; transform: translateX(60px) scale(.95); }
    to   { opacity: 1; transform: translateX(0) scale(1); }
}
@keyframes toast-out {
    from { opacity: 1; transform: translateX(0) scale(1); max-height: 120px; margin-bottom: 0; }
    to   { opacity: 0; transform: translateX(60px) scale(.95); max-height: 0; margin-bottom: -10px; padding: 0; }
}
@keyframes toast-progress {
    from { width: 100%; }
    to   { width: 0%; }
}
</style>

<script>
function showToast(message, type = 'success', title = null) {
    const icons = { success: 'fa-check-circle', error: 'fa-times-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
    const titles = { success: 'Success', error: 'Error', warning: 'Warning', info: 'Info' };
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <i class="fas ${icons[type] || icons.info} toast-icon"></i>
        <div class="toast-body">
            <div class="toast-title">${title || titles[type]}</div>
            <div class="toast-msg">${message}</div>
        </div>
        <button class="toast-close" onclick="dismissToast(this.closest('.toast'))">&times;</button>
        <div class="toast-progress"></div>
    `;
    container.appendChild(toast);
    setTimeout(() => dismissToast(toast), 4000);
}
function dismissToast(toast) {
    if (!toast || toast.classList.contains('toast-out')) return;
    toast.classList.add('toast-out');
    setTimeout(() => toast.remove(), 300);
}

// Fire on page load from PHP session flash
@if(session('success'))
document.addEventListener('DOMContentLoaded', () => showToast(@json(session('success')), 'success'));
@endif
@if(session('error'))
document.addEventListener('DOMContentLoaded', () => showToast(@json(session('error')), 'error'));
@endif
@if(session('warning'))
document.addEventListener('DOMContentLoaded', () => showToast(@json(session('warning')), 'warning'));
@endif
@if($errors->any())
document.addEventListener('DOMContentLoaded', () => {
    const msgs = @json($errors->all());
    msgs.forEach(m => showToast(m, 'error'));
});
@endif
</script>

<script>
document.getElementById('user-menu-trigger').addEventListener('click', function() {
    const dd = document.getElementById('user-dropdown');
    dd.style.display = dd.style.display === 'none' ? 'block' : 'none';
});

document.addEventListener('click', function(e) {
    if (!document.getElementById('user-menu-trigger').contains(e.target)) {
        document.getElementById('user-dropdown').style.display = 'none';
    }
});
</script>

<script>
/* ── Off-canvas sidebar (tablet / mobile) ───────────────────────────── */
(function () {
    var sidebar = document.getElementById('admin-sidebar');
    var overlay = document.getElementById('sidebar-overlay');
    var toggle  = document.getElementById('sidebar-toggle');
    if (!sidebar || !overlay || !toggle) return;

    function open() {
        sidebar.classList.add('open');
        overlay.classList.add('show');
        document.body.classList.add('sidebar-open');
        toggle.setAttribute('aria-expanded', 'true');
    }
    function close() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        document.body.classList.remove('sidebar-open');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        sidebar.classList.contains('open') ? close() : open();
    });

    overlay.addEventListener('click', close);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });

    /* Tapping a nav link should close the drawer, otherwise it stays open
       over the newly loaded page on slow connections. */
    sidebar.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () {
            if (window.innerWidth <= 1024) close();
        });
    });

    /* Reset state when resizing back up to desktop */
    var rt;
    window.addEventListener('resize', function () {
        clearTimeout(rt);
        rt = setTimeout(function () { if (window.innerWidth > 1024) close(); }, 150);
    });
})();
</script>

@stack('scripts')
</body>
</html>
