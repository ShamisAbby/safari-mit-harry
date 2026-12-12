@extends('layouts.admin')
@section('title', 'Message from ' . $message->name)
@section('page-title', 'Message Details')

@section('content')
<div class="page-header">
    <h1 class="page-title">Message Details</h1>
    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div style="max-width:800px;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-envelope"></i> {{ $message->subject }}</h3>
            <span class="badge badge-{{ $message->is_read?'success':'warning' }}">{{ $message->is_read?'Read':'Unread' }}</span>
        </div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;padding-bottom:24px;border-bottom:1px solid #f1f5f9;">
                <div><div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:4px;">From</div><div style="font-weight:700;">{{ $message->name }}</div></div>
                <div><div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:4px;">Email</div><div><a href="mailto:{{ $message->email }}" style="color:var(--admin-green);">{{ $message->email }}</a></div></div>
                @if($message->phone)
                <div><div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:4px;">Phone</div><div>{{ $message->phone }}</div></div>
                @endif
                <div><div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:4px;">Date</div><div>{{ $message->created_at->format('d.m.Y H:i') }}</div></div>
            </div>
            <div style="font-size:15px;line-height:1.8;color:#374151;background:#f8fafc;padding:24px;border-radius:10px;white-space:pre-wrap;">{{ $message->message }}</div>

            <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                <a href="mailto:{{ $message->email }}?subject=Re: {{ urlencode($message->subject) }}" class="btn btn-primary"><i class="fas fa-reply"></i> Reply via Email</a>
                @if($message->phone)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $message->phone) }}" target="_blank" class="btn btn-primary" style="background:#25D366;border-color:#25D366;"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                @endif

                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" style="margin-left:auto;"
                      onsubmit="return confirm('Delete this message? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
