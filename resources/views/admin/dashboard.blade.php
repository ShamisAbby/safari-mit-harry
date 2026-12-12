@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
    .db { --g:#1F4D3A; --g2:#2D6B52; --gold:#D4A017; --ink:#0f172a; --muted:#64748b; --soft:#94a3b8; --line:#eef2f6; --card:#fff; }
    .db * { box-sizing:border-box; }

    /* ── Hero ─────────────────────────────────────────── */
    .db-hero { position:relative; overflow:hidden; border-radius:20px; padding:28px 32px; margin-bottom:22px; color:#fff;
        background: radial-gradient(1200px 300px at 100% 0%, rgba(212,160,23,.35), transparent 60%),
                    linear-gradient(135deg, #163a2c 0%, var(--g) 45%, var(--g2) 100%);
        display:flex; justify-content:space-between; align-items:center; gap:20px; flex-wrap:wrap; }
    .db-hero::after { content:""; position:absolute; right:-60px; bottom:-90px; width:260px; height:260px; border-radius:50%;
        border:40px solid rgba(255,255,255,.05); }
    .db-hero-eyebrow { font-size:11px; letter-spacing:2px; text-transform:uppercase; opacity:.7; font-weight:600; }
    .db-hero h2 { font-family:'Poppins',sans-serif; font-size:26px; font-weight:700; margin:6px 0 4px; letter-spacing:-.3px; }
    .db-hero p { font-size:13px; opacity:.8; }
    .db-hero-actions { display:flex; gap:10px; flex-wrap:wrap; position:relative; z-index:1; }
    .db-btn { display:inline-flex; align-items:center; gap:8px; padding:10px 16px; border-radius:12px; font-size:13px; font-weight:600;
        text-decoration:none; transition:transform .15s, background .2s, box-shadow .2s; border:1px solid transparent; cursor:pointer; }
    .db-btn:hover { transform:translateY(-1px); }
    .db-btn-glass { background:rgba(255,255,255,.12); color:#fff; border-color:rgba(255,255,255,.22); backdrop-filter:blur(6px); }
    .db-btn-glass:hover { background:rgba(255,255,255,.2); }
    .db-btn-gold { background:var(--gold); color:#1a1a1a; box-shadow:0 6px 18px rgba(212,160,23,.35); }

    /* ── Section label ────────────────────────────────── */
    .db-label { font-size:11px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase; color:var(--soft); margin:6px 0 12px; }

    /* ── Attention strip ──────────────────────────────── */
    .db-attn { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-bottom:22px; }
    .db-attn a { display:flex; align-items:center; gap:14px; padding:14px 16px; border-radius:16px; background:var(--card);
        text-decoration:none; color:var(--ink); border:1px solid var(--line); transition:box-shadow .2s, transform .15s, border-color .2s; }
    .db-attn a:hover { transform:translateY(-2px); box-shadow:0 10px 24px rgba(15,23,42,.07); border-color:#e2e8f0; }
    .db-attn .ic { width:42px; height:42px; border-radius:12px; display:grid; place-items:center; font-size:16px; flex-shrink:0; }
    .db-attn .num { font-size:22px; font-weight:700; font-family:'Poppins',sans-serif; line-height:1; }
    .db-attn .txt { font-size:12px; color:var(--muted); margin-top:3px; }
    .db-attn .go { margin-left:auto; color:#cbd5e1; font-size:12px; }
    .db-attn a.hot { border-color:rgba(239,68,68,.25); background:linear-gradient(0deg,#fff,#fff), #fff; }
    .db-attn a.hot .go { color:#ef4444; }

    /* ── KPI cards ────────────────────────────────────── */
    .db-kpis { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:22px; }
    .db-kpi { position:relative; background:var(--card); border-radius:18px; padding:20px; border:1px solid var(--line); overflow:hidden;
        transition:box-shadow .2s, transform .15s; }
    .db-kpi:hover { box-shadow:0 12px 28px rgba(15,23,42,.06); transform:translateY(-2px); }
    .db-kpi-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; }
    .db-kpi-name { font-size:12.5px; color:var(--muted); font-weight:600; }
    .db-kpi .ic { width:36px; height:36px; border-radius:11px; display:grid; place-items:center; font-size:14px; }
    .db-kpi-val { font-family:'Poppins',sans-serif; font-size:30px; font-weight:700; color:var(--ink); line-height:1; letter-spacing:-.5px; }
    .db-kpi-sub { margin-top:10px; font-size:12px; color:var(--muted); display:flex; align-items:center; gap:6px; }
    .db-chip { display:inline-flex; align-items:center; gap:4px; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; }
    .db-kpi.has-spark .db-kpi-sub { padding-right:104px; }
    .db-spark { position:absolute; right:14px; bottom:14px; width:96px; height:34px; opacity:.9; }

    /* ── Cards & grid ─────────────────────────────────── */
    .db-grid { display:grid; gap:18px; margin-bottom:18px; }
    .db-g-2-1 { grid-template-columns:2fr 1fr; }
    .db-g-1-1 { grid-template-columns:1fr 1fr; }
    .db-g-3-2 { grid-template-columns:3fr 2fr; }
    .db-card { background:var(--card); border-radius:18px; border:1px solid var(--line); overflow:hidden; display:flex; flex-direction:column; }
    .db-card-h { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:18px 20px 6px; }
    .db-card-t { font-size:15px; font-weight:700; color:var(--ink); }
    .db-card-s { font-size:12px; color:var(--soft); margin-top:2px; }
    .db-link { font-size:12px; font-weight:600; color:var(--g); text-decoration:none; padding:6px 10px; border-radius:9px; background:#f1f7f4; white-space:nowrap; }
    .db-link:hover { background:#e3efe9; }
    .db-card-b { padding:12px 20px 20px; flex:1; }

    /* visitor period tabs */
    .db-periods { display:grid; grid-template-columns:repeat(4,1fr); gap:10px; padding:10px 20px 4px; }
    .db-period { border-radius:12px; padding:10px 12px; background:#f8fafc; }
    .db-period b { display:block; font-size:18px; font-family:'Poppins',sans-serif; color:var(--ink); }
    .db-period span { font-size:10.5px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:var(--soft); }
    .db-period small { display:block; font-size:11px; color:var(--muted); margin-top:2px; }
    .db-period.on { background:linear-gradient(135deg,rgba(212,160,23,.14),rgba(212,160,23,.04)); }
    .db-period.on span { color:#a77c0c; }

    /* donut legend */
    .db-legend { display:grid; grid-template-columns:1fr 1fr; gap:8px 14px; margin-top:14px; }
    .db-legend div { display:flex; align-items:center; gap:8px; font-size:12px; color:var(--muted); }
    .db-legend i { width:9px; height:9px; border-radius:3px; display:inline-block; }
    .db-legend b { margin-left:auto; color:var(--ink); }
    .db-donut-wrap { position:relative; max-width:200px; margin:6px auto 0; }
    .db-donut-c { position:absolute; inset:0; display:grid; place-items:center; text-align:center; pointer-events:none; }
    .db-donut-c b { font-family:'Poppins',sans-serif; font-size:26px; color:var(--ink); display:block; line-height:1; }
    .db-donut-c span { font-size:11px; color:var(--soft); }

    /* ranked lists */
    .db-rank { display:flex; align-items:center; gap:12px; padding:10px 0; border-bottom:1px dashed var(--line); }
    .db-rank:last-child { border-bottom:0; }
    .db-rank .n { width:26px; height:26px; border-radius:8px; background:#f1f5f9; display:grid; place-items:center; font-size:11px; font-weight:700; color:var(--muted); flex-shrink:0; }
    .db-rank:first-child .n { background:rgba(212,160,23,.15); color:#a77c0c; }
    .db-rank .t { flex:1; min-width:0; }
    .db-rank .t div { font-size:13px; font-weight:600; color:var(--ink); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .db-bar { height:5px; border-radius:99px; background:#f1f5f9; margin-top:6px; overflow:hidden; }
    .db-bar > span { display:block; height:100%; border-radius:99px; background:linear-gradient(90deg,var(--g),var(--gold)); }
    .db-rank .v { font-size:13px; font-weight:700; color:var(--g); text-align:right; }
    .db-rank .v small { display:block; font-size:10.5px; font-weight:500; color:var(--soft); }

    /* bookings table */
    .db-table { width:100%; border-collapse:collapse; }
    .db-table th { white-space:nowrap; text-align:left; font-size:10.5px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:var(--soft); padding:10px 16px; background:#fafbfc; border-bottom:1px solid var(--line); }
    .db-table td { padding:12px 16px; border-bottom:1px solid var(--line); font-size:13px; color:var(--ink); vertical-align:middle; }
    .db-table tr:last-child td { border-bottom:0; }
    .db-table tbody tr { transition:background .15s; }
    .db-table tbody tr:hover { background:#fbfcfd; }
    .db-guest { white-space:nowrap; display:flex; align-items:center; gap:10px; }
    .db-av { width:32px; height:32px; border-radius:10px; display:grid; place-items:center; font-size:12px; font-weight:700; color:#fff; flex-shrink:0; }
    .db-ref { font-weight:700; color:var(--g); text-decoration:none; font-size:12.5px; }
    .db-status { display:inline-flex; align-items:center; gap:6px; padding:4px 10px; border-radius:999px; font-size:11.5px; font-weight:600; }
    .db-status::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .st-pending { background:#fff7e6; color:#b7791f; } .st-confirmed { background:#e8f7ef; color:#15803d; }
    .st-completed { background:#e8f1fd; color:#1d4ed8; } .st-cancelled { background:#fdecec; color:#b91c1c; } .st-other { background:#f1f5f9; color:#475569; }

    /* reviews */
    .db-review { padding:14px 20px; border-bottom:1px solid var(--line); }
    .db-review:last-child { border-bottom:0; }
    .db-review-h { display:flex; align-items:center; gap:10px; margin-bottom:6px; }
    .db-review-h .who { font-size:13px; font-weight:700; color:var(--ink); }
    .db-review-h .tour { font-size:11px; color:var(--soft); }
    .db-stars { margin-left:auto; color:var(--gold); font-size:11px; white-space:nowrap; }
    .db-review p { font-size:12.5px; color:var(--muted); line-height:1.55; margin-bottom:10px; }
    .db-mini { border:0; padding:6px 12px; border-radius:9px; font-size:12px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:6px; }
    .db-mini.ok { background:var(--g); color:#fff; } .db-mini.ok:hover { background:#173c2d; }
    .db-mini.no { background:#fdecec; color:#b91c1c; } .db-mini.no:hover { background:#fbd5d5; }

    .db-empty { padding:34px 20px; text-align:center; color:var(--soft); font-size:13px; }
    .db-empty i { display:block; font-size:26px; margin-bottom:8px; color:#cbd5e1; }

    /* ── Responsive ───────────────────────────────────── */
    @media (max-width: 1600px) { .db-table .hide-md { display:none; } }
    @media (max-width: 1280px) { .db-kpis { grid-template-columns:repeat(2,1fr); } }
    @media (max-width: 1100px) { .db-g-2-1, .db-g-1-1, .db-g-3-2 { grid-template-columns:1fr; } }
    @media (max-width: 760px)  { .db-attn, .db-kpis { grid-template-columns:1fr; } .db-periods { grid-template-columns:repeat(2,1fr); }
                                 .db-hero { padding:22px; } .db-hero h2 { font-size:21px; } .db-table .hide-sm { display:none; } }
</style>
@endpush

@section('content')
@php
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    $firstName = \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first();

    $trend = collect($visitTrend);
    $last7 = $trend->slice(-7)->sum(fn ($d) => (int) $d->visits);
    $prev7 = $trend->slice(-14, 7)->sum(fn ($d) => (int) $d->visits);
    $visitChange = $prev7 > 0 ? round((($last7 - $prev7) / $prev7) * 100) : null;

    $statusColors = ['pending' => '#f59e0b', 'confirmed' => '#10b981', 'completed' => '#3b82f6', 'cancelled' => '#ef4444'];
    $avatarColors = ['#1F4D3A', '#D4A017', '#3b82f6', '#8b5cf6', '#ef4444', '#0ea5e9', '#14b8a6'];
    $maxTourBookings = max(1, (int) $topTours->max('bookings_count'));
    $maxPageVisits = max(1, (int) $topPages->max('visits'));
@endphp

<div class="db">

    {{-- ── Hero ──────────────────────────────────────────────── --}}
    <div class="db-hero">
        <div style="position:relative;z-index:1;">
            <div class="db-hero-eyebrow">{{ now()->format('l, d F Y') }}</div>
            <h2>{{ $greeting }}, {{ $firstName }} 👋</h2>
            <p>Here's what's happening at Safari Mit Harry today.</p>
        </div>
        <div class="db-hero-actions">
            <a href="{{ url('/') }}" target="_blank" class="db-btn db-btn-glass"><i class="fas fa-arrow-up-right-from-square"></i> View site</a>
            <a href="{{ route('admin.analytics') }}" class="db-btn db-btn-glass"><i class="fas fa-chart-line"></i> Analytics</a>
            <a href="{{ route('admin.tours.create') }}" class="db-btn db-btn-gold"><i class="fas fa-plus"></i> New tour</a>
        </div>
    </div>

    {{-- ── Needs attention ───────────────────────────────────── --}}
    <div class="db-attn">
        <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="{{ $stats['pending_bookings'] ? 'hot' : '' }}">
            <div class="ic" style="background:#fff7e6;color:#d97706;"><i class="fas fa-hourglass-half"></i></div>
            <div><div class="num">{{ $stats['pending_bookings'] }}</div><div class="txt">Bookings awaiting confirmation</div></div>
            <i class="fas fa-chevron-right go"></i>
        </a>
        <a href="{{ route('admin.messages.index') }}" class="{{ $stats['unread_messages'] ? 'hot' : '' }}">
            <div class="ic" style="background:#eef4ff;color:#3b82f6;"><i class="fas fa-envelope"></i></div>
            <div><div class="num">{{ $stats['unread_messages'] }}</div><div class="txt">Unread messages</div></div>
            <i class="fas fa-chevron-right go"></i>
        </a>
        <a href="{{ route('admin.reviews.index') }}" class="{{ $stats['pending_reviews'] ? 'hot' : '' }}">
            <div class="ic" style="background:#fdf6e3;color:#D4A017;"><i class="fas fa-star"></i></div>
            <div><div class="num">{{ $stats['pending_reviews'] }}</div><div class="txt">Reviews to approve</div></div>
            <i class="fas fa-chevron-right go"></i>
        </a>
    </div>

    {{-- ── KPIs ──────────────────────────────────────────────── --}}
    <div class="db-kpis">
        <div class="db-kpi has-spark">
            <div class="db-kpi-top">
                <div class="db-kpi-name">Visitors today</div>
                <div class="ic" style="background:rgba(212,160,23,.12);color:#D4A017;"><i class="fas fa-eye"></i></div>
            </div>
            <div class="db-kpi-val">{{ number_format($visitorStats['today']) }}</div>
            <div class="db-kpi-sub">
                @if(!is_null($visitChange))
                    <span class="db-chip" style="background:{{ $visitChange >= 0 ? '#e8f7ef' : '#fdecec' }};color:{{ $visitChange >= 0 ? '#15803d' : '#b91c1c' }};">
                        <i class="fas fa-arrow-{{ $visitChange >= 0 ? 'up' : 'down' }}"></i>{{ abs($visitChange) }}%
                    </span> vs. last week
                @else
                    {{ number_format($visitorStats['today_unique']) }} unique
                @endif
            </div>
            <canvas class="db-spark" id="sparkVisits" width="96" height="34"></canvas>
        </div>

        <div class="db-kpi">
            <div class="db-kpi-top">
                <div class="db-kpi-name">Bookings</div>
                <div class="ic" style="background:rgba(31,77,58,.1);color:#1F4D3A;"><i class="fas fa-calendar-check"></i></div>
            </div>
            <div class="db-kpi-val">{{ number_format($stats['total_bookings']) }}</div>
            <div class="db-kpi-sub">
                <span class="db-chip" style="background:#e8f7ef;color:#15803d;">{{ $stats['confirmed_bookings'] }} confirmed</span>
                <span class="db-chip" style="background:#fff7e6;color:#b7791f;">{{ $stats['pending_bookings'] }} pending</span>
            </div>
        </div>

        <div class="db-kpi has-spark">
            <div class="db-kpi-top">
                <div class="db-kpi-name">Revenue (paid)</div>
                <div class="ic" style="background:rgba(59,130,246,.1);color:#3b82f6;"><i class="fas fa-euro-sign"></i></div>
            </div>
            <div class="db-kpi-val">€{{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
            <div class="db-kpi-sub">From paid bookings</div>
            <canvas class="db-spark" id="sparkRevenue" width="96" height="34"></canvas>
        </div>

        <div class="db-kpi">
            <div class="db-kpi-top">
                <div class="db-kpi-name">Tours</div>
                <div class="ic" style="background:rgba(139,92,246,.1);color:#8b5cf6;"><i class="fas fa-route"></i></div>
            </div>
            <div class="db-kpi-val">{{ $stats['active_tours'] }}<span style="font-size:16px;color:#94a3b8;font-weight:600;"> / {{ $stats['total_tours'] }}</span></div>
            <div class="db-kpi-sub">Active tours · {{ $stats['categories'] }} categories</div>
        </div>
    </div>

    {{-- ── Visitors chart + booking status ───────────────────── --}}
    <div class="db-grid db-g-2-1">
        <div class="db-card">
            <div class="db-card-h">
                <div><div class="db-card-t">Visitors</div><div class="db-card-s">Last 14 days · total vs. unique</div></div>
                <a href="{{ route('admin.analytics') }}" class="db-link">Full report <i class="fas fa-arrow-right" style="font-size:10px;"></i></a>
            </div>
            <div class="db-periods">
                <div class="db-period on"><span>Today</span><b>{{ number_format($visitorStats['today']) }}</b><small>{{ number_format($visitorStats['today_unique']) }} unique</small></div>
                <div class="db-period"><span>Week</span><b>{{ number_format($visitorStats['week']) }}</b><small>{{ number_format($visitorStats['week_unique']) }} unique</small></div>
                <div class="db-period"><span>Month</span><b>{{ number_format($visitorStats['month']) }}</b><small>{{ number_format($visitorStats['month_unique']) }} unique</small></div>
                <div class="db-period"><span>Year</span><b>{{ number_format($visitorStats['year']) }}</b><small>{{ number_format($visitorStats['year_unique']) }} unique</small></div>
            </div>
            <div class="db-card-b"><div style="position:relative;height:250px;"><canvas id="visitTrendChart"></canvas></div></div>
        </div>

        <div class="db-card">
            <div class="db-card-h">
                <div><div class="db-card-t">Bookings by status</div><div class="db-card-s">All time</div></div>
                <a href="{{ route('admin.bookings.index') }}" class="db-link">Bookings</a>
            </div>
            <div class="db-card-b">
                @if($stats['total_bookings'] > 0)
                    <div class="db-donut-wrap">
                        <canvas id="statusChart"></canvas>
                        <div class="db-donut-c"><div><b>{{ $stats['total_bookings'] }}</b><span>bookings</span></div></div>
                    </div>
                    <div class="db-legend">
                        @foreach($statusColors as $st => $col)
                            <div><i style="background:{{ $col }}"></i>{{ ucfirst($st) }}<b>{{ $bookingsByStatus[$st] ?? 0 }}</b></div>
                        @endforeach
                    </div>
                @else
                    <div class="db-empty"><i class="fas fa-calendar"></i>No bookings yet</div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Revenue + top tours + top pages ───────────────────── --}}
    <div class="db-grid db-g-1-1">
        <div class="db-card">
            <div class="db-card-h">
                <div><div class="db-card-t">Revenue</div><div class="db-card-s">Paid bookings · last 6 months</div></div>
            </div>
            <div class="db-card-b">
                @if(count($revenueByMonth))
                    <div style="position:relative;height:260px;"><canvas id="revenueChart"></canvas></div>
                @else
                    <div class="db-empty"><i class="fas fa-chart-column"></i>No paid bookings in the last 6 months</div>
                @endif
            </div>
        </div>

        <div class="db-grid db-g-1-1" style="margin:0;">
            <div class="db-card">
                <div class="db-card-h"><div><div class="db-card-t">Top tours</div><div class="db-card-s">By bookings</div></div></div>
                <div class="db-card-b" style="padding-top:4px;">
                    @forelse($topTours as $i => $tour)
                        <div class="db-rank">
                            <div class="n">{{ $i + 1 }}</div>
                            <div class="t">
                                <div title="{{ $tour->title_de }}">{{ $tour->title_de }}</div>
                                <div class="db-bar"><span style="width:{{ round(($tour->bookings_count / $maxTourBookings) * 100) }}%"></span></div>
                            </div>
                            <div class="v">{{ $tour->bookings_count }}</div>
                        </div>
                    @empty
                        <div class="db-empty"><i class="fas fa-route"></i>No tours yet</div>
                    @endforelse
                </div>
            </div>

            <div class="db-card">
                <div class="db-card-h">
                    <div><div class="db-card-t">Top pages</div><div class="db-card-s">Last 30 days</div></div>
                    <a href="{{ route('admin.analytics') }}#top-pages" class="db-link">All</a>
                </div>
                <div class="db-card-b" style="padding-top:4px;">
                    @forelse($topPages as $i => $page)
                        <div class="db-rank">
                            <div class="n">{{ $i + 1 }}</div>
                            <div class="t">
                                <div title="{{ $page->url }}">{{ $page->page_name ?: $page->url }}</div>
                                <div class="db-bar"><span style="width:{{ round(($page->visits / $maxPageVisits) * 100) }}%"></span></div>
                            </div>
                            <div class="v">{{ number_format($page->visits) }}<small>{{ number_format($page->unique_visits) }} uniq.</small></div>
                        </div>
                    @empty
                        <div class="db-empty"><i class="fas fa-file"></i>No visits yet</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ── Recent bookings + pending reviews ─────────────────── --}}
    <div class="db-grid db-g-3-2" style="margin-bottom:0;">
        <div class="db-card">
            <div class="db-card-h" style="padding-bottom:14px;">
                <div><div class="db-card-t">Recent bookings</div><div class="db-card-s">Latest {{ $recentBookings->count() }}</div></div>
                <a href="{{ route('admin.bookings.index') }}" class="db-link">View all</a>
            </div>
            <div style="overflow-x:auto;">
                <table class="db-table">
                    <thead><tr><th>Guest</th><th class="hide-sm hide-md">Tour</th><th>Travel</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentBookings as $booking)
                            @php
                                $initials = collect(explode(' ', trim($booking->full_name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                                $avatar = $avatarColors[crc32($booking->full_name) % count($avatarColors)];
                                $stClass = in_array($booking->status, ['pending', 'confirmed', 'completed', 'cancelled']) ? 'st-'.$booking->status : 'st-other';
                            @endphp
                            <tr>
                                <td>
                                    <div class="db-guest">
                                        <div class="db-av" style="background:{{ $avatar }};">{{ $initials ?: '?' }}</div>
                                        <div>
                                            <div style="font-weight:600;">{{ $booking->full_name }}</div>
                                            <a href="{{ route('admin.bookings.show', $booking) }}" class="db-ref">{{ $booking->booking_ref }}</a>
                                        </div>
                                    </div>
                                </td>
                                <td class="hide-sm hide-md" style="max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#475569;font-size:12.5px;">{{ $booking->tour->title_de ?? '—' }}</td>
                                <td style="color:#64748b;font-size:12.5px;white-space:nowrap;">{{ optional($booking->travel_date)->format('d.m.Y') }}</td>
                                <td style="font-weight:700;white-space:nowrap;">€{{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                                <td><span class="db-status {{ $stClass }}">{{ ucfirst($booking->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="db-empty"><i class="fas fa-calendar"></i>No bookings yet</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="db-card">
            <div class="db-card-h" style="padding-bottom:10px;">
                <div><div class="db-card-t">Pending reviews</div><div class="db-card-s">Waiting for approval</div></div>
                <a href="{{ route('admin.reviews.index') }}" class="db-link">View all</a>
            </div>
            <div>
                @forelse($recentReviews as $review)
                    <div class="db-review">
                        <div class="db-review-h">
                            <div class="db-av" style="background:{{ $avatarColors[crc32($review->reviewer_name) % count($avatarColors)] }};width:30px;height:30px;font-size:11px;">
                                {{ mb_strtoupper(mb_substr($review->reviewer_name, 0, 1)) }}
                            </div>
                            <div style="min-width:0;">
                                <div class="who">{{ $review->reviewer_name }}</div>
                                <div class="tour">{{ \Illuminate\Support\Str::limit($review->tour->title_de ?? '', 38) }}</div>
                            </div>
                            <div class="db-stars">@for($i = 1; $i <= 5; $i++)<i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>@endfor</div>
                        </div>
                        <p>{{ \Illuminate\Support\Str::limit($review->content, 110) }}</p>
                        <div style="display:flex;gap:8px;">
                            <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="db-mini ok"><i class="fas fa-check"></i> Approve</button>
                            </form>
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="db-mini no" onclick="return confirm('Delete this review?')"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="db-empty"><i class="fas fa-circle-check" style="color:#10b981;"></i>All caught up. No reviews waiting.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    if (typeof Chart === 'undefined') return;

    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#94a3b8';

    const GREEN = '#1F4D3A', GOLD = '#D4A017';
    const trend = @json($visitTrend);
    const revenue = @json($revenueByMonth);
    const status = @json($bookingsByStatus);

    const tooltip = {
        backgroundColor: '#0f172a', padding: 10, cornerRadius: 10, titleFont: { weight: '600' },
        boxPadding: 4, usePointStyle: true,
    };

    function gradient(ctx, area, color, a1, a2) {
        const g = ctx.createLinearGradient(0, area.top, 0, area.bottom);
        g.addColorStop(0, color + a1); g.addColorStop(1, color + a2);
        return g;
    }

    // Sparklines inside KPI cards
    function spark(id, data, color) {
        const el = document.getElementById(id);
        if (!el || !data.length) { if (el) el.remove(); return; }
        new Chart(el, {
            type: 'line',
            data: { labels: data.map((_, i) => i), datasets: [{ data, borderColor: color, borderWidth: 2, tension: .4, pointRadius: 0, fill: true,
                backgroundColor: c => c.chart.chartArea ? gradient(c.chart.ctx, c.chart.chartArea, color, '33', '00') : 'transparent' }] },
            options: { responsive: false, animation: false, plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: { x: { display: false }, y: { display: false, beginAtZero: true } } }
        });
    }
    spark('sparkVisits', trend.map(d => +d.visits || 0), GOLD);
    spark('sparkRevenue', revenue.map(d => +d.revenue || 0), '#3b82f6');

    // Visitor trend
    const vt = document.getElementById('visitTrendChart');
    if (vt) {
        new Chart(vt, {
            type: 'line',
            data: {
                labels: trend.length ? trend.map(d => new Date(d.date).toLocaleDateString('de-DE', { day: 'numeric', month: 'short' })) : ['—'],
                datasets: [
                    { label: 'Visits', data: trend.map(d => +d.visits || 0), borderColor: GOLD, borderWidth: 2.5, tension: .4, fill: true,
                      pointRadius: 0, pointHoverRadius: 5, pointHoverBackgroundColor: GOLD, pointHoverBorderColor: '#fff', pointHoverBorderWidth: 2,
                      backgroundColor: c => c.chart.chartArea ? gradient(c.chart.ctx, c.chart.chartArea, GOLD, '40', '00') : 'transparent' },
                    { label: 'Unique', data: trend.map(d => +d.unique_visits || 0), borderColor: GREEN, borderWidth: 2, tension: .4, fill: false,
                      pointRadius: 0, pointHoverRadius: 4, pointHoverBackgroundColor: GREEN, borderDash: [5, 4] }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'top', align: 'end', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 16 } }, tooltip },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0, padding: 8 }, grid: { color: '#f1f5f9' }, border: { display: false } },
                    x: { grid: { display: false }, border: { display: false }, ticks: { maxRotation: 0, autoSkipPadding: 12 } }
                }
            }
        });
    }

    // Booking status donut
    const sc = document.getElementById('statusChart');
    if (sc) {
        const keys = ['pending', 'confirmed', 'completed', 'cancelled'];
        new Chart(sc, {
            type: 'doughnut',
            data: { labels: keys.map(k => k[0].toUpperCase() + k.slice(1)),
                    datasets: [{ data: keys.map(k => +(status[k] || 0)), backgroundColor: ['#f59e0b', '#10b981', '#3b82f6', '#ef4444'],
                                 borderWidth: 0, hoverOffset: 6, spacing: 2, borderRadius: 6 }] },
            options: { cutout: '74%', plugins: { legend: { display: false }, tooltip } }
        });
    }

    // Revenue bars
    const rc = document.getElementById('revenueChart');
    if (rc) {
        new Chart(rc, {
            type: 'bar',
            data: {
                labels: revenue.map(d => { const [y, m] = d.month.split('-'); return new Date(y, m - 1).toLocaleDateString('en', { month: 'short', year: '2-digit' }); }),
                datasets: [{ label: 'Revenue', data: revenue.map(d => +d.revenue || 0), borderRadius: 8, borderSkipped: false, maxBarThickness: 38,
                    backgroundColor: c => c.chart.chartArea ? gradient(c.chart.ctx, c.chart.chartArea, GREEN, 'ff', 'aa') : GREEN }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { ...tooltip, callbacks: { label: c => ' €' + c.raw.toLocaleString('de-DE') } } },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: v => '€' + v.toLocaleString('de-DE'), padding: 8 }, grid: { color: '#f1f5f9' }, border: { display: false } },
                    x: { grid: { display: false }, border: { display: false } }
                }
            }
        });
    }
})();
</script>
@endpush
