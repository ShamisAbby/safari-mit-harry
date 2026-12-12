@extends('layouts.admin')
@section('title', 'Categories')
@section('page-title', 'Tour Categories')

@section('content')
<div class="page-header">
    <h1 class="page-title">Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Category</a>
</div>
<div class="card">
    <div class="table-scroll">
    <table class="data-table">
        <thead>
            <tr><th>Name (DE)</th><th>Type</th><th>Tours</th><th>Sort</th><th>Active</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($categories as $cat)
            <tr>
                <td style="font-weight:600;">{{ $cat->name_de }}</td>
                <td><span class="badge badge-{{ $cat->type==='safari'?'success':'info' }}">{{ ucfirst($cat->type) }}</span></td>
                <td><span class="badge badge-secondary">{{ $cat->tours_count }}</span></td>
                <td style="color:#94a3b8;">{{ $cat->sort_order }}</td>
                <td><span class="badge {{ $cat->is_active?'badge-success':'badge-danger' }}">{{ $cat->is_active?'Active':'Inactive' }}</span></td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-outline btn-xs"><i class="fas fa-edit"></i> Edit</a>
                        @if($cat->tours_count === 0)
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:40px;color:#94a3b8;">No categories yet</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
