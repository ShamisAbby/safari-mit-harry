@extends('layouts.admin')
@section('title', 'Newsletter')
@section('page-title', 'Newsletter Subscribers')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Newsletter</h1>
        <p class="page-subtitle">{{ $stats['active'] }} active / {{ $stats['total'] }} total subscribers</p>
    </div>
    <a href="{{ route('admin.newsletter.export') }}" class="btn btn-outline"><i class="fas fa-download"></i> Export CSV</a>
</div>

<div class="card">
    <div class="table-scroll">
    <table class="data-table">
        <thead>
            <tr><th>Name</th><th>Email</th><th>Status</th><th>Confirmed</th><th>Subscribed</th></tr>
        </thead>
        <tbody>
            @forelse($subscribers as $sub)
            <tr>
                <td>{{ $sub->name ?? '' }}</td>
                <td>{{ $sub->email }}</td>
                <td><span class="badge {{ $sub->is_active?'badge-success':'badge-danger' }}">{{ $sub->is_active?'Active':'Inactive' }}</span></td>
                <td style="font-size:12px;">{{ $sub->confirmed_at?$sub->confirmed_at->format('d.m.Y'):'' }}</td>
                <td style="font-size:12px;color:#94a3b8;">{{ $sub->created_at->format('d.m.Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;padding:40px;color:#94a3b8;">No subscribers yet</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    @if($subscribers->hasPages())<div style="padding:16px 20px;">{{ $subscribers->links() }}</div>@endif
</div>
@endsection
