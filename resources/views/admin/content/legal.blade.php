@extends('layouts.admin')
@section('title', 'Legal Pages')
@section('page-title', 'Legal Pages')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Legal Pages</h1>
        <p class="page-subtitle">Impressum, Datenschutz, AGB and cancellation terms.</p>
    </div>
</div>

<div class="card" style="margin-bottom:24px;border-left:4px solid #d4a017;">
    <div class="card-body">
        <h3 style="margin:0 0 10px;font-size:16px;"><i class="fas fa-triangle-exclamation" style="color:#d4a017;"></i> Please read before filling these in</h3>
        <p style="margin:0 0 10px;font-size:14px;line-height:1.7;color:#555;">
            These pages are legally required because the site sells travel to customers in
            Germany, Austria and Switzerland. <strong>Nothing here has been written for you</strong> —
            company details, registration numbers, insurance details and contract terms must be
            your real ones. Inventing them would expose the business to a genuine legal risk.
        </p>
        <p style="margin:0;font-size:14px;line-height:1.7;color:#555;">
            While a field is empty, the matching public page shows a polite
            “wird derzeit erstellt” notice, lists what is still outstanding, and is excluded from
            search engines. Consider having the AGB and Datenschutzerklärung checked by a German
            lawyer before publishing. HTML is allowed — <code>&lt;h2&gt;</code>, <code>&lt;p&gt;</code>,
            <code>&lt;ul&gt;</code>, <code>&lt;li&gt;</code>, <code>&lt;strong&gt;</code>, <code>&lt;a&gt;</code>.
        </p>
    </div>
</div>

<form action="{{ route('admin.content.legal.save') }}" method="POST">
@csrf

@foreach([
    ['key' => 'legal_impressum',   'icon' => 'building',      'title' => 'Impressum',
     'route' => 'legal.impressum',
     'hint'  => 'Owner/company name, full postal address, phone, e-mail, any trade register or TALA licence number, VAT/tax number, person responsible for content.'],
    ['key' => 'legal_datenschutz', 'icon' => 'user-shield',   'title' => 'Datenschutzerklärung (GDPR)',
     'route' => 'legal.datenschutz',
     'hint'  => 'What data the contact/booking forms collect, why, the legal basis, how long it is kept, who it is shared with (lodges, airlines), third-party services (Google Maps/Fonts), and visitor rights.'],
    ['key' => 'legal_agb',         'icon' => 'file-contract', 'title' => 'AGB & Buchungsbedingungen',
     'route' => 'legal.agb',
     'hint'  => 'How a booking becomes binding, deposit and final payment, what is and is not included, cancellation deadlines and fees, liability, governing law.'],
    ['key' => 'legal_widerruf',    'icon' => 'rotate-left',   'title' => 'Widerrufs- & Stornierungsbedingungen',
     'route' => 'legal.widerruf',
     'hint'  => 'Concrete cancellation deadlines and charges as a percentage of the trip price, how to cancel, refund process and timing.'],
] as $page)
@php $filled = trim((string) ($settings[$page['key']] ?? '')) !== ''; @endphp
<div class="card" style="margin-bottom:24px;">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
        <h3 class="card-title"><i class="fas fa-{{ $page['icon'] }}"></i> {{ $page['title'] }}</h3>
        <div style="display:flex;align-items:center;gap:12px;">
            @if($filled)
            <span style="font-size:12px;font-weight:700;color:#1f7a4d;background:#e6f5ed;padding:4px 12px;border-radius:50px;">
                <i class="fas fa-check"></i> Published
            </span>
            @else
            <span style="font-size:12px;font-weight:700;color:#8a6d1a;background:#fff8e6;padding:4px 12px;border-radius:50px;">
                <i class="fas fa-clock"></i> Not filled in yet
            </span>
            @endif
            <a href="{{ route($page['route']) }}" target="_blank" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> View</a>
        </div>
    </div>
    <div class="card-body">
        <p style="font-size:13px;color:#888;line-height:1.7;margin:0 0 12px;">{{ $page['hint'] }}</p>
        <textarea name="{{ $page['key'] }}" class="form-control" rows="14"
                  style="font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13px;line-height:1.7;"
                  placeholder="Leave empty until you have the real, verified text.">{{ $settings[$page['key']] ?? '' }}</textarea>
    </div>
</div>
@endforeach

<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Legal Pages</button>
</form>
@endsection
