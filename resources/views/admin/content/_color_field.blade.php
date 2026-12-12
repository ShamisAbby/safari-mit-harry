@php $currentColor = $colors[$key] ?? $default; @endphp
<div class="color-field-row">
    {{-- Swatch + hidden picker --}}
    <div class="color-swatch-wrap">
        <div id="swatch_{{ $key }}" class="color-swatch" style="background:{{ $currentColor }};"></div>
        <input type="color"
               id="picker_{{ $key }}"
               value="{{ $currentColor }}"
               class="color-picker-hidden"
               oninput="onColorChange('{{ $key }}', this.value)">
    </div>

    {{-- Info --}}
    <div class="color-field-info">
        <div class="color-field-label">{{ $label }}</div>
        <div class="color-field-desc">{{ $desc }}</div>
        <div style="font-size:10px;color:#cbd5e1;margin-top:3px;font-family:monospace;">CSS: {{ $var }}</div>
    </div>

    {{-- Hex input (also the form field) --}}
    <input type="text"
           id="hex_{{ $key }}"
           name="{{ $key }}"
           value="{{ strtoupper($currentColor) }}"
           class="color-hex-input"
           maxlength="7"
           spellcheck="false"
           oninput="onHexInput('{{ $key }}', this)"
           onfocus="this.select()">
</div>
