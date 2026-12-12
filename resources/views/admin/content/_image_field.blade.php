@php
// Always load the current saved value directly from DB (bypass collection group issues)
$currentValue = \App\Models\Setting::get($key, $value ?? '');
$previewId    = 'preview_' . $key;
$isLocal      = $currentValue && !str_starts_with($currentValue, 'http');
$previewSrc   = $isLocal
    ? asset('storage/' . $currentValue)
    : ($currentValue ?: 'https://placehold.co/400x140/e5e7eb/94a3b8?text=No+Image');
@endphp
<div class="img-field-card">
    <span class="img-field-label">{{ $label }}</span>
    <img id="{{ $previewId }}" src="{{ $previewSrc }}" class="img-preview" alt="{{ $label }}">

    {{-- URL input  distinct name: key_url --}}
    <input type="url"
           name="{{ $key }}_url"
           value="{{ $isLocal ? '' : $currentValue }}"
           placeholder="https://..."
           class="img-url-input"
           oninput="updatePreviewFromUrl(this, '{{ $previewId }}')">

    {{-- File upload  distinct name: key_file --}}
    <div style="display:flex;align-items:center;gap:8px;margin-top:6px;">
        <label class="img-file-label">
            <i class="fas fa-upload"></i> Upload File
            <input type="file"
                   name="{{ $key }}_file"
                   accept="image/*"
                   class="img-file-input"
                   onchange="previewImage(this, '{{ $previewId }}')">
        </label>
        @if($isLocal)
        <span style="font-size:11px;color:#6b7280;background:#f3f4f6;padding:4px 8px;border-radius:6px;">
            <i class="fas fa-check-circle" style="color:#22c55e;margin-right:3px;"></i>Uploaded file
        </span>
        @endif
    </div>
</div>
