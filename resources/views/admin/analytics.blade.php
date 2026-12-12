@extends('layouts.admin')
@section('title', 'Analytics')
@section('page-title', 'Analytics & Visitor Insights')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
.metric-card {
    background: white;
    border-radius: 12px;
    padding: 22px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    transition: box-shadow 0.2s;
}
.metric-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.09); }

.page-row-bar {
    height: 6px;
    background: #f1f5f9;
    border-radius: 3px;
    overflow: hidden;
    margin-top: 5px;
}
.page-row-bar-fill {
    height: 100%;
    border-radius: 3px;
    background: linear-gradient(to right, #1F4D3A, #D4A017);
}
.tab-btn {
    padding: 7px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: 1.5px solid #e2e8f0;
    background: white;
    color: #64748b;
    transition: all 0.2s;
}
.tab-btn.active {
    background: #1F4D3A;
    border-color: #1F4D3A;
    color: white;
}
</style>
@endpush

@section('content')

<!-- ── VISITOR STATS HEADER CARDS ─────────────────────────────────────────── -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">

    @php
    $periods = [
        ['label'=>'Today',      'key'=>'today',  'ukey'=>'today_unique',  'icon'=>'sun',        'color'=>'#D4A017', 'bg'=>'rgba(212,160,23,0.1)',  'tag'=>'HEUTE'],
        ['label'=>'This Week',  'key'=>'week',   'ukey'=>'week_unique',   'icon'=>'calendar-week','color'=>'#3b82f6','bg'=>'rgba(59,130,246,0.1)', 'tag'=>'WOCHE'],
        ['label'=>'This Month', 'key'=>'month',  'ukey'=>'month_unique',  'icon'=>'calendar-alt','color'=>'#10b981', 'bg'=>'rgba(16,185,129,0.1)', 'tag'=>'MONAT'],
        ['label'=>'This Year',  'key'=>'year',   'ukey'=>'year_unique',   'icon'=>'calendar',    'color'=>'#8b5cf6', 'bg'=>'rgba(139,92,246,0.1)', 'tag'=>'JAHR'],
    ];
    @endphp

    @foreach($periods as $p)
    <div class="metric-card" style="border-top:3px solid {{ $p['color'] }};">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px;">
            <div style="width:42px;height:42px;border-radius:10px;background:{{ $p['bg'] }};display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-{{ $p['icon'] }}" style="color:{{ $p['color'] }};font-size:18px;"></i>
            </div>
            <span style="font-size:10px;font-weight:700;letter-spacing:1.5px;background:{{ $p['bg'] }};color:{{ $p['color'] }};padding:3px 9px;border-radius:50px;">{{ $p['tag'] }}</span>
        </div>
        <div style="font-size:36px;font-weight:700;font-family:'Poppins',sans-serif;line-height:1;color:#1e293b;">
            {{ number_format($visitorStats[$p['key']]) }}
        </div>
        <div style="font-size:12px;color:#64748b;margin-top:4px;font-weight:500;">Total Visits</div>
        <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f1f5f9;display:flex;gap:12px;">
            <div>
                <div style="font-size:16px;font-weight:700;color:{{ $p['color'] }};">{{ number_format($visitorStats[$p['ukey']]) }}</div>
                <div style="font-size:10px;color:#94a3b8;letter-spacing:0.5px;">Unique</div>
            </div>
            <div>
                @php
                $total = $visitorStats[$p['key']];
                $unique = $visitorStats[$p['ukey']];
                $pct = $total > 0 ? round(($unique / $total) * 100) : 0;
                @endphp
                <div style="font-size:16px;font-weight:700;color:#1e293b;">{{ $pct }}%</div>
                <div style="font-size:10px;color:#94a3b8;letter-spacing:0.5px;">Unique Rate</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- ── WEEKLY COMPARISON BANNER ────────────────────────────────────────────── -->
<div style="background:{{ $weeklyChange >= 0 ? 'linear-gradient(135deg,#f0fdf4,#dcfce7)' : 'linear-gradient(135deg,#fef2f2,#fee2e2)' }};border:1px solid {{ $weeklyChange >= 0 ? '#bbf7d0' : '#fecaca' }};border-radius:10px;padding:14px 20px;margin-bottom:20px;display:flex;align-items:center;gap:16px;">
    <i class="fas fa-{{ $weeklyChange >= 0 ? 'arrow-trend-up' : 'arrow-trend-down' }}" style="font-size:22px;color:{{ $weeklyChange >= 0 ? '#16a34a' : '#dc2626' }};"></i>
    <div>
        <span style="font-weight:700;font-size:15px;color:{{ $weeklyChange >= 0 ? '#15803d' : '#dc2626' }};">
            {{ $weeklyChange >= 0 ? '▲' : '▼' }} {{ abs($weeklyChange) }}% vs. last week
        </span>
        <span style="font-size:13px;color:#64748b;margin-left:12px;">
            This week: <strong>{{ number_format($thisWeekVisits) }}</strong> visits &nbsp;·&nbsp;
            Last week: <strong>{{ number_format($lastWeekVisits) }}</strong> visits
        </span>
    </div>
</div>

<!-- ── DAILY VISITORS CHART (30 days) ─────────────────────────────────────── -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-line"></i> Daily Visitors  Last 30 Days</h3>
        <div style="display:flex;gap:8px;">
            <div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#64748b;">
                <span style="display:inline-block;width:14px;height:3px;background:#D4A017;border-radius:2px;"></span> Total
            </div>
            <div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#64748b;">
                <span style="display:inline-block;width:14px;height:3px;background:#1F4D3A;border-radius:2px;border-bottom:2px dashed #1F4D3A;"></span> Unique
            </div>
        </div>
    </div>
    <div class="card-body">
        <canvas id="dailyChart" height="80"></canvas>
    </div>
</div>

<!-- ── TOP PAGES + HOURLY HEATMAP ─────────────────────────────────────────── -->
<div style="display:grid;grid-template-columns:3fr 2fr;gap:20px;margin-bottom:20px;">

    <!-- Most Visited Pages -->
    <div class="card" id="top-pages">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-fire-alt"></i> Most Visited Pages (Last 30 Days)</h3>
            <span class="badge badge-secondary">Top 10</span>
        </div>
        <div>
            @php $maxVisits = $topPages->max('visits') ?: 1; @endphp
            @forelse($topPages as $idx => $page)
            <div style="padding:14px 22px;border-bottom:1px solid #f8fafc;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:6px;">
                    <div style="width:22px;height:22px;border-radius:6px;background:{{ $idx < 3 ? '#1F4D3A' : '#f1f5f9' }};display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:{{ $idx < 3 ? 'white' : '#64748b' }};flex-shrink:0;">{{ $idx + 1 }}</div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#1e293b;">
                            {{ $page->page_name ?: $page->url }}
                        </div>
                        <div style="font-size:11px;color:#94a3b8;">{{ $page->url }}</div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <div style="font-size:15px;font-weight:700;color:#1F4D3A;">{{ number_format($page->visits) }}</div>
                        <div style="font-size:10px;color:#94a3b8;">{{ number_format($page->unique_visits) }} unique</div>
                    </div>
                </div>
                <div class="page-row-bar">
                    <div class="page-row-bar-fill" style="width:{{ round(($page->visits / $maxVisits) * 100) }}%;"></div>
                </div>
            </div>
            @empty
            <div style="padding:40px;text-align:center;color:#94a3b8;">No page visits recorded yet.</div>
            @endforelse
        </div>
    </div>

    <!-- Hourly Today + Devices -->
    <div style="display:flex;flex-direction:column;gap:16px;">

        <!-- Today by Hour -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-clock"></i> Today by Hour</h3>
                <span style="font-size:12px;color:#94a3b8;">{{ number_format($visitorStats['today']) }} total</span>
            </div>
            <div class="card-body">
                <canvas id="hourlyChart" height="120"></canvas>
            </div>
        </div>

        <!-- Device Breakdown -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-mobile-alt"></i> Devices (This Month)</h3>
            </div>
            <div class="card-body" style="display:flex;align-items:center;gap:20px;">
                <div style="width:100px;height:100px;flex-shrink:0;">
                    <canvas id="deviceChart"></canvas>
                </div>
                <div style="flex:1;">
                    @php
                    $devTotal = array_sum($deviceBreakdown) ?: 1;
                    $devColors = ['desktop'=>'#1F4D3A','mobile'=>'#D4A017','tablet'=>'#3b82f6'];
                    $devIcons  = ['desktop'=>'desktop','mobile'=>'mobile-alt','tablet'=>'tablet-alt'];
                    @endphp
                    @foreach($deviceBreakdown as $device => $count)
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                        <i class="fas fa-{{ $devIcons[$device] }}" style="color:{{ $devColors[$device] }};width:14px;font-size:13px;"></i>
                        <div style="flex:1;">
                            <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:600;color:#1e293b;margin-bottom:3px;">
                                <span>{{ ucfirst($device) }}</span>
                                <span>{{ round(($count/$devTotal)*100) }}%</span>
                            </div>
                            <div style="height:4px;background:#f1f5f9;border-radius:2px;overflow:hidden;">
                                <div style="height:100%;width:{{ round(($count/$devTotal)*100) }}%;background:{{ $devColors[$device] }};border-radius:2px;"></div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── TRAFFIC SOURCES + BOOKING ANALYTICS ──────────────────────────────────── -->
<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;margin-bottom:20px;">

    <!-- Top Referers -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-share-alt"></i> Traffic Sources (30d)</h3>
        </div>
        <div>
            @php
            $refTotal = $topReferers->sum('visits') ?: 1;
            $sourceColors = ['google.de'=>'#4285f4','google.com'=>'#34a853','bing.com'=>'#0078d4','facebook.com'=>'#1877f2','instagram.com'=>'#e1306c'];
            @endphp
            @forelse($topReferers as $ref)
            @php
            $domain = preg_replace('/https?:\/\/(www\.)?/', '', $ref->referer);
            $domain = explode('/', $domain)[0];
            $color = '#94a3b8';
            foreach($sourceColors as $k => $c) {
                if(str_contains($domain, $k)) { $color = $c; break; }
            }
            @endphp
            <div style="padding:12px 20px;border-bottom:1px solid #f8fafc;display:flex;align-items:center;gap:12px;">
                <div style="width:8px;height:8px;border-radius:50%;background:{{ $color }};flex-shrink:0;"></div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:12px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $domain ?: 'Direct / Unknown' }}
                    </div>
                    <div style="height:3px;background:#f1f5f9;border-radius:2px;margin-top:4px;overflow:hidden;">
                        <div style="height:100%;width:{{ round(($ref->visits/$refTotal)*100) }}%;background:{{ $color }};border-radius:2px;"></div>
                    </div>
                </div>
                <div style="font-size:13px;font-weight:700;color:#1e293b;flex-shrink:0;">{{ number_format($ref->visits) }}</div>
            </div>
            @empty
            <div style="padding:30px;text-align:center;color:#94a3b8;font-size:13px;">No referer data yet</div>
            @endforelse
        </div>
    </div>

    <!-- Revenue + Booking Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-bar"></i> Revenue & Bookings (12 Months)</h3>
        </div>
        <div class="card-body">
            <canvas id="revenueChart" height="120"></canvas>
        </div>
    </div>
