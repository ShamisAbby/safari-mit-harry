@extends('layouts.admin')
@section('title', 'Settings')
@section('page-title', 'Website Settings')

@section('content')
<div class="page-header">
    <h1 class="page-title">Settings</h1>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <!-- General -->
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-cog"></i> General</h3></div>
            <div class="card-body">
                @foreach(['site_name'=>'Site Name','site_tagline'=>'Tagline','contact_email'=>'Contact Email','contact_phone'=>'Phone','whatsapp_number'=>'WhatsApp Number','contact_address'=>'Address','currency'=>'Currency','currency_symbol'=>'Currency Symbol'] as $key => $label)
                <div class="form-group">
                    <label class="form-label">{{ $label }}</label>
                    <input type="text" name="settings[{{ $key }}]" class="form-control" value="{{ $settings[$key]->value ?? '' }}">
                </div>
                @endforeach
            </div>
        </div>

        <!-- Social & SEO -->
        <div>
            <div class="card" style="margin-bottom:20px;">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-share-alt"></i> Social Media</h3></div>
                <div class="card-body">
                    @foreach(['facebook_url'=>'Facebook URL','instagram_url'=>'Instagram URL','tiktok_url'=>'TikTok URL','youtube_url'=>'YouTube URL'] as $key => $label)
                    <div class="form-group">
                        <label class="form-label">{{ $label }}</label>
                        <input type="url" name="settings[{{ $key }}]" class="form-control" value="{{ $settings[$key]->value ?? '' }}">
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card" style="margin-bottom:20px;">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-search"></i> SEO</h3></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">SEO Title</label>
                        <input type="text" name="settings[seo_title]" class="form-control" value="{{ $settings['seo_title']->value ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">SEO Description</label>
                        <textarea name="settings[seo_description]" class="form-control" rows="3">{{ $settings['seo_description']->value ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">SEO Keywords</label>
                        <input type="text" name="settings[seo_keywords]" class="form-control" value="{{ $settings['seo_keywords']->value ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Google Analytics 4 – Measurement ID</label>
                        <input type="text" name="settings[google_analytics]" class="form-control" value="{{ $settings['google_analytics']->value ?? '' }}" placeholder="G-XXXXXXXXXX">
                        <small style="color:#6b7280;">Only loads after the visitor accepts the cookie banner (DSGVO).</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Google Search Console – verification code</label>
                        <input type="text" name="settings[google_site_verification]" class="form-control" value="{{ $settings['google_site_verification']->value ?? '' }}" placeholder="e.g. AbC123... (only the content value)">
                        <small style="color:#6b7280;">From Search Console → "HTML tag" method: paste just the value of content="…".</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bing Webmaster Tools – verification code</label>
                        <input type="text" name="settings[bing_site_verification]" class="form-control" value="{{ $settings['bing_site_verification']->value ?? '' }}" placeholder="msvalidate.01 value">
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-home"></i> Homepage</h3></div>
                <div class="card-body">
                    {{-- Counter values are derived from live data (tours, founding
                         year, imported reviews) and are no longer editable here.
                         "Clients" and "Countries" were removed outright. --}}
                    @foreach(['hero_title'=>'Hero Title (DE)','hero_subtitle'=>'Hero Subtitle (DE)','company_founded'=>'Year the business started'] as $key => $label)
                    <div class="form-group">
                        <label class="form-label">{{ $label }}</label>
                        <input type="text" name="settings[{{ $key }}]" class="form-control" value="{{ $settings[$key]->value ?? '' }}">
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Child pricing. Every tour currently has a child price of 0, which
                 means children are quoted on request. Defining the age range here
                 makes the tour pages state who counts as a child — previously the
                 site never said. --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-child"></i> Child Pricing</h3></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Child age range (shown in German on tour pages)</label>
                        <input type="text" name="settings[child_age_range]" class="form-control"
                               value="{{ $settings['child_age_range']->value ?? '' }}"
                               placeholder="z. B. 2–11 Jahre">
                        <small style="color:#888;font-size:11px;">
                            Leave empty if not defined yet — the site then says nothing about children's ages.
                            Set the actual child price per tour under Tours → Edit.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:20px;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save All Settings</button>
    </div>
</form>
@endsection
