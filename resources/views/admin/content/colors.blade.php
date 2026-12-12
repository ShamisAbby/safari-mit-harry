@extends('layouts.admin')
@section('title', 'Site Colors')
@section('page-title', 'Site Colors')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Site Colors</h1>
        <p class="page-subtitle">Change the brand colors used across the entire website. Preview updates live as you pick.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <button type="button" onclick="resetDefaults()" class="btn btn-outline">
            <i class="fas fa-undo"></i> Reset Defaults
        </button>
        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline">
            <i class="fas fa-eye"></i> Preview Site
        </a>
    </div>
</div>

<form action="{{ route('admin.content.colors.save') }}" method="POST" id="colors-form">
@csrf

<div style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start;">

    {{-- ── Color Pickers ──────────────────────────────────────── --}}
    <div>
        {{-- Primary Colors --}}
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-circle" style="color:#1F4D3A;"></i> Primary Colors</h3></div>
            <div class="card-body">
                @php
                $colorGroups = [
                    'primary' => [
                        ['key'=>'color_green',       'label'=>'Primary Green',       'desc'=>'Navbar, buttons, headings, borders  the main brand color',       'var'=>'--safari-green',       'default'=>'#1F4D3A'],
                        ['key'=>'color_green_light',  'label'=>'Green Light',          'desc'=>'Hover states, gradients, secondary green elements',               'var'=>'--safari-green-light',  'default'=>'#2D6B52'],
                    ],
                    'accent' => [
                        ['key'=>'color_gold',        'label'=>'Gold / Accent',        'desc'=>'Stars, icons, highlights, call-to-action accents',               'var'=>'--safari-gold',        'default'=>'#D4A017'],
                        ['key'=>'color_gold_light',  'label'=>'Gold Light',           'desc'=>'Hover gold, secondary accent shades',                            'var'=>'--safari-gold-light',  'default'=>'#E8B84B'],
                    ],
                    'background' => [
                        ['key'=>'color_sand',        'label'=>'Sand Background',      'desc'=>'Section backgrounds, card fills, subtle tints',                  'var'=>'--safari-sand',        'default'=>'#E9DFC8'],
                        ['key'=>'color_sand_dark',   'label'=>'Sand Dark',            'desc'=>'Dividers, darker section backgrounds',                           'var'=>'--safari-sand-dark',   'default'=>'#D5C9AD'],
                    ],
                    'text' => [
                        ['key'=>'color_dark',        'label'=>'Dark / Text',          'desc'=>'Body text, headings, dark UI elements',                          'var'=>'--safari-dark',        'default'=>'#1A1A1A'],
                        ['key'=>'color_white',       'label'=>'White',                'desc'=>'White backgrounds, text on dark surfaces',                       'var'=>'--safari-white',        'default'=>'#FFFFFF'],
                    ],
                ];
                @endphp

                @foreach([
                    ['Primary Green','color_green','Navbar, buttons, headings, borders  the main brand color','--safari-green','#1F4D3A'],
                    ['Green Light','color_green_light','Hover states, gradients, secondary green elements','--safari-green-light','#2D6B52'],
                ] as [$label,$key,$desc,$var,$default])
                @include('admin.content._color_field', compact('label','key','desc','var','default','colors'))
                @endforeach
            </div>
        </div>

        <div class="card" style="margin-bottom:20px;">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-circle" style="color:#D4A017;"></i> Accent Colors</h3></div>
            <div class="card-body">
                @foreach([
                    ['Gold / Accent','color_gold','Stars, icons, highlights, call-to-action accents','--safari-gold','#D4A017'],
                    ['Gold Light','color_gold_light','Hover gold, secondary accent shades','--safari-gold-light','#E8B84B'],
                ] as [$label,$key,$desc,$var,$default])
                @include('admin.content._color_field', compact('label','key','desc','var','default','colors'))
                @endforeach
            </div>
        </div>

        <div class="card" style="margin-bottom:20px;">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-circle" style="color:#E9DFC8;border:1px solid #ddd;border-radius:50%;"></i> Background Colors</h3></div>
            <div class="card-body">
                @foreach([
                    ['Sand Background','color_sand','Section backgrounds, card fills, subtle tints','--safari-sand','#E9DFC8'],
                    ['Sand Dark','color_sand_dark','Dividers, darker section backgrounds','--safari-sand-dark','#D5C9AD'],
                ] as [$label,$key,$desc,$var,$default])
                @include('admin.content._color_field', compact('label','key','desc','var','default','colors'))
                @endforeach
            </div>
        </div>

        <div class="card" style="margin-bottom:20px;">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-circle" style="color:#1A1A1A;"></i> Text Colors</h3></div>
            <div class="card-body">
                @foreach([
                    ['Dark / Text','color_dark','Body text, headings, dark UI elements','--safari-dark','#1A1A1A'],
                    ['White','color_white','White backgrounds, text on dark surfaces','--safari-white','#FFFFFF'],
                ] as [$label,$key,$desc,$var,$default])
                @include('admin.content._color_field', compact('label','key','desc','var','default','colors'))
                @endforeach
            </div>
        </div>

        <div style="position:sticky;bottom:0;background:white;border-top:1px solid #e5e7eb;padding:16px 0;z-index:10;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Colors</button>
        </div>
    </div>

    {{-- ── Live Preview ───────────────────────────────────────── --}}
    <div style="position:sticky;top:80px;">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-eye"></i> Live Preview</h3></div>
            <div class="card-body" style="padding:0;overflow:hidden;border-radius:0 0 12px 12px;">

                {{-- Navbar --}}
                <div id="prev-navbar" style="padding:14px 20px;display:flex;align-items:center;justify-content:space-between;">
                    <div id="prev-logo" style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;"></div>
                    <div style="display:flex;gap:10px;">
                        <div id="prev-nav-link" style="font-size:12px;">Touren</div>
                        <div id="prev-nav-link2" style="font-size:12px;">Kontakt</div>
                    </div>
                </div>

                {{-- Hero --}}
                <div id="prev-hero" style="padding:28px 20px;text-align:center;">
                    <div id="prev-badge" style="font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;display:inline-block;padding:4px 12px;border-radius:20px;margin-bottom:10px;">Safari-Partner</div>
                    <div id="prev-title" style="font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;margin-bottom:6px;">Ihr Traumurlaub in<br><em>Tansania & Sansibar</em></div>
                    <div id="prev-subtitle" style="font-size:12px;margin-bottom:16px;opacity:.8;">Persönlich geplant auf Deutsch</div>
                    <div style="display:flex;gap:8px;justify-content:center;">
                        <div id="prev-btn-primary" style="font-size:11px;font-weight:700;padding:8px 18px;border-radius:50px;cursor:pointer;display:inline-block;">Anfrage senden</div>
                        <div id="prev-btn-outline" style="font-size:11px;font-weight:700;padding:8px 18px;border-radius:50px;cursor:pointer;display:inline-block;border:2px solid;">Touren ansehen</div>
                    </div>
                </div>

                {{-- Stats bar --}}
                <div id="prev-stats" style="display:grid;grid-template-columns:repeat(4,1fr);border-top:1px solid rgba(0,0,0,.08);">
                    @foreach(['150+ Touren','5000+ Gäste','15+ Jahre','30 Länder'] as $stat)
                    <div style="padding:12px 8px;text-align:center;border-right:1px solid rgba(0,0,0,.06);">
                        <div id="prev-stat-num" style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:700;">{{ explode(' ',$stat)[0] }}</div>
                        <div style="font-size:9px;letter-spacing:1px;text-transform:uppercase;opacity:.6;">{{ implode(' ',array_slice(explode(' ',$stat),1)) }}</div>
                    </div>
                    @endforeach
                </div>

                {{-- Section card --}}
                <div id="prev-section" style="padding:20px;">
                    <div id="prev-section-badge" style="font-size:9px;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                        <span id="prev-badge-line" style="display:inline-block;width:20px;height:2px;"></span>Beliebte Reisen
                    </div>
                    <div id="prev-section-title" style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;margin-bottom:12px;">Unsere meistgebuchten <em>Safaris</em></div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                        @foreach(['Serengeti Safari','Ngorongoro Krater'] as $card)
                        <div id="prev-card" style="border-radius:8px;overflow:hidden;font-size:11px;">
                            <div id="prev-card-img" style="height:50px;"></div>
                            <div id="prev-card-body" style="padding:8px;">
                                <div style="font-weight:700;margin-bottom:3px;">{{ $card }}</div>
                                <div id="prev-card-price" style="font-size:10px;font-weight:700;">ab $1,200</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Footer --}}
                <div id="prev-footer" style="padding:16px 20px;">
                    <div id="prev-footer-logo" style="font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:700;margin-bottom:6px;"></div>
                    <div style="font-size:10px;opacity:.6;">Luxus Tansania Safari & Sansibar Touren</div>
                </div>
            </div>
        </div>
    </div>

