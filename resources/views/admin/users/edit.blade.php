@extends('layouts.admin')
@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit: {{ $user->name }}</h1>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div style="max-width:600px;">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required value="{{ old('name', $user->name) }}"></div>
                <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required value="{{ old('email', $user->email) }}"></div>
                <div class="form-group"><label class="form-label">Phone</label><input type="tel" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
                <div class="form-group"><label class="form-label">New Password <small style="color:#94a3b8;">(leave blank to keep)</small></label><input type="password" name="password" class="form-control"></div>
                <div class="form-group"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>
                <div class="form-group">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-control" required>
                        @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="display:flex;align-items:center;gap:12px;">
                    <label class="form-label" style="margin:0;">Active</label>
                    <label class="toggle"><input type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }}><span class="toggle-slider"></span></label>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            </form>
        </div>
    </div>
</div>
@endsection
