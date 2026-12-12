@extends('layouts.admin')
@section('title', 'Home Page Content')
@section('page-title', 'Home Page Content')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Home Page Content</h1>
        <p class="page-subtitle">Edit all text and stats shown on the homepage.</p>
    </div>
    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline"><i class="fas fa-eye"></i> Preview Homepage</a>
</div>


<form action="{{ route('admin.content.home.save') }}" method="POST">
@csrf

{{-- ── Hero Section ───────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-star"></i> Hero Section</h3></div>
    <div class="card-body">
        <div class="form-group">
            <label class="form-label">Eyebrow Text (small text above title)</label>
            <input type="text" name="home_hero_eyebrow" class="form-control"
                   value="{{ $settings['home_hero_eyebrow'] ?? '' }}"
                   placeholder="Individuelle Safaris in Tansania &amp; private Touren auf Sansibar">
        </div>
        <div class="form-group">
            <label class="form-label">Hero Title</label>
            <input type="text" name="home_hero_title" class="form-control"
                   value="{{ $settings['home_hero_title'] ?? '' }}"
                   placeholder="Ihr Traumurlaub in Tansania & Sansibar">
        </div>
        <div class="form-group">
            <label class="form-label">Hero Subtitle</label>
            <input type="text" name="home_hero_subtitle" class="form-control"
                   value="{{ $settings['home_hero_subtitle'] ?? '' }}"
                   placeholder="Keine Vorkasse. Keine Verpflichtung...">
        </div>
    </div>
</div>

{{-- ── Destination Cards ──────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-map-marked-alt"></i> Destination Cards Text</h3></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;">
            @foreach([
                ['Serengeti','serengeti'],
                ['Ngorongoro','ngorongoro'],
                ['Zanzibar (Sansibar)','zanzibar'],
            ] as [$name,$slug])
            <div style="background:#f8fafc;border-radius:10px;padding:16px;">
                <h4 style="font-size:13px;font-weight:700;color:#374151;margin-bottom:12px;text-transform:uppercase;letter-spacing:.5px;">{{ $name }}</h4>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Tag Label</label>
                    <input type="text" name="home_dest_{{ $slug }}_tag" class="form-control form-control-sm"
                           value="{{ $settings['home_dest_'.$slug.'_tag'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-size:12px;">Subtitle Line</label>
                    <input type="text" name="home_dest_{{ $slug }}_subtitle" class="form-control form-control-sm"
                           value="{{ $settings['home_dest_'.$slug.'_subtitle'] ?? '' }}">
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ── Intro Section ──────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-align-left"></i> Intro Statement Section</h3></div>
    <div class="card-body">
        <div class="form-group">
            <label class="form-label">Badge Text</label>
            <input type="text" name="home_intro_badge" class="form-control"
                   value="{{ $settings['home_intro_badge'] ?? '' }}" placeholder="Ihr Safari-Partner">
        </div>
        <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="home_intro_title" class="form-control"
                   value="{{ $settings['home_intro_title'] ?? '' }}">
        </div>
        <div class="form-group">
            <label class="form-label">Body Text</label>
            <textarea name="home_intro_text" class="form-control" rows="4">{{ $settings['home_intro_text'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">«As Seen In» Publications <span style="font-weight:400;color:#888;">(comma-separated)</span></label>
            <input type="text" name="home_seen_in" class="form-control"
                   value="{{ $settings['home_seen_in'] ?? '' }}"
                   placeholder="Nur Publikationen eintragen, die Safari Mit Harry wirklich erwähnt haben">
            <small style="color:#888;font-size:11px;">Separate publication names with commas</small>
        </div>
    </div>
</div>

{{-- ── Why Us ─────────────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-thumbs-up"></i> "Why Us" Section</h3></div>
    <div class="card-body">
        <div class="form-group">
            <label class="form-label">Section Title</label>
            <input type="text" name="home_why_title" class="form-control"
                   value="{{ $settings['home_why_title'] ?? '' }}">
        </div>
        <div class="form-group">
            <label class="form-label">Section Text</label>
            <textarea name="home_why_text" class="form-control" rows="3">{{ $settings['home_why_text'] ?? '' }}</textarea>
        </div>
    </div>
</div>

{{-- ── Reviews / Rating ─────────────────────────────────────────
     The rating badge and the trust bar are now COMPUTED from real data:
       · Google      — the reviews imported under "Google Reviews"
       · TripAdvisor — the figures below, read off the public profile
     The old free-text "4.9" and "800+" fields are gone, because they let the
     headline contradict the reviews shown underneath it.
--}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-star"></i> TripAdvisor Profile</h3></div>
    <div class="card-body">
        <p style="font-size:13px;color:#888;line-height:1.7;margin:0 0 14px;">
            Enter only what your public TripAdvisor page actually shows. Set the count to
            <strong>0</strong> to hide TripAdvisor from the site entirely. The Google figures
            are counted automatically from
            <a href="{{ route('admin.google-reviews.index') }}">Google Reviews</a> — nothing to
            type in for those.
        </p>
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:16px;">
            <div class="form-group">
                <label class="form-label">TripAdvisor Profile URL</label>
                <input type="url" name="tripadvisor_url" class="form-control"
                       value="{{ $settings['tripadvisor_url'] ?? '' }}"
                       placeholder="https://www.tripadvisor.com/...">
            </div>
            <div class="form-group">
                <label class="form-label">Rating shown there</label>
                <input type="number" step="0.1" min="0" max="5" name="tripadvisor_rating" class="form-control"
                       value="{{ $settings['tripadvisor_rating'] ?? '' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Number of reviews</label>
                <input type="number" min="0" name="tripadvisor_count" class="form-control"
                       value="{{ $settings['tripadvisor_count'] ?? '' }}">
            </div>
        </div>
    </div>
</div>

{{-- ── Stats Counters ───────────────────────────────────────────
     Tour count, years of experience and total reviews are all derived
     automatically now, so there is nothing to type here. Only the founding
     year is editable, because that is the one fact we cannot infer.
--}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar"></i> Homepage Counters</h3></div>
    <div class="card-body">
        <p style="font-size:13px;color:#888;line-height:1.7;margin:0 0 14px;">
            The three counters on the homepage (tours, years of experience, reviews) are
            calculated from live data and need no manual entry. The “happy guests” and
            “countries” counters were removed: we have no way to substantiate those numbers.
        </p>
        <div style="max-width:260px;">
            <div class="form-group">
                <label class="form-label">Year the business started</label>
                <input type="number" name="company_founded" class="form-control" min="1950" max="{{ date('Y') }}"
                       value="{{ $settings['company_founded'] ?? \App\Models\Setting::get('company_founded', 2017) }}">
                <small style="color:#888;font-size:11px;">Used to work out “Jahre Erfahrung”.</small>
            </div>
        </div>
    </div>
</div>

<div style="position:sticky;bottom:0;background:white;border-top:1px solid #e5e7eb;padding:16px 0;z-index:10;">
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Home Page Content</button>
</div>
</form>
@endsection
