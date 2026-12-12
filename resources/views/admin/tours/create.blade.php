@extends('layouts.admin')
@section('title', 'Create Tour')
@section('page-title', 'Create New Tour')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Create New Tour</h1>
        <p class="page-subtitle">Add a new safari or Zanzibar tour package</p>
    </div>
    <a href="{{ route('admin.tours.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<form action="{{ route('admin.tours.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.tours._form')
    <div style="margin-top:24px;display:flex;gap:12px;">
        <button type="submit" name="save_draft" value="0" class="btn btn-primary"><i class="fas fa-save"></i> Create Tour</button>
        <a href="{{ route('admin.tours.index') }}" class="btn btn-outline">Cancel</a>
    </div>
</form>
@endsection
