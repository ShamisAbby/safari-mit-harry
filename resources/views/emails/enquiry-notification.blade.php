<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; }
        .wrapper { max-width: 560px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; }
        .header { background: #1F4D3A; padding: 24px; color: white; text-align: center; }
        .content { padding: 32px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 10px 0; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
        td:first-child { color: #888; width: 38%; }
        td:last-child { font-weight: 600; color: #1a1a1a; }
        .badge { display: inline-block; background: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; padding: 3px 12px; border-radius: 20px; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <div style="font-size:20px;font-weight:bold;">📩 New Enquiry Received</div>
        <div style="font-size:13px;opacity:0.8;margin-top:4px;">Safari Mit Harry Admin</div>
    </div>
    <div class="content">
        <h2 style="color:#1F4D3A;margin-bottom:4px;font-size:20px;">Enquiry: {{ $enquiry->enquiry_ref }}</h2>
        <p style="color:#888;font-size:13px;margin-bottom:20px;">Received: {{ now()->format('d.m.Y H:i') }}</p>

        <table>
            <tr><td>Guest</td><td>{{ $enquiry->full_name }}</td></tr>
            <tr><td>Email</td><td>{{ $enquiry->email }}</td></tr>
            <tr><td>Phone</td><td>{{ $enquiry->phone }}</td></tr>
            @if($enquiry->nationality)
            <tr><td>Nationality</td><td>{{ $enquiry->nationality }}</td></tr>
            @endif
            <tr><td>Tour</td><td>{{ $enquiry->tour->title_de }}</td></tr>
            <tr><td>Travel Date</td><td>{{ $enquiry->travel_date ? $enquiry->travel_date->format('d.m.Y') : 'Not specified' }}</td></tr>
            <tr><td>Adults</td><td>{{ $enquiry->adults }}</td></tr>
            <tr><td>Children</td><td>{{ $enquiry->children }}</td></tr>
            <tr><td>Status</td><td><span class="badge">New</span></td></tr>
        </table>

        @if($enquiry->message)
        <div style="margin-top:20px;background:#f8f6f3;border-left:3px solid #D4A017;padding:14px 18px;border-radius:0 8px 8px 0;">
            <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#888;margin-bottom:6px;">Guest Message</div>
            <p style="color:#555;font-size:14px;line-height:1.6;margin:0;">{{ $enquiry->message }}</p>
        </div>
        @endif

        <div style="text-align:center;margin-top:24px;">
            <a href="{{ route('admin.bookings.index') }}" style="display:inline-block;background:#1F4D3A;color:white;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:bold;font-size:14px;">View Admin Panel</a>
        </div>
    </div>
</div>
</body>
</html>
