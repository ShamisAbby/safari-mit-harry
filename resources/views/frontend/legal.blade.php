@extends('layouts.frontend')
@section('title', $pageTitle . ' | Safari Mit Harry')
@section('meta_description', $pageIntro)
@section('nav_solid', '1')

{{--
    Shared template for all legal pages.

    Two states:
      1. Content stored in settings  → rendered as-is.
      2. No content stored yet       → an explicit, visible notice plus the list
                                       of points the owner still has to supply.

    The notice is deliberately shown to visitors rather than hidden, because a
    legal page that silently shows nothing is more misleading than one that
    admits it is still being prepared. Search engines are told not to index it
    while it is incomplete.
--}}
@php
    $legalContent = trim((string) \App\Models\Setting::get($settingKey, ''));
    $hasLegal     = $legalContent !== '';
    $lastUpdated  = \App\Models\Setting::get($settingKey . '_updated_at');
@endphp

@push('head')
@unless($hasLegal)
<meta name="robots" content="noindex,nofollow">
@endunless
<style>
.legal-wrap { max-width: 860px; margin: 0 auto; padding: 130px 30px 100px; }
.legal-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(38px, 5vw, 56px);
    font-weight: 700;
    color: var(--safari-dark);
    line-height: 1.15;
    margin-bottom: 14px;
}
.legal-intro { font-size: 16px; line-height: 1.8; color: #666; margin-bottom: 40px; }
.legal-body { font-size: 15px; line-height: 1.9; color: #444; }
.legal-body h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 28px; font-weight: 700; color: var(--safari-dark);
    margin: 40px 0 14px;
}
.legal-body h3 { font-size: 17px; font-weight: 700; color: var(--safari-dark); margin: 28px 0 10px; }
.legal-body p  { margin-bottom: 16px; }
.legal-body ul, .legal-body ol { margin: 0 0 18px 22px; }
.legal-body li { margin-bottom: 8px; }
.legal-body a  { color: var(--safari-green); }

.legal-notice {
    background: #fff8e6;
    border: 1px solid #f0d894;
    border-left: 4px solid var(--safari-gold);
    border-radius: 12px;
    padding: 28px 30px;
    margin-bottom: 36px;
}
.legal-notice h2 {
    font-family: 'Montserrat', sans-serif;
    font-size: 15px; font-weight: 700; color: #8a6d1a;
    margin: 0 0 10px; display: flex; align-items: center; gap: 10px;
}
.legal-notice p { font-size: 14px; line-height: 1.8; color: #7a6222; margin: 0 0 10px; }
.legal-notice p:last-child { margin-bottom: 0; }

.legal-todo { background: var(--safari-sand); border-radius: 14px; padding: 30px 32px; }
.legal-todo h3 {
    font-family: 'Montserrat', sans-serif;
    font-size: 12px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: #999; margin: 0 0 18px;
}
.legal-todo ul { list-style: none; margin: 0; padding: 0; }
.legal-todo li {
    font-size: 14.5px; line-height: 1.7; color: #555;
    padding: 9px 0 9px 30px; position: relative;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}
.legal-todo li:last-child { border-bottom: none; }
.legal-todo li::before {
    content: '\f0c8'; font-family: 'Font Awesome 6 Free'; font-weight: 400;
    position: absolute; left: 4px; top: 10px;
    color: var(--safari-gold); font-size: 13px;
}
.legal-contact {
    margin-top: 44px; padding-top: 28px; border-top: 1px solid #eee;
    font-size: 14px; line-height: 1.9; color: #666;
}
.legal-updated { margin-top: 30px; font-size: 13px; color: #999; }
@media (max-width: 640px) {
    .legal-wrap { padding: 110px 18px 70px; }
    .legal-notice, .legal-todo { padding: 22px 20px; }
}
</style>
@endpush

@section('content')
<div class="legal-wrap">
    <h1 class="legal-title">{{ $pageTitle }}</h1>
    <p class="legal-intro">{{ $pageIntro }}</p>

    @if($hasLegal)
        <div class="legal-body">{!! $legalContent !!}</div>
        @if($lastUpdated)
        <p class="legal-updated">Stand: {{ $lastUpdated }}</p>
        @endif
    @else
        <div class="legal-notice">
            <h2><i class="fas fa-circle-info"></i> Diese Seite wird derzeit erstellt</h2>
            <p>
                Die Angaben auf dieser Seite werden zurzeit zusammengestellt und in Kürze
                veröffentlicht. Wir möchten hier ausschließlich geprüfte und verbindliche
                Informationen bereitstellen.
            </p>
            <p>
                Bis dahin erreichen Sie uns jederzeit persönlich – wir beantworten Ihre Fragen
                gerne direkt:
                <a href="{{ route('contact') }}" style="color:#8a6d1a;font-weight:600;">Zum Kontaktformular</a>
            </p>
        </div>

        {{-- Visible checklist of what still has to be supplied.
             Kept on the page on purpose so the owner sees the outstanding items
             every time they open it. Remove once the content is entered. --}}
        <div class="legal-todo">
            <h3>Folgende Angaben werden hier ergänzt</h3>
            <ul>
                @foreach($checklist as $item)
                <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $lcEmail = \App\Models\Setting::get('contact_email', 'info@safarimitharry.com');
        $lcPhone = \App\Models\Setting::get('contact_phone');
    @endphp
    <div class="legal-contact">
        <strong>Kontakt</strong><br>
        Safari Mit Harry<br>
        E-Mail: <a href="mailto:{{ $lcEmail }}" style="color:var(--safari-green);">{{ $lcEmail }}</a>
        @if($lcPhone)<br>Telefon: <a href="tel:{{ preg_replace('/[^+0-9]/', '', $lcPhone) }}" style="color:var(--safari-green);">{{ $lcPhone }}</a>@endif
    </div>
</div>
@endsection
