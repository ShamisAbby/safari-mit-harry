@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<!-- Welcome Banner -->
<div style="background:linear-gradient(135deg,#1F4D3A,#2D6B52);border-radius:14px;padding:24px 32px;margin-bottom:24px;color:white;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
    <div>
        <h2 style="font-family:'Poppins',sans-serif;font-size:20px;font-weight:700;">Welcome back, {{ auth()->user()->name }}! 👋</h2>
        <p style="font-size:13px;opacity:0.75;margin-top:3px;">{{ now()->format('l, d F Y') }}  Here's your Safari Mit Harry overview.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('admin.analytics') }}" class="btn btn-outline" style="border-color:rgba(255,255,255,0.4);color:white;">
            <i class="fas fa-chart-line"></i> Full Analytics
        </a>
        <a href="{{ route('admin.tours.create') }}" class="btn btn-gold">
            <i class="fas fa-plus"></i> Add Tour
        </a>
    </div>
</div>

<!-- ── VISITOR STATS (Today / Week / Month / Year) ──────────────────────── -->
<div style="margin-bottom:8px;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#94a3b8;">
    <i class="fas fa-eye" style="margin-right:6px;color:#D4A017;"></i> Visitor Statistics
</div>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">

    {{-- TODAY --}}
    <div style="background:white;border-radius:12px;padding:20px 22px;box-shadow:0 1px 3px rgba(0,0,0,0.06);border-top:3px solid #D4A017;position:relative;overflow:hidden;">
        <div style="position:absolute;top:12px;right:16px;font-size:11px;font-weight:700;background:rgba(212,160,23,0.1);color:#D4A017;padding:3px 10px;border-radius:50px;letter-spacing:1px;">HEUTE</div>
        <div style="font-size:32px;font-weight:700;font-family:'Poppins',sans-serif;color:#1a1a1a;line-height:1;margin-bottom:6px;">
            {{ number_format($visitorStats['today']) }}
        </div>
        <div style="font-size:12px;color:#64748b;font-weight:500;">Total Visits</div>
        <div style="margin-top:10px;padding-top:10px;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:6px;">
            <i class="fas fa-user" style="color:#D4A017;font-size:11px;"></i>
            <span style="font-size:12px;color:#64748b;">{{ number_format($visitorStats['today_unique']) }} unique visitors</span>
        </div>
    </div>

    {{-- THIS WEEK --}}
    <div style="background:white;border-radius:12px;padding:20px 22px;box-shadow:0 1px 3px rgba(0,0,0,0.06);border-top:3px solid #3b82f6;position:relative;overflow:hidden;">
        <div style="position:absolute;top:12px;right:16px;font-size:11px;font-weight:700;background:rgba(59,130,246,0.1);color:#3b82f6;padding:3px 10px;border-radius:50px;letter-spacing:1px;">WOCHE</div>
        <div style="font-size:32px;font-weight:700;font-family:'Poppins',sans-serif;color:#1a1a1a;line-height:1;margin-bottom:6px;">
            {{ number_format($visitorStats['week']) }}
        </div>
        <div style="font-size:12px;color:#64748b;font-weight:500;">Total Visits</div>
        <div style="margin-top:10px;padding-top:10px;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:6px;">
            <i class="fas fa-user" style="color:#3b82f6;font-size:11px;"></i>
            <span style="font-size:12px;color:#64748b;">{{ number_format($visitorStats['week_unique']) }} unique visitors</span>
        </div>
    </div>

    {{-- THIS MONTH --}}
    <div style="background:white;border-radius:12px;padding:20px 22px;box-shadow:0 1px 3px rgba(0,0,0,0.06);border-top:3px solid #10b981;position:relative;overflow:hidden;">
        <div style="position:absolute;top:12px;right:16px;font-size:11px;font-weight:700;background:rgba(16,185,129,0.1);color:#10b981;padding:3px 10px;border-radius:50px;letter-spacing:1px;">MONAT</div>
        <div style="font-size:32px;font-weight:700;font-family:'Poppins',sans-serif;color:#1a1a1a;line-height:1;margin-bottom:6px;">
            {{ number_format($visitorStats['month']) }}
        </div>
        <div style="font-size:12px;color:#64748b;font-weight:500;">Total Visits</div>
        <div style="margin-top:10px;padding-top:10px;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:6px;">
            <i class="fas fa-user" style="color:#10b981;font-size:11px;"></i>
            <span style="font-size:12px;color:#64748b;">{{ number_format($visitorStats['month_unique']) }} unique visitors</span>
        </div>
    </div>

    {{-- THIS YEAR --}}
    <div style="background:white;border-radius:12px;padding:20px 22px;box-shadow:0 1px 3px rgba(0,0,0,0.06);border-top:3px solid #8b5cf6;position:relative;overflow:hidden;">
        <div style="position:absolute;top:12px;right:16px;font-size:11px;font-weight:700;background:rgba(139,92,246,0.1);color:#8b5cf6;padding:3px 10px;border-radius:50px;letter-spacing:1px;">JAHR</div>
        <div style="font-size:32px;font-weight:700;font-family:'Poppins',sans-serif;color:#1a1a1a;line-height:1;margin-bottom:6px;">
            {{ number_format($visitorStats['year']) }}
        </div>
        <div style="font-size:12px;color:#64748b;font-weight:500;">Total Visits</div>
        <div style="margin-top:10px;padding-top:10px;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:6px;">
            <i class="fas fa-user" style="color:#8b5cf6;font-size:11px;"></i>
            <span style="font-size:12px;color:#64748b;">{{ number_format($visitorStats['year_unique']) }} unique visitors</span>
        </div>
    </div>
