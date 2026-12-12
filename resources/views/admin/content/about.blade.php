@extends('layouts.admin')
@section('title', 'About Page Content')
@section('page-title', 'About Page Content')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">About Page Content</h1>
        <p class="page-subtitle">Edit all text shown on the Über Uns page.</p>
    </div>
    <a href="{{ route('about') }}" target="_blank" class="btn btn-outline"><i class="fas fa-eye"></i> Preview About Page</a>
</div>


<form action="{{ route('admin.content.about.save') }}" method="POST">
@csrf

{{-- ── Hero ───────────────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-mountain"></i> Hero Section</h3></div>
    <div class="card-body">
        <div class="form-group">
            <label class="form-label">Page Title (large heading)</label>
            <input type="text" name="about_hero_title" class="form-control"
                   value="{{ $settings['about_hero_title'] ?? '' }}"
                   placeholder="Die Geschichte hinter Safari Mit Harry">
        </div>
    </div>
</div>

{{-- ── Story ──────────────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-book-open"></i> Our Story Section</h3></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="form-group">
                <label class="form-label">Badge Text</label>
                <input type="text" name="about_story_badge" class="form-control"
                       value="{{ $settings['about_story_badge'] ?? '' }}" placeholder="Unsere Geschichte">
            </div>
            <div class="form-group">
                <label class="form-label">Story Title</label>
                <input type="text" name="about_story_title" class="form-control"
                       value="{{ $settings['about_story_title'] ?? '' }}" placeholder="Willkommen bei Safari Mit Harry">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Paragraph 1</label>
            <textarea name="about_story_p1" class="form-control" rows="4">{{ $settings['about_story_p1'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Paragraph 2</label>
            <textarea name="about_story_p2" class="form-control" rows="4">{{ $settings['about_story_p2'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Paragraph 3</label>
            <textarea name="about_story_p3" class="form-control" rows="4">{{ $settings['about_story_p3'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Paragraph 4</label>
            <textarea name="about_story_p4" class="form-control" rows="4">{{ $settings['about_story_p4'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Paragraph 5</label>
            <textarea name="about_story_p5" class="form-control" rows="4">{{ $settings['about_story_p5'] ?? '' }}</textarea>
        </div>
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;">
            <div class="form-group">
                <label class="form-label">Closing line <span style="font-weight:400;color:#888;">(shown larger, in italics)</span></label>
                <input type="text" name="about_story_closing" class="form-control"
                       value="{{ $settings['about_story_closing'] ?? '' }}"
                       placeholder="Karibu Tanzania – Karibu Zanzibar!">
            </div>
            <div class="form-group">
                <label class="form-label">Signature</label>
                <input type="text" name="about_story_signature" class="form-control"
                       value="{{ $settings['about_story_signature'] ?? '' }}"
                       placeholder="Harry &amp; Team – Safari Mit Harry">
            </div>
        </div>
        <p style="font-size:13px;color:#888;margin:4px 0 0;">
            Empty paragraphs are skipped automatically, so you can use fewer than five.
        </p>
    </div>
</div>

{{-- ── Mission & Vision ───────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-bullseye"></i> Mission & Vision</h3></div>
    <div class="card-body">
        <div class="form-group">
            <label class="form-label">Mission Text</label>
            <textarea name="about_mission_text" class="form-control" rows="4">{{ $settings['about_mission_text'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Vision Text</label>
            <textarea name="about_vision_text" class="form-control" rows="4">{{ $settings['about_vision_text'] ?? '' }}</textarea>
        </div>
    </div>
</div>

{{-- ── CTA ────────────────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-hand-point-right"></i> Call-to-Action Section</h3></div>
    <div class="card-body">
        <div class="form-group">
            <label class="form-label">CTA Title</label>
            <input type="text" name="about_cta_title" class="form-control"
                   value="{{ $settings['about_cta_title'] ?? '' }}" placeholder="Bereit für Ihr Abenteuer?">
        </div>
        <div class="form-group">
            <label class="form-label">CTA Body Text</label>
            <textarea name="about_cta_text" class="form-control" rows="2">{{ $settings['about_cta_text'] ?? '' }}</textarea>
        </div>
    </div>
</div>

<div style="position:sticky;bottom:0;background:white;border-top:1px solid #e5e7eb;padding:16px 0;z-index:10;">
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save About Page Content</button>
</div>
</form>
@endsection