</div>

<!-- ── BOOKING STATUS + TOUR PERFORMANCE ──────────────────────────────────── -->
<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;">
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie"></i> Booking Status</h3></div>
        <div class="card-body" style="display:flex;flex-direction:column;align-items:center;gap:20px;">
            <div style="width:180px;height:180px;">
                <canvas id="statusChart"></canvas>
            </div>
            @php $statusTotal = array_sum($bookingsByStatus->toArray()) ?: 1; @endphp
            <div style="width:100%;">
                @foreach(['pending'=>'#f59e0b','confirmed'=>'#3b82f6','completed'=>'#10b981','cancelled'=>'#ef4444'] as $status => $color)
                @php $count = $bookingsByStatus[$status] ?? 0; @endphp
                <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f8fafc;font-size:13px;">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span style="width:10px;height:10px;border-radius:50%;background:{{ $color }};display:inline-block;"></span>
                        {{ ucfirst($status) }}
                    </div>
                    <div>
                        <strong>{{ $count }}</strong>
                        <span style="color:#94a3b8;font-size:11px;margin-left:4px;">({{ round(($count/$statusTotal)*100) }}%)</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-trophy"></i> Top Tours by Bookings</h3></div>
        <div style="padding:0;">
            @php $maxBookings = $topTours->max('bookings_count') ?: 1; @endphp
            @foreach($topTours->take(8) as $idx => $tour)
            <div style="display:flex;align-items:center;gap:14px;padding:12px 22px;border-bottom:1px solid #f8fafc;">
                <div style="width:26px;height:26px;border-radius:8px;background:{{ $idx < 3 ? '#D4A017' : '#f1f5f9' }};display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:{{ $idx < 3 ? 'white' : '#64748b' }};flex-shrink:0;">{{ $idx+1 }}</div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $tour->title_de }}</div>
                    <div style="height:4px;background:#f1f5f9;border-radius:2px;margin-top:5px;overflow:hidden;">
                        <div style="height:100%;width:{{ round(($tour->bookings_count/$maxBookings)*100) }}%;background:linear-gradient(to right,#1F4D3A,#D4A017);border-radius:2px;"></div>
                    </div>
                </div>
                <div style="text-align:right;flex-shrink:0;">
                    <div style="font-size:14px;font-weight:700;color:#1F4D3A;">{{ $tour->bookings_count }}</div>
                    <div style="font-size:10px;color:#94a3b8;">bookings</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Daily Visitors Chart ─────────────────────────────────────────────────
