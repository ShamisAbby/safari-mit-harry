@extends('layouts.admin')
@section('title', 'Tours')
@section('page-title', 'Manage Tours')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tours</h1>
        <p class="page-subtitle">Manage all safari and Zanzibar tour packages</p>
    </div>
    <a href="{{ route('admin.tours.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Tour
    </a>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tours..." class="form-control" style="width:250px;">
            <select name="category" class="form-control" style="width:180px;">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name_de }}</option>
                @endforeach
            </select>
            <select name="status" class="form-control" style="width:140px;">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
            @if(request()->anyFilled(['search','category','status']))
            <a href="{{ route('admin.tours.index') }}" class="btn btn-outline">Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list"></i> Tour List ({{ $tours->total() }})</h3>
    </div>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:60px;">Image</th>
                    <th>Title (DE)</th>
                    <th>Category</th>
                    <th>Duration</th>
                    <th>Price</th>
                    <th>Rating</th>
                    <th>Featured</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tours as $tour)
                <tr>
                    <td>
                        <div style="width:50px;height:50px;border-radius:8px;overflow:hidden;background:#f1f5f9;">
                            @if($tour->featured_image)
                            <img src="{{ asset('storage/'.$tour->featured_image) }}" style="width:100%;height:100%;object-fit:cover;">
                            @else
                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#94a3b8;">
                                <i class="fas fa-image"></i>
                            </div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:14px;max-width:200px;">{{ Str::limit($tour->title_de, 40) }}</div>
                        <div style="font-size:11px;color:#94a3b8;">{{ $tour->location_de }}</div>
                    </td>
                    <td><span class="badge badge-gold">{{ $tour->category->name_de ?? '' }}</span></td>
                    <td style="font-size:13px;">{{ $tour->duration_de }}</td>
                    <td style="font-weight:600;">€{{ number_format($tour->adult_price, 0) }}</td>
                    <td>
                        @if($tour->rating > 0)
                        <div style="display:flex;align-items:center;gap:4px;">
                            <i class="fas fa-star" style="color:#D4A017;font-size:12px;"></i>
                            <span style="font-size:13px;font-weight:600;">{{ number_format($tour->rating, 1) }}</span>
                            <span style="font-size:11px;color:#94a3b8;">({{ $tour->review_count }})</span>
                        </div>
                        @else
                        <span style="font-size:12px;color:#94a3b8;"></span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.tours.toggle-featured', $tour) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" style="background:none;border:none;cursor:pointer;font-size:18px;color:{{ $tour->is_featured ? '#D4A017' : '#cbd5e1' }};" title="{{ $tour->is_featured ? 'Unfeature' : 'Feature' }}">
                                <i class="fas fa-star"></i>
                            </button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('admin.tours.toggle-active', $tour) }}" method="POST">
                            @csrf
                            <label class="toggle">
                                <input type="checkbox" {{ $tour->is_active ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="toggle-slider"></span>
                            </label>
                        </form>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('tour.show', $tour->slug) }}" target="_blank" class="btn btn-outline btn-xs" title="Preview"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.tours.edit', $tour) }}" class="btn btn-primary btn-xs"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('admin.tours.destroy', $tour) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Delete {{ $tour->title_de }}?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:50px;color:#94a3b8;">
                        <i class="fas fa-binoculars" style="font-size:40px;margin-bottom:10px;display:block;"></i>
                        No tours found. <a href="{{ route('admin.tours.create') }}" style="color:var(--admin-green);">Create your first tour!</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tours->hasPages())
    <div style="padding:16px 20px;border-top:1px solid #f1f5f9;">{{ $tours->links() }}</div>
    @endif
</div>
@endsection
