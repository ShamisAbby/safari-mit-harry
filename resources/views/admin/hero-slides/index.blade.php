@extends('layouts.admin')
@section('title', 'Hero Slider')
@section('page-title', 'Hero Slider')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Hero Slider</h1>
        <p class="page-subtitle">Add, remove or reorder the homepage hero slider images. Drag cards to reorder.</p>
    </div>
    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline"><i class="fas fa-eye"></i> Preview</a>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start;">

    {{-- ── Slides List ───────────────────────────────────────────────────── --}}
    <div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-images"></i> Current Slides ({{ $slides->count() }})</h3>
                <span style="font-size:12px;color:#94a3b8;">Drag to reorder · Changes save automatically</span>
            </div>
            <div class="card-body" style="padding:0;">
                @if($slides->isEmpty())
                <div style="padding:40px;text-align:center;color:#94a3b8;">No slides yet. Add your first slide →</div>
                @else
                <ul id="slides-list" style="list-style:none;margin:0;padding:0;">
                    @foreach($slides as $slide)
                    <li data-id="{{ $slide->id }}" style="display:flex;align-items:center;gap:0;border-bottom:1px solid #f1f5f9;transition:background .15s;" class="slide-row {{ !$slide->is_active ? 'slide-inactive' : '' }}">

                        {{-- Drag Handle --}}
                        <div class="drag-handle" style="padding:20px 14px;cursor:grab;color:#cbd5e1;font-size:18px;flex-shrink:0;">
                            <i class="fas fa-grip-vertical"></i>
                        </div>

                        {{-- Slide Number --}}
                        <div style="width:28px;height:28px;background:var(--safari-green);color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0;margin-right:14px;">
                            {{ $loop->iteration }}
                        </div>

                        {{-- Thumbnail --}}
                        <div style="flex-shrink:0;margin-right:16px;">
                            <img src="{{ $slide->image_url }}"
                                 style="width:110px;height:62px;object-fit:cover;border-radius:8px;display:block;background:#e5e7eb;">
                        </div>

                        {{-- Info --}}
                        <div style="flex:1;min-width:0;padding:16px 0;">
                            @if($slide->title)
                            <div style="font-weight:600;font-size:14px;color:#1e293b;truncate;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $slide->title }}</div>
                            @endif
                            @if($slide->subtitle)
                            <div style="font-size:12px;color:#94a3b8;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $slide->subtitle }}</div>
                            @endif
                            @if(!$slide->title && !$slide->subtitle)
                            <div style="font-size:12px;color:#94a3b8;font-style:italic;">No title set</div>
                            @endif
                            <div style="margin-top:6px;">
                                @if($slide->is_active)
                                <span style="background:#dcfce7;color:#166534;font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;letter-spacing:.5px;">ACTIVE</span>
                                @else
                                <span style="background:#f1f5f9;color:#94a3b8;font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;letter-spacing:.5px;">HIDDEN</span>
                                @endif
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div style="display:flex;gap:6px;padding:16px;flex-shrink:0;">
                            {{-- Edit button --}}
                            <button type="button"
                                    onclick="openEditModal({{ $slide->id }}, '{{ addslashes($slide->image) }}', '{{ addslashes($slide->title ?? '') }}', '{{ addslashes($slide->subtitle ?? '') }}')"
                                    class="btn btn-outline btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>

                            {{-- Toggle visibility --}}
                            <form action="{{ route('admin.hero-slides.toggle', $slide) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-sm" title="{{ $slide->is_active ? 'Hide' : 'Show' }}">
                                    <i class="fas fa-{{ $slide->is_active ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </form>

                            {{-- Delete --}}
                            <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" style="display:inline;"
                                  onsubmit="return confirm('Delete this slide?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Add New Slide ────────────────────────────────────────────────── --}}
    <div>
        <div class="card" style="position:sticky;top:80px;">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-plus-circle"></i> Add New Slide</h3></div>
            <div class="card-body">
                <form action="{{ route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Image preview --}}
                    <div style="margin-bottom:16px;">
                        <img id="add-preview" src="https://placehold.co/400x180/f1f5f9/94a3b8?text=Preview"
                             style="width:100%;height:140px;object-fit:cover;border-radius:10px;background:#f1f5f9;display:block;">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Upload Image File</label>
                        <input type="file" name="image_file" accept="image/*" class="form-control"
                               onchange="previewAddSlide(this)">
                    </div>

                    <div style="text-align:center;color:#94a3b8;font-size:12px;margin:8px 0;"> or paste a URL </div>

                    <div class="form-group">
                        <label class="form-label">Image URL</label>
                        <input type="url" name="image_url" class="form-control" placeholder="https://..."
                               oninput="previewAddSlideUrl(this.value)">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Title <span style="color:#94a3b8;font-weight:400;">(optional)</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Serengeti Safari">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Subtitle <span style="color:#94a3b8;font-weight:400;">(optional)</span></label>
                        <input type="text" name="subtitle" class="form-control" placeholder="Short description">
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        <i class="fas fa-plus"></i> Add Slide
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ── Edit Slide Modal ────────────────────────────────────────────────── --}}
<div id="edit-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;display:none;align-items:center;justify-content:center;">
    <div style="background:white;border-radius:16px;width:100%;max-width:500px;padding:28px;margin:20px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h3 style="font-size:18px;font-weight:700;margin:0;">Edit Slide</h3>
            <button onclick="closeEditModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">&times;</button>
        </div>

        <img id="edit-preview" src="" style="width:100%;height:140px;object-fit:cover;border-radius:10px;margin-bottom:16px;background:#f1f5f9;">

        <form id="edit-form" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">Upload New Image <span style="color:#94a3b8;font-weight:400;">(leave empty to keep current)</span></label>
                <input type="file" name="image_file" accept="image/*" class="form-control" onchange="previewEditSlide(this)">
            </div>

            <div style="text-align:center;color:#94a3b8;font-size:12px;margin:8px 0;"> or replace with URL </div>

            <div class="form-group">
                <label class="form-label">Image URL</label>
                <input type="url" name="image_url" id="edit-image-url" class="form-control" placeholder="https://..."
                       oninput="document.getElementById('edit-preview').src = this.value">
            </div>

            <div class="form-group">
                <label class="form-label">Title</label>
                <input type="text" name="title" id="edit-title" class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label">Subtitle</label>
                <input type="text" name="subtitle" id="edit-subtitle" class="form-control">
            </div>

            <div style="display:flex;gap:10px;margin-top:4px;">
                <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fas fa-save"></i> Save</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-outline" style="flex:1;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<style>
