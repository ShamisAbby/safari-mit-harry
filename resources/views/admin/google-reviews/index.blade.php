@extends('layouts.admin')
@section('title', 'Google Reviews')
@section('page-title', 'Google & TripAdvisor Reviews')

@section('content')
<div class="page-header">
    <h1 class="page-title">External Reviews</h1>
    <a href="{{ \App\Models\Setting::get('google_business_url', '#') }}" target="_blank" rel="noopener" class="btn btn-outline">
        <i class="fab fa-google"></i> Open Google profile
    </a>
</div>

<!-- Stats -->
<div class="gr-stats" style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:22px;">
    @foreach([
        ['Total',    $stats['total'],   '#64748b', 'comments'],
        ['Visible',  $stats['visible'], '#10b981', 'eye'],
        ['Google',   $stats['google'],  '#4285f4', 'google'],
        ['Avg Rating', $stats['average'] ?: '–', '#D4A017', 'star'],
    ] as [$label,$value,$color,$icon])
    <div class="card" style="padding:16px 18px;">
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:{{ $color }}18;color:{{ $color }};">
                <i class="{{ $icon === 'google' ? 'fab' : 'fas' }} fa-{{ $icon }}"></i>
            </div>
            <div>
                <div style="font-size:22px;font-weight:700;line-height:1;">{{ $value }}</div>
                <div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;">{{ $label }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Bulk import -->
<div class="card" style="margin-bottom:22px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-import"></i> Bulk import</h3>
    </div>
    <div class="card-body">
        <p style="font-size:13px;color:#64748b;margin-bottom:12px;line-height:1.6;">
            Paste one review per line, fields separated by <code>|</code>:<br>
            <code style="background:#f1f5f9;padding:3px 8px;border-radius:5px;display:inline-block;margin-top:6px;">Name | Rating | Date | Country | Review text</code><br>
            <span style="font-size:12px;">Date and Country may be left empty, e.g.
            <code>Anna M. | 5 | 2026-05-14 | Deutschland | Fantastische Safari, Harry war top!</code></span>
        </p>
        <form method="POST" action="{{ route('admin.google-reviews.import') }}">
            @csrf
            <div style="display:flex;gap:12px;align-items:flex-start;flex-wrap:wrap;margin-bottom:12px;">
                <select name="source" class="form-control" style="max-width:180px;">
                    <option value="google">Google</option>
                    <option value="tripadvisor">TripAdvisor</option>
                </select>
            </div>
            <textarea name="bulk" rows="6" class="form-control" style="font-family:ui-monospace,monospace;font-size:13px;"
                      placeholder="Anna M. | 5 | 2026-05-14 | Deutschland | Fantastische Safari, alles perfekt organisiert."></textarea>
            <button type="submit" class="btn btn-primary" style="margin-top:12px;">
                <i class="fas fa-upload"></i> Import
            </button>
        </form>
    </div>
</div>

<!-- Add single -->
<div class="card" style="margin-bottom:22px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus"></i> Add a single review</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.google-reviews.store') }}">
            @csrf
            <div class="gr-form-grid" style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:14px;margin-bottom:14px;">
                <div class="form-group">
                    <label class="form-label">Source</label>
                    <select name="source" class="form-control">
                        <option value="google">Google</option>
                        <option value="tripadvisor">TripAdvisor</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Name *</label>
                    <input type="text" name="author_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Rating *</label>
                    <select name="rating" class="form-control" required>
                        @for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Date</label>
                    <input type="date" name="review_date" class="form-control">
                </div>
            </div>
            <div class="gr-form-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px;">
                <div class="form-group">
                    <label class="form-label">Country</label>
                    <input type="text" name="author_country" class="form-control" placeholder="Deutschland">
                </div>
                <div class="form-group">
                    <label class="form-label">Link to review (optional)</label>
                    <input type="text" name="review_url" class="form-control" placeholder="https://...">
                </div>
            </div>
            <div class="form-group" style="margin-bottom:14px;">
                <label class="form-label">Review text *</label>
                <textarea name="content" rows="3" class="form-control" required></textarea>
            </div>
            <label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;margin-right:18px;">
                <input type="checkbox" name="is_visible" value="1" checked> Visible on site
            </label>
            <label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;">
                <input type="checkbox" name="is_featured" value="1"> Featured (homepage)
            </label>
            <div style="margin-top:16px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Add review</button>
            </div>
        </form>
    </div>
</div>

<!-- List -->
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-list"></i> All external reviews</h3></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Source</th><th>Name</th><th>Rating</th><th>Review</th>
                    <th>Date</th><th>Visible</th><th>Featured</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $r)
                <tr>
                    <td>
                        <span class="badge {{ $r->source === 'google' ? 'badge-info' : 'badge-success' }}">
                            <i class="{{ $r->source === 'google' ? 'fab fa-google' : 'fas fa-circle' }}"></i> {{ $r->source_label }}
                        </span>
                    </td>
                    <td style="font-weight:600;">
                        {{ $r->author_name }}
                        @if($r->author_country)<div style="font-size:11px;color:#94a3b8;">{{ $r->author_country }}</div>@endif
                    </td>
                    <td style="color:#D4A017;white-space:nowrap;">{{ $r->stars }}</td>
                    <td style="font-size:12px;color:#555;max-width:340px;">{{ Str::limit($r->content, 120) }}</td>
                    <td style="font-size:12px;color:#94a3b8;white-space:nowrap;">
                        {{ $r->review_date?->format('d M Y') ?? '–' }}
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.google-reviews.toggle-visible', $r) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-xs {{ $r->is_visible ? 'btn-primary' : 'btn-outline' }}" title="Toggle visibility">
                                <i class="fas fa-{{ $r->is_visible ? 'eye' : 'eye-slash' }}"></i>
                            </button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.google-reviews.toggle-featured', $r) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-xs {{ $r->is_featured ? 'btn-primary' : 'btn-outline' }}" title="Toggle featured">
                                <i class="fas fa-star"></i>
                            </button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.google-reviews.destroy', $r) }}"
                              onsubmit="return confirm('Delete this review? This cannot be undone.');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs" title="Delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:#94a3b8;">
                    No external reviews yet  use the import box above.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reviews->hasPages())<div style="padding:16px 20px;">{{ $reviews->links() }}</div>@endif
</div>

<style>
@media (max-width: 1024px) {
    .gr-stats { grid-template-columns: repeat(2, 1fr) !important; }
    .gr-form-grid { grid-template-columns: 1fr 1fr !important; }
}
@media (max-width: 640px) {
    .gr-stats { grid-template-columns: 1fr !important; }
    .gr-form-grid { grid-template-columns: 1fr !important; }
}
</style>
@endsection
