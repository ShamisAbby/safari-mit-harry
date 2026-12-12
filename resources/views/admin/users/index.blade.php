@extends('layouts.admin')
@section('title', 'Users')
@section('page-title', 'Manage Users')

@section('content')
<div class="page-header">
    <h1 class="page-title">Users</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add User</a>
</div>
<div class="card">
    <div class="table-scroll">
    <table class="data-table">
        <thead>
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td style="font-weight:600;">{{ $user->name }}</td>
                <td style="font-size:13px;">{{ $user->email }}</td>
                <td><span class="badge badge-gold">{{ $user->roles->first()?->name ?? '' }}</span></td>
                <td><span class="badge {{ $user->is_active?'badge-success':'badge-danger' }}">{{ $user->is_active?'Active':'Inactive' }}</span></td>
                <td style="font-size:12px;color:#94a3b8;">{{ $user->created_at->format('d.m.Y') }}</td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline btn-xs"><i class="fas fa-edit"></i></a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Delete user?')"><i class="fas fa-trash"></i></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:40px;color:#94a3b8;">No users</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    @if($users->hasPages())<div style="padding:16px 20px;">{{ $users->links() }}</div>@endif
</div>
@endsection