.slide-inactive { opacity: .55; }
.slide-row:hover { background: #fafafa; }
.drag-handle:active { cursor: grabbing; }
.sortable-ghost { opacity: .3; background: #f0fdf4 !important; }
.sortable-chosen { box-shadow: 0 4px 20px rgba(0,0,0,.12); }
</style>

@push('scripts')
{{-- SortableJS from CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
// ── Drag to reorder ───────────────────────────────────────────
const list = document.getElementById('slides-list');
if (list) {
    Sortable.create(list, {
        handle: '.drag-handle',
        animation: 150,
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',
        onEnd: function() {
            const ids = [...list.querySelectorAll('li[data-id]')].map(el => el.dataset.id);
            fetch('{{ route('admin.hero-slides.reorder') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order: ids })
            }).then(r => r.json()).then(() => {
                // Update slide number badges
                list.querySelectorAll('li[data-id]').forEach((li, i) => {
                    const badge = li.querySelector('div[style*="border-radius:50%"]');
                    if (badge) badge.textContent = i + 1;
                });
            });
        }
    });
}

// ── Add Slide Preview ─────────────────────────────────────────
function previewAddSlide(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('add-preview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
function previewAddSlideUrl(url) {
    if (url) document.getElementById('add-preview').src = url;
}

// ── Edit Modal ────────────────────────────────────────────────
function openEditModal(id, image, title, subtitle) {
    const modal = document.getElementById('edit-modal');
    const form = document.getElementById('edit-form');
    const isUrl = image.startsWith('http');

    form.action = `/admin/hero-slides/${id}`;
    document.getElementById('edit-preview').src = isUrl ? image : `/storage/${image}`;
    document.getElementById('edit-image-url').value = isUrl ? image : '';
    document.getElementById('edit-title').value = title;
    document.getElementById('edit-subtitle').value = subtitle;

    modal.style.display = 'flex';
}
function closeEditModal() {
    document.getElementById('edit-modal').style.display = 'none';
}
function previewEditSlide(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('edit-preview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
// Close modal on backdrop click
document.getElementById('edit-modal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});
</script>
@endpush
@endsection
