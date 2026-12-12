@extends('layouts.admin')
@section('title', 'Create Category')
@section('page-title', 'Create Category')

@section('content')
<div class="page-header">
    <h1 class="page-title">Create Category</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div style="max-width:600px;">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group"><label class="form-label">Name (German) *</label><input type="text" name="name_de" class="form-control" required value="{{ old('name_de') }}"></div>
                    <div class="form-group"><label class="form-label">Name (English) *</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}"></div>
                </div>
                <div class="form-group"><label class="form-label">Slug (auto-generated if empty)</label><input type="text" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="category-slug"></div>
                <div class="form-group">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-control" required>
                        <option value="safari" {{ old('type')=='safari'?'selected':'' }}>Safari</option>
                        <option value="zanzibar" {{ old('type')=='zanzibar'?'selected':'' }}>Zanzibar</option>
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Icon (Font Awesome class)</label><input type="text" name="icon" class="form-control" value="{{ old('icon') }}" placeholder="e.g. jeep, tent, beach"></div>
                <div class="form-group"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0"></div>
                <div class="form-group" style="display:flex;align-items:center;gap:12px;">
                    <label class="form-label" style="margin:0;">Active</label>
                    <label class="toggle"><input type="checkbox" name="is_active" value="1" checked><span class="toggle-slider"></span></label>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create Category</button>
            </form>
        </div>
    </div>
</div>
@endsection
