@extends('layouts.admin')
@section('title', 'Media Library')
@section('page-title', 'Media Library')

@push('head')
<style>
.media-grid { display: grid; grid-template-columns: repeat(6, 1fr); gap: 12px; }
.media-item { position: relative; border-radius: 10px; overflow: hidden; aspect-ratio: 1; background: #f1f5f9; border: 2px solid transparent; cursor: pointer; transition: all 0.2s; }
.media-item:hover { border-color: var(--admin-gold); }
.media-item img { width: 100%; height: 100%; object-fit: cover; }
.media-item-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.6); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; opacity: 0; transition: opacity 0.2s; }
.media-item:hover .media-item-overlay { opacity: 1; }
.media-item-name { position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.7); color: white; font-size: 9px; padding: 4px 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Media Library</h1>
        <p class="page-subtitle">Manage all uploaded images and files</p>
    </div>
</div>

<!-- Upload Zone -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-upload"></i> Upload Files</h3></div>
    <div class="card-body">
        <div id="drop-zone" style="border:2px dashed #e2e8f0;border-radius:12px;padding:40px;text-align:center;cursor:pointer;transition:all 0.3s;"
             onmouseover="this.style.borderColor='var(--admin-gold)'" onmouseout="this.style.borderColor='#e2e8f0'"
             onclick="document.getElementById('file-input').click()">
            <i class="fas fa-cloud-upload-alt" style="font-size:48px;color:#94a3b8;margin-bottom:16px;display:block;"></i>
            <p style="color:#64748b;font-size:15px;margin-bottom:8px;">Drag & drop files here or <strong style="color:var(--admin-green);">click to upload</strong></p>
            <p style="color:#94a3b8;font-size:12px;">JPG, PNG, WebP, GIF, SVG, PDF – Max 10MB each</p>
        </div>
        <form id="upload-form" action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" id="file-input" name="files[]" multiple accept="image/*,.pdf,.svg" style="display:none;" onchange="uploadFiles(this.files)">
        </form>
        <div id="upload-progress" style="display:none;margin-top:16px;">
            <div style="background:#f1f5f9;border-radius:8px;height:8px;overflow:hidden;">
                <div id="progress-bar" style="height:100%;background:var(--admin-green);width:0%;transition:width 0.3s;"></div>
            </div>
            <p style="font-size:13px;color:#64748b;margin-top:8px;" id="progress-text">Uploading...</p>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:12px 20px;">
        <form method="GET" style="display:flex;gap:12px;align-items:center;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search files..." class="form-control" style="width:220px;">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
            @if(request('search'))<a href="{{ route('admin.media.index') }}" class="btn btn-outline btn-sm">Clear</a>@endif
        </form>
    </div>
</div>

<!-- Media Grid -->
<div class="card">
    <div class="card-body">
        @if($files->isEmpty())
        <div style="text-align:center;padding:60px;color:#94a3b8;">
            <i class="fas fa-images" style="font-size:48px;margin-bottom:16px;display:block;"></i>
            <p>No files uploaded yet. Upload your first image above!</p>
        </div>
        @else
        <div class="media-grid">
            @foreach($files as $file)
            <div class="media-item" onclick="copyUrl('{{ asset('storage/'.$file->path) }}')">
                @if(str_starts_with($file->mime_type, 'image/'))
                <img src="{{ asset('storage/'.$file->path) }}" alt="{{ $file->alt_text ?? $file->original_name }}" loading="lazy">
                @else
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:#f8fafc;">
                    <i class="fas fa-file-pdf" style="font-size:32px;color:#ef4444;"></i>
                </div>
                @endif
                <div class="media-item-overlay">
                    <button onclick="event.stopPropagation();copyUrl('{{ asset('storage/'.$file->path) }}')" style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.4);color:white;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:11px;">
                        <i class="fas fa-copy"></i> Copy URL
                    </button>
                    <form action="{{ route('admin.media.destroy', $file) }}" method="POST" onclick="event.stopPropagation()">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete file?')" style="background:rgba(239,68,68,0.8);border:none;color:white;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:11px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
                <div class="media-item-name">{{ $file->original_name }}</div>
            </div>
            @endforeach
        </div>
        <div style="margin-top:20px;display:flex;justify-content:space-between;align-items:center;">
            <div style="font-size:13px;color:#94a3b8;">{{ $files->total() }} files</div>
            {{ $files->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Copy URL notification -->
<div id="copy-toast" style="display:none;position:fixed;bottom:30px;left:50%;transform:translateX(-50%);background:#1F4D3A;color:white;padding:12px 24px;border-radius:50px;font-size:13px;font-weight:600;z-index:9999;box-shadow:0 8px 30px rgba(0,0,0,0.2);">
    <i class="fas fa-check" style="margin-right:6px;"></i> URL copied to clipboard!
</div>
@endsection

@push('scripts')
<script>
function copyUrl(url) {
    navigator.clipboard.writeText(url).then(() => {
        const toast = document.getElementById('copy-toast');
        toast.style.display = 'block';
        setTimeout(() => { toast.style.display = 'none'; }, 2000);
    });
}

function uploadFiles(files) {
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    for (let file of files) {
        formData.append('files[]', file);
    }

    document.getElementById('upload-progress').style.display = 'block';
    document.getElementById('progress-bar').style.width = '30%';
    document.getElementById('progress-text').textContent = 'Uploading ' + files.length + ' file(s)...';

    fetch('{{ route("admin.media.upload") }}', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('progress-bar').style.width = '100%';
        document.getElementById('progress-text').textContent = 'Upload complete! Refreshing...';
        setTimeout(() => { window.location.reload(); }, 800);
    })
    .catch(err => {
        document.getElementById('progress-text').textContent = 'Error uploading. Please try again.';
    });
}

// Drag & drop
const dropZone = document.getElementById('drop-zone');
dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.style.borderColor = 'var(--admin-gold)'; });
dropZone.addEventListener('dragleave', () => { dropZone.style.borderColor = '#e2e8f0'; });
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.style.borderColor = '#e2e8f0';
    uploadFiles(e.dataTransfer.files);
});
</script>
@endpush
