@extends('layouts.admin')
@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit: {{ $category->name_de }}</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div style="max-width:600px;">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group"><label class="form-label">Name (German) *</label><input type="text" name="name_de" class="form-control" required value="{{ old('name_de', $category->name_de) }}"></div>
                    <div class="form-group"><label class="form-label">Name (English) *</label><input type="text" name="name" class="form-control" required value="{{ old('name', $category->name) }}"></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-control" required>
                        <option value="safari" {{ $category->type=='safari'?'selected':'' }}>Safari</option>
                        <option value="zanzibar" {{ $category->type=='zanzibar'?'selected':'' }}>Zanzibar</option>
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Icon</label><input type="text" name="icon" class="form-control" value="{{ old('icon', $category->icon) }}"></div>
                <div class="form-group"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $category->sort_order) }}" min="0"></div>
                <div class="form-group" style="display:flex;align-items:center;gap:12px;">
                    <label class="form-label" style="margin:0;">Active</label>
                    <label class="toggle"><input type="checkbox" name="is_active" value="1" {{ $category->is_active?'checked':'' }}><span class="toggle-slider"></span></label>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            </form>
        </div>
    </div>
</div>
@endsection