</div>
</form>

<style>
.color-field-row {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 0;
    border-bottom: 1px solid #f1f5f9;
}
.color-field-row:last-child { border-bottom: none; }
.color-swatch-wrap {
    position: relative;
    flex-shrink: 0;
}
.color-swatch {
    width: 52px;
    height: 52px;
    border-radius: 10px;
    border: 2px solid rgba(0,0,0,.08);
    cursor: pointer;
    display: block;
    transition: transform .15s;
}
.color-swatch:hover { transform: scale(1.08); }
input[type="color"].color-picker-hidden {
    position: absolute;
    inset: 0;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
    border: none;
    padding: 0;
}
.color-hex-input {
    width: 96px;
    padding: 7px 10px;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13px;
    font-family: monospace;
    text-transform: uppercase;
    flex-shrink: 0;
}
.color-hex-input:focus { outline: none; border-color: #D4A017; }
.color-field-info { flex: 1; min-width: 0; }
.color-field-label { font-size: 13px; font-weight: 700; color: #1e293b; }
.color-field-desc  { font-size: 11px; color: #94a3b8; margin-top: 2px; }
</style>

<script>
// ── Color map for live preview ────────────────────────────────
const colorMap = {
    color_green:       { var: '--safari-green',       preview: updatePreview },
    color_green_light: { var: '--safari-green-light',  preview: updatePreview },
    color_gold:        { var: '--safari-gold',         preview: updatePreview },
    color_gold_light:  { var: '--safari-gold-light',   preview: updatePreview },
    color_sand:        { var: '--safari-sand',         preview: updatePreview },
    color_sand_dark:   { var: '--safari-sand-dark',    preview: updatePreview },
    color_dark:        { var: '--safari-dark',         preview: updatePreview },
    color_white:       { var: '--safari-white',        preview: updatePreview },
};

function onColorChange(key, hex) {
    // Sync picker ↔ hex input
    document.getElementById('swatch_' + key).style.background = hex;
    document.getElementById('picker_' + key).value = hex;
    document.getElementById('hex_' + key).value = hex.toUpperCase();
    // Update CSS variable
    document.documentElement.style.setProperty(colorMap[key].var, hex);
    updatePreview();
}

function onHexInput(key, input) {
    const val = input.value.trim();
    if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
        onColorChange(key, val);
    }
}

function updatePreview() {
    const g  = getColor('color_green');
    const gl = getColor('color_green_light');
    const au = getColor('color_gold');
    const sa = getColor('color_sand');
    const dk = getColor('color_dark');
    const wh = getColor('color_white');

    set('prev-navbar',      'background', g);
    set('prev-logo',        'color', wh);
    set('prev-nav-link',    'color', 'rgba(255,255,255,.7)');
    set('prev-nav-link2',   'color', au);
    set('prev-hero',        'background', sa);
    set('prev-badge',       'background', 'rgba(0,0,0,.06)');
    set('prev-badge',       'color', g);
    set('prev-title',       'color', dk);
    set('prev-subtitle',    'color', dk);
    set('prev-btn-primary', 'background', g);
    set('prev-btn-primary', 'color', wh);
    set('prev-btn-outline', 'borderColor', au);
    set('prev-btn-outline', 'color', au);
    set('prev-stats',       'background', wh);
    document.querySelectorAll('#prev-stat-num').forEach(el => el.style.color = g);
    set('prev-section',     'background', wh);
    set('prev-section-title','color', dk);
    set('prev-section-badge','color', g);
    set('prev-badge-line',  'background', au);
    document.querySelectorAll('#prev-card').forEach(el => {
        el.style.border = '1px solid ' + sa;
    });
    document.querySelectorAll('#prev-card-img').forEach(el => el.style.background = gl);
    document.querySelectorAll('#prev-card-body').forEach(el => el.style.background = wh);
    document.querySelectorAll('#prev-card-price').forEach(el => el.style.color = au);
    set('prev-footer',      'background', dk);
    set('prev-footer-logo', 'color', wh);
    const logoEl = document.getElementById('prev-logo');
    if (logoEl) logoEl.innerHTML = `Safari <span style="color:${au}">Mit Harry</span>`;
    const footerLogoEl = document.getElementById('prev-footer-logo');
    if (footerLogoEl) footerLogoEl.innerHTML = `Safari <span style="color:${au}">Mit Harry</span>`;
}

function getColor(key) {
    return document.getElementById('hex_' + key)?.value || '#000000';
}
function set(id, prop, val) {
    const el = document.getElementById(id);
    if (el) el.style[prop] = val;
}

// ── Reset to defaults ─────────────────────────────────────────
const DEFAULTS = {
    color_green: '#1F4D3A', color_green_light: '#2D6B52',
    color_gold: '#D4A017', color_gold_light: '#E8B84B',
    color_sand: '#E9DFC8', color_sand_dark: '#D5C9AD',
    color_dark: '#1A1A1A', color_white: '#FFFFFF',
};
function resetDefaults() {
    if (!confirm('Reset all colors to defaults?')) return;
    Object.entries(DEFAULTS).forEach(([key, hex]) => onColorChange(key, hex));
}

// Init preview on page load
document.addEventListener('DOMContentLoaded', updatePreview);
</script>
@endsection
