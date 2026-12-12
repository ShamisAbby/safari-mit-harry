@extends('layouts.admin')
@section('title', 'Create User')
@section('page-title', 'Create User')

@section('content')
<div class="page-header">
    <h1 class="page-title">Create User</h1>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div style="max-width:600px;">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}"></div>
                <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required value="{{ old('email') }}"></div>
                <div class="form-group"><label class="form-label">Phone</label><input type="tel" name="phone" class="form-control" value="{{ old('phone') }}"></div>
                <div class="form-group"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Confirm Password *</label><input type="password" name="password_confirmation" class="form-control" required></div>
                <div class="form-group">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-control" required>
                        @foreach($roles as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="display:flex;align-items:center;gap:12px;">
                    <label class="form-label" style="margin:0;">Active</label>
                    <label class="toggle"><input type="checkbox" name="is_active" value="1" checked><span class="toggle-slider"></span></label>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create User</button>
            </form>
        </div>
    </div>
</div>
@endsection