const daily = @json($dailyTrend30);
const dailyLabels = daily.map(d => {
    const dt = new Date(d.date + 'T00:00:00');
    return dt.toLocaleDateString('de-DE', { day: 'numeric', month: 'short' });
});

new Chart(document.getElementById('dailyChart'), {
    type: 'line',
    data: {
        labels: dailyLabels.length ? dailyLabels : ['No data'],
        datasets: [
            {
                label: 'Total Visits',
                data: daily.map(d => parseInt(d.visits) || 0),
                borderColor: '#D4A017',
                backgroundColor: 'rgba(212,160,23,0.08)',
                fill: true, tension: 0.4,
                pointRadius: 3, pointBackgroundColor: '#D4A017', pointBorderColor: 'white', pointBorderWidth: 2,
            },
            {
                label: 'Unique Visitors',
                data: daily.map(d => parseInt(d.unique_visits) || 0),
                borderColor: '#1F4D3A',
                backgroundColor: 'transparent',
                fill: false, tension: 0.4, borderDash: [5, 4],
                pointRadius: 2, pointBackgroundColor: '#1F4D3A',
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { position: 'top', labels: { boxWidth: 12, font: { size: 12 } } } },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false }, ticks: { maxTicksLimit: 10, font: { size: 10 } } }
        }
    }
});

