@extends('layouts.admin')
@section('title', 'Messages')
@section('page-title', 'Contact Messages')

@section('content')
<div class="page-header">
    <h1 class="page-title">Messages <span style="background:#ef4444;color:white;font-size:14px;padding:2px 8px;border-radius:50px;margin-left:8px;">{{ $unreadCount }}</span></h1>
</div>

{{-- Bulk actions bar  hidden until at least one row is selected. --}}
<form id="bulk-form" method="POST" action="{{ route('admin.messages.bulk-destroy') }}">
    @csrf
    @method('DELETE')

    <div id="bulk-bar" style="display:none;align-items:center;gap:14px;flex-wrap:wrap;background:#fff;border:1px solid var(--admin-border);border-radius:10px;padding:12px 16px;margin-bottom:16px;box-shadow:0 1px 3px rgba(0,0,0,.06);">
        <span style="font-size:13px;font-weight:600;">
            <span id="bulk-count">0</span> selected
        </span>
        <button type="submit" class="btn btn-danger btn-sm"
                onclick="return confirm('Delete the selected messages? This cannot be undone.');">
            <i class="fas fa-trash"></i> Delete selected
        </button>
        <button type="button" class="btn btn-outline btn-sm" id="bulk-clear">Clear selection</button>
    </div>

    <div class="card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:38px;">
                            <input type="checkbox" id="check-all" aria-label="Select all messages"
                                   style="width:15px;height:15px;cursor:pointer;accent-color:var(--admin-green);">
                        </th>
                        <th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $message)
                    <tr style="{{ !$message->is_read ? 'background:#fffbeb;' : '' }}">
                        <td>
                            <input type="checkbox" name="ids[]" value="{{ $message->id }}" class="row-check"
                                   aria-label="Select message from {{ $message->name }}"
                                   style="width:15px;height:15px;cursor:pointer;accent-color:var(--admin-green);">
                        </td>
                        <td style="font-weight:{{ !$message->is_read?'700':'400' }};">{{ $message->name }}</td>
                        <td style="font-size:12px;">{{ $message->email }}</td>
                        <td style="font-size:13px;">{{ Str::limit($message->subject,40) }}</td>
                        <td style="font-size:12px;color:#555;">{{ Str::limit($message->message,80) }}</td>
                        <td style="font-size:12px;color:#94a3b8;">{{ $message->created_at->format('d.m.Y') }}</td>
                        <td><span class="badge {{ $message->is_read?'badge-success':'badge-warning' }}">{{ $message->is_read?'Read':'Unread' }}</span></td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.messages.show', $message) }}" class="btn btn-outline btn-xs" title="View"><i class="fas fa-eye"></i></a>
                                <button type="button" class="btn btn-danger btn-xs" title="Delete"
                                        data-delete-url="{{ route('admin.messages.destroy', $message) }}"
                                        data-delete-label="{{ $message->name }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" style="text-align:center;padding:40px;color:#94a3b8;">No messages</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($messages->hasPages())<div style="padding:16px 20px;">{{ $messages->links() }}</div>@endif
    </div>
</form>

{{-- Single-row delete runs through its own form so it never submits the
     bulk selection by accident. --}}
<form id="single-delete-form" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
(function () {
    var checkAll = document.getElementById('check-all');
    var rows     = Array.prototype.slice.call(document.querySelectorAll('.row-check'));
    var bar      = document.getElementById('bulk-bar');
    var countEl  = document.getElementById('bulk-count');
    var clearBtn = document.getElementById('bulk-clear');

    function sync() {
        var n = rows.filter(function (c) { return c.checked; }).length;
        if (countEl) countEl.textContent = n;
        if (bar) bar.style.display = n > 0 ? 'flex' : 'none';
        if (checkAll) {
            checkAll.checked = n > 0 && n === rows.length;
            checkAll.indeterminate = n > 0 && n < rows.length;
        }
    }

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            rows.forEach(function (c) { c.checked = checkAll.checked; });
            sync();
        });
    }
    rows.forEach(function (c) { c.addEventListener('change', sync); });
    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            rows.forEach(function (c) { c.checked = false; });
            sync();
        });
    }

    // Per-row delete
    document.querySelectorAll('[data-delete-url]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var who = btn.getAttribute('data-delete-label') || 'this message';
            if (!confirm('Delete the message from ' + who + '? This cannot be undone.')) return;
            var form = document.getElementById('single-delete-form');
            form.action = btn.getAttribute('data-delete-url');
            form.submit();
        });
    });

    sync();
})();
</script>
@endpush