</div>

<!-- ── VISITOR TREND + BOOKING STATS ──────────────────────────────────────── -->
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px;">

    <!-- Visitor trend chart (14 days) -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-area"></i> Visitors  Last 14 Days</h3>
            <a href="{{ route('admin.analytics') }}" class="btn btn-outline btn-sm">Full Report</a>
        </div>
        <div class="card-body">
            <canvas id="visitTrendChart" height="100"></canvas>
        </div>
    </div>

    <!-- Business KPIs -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-briefcase"></i> Business KPIs</h3>
        </div>
        <div class="card-body" style="padding:0;">
            @php
            $kpis = [
                ['label'=>'Total Tours',    'value'=>$stats['total_tours'],    'sub'=>$stats['active_tours'].' active',        'icon'=>'route',          'color'=>'#D4A017'],
                ['label'=>'Total Bookings', 'value'=>$stats['total_bookings'], 'sub'=>$stats['pending_bookings'].' pending',   'icon'=>'calendar-check', 'color'=>'#1F4D3A'],
                ['label'=>'Revenue (Paid)', 'value'=>'€'.number_format($stats['total_revenue'],0), 'sub'=>'from paid bookings', 'icon'=>'dollar-sign',   'color'=>'#3b82f6'],
                ['label'=>'Pending Reviews','value'=>$stats['pending_reviews'],'sub'=>$stats['unread_messages'].' unread msgs', 'icon'=>'star',          'color'=>'#ef4444'],
            ];
            @endphp
            @foreach($kpis as $kpi)
            <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid #f1f5f9;">
                <div style="width:38px;height:38px;border-radius:10px;background:{{ $kpi['color'] }}18;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-{{ $kpi['icon'] }}" style="color:{{ $kpi['color'] }};font-size:15px;"></i>
                </div>
                <div style="flex:1;">
                    <div style="font-size:13px;color:#94a3b8;">{{ $kpi['label'] }}</div>
                    <div style="font-size:11px;color:#cbd5e1;">{{ $kpi['sub'] }}</div>
                </div>
                <div style="font-size:18px;font-weight:700;color:#1e293b;">{{ $kpi['value'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- ── TOP PAGES + REVENUE CHART ────────────────────────────────────────────── -->
<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;margin-bottom:20px;">

    <!-- Most Visited Pages (mini version) -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-fire"></i> Top Pages (30d)</h3>
            <a href="{{ route('admin.analytics') }}#top-pages" class="btn btn-outline btn-sm">All</a>
        </div>
        <div style="padding:0;">
            @php $topPagesQuick = \App\Models\PageVisit::topPages(30, 6); $maxVisits = $topPagesQuick->max('visits') ?: 1; @endphp
            @forelse($topPagesQuick as $idx => $page)
            <div style="padding:12px 20px;border-bottom:1px solid #f8fafc;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
                    <div style="font-size:12px;font-weight:600;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#1e293b;">
                        {{ $page->page_name ?: $page->url }}
                    </div>
                    <div style="font-size:12px;font-weight:700;color:#1F4D3A;">{{ number_format($page->visits) }}</div>
                </div>
                <div style="background:#f1f5f9;border-radius:4px;height:5px;overflow:hidden;">
                    <div style="height:100%;width:{{ round(($page->visits/$maxVisits)*100) }}%;background:linear-gradient(to right,#1F4D3A,#D4A017);border-radius:4px;transition:width 1s;"></div>
                </div>
                <div style="font-size:10px;color:#94a3b8;margin-top:3px;">{{ number_format($page->unique_visits) }} unique</div>
            </div>
            @empty
            <div style="padding:20px;text-align:center;color:#94a3b8;font-size:13px;">No visits yet</div>
            @endforelse
        </div>
    </div>

    <!-- Revenue Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-bar"></i> Revenue (Last 6 Months)</h3>
        </div>
        <div class="card-body">
            <canvas id="revenueChart" height="100"></canvas>
        </div>
    </div>
</div>

<!-- ── RECENT BOOKINGS + PENDING REVIEWS ──────────────────────────────────── -->
<div style="display:grid;grid-template-columns:3fr 2fr;gap:20px;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-calendar"></i> Recent Bookings</h3>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Reference</th><th>Guest</th><th>Tour</th><th>Date</th><th>Amount</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                    <tr>
                        <td><a href="{{ route('admin.bookings.show', $booking) }}" style="font-weight:600;color:var(--admin-green);text-decoration:none;font-size:13px;">{{ $booking->booking_ref }}</a></td>
                        <td style="font-size:13px;">{{ $booking->full_name }}</td>
                        <td style="font-size:12px;max-width:150px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $booking->tour->title_de ?? '' }}</td>
                        <td style="font-size:12px;color:#64748b;">{{ $booking->travel_date->format('d.m.Y') }}</td>
                        <td style="font-weight:600;font-size:13px;">€{{ number_format($booking->total_amount, 0) }}</td>
                        <td>
                            @php $sc=['pending'=>'warning','confirmed'=>'success','completed'=>'info','cancelled'=>'danger']; @endphp
                            <span class="badge badge-{{ $sc[$booking->status] ?? 'secondary' }}">{{ ucfirst($booking->status) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:30px;">No bookings yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-star"></i> Pending Reviews</h3>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div>
            @forelse($recentReviews as $review)
            <div style="padding:14px 20px;border-bottom:1px solid #f1f5f9;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:5px;">
                    <div style="font-size:13px;font-weight:600;">{{ $review->reviewer_name }}</div>
                    <div style="color:#D4A017;font-size:11px;">
                        @for($i=1;$i<=5;$i++)<i class="{{ $i<=$review->rating?'fas':'far' }} fa-star"></i>@endfor
                    </div>
                </div>
                <div style="font-size:12px;color:#64748b;margin-bottom:10px;">{{ Str::limit($review->content, 80) }}</div>
                <div style="display:flex;gap:8px;">
                    <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" style="display:inline;">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-primary btn-xs">Approve</button>
                    </form>
                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <div style="padding:30px;text-align:center;color:#94a3b8;font-size:13px;">
                <i class="fas fa-check-circle" style="color:#10b981;margin-bottom:8px;font-size:24px;display:block;"></i>
                All reviews approved!
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Visitor Trend Chart ─────────────────────────────────────────────────
const trendData = @json($visitTrend);
const trendLabels = trendData.map(d => {
    const dt = new Date(d.date);
    return dt.toLocaleDateString('de-DE', { weekday: 'short', day: 'numeric', month: 'short' });
});

new Chart(document.getElementById('visitTrendChart'), {
    type: 'line',
    data: {
        labels: trendLabels.length ? trendLabels : ['No data'],
        datasets: [
            {
                label: 'Total Visits',
                data: trendData.map(d => parseInt(d.visits) || 0),
                borderColor: '#D4A017',
                backgroundColor: 'rgba(212,160,23,0.08)',
                fill: true,
                tension: 0.45,
                pointRadius: 4,
                pointBackgroundColor: '#D4A017',
                pointBorderColor: 'white',
                pointBorderWidth: 2,
            },
            {
                label: 'Unique Visitors',
                data: trendData.map(d => parseInt(d.unique_visits) || 0),
                borderColor: '#1F4D3A',
                backgroundColor: 'rgba(31,77,58,0.05)',
                fill: true,
                tension: 0.45,
                pointRadius: 3,
                pointBackgroundColor: '#1F4D3A',
                borderDash: [4, 3],
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'top', labels: { boxWidth: 12, font: { size: 12 } } },
            tooltip: { callbacks: { title: items => items[0].label } }
        },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false }, ticks: { maxRotation: 30, font: { size: 10 } } }
        }
    }
});

// ── Revenue Chart ─────────────────────────────────────────────────────
const revenueData = @json($revenueByMonth);
const rLabels = revenueData.map(d => {
    const [y, m] = d.month.split('-');
    return new Date(y, m - 1).toLocaleDateString('en', { month: 'short', year: '2-digit' });
});

new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: rLabels.length ? rLabels : ['No data'],
        datasets: [{
            label: 'Revenue (USD)',
            data: revenueData.map(d => parseFloat(d.revenue) || 0),
            backgroundColor: 'rgba(31,77,58,0.85)',
            borderColor: '#1F4D3A',
            borderWidth: 0,
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => '€' + ctx.raw.toLocaleString() } }
        },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => '€' + v.toLocaleString() }, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
