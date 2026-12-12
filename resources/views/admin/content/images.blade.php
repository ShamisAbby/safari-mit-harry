@extends('layouts.admin')
@section('title', 'Site Images')
@section('page-title', 'Site Images')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Site Images</h1>
        <p class="page-subtitle">Upload or update any image used across the website. Supports file upload or external URL.</p>
    </div>
</div>


<form action="{{ route('admin.content.images.save') }}" method="POST" enctype="multipart/form-data">
@csrf

{{-- Hero slider is managed separately at /admin/hero-slides --}}
<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:14px 18px;margin-bottom:24px;display:flex;align-items:center;gap:12px;">
    <i class="fas fa-info-circle" style="color:#166534;font-size:16px;"></i>
    <span style="font-size:14px;color:#166534;">Hero Slider images are managed in <a href="{{ route('admin.hero-slides.index') }}" style="font-weight:700;color:#166534;text-decoration:underline;">Hero Slider</a>  add, remove or reorder slides there.</span>
</div>

{{-- ── Logo & Favicon ────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-trademark"></i> Site Logo & Favicon</h3></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

            {{-- Logo --}}
            @php
                $logoVal = \App\Models\Setting::get('site_logo', '');
                $logoSrc = $logoVal ? (str_starts_with($logoVal,'http') ? $logoVal : asset('storage/'.$logoVal)) : '';
            @endphp
            <div class="img-field-card">
                <span class="img-field-label">Site Logo</span>
                <div style="background:#1F4D3A;border-radius:8px;padding:16px;text-align:center;margin-bottom:12px;min-height:80px;display:flex;align-items:center;justify-content:center;">
                    @if($logoSrc)
                        <img id="preview_site_logo" src="{{ $logoSrc }}"
                             style="max-height:60px;max-width:100%;object-fit:contain;display:block;margin:0 auto;">
                    @else
                        <div id="preview_site_logo" style="font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:700;color:white;letter-spacing:1px;">
                            Safari <span style="color:#D4A017;">Mit Harry</span>
                        </div>
                    @endif
                </div>
                <p style="font-size:11px;color:#888;margin-bottom:10px;">Recommended: PNG or SVG with transparent background. Height 60–80px.</p>
                <input type="url" name="site_logo_url" value="{{ $logoVal && str_starts_with($logoVal,'http') ? $logoVal : '' }}"
                       placeholder="https://... (or upload below)"
                       class="img-url-input"
                       oninput="livePreviewLogo(this.value)">
                <label class="img-file-label" style="margin-top:6px;">
                    <i class="fas fa-upload"></i> Upload Logo
                    <input type="file" name="site_logo" accept="image/*,.svg" class="img-file-input"
                           onchange="previewLogoUpload(this)">
                </label>
                @if($logoVal)
                <div style="margin-top:8px;">
                    <label style="font-size:12px;color:#888;display:flex;align-items:center;gap:6px;cursor:pointer;">
                        <input type="checkbox" name="site_logo_remove" value="1"> Remove logo (use text fallback)
                    </label>
                </div>
                @endif
            </div>

            {{-- Favicon --}}
            @php
                $favVal = \App\Models\Setting::get('site_favicon', '');
                $favSrc = $favVal ? (str_starts_with($favVal,'http') ? $favVal : asset('storage/'.$favVal)) : '';
            @endphp
            <div class="img-field-card">
                <span class="img-field-label">Favicon</span>
                <div style="background:#f8fafc;border:2px dashed #e2e8f0;border-radius:8px;padding:16px;text-align:center;margin-bottom:12px;min-height:80px;display:flex;align-items:center;justify-content:center;gap:16px;">
                    @if($favSrc)
                        <img id="preview_site_favicon" src="{{ $favSrc }}"
                             style="width:32px;height:32px;object-fit:contain;">
                        <img src="{{ $favSrc }}" style="width:16px;height:16px;object-fit:contain;opacity:.7;">
                    @else
                        <div id="preview_site_favicon" style="text-align:center;">
                            <i class="fas fa-globe" style="font-size:32px;color:#cbd5e1;"></i>
                            <div style="font-size:10px;color:#94a3b8;margin-top:4px;">No favicon set</div>
                        </div>
                    @endif
                </div>
                <p style="font-size:11px;color:#888;margin-bottom:10px;">Recommended: ICO, PNG or SVG, 32×32px or 64×64px.</p>
                <input type="url" name="site_favicon_url" value="{{ $favVal && str_starts_with($favVal,'http') ? $favVal : '' }}"
                       placeholder="https://... (or upload below)"
                       class="img-url-input"
                       oninput="document.getElementById('preview_site_favicon').src=this.value||''">
                <label class="img-file-label" style="margin-top:6px;">
                    <i class="fas fa-upload"></i> Upload Favicon
                    <input type="file" name="site_favicon" accept="image/*,.ico,.svg" class="img-file-input"
                           onchange="previewFaviconUpload(this)">
                </label>
                @if($favVal)
                <div style="margin-top:8px;">
                    <label style="font-size:12px;color:#888;display:flex;align-items:center;gap:6px;cursor:pointer;">
                        <input type="checkbox" name="site_favicon_remove" value="1"> Remove favicon
                    </label>
                </div>
                @endif
            </div>

        </div>
    </div>
</div>

{{-- ── Destination Cards ─────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-map-marked-alt"></i> Homepage Destination Cards</h3></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">
            @foreach(['img_dest_serengeti'=>'Serengeti Card','img_dest_ngorongoro'=>'Ngorongoro Card','img_dest_zanzibar'=>'Zanzibar Card'] as $key=>$label)
            @include('admin.content._image_field', ['key'=>$key,'label'=>$label,'value'=>$images[$key]??''])
            @endforeach
        </div>
    </div>
</div>

{{-- ── Section Images ────────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-layer-group"></i> Homepage Section Images</h3></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">
            @foreach(['img_why_us'=>'"Why Us" Section Image','img_cta_1'=>'CTA Block 1 Background','img_cta_2'=>'CTA Block 2 Background'] as $key=>$label)
            @include('admin.content._image_field', ['key'=>$key,'label'=>$label,'value'=>$images[$key]??''])
            @endforeach
        </div>
    </div>
</div>

{{-- ── About Page Images ─────────────────────────────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle"></i> About Page Images</h3></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">
            @foreach(['img_about_hero'=>'About Page Hero','img_about_story'=>'Story Section Image','img_about_bg'=>'Mission/Vision Background'] as $key=>$label)
            @include('admin.content._image_field', ['key'=>$key,'label'=>$label,'value'=>$images[$key]??''])
            @endforeach
        </div>
    </div>
</div>

<div style="position:sticky;bottom:0;background:white;border-top:1px solid #e5e7eb;padding:16px 0;margin-top:8px;z-index:10;">
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save All Images</button>
</div>
</form>

<style>
.img-field-card { background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:16px; }
.img-preview { width:100%; height:140px; object-fit:cover; border-radius:8px; margin-bottom:10px; background:#e5e7eb; display:block; }
.img-url-input { width:100%; padding:8px 10px; border:1px solid #e2e8f0; border-radius:8px; font-size:13px; margin-bottom:8px; box-sizing:border-box; }
.img-url-input:focus { outline:none; border-color:#D4A017; }
.img-file-label { display:inline-flex; align-items:center; gap:6px; background:#1F4D3A; color:white; padding:7px 14px; border-radius:8px; cursor:pointer; font-size:12px; font-weight:600; }
.img-file-label:hover { background:#2D6B52; }
.img-file-input { display:none; }
.img-field-label { font-size:12px; font-weight:700; color:#374151; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px; display:block; }
</style>

<script>
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById(previewId);
            if (img) img.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function updatePreviewFromUrl(input, previewId) {
    const img = document.getElementById(previewId);
    if (img) img.src = input.value || 'https://via.placeholder.com/400x140?text=No+Image';
}
function previewLogoUpload(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const el = document.getElementById('preview_site_logo');
            if (el.tagName === 'IMG') {
                el.src = e.target.result;
            } else {
                // Replace text div with img
                const img = document.createElement('img');
                img.id = 'preview_site_logo';
                img.src = e.target.result;
                img.style.cssText = 'max-height:60px;max-width:100%;object-fit:contain;display:block;margin:0 auto;';
                el.replaceWith(img);
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function livePreviewLogo(url) {
    const el = document.getElementById('preview_site_logo');
    if (!url) return;
    if (el.tagName === 'IMG') {
        el.src = url;
    } else {
        const img = document.createElement('img');
        img.id = 'preview_site_logo';
        img.src = url;
        img.style.cssText = 'max-height:60px;max-width:100%;object-fit:contain;display:block;margin:0 auto;';
        el.replaceWith(img);
    }
}
function previewFaviconUpload(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const el = document.getElementById('preview_site_favicon');
            if (el.tagName === 'IMG') {
                el.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.id = 'preview_site_favicon';
                img.src = e.target.result;
                img.style.cssText = 'width:32px;height:32px;object-fit:contain;';
                el.replaceWith(img);
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