// ── Hourly Today Chart ───────────────────────────────────────────────────
const hourlyData = @json($hourlyToday);
const hours = Array.from({length: 24}, (_, i) => i.toString().padStart(2, '0'));
const hourlyValues = hours.map(h => parseInt(hourlyData[h]?.visits ?? 0));

new Chart(document.getElementById('hourlyChart'), {
    type: 'bar',
    data: {
        labels: hours.map(h => h + ':00'),
        datasets: [{
            data: hourlyValues,
            backgroundColor: hourlyValues.map(v => v > 0 ? '#1F4D3A' : '#f1f5f9'),
            borderRadius: 4,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0, font: { size: 10 } }, grid: { color: '#f8fafc' } },
            x: { grid: { display: false }, ticks: { maxTicksLimit: 8, font: { size: 9 } } }
        }
    }
});

// ── Device Donut ─────────────────────────────────────────────────────────
const devData = @json($deviceBreakdown);
new Chart(document.getElementById('deviceChart'), {
    type: 'doughnut',
    data: {
        labels: ['Desktop', 'Mobile', 'Tablet'],
        datasets: [{
            data: [devData.desktop, devData.mobile, devData.tablet],
            backgroundColor: ['#1F4D3A', '#D4A017', '#3b82f6'],
            borderWidth: 0,
            hoverOffset: 6,
        }]
    },
    options: {
        responsive: true,
        cutout: '72%',
        plugins: { legend: { display: false } }
    }
});

// ── Revenue & Bookings Chart ─────────────────────────────────────────────
const revData = @json($revenueByMonth);
const revLabels = revData.map(d => {
    const [y, m] = d.month.split('-');
    return new Date(y, m - 1).toLocaleDateString('de-DE', { month: 'short', year: '2-digit' });
});

new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: revLabels.length ? revLabels : ['No data'],
        datasets: [
            {
                label: 'Revenue (USD)',
                data: revData.map(d => parseFloat(d.revenue) || 0),
                backgroundColor: 'rgba(31,77,58,0.85)',
                borderRadius: 6,
                borderSkipped: false,
                yAxisID: 'y',
            },
            {
                label: 'Bookings',
                data: revData.map(d => parseInt(d.bookings) || 0),
                type: 'line',
                borderColor: '#D4A017',
                backgroundColor: 'rgba(212,160,23,0.1)',
                fill: true, tension: 0.4,
                pointRadius: 4, pointBackgroundColor: '#D4A017', pointBorderColor: 'white', pointBorderWidth: 2,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'top', labels: { boxWidth: 12, font: { size: 12 } } },
            tooltip: {
                callbacks: {
                    label: ctx => ctx.datasetIndex === 0 ? '€' + ctx.raw.toLocaleString() : ctx.raw + ' bookings'
                }
            }
        },
        scales: {
            y:  { type: 'linear', position: 'left',  ticks: { callback: v => '€' + v.toLocaleString() }, grid: { color: '#f1f5f9' } },
            y1: { type: 'linear', position: 'right', grid: { drawOnChartArea: false }, ticks: { precision: 0 } }
        }
    }
});

// ── Booking Status Donut ─────────────────────────────────────────────────
const statusData = @json($bookingsByStatus);
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: Object.keys(statusData).map(k => k.charAt(0).toUpperCase() + k.slice(1)),
        datasets: [{
            data: Object.values(statusData),
            backgroundColor: ['#f59e0b', '#3b82f6', '#10b981', '#ef4444'],
            borderWidth: 0,
            hoverOffset: 8,
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush
