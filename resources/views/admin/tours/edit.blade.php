@extends('layouts.admin')
@section('title', 'Edit Tour')
@section('page-title', 'Edit Tour: ' . $tour->title_de)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Tour</h1>
        <p class="page-subtitle">{{ $tour->title_de }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('tour.show', $tour->slug) }}" target="_blank" class="btn btn-outline"><i class="fas fa-eye"></i> Preview</a>
        <a href="{{ route('admin.tours.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
</div>

<form action="{{ route('admin.tours.update', $tour) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.tours._form', ['tour' => $tour])

    <div style="margin-top:24px;display:flex;gap:12px;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
        <a href="{{ route('admin.tours.index') }}" class="btn btn-outline">Cancel</a>
    </div>
</form>
@endsection
