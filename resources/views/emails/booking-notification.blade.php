<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;background:#f5f5f5;}
.wrapper{max-width:560px;margin:0 auto;background:white;border-radius:12px;overflow:hidden;}
.header{background:#1F4D3A;padding:24px;color:white;text-align:center;}
.content{padding:32px;}table{width:100%;border-collapse:collapse;}
td{padding:10px 0;border-bottom:1px solid #f0f0f0;font-size:14px;}
td:first-child{color:#888;width:40%;}td:last-child{font-weight:600;}</style></head>
<body>
<div class="wrapper">
    <div class="header">
        <div style="font-size:20px;font-weight:bold;">🦁 New Booking Alert</div>
        <div style="font-size:13px;opacity:0.8;margin-top:4px;">Safari Mit Harry Admin</div>
    </div>
    <div class="content">
        <h2 style="color:#1F4D3A;margin-bottom:20px;">New Booking: {{ $booking->booking_ref }}</h2>
        <table>
            <tr><td>Guest</td><td>{{ $booking->full_name }}</td></tr>
            <tr><td>Email</td><td>{{ $booking->email }}</td></tr>
            <tr><td>Phone</td><td>{{ $booking->phone }}</td></tr>
            <tr><td>Tour</td><td>{{ $booking->tour->title_de }}</td></tr>
            <tr><td>Travel Date</td><td>{{ $booking->travel_date->format('d.m.Y') }}</td></tr>
            <tr><td>Adults</td><td>{{ $booking->adults }}</td></tr>
            <tr><td>Children</td><td>{{ $booking->children }}</td></tr>
            <tr><td>Total</td><td style="color:#1F4D3A;font-size:18px;">€{{ number_format($booking->total_amount, 0) }}</td></tr>
        </table>
        <div style="text-align:center;margin-top:24px;">
            <a href="{{ route('admin.bookings.show', $booking) }}" style="display:inline-block;background:#1F4D3A;color:white;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:bold;">View in Admin Panel</a>
        </div>
    </div>
</div>
</body>
</html>
