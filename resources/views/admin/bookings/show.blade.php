@extends('layouts.admin')
@section('title', 'Booking ' . $booking->booking_ref)
@section('page-title', 'Booking Details')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $booking->booking_ref }}</h1>
        <p class="page-subtitle">Created {{ $booking->created_at->format('d.m.Y H:i') }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.bookings.pdf', $booking) }}" class="btn btn-outline"><i class="fas fa-download"></i> PDF</a>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <!-- Details -->
    <div>
        <!-- Guest Info -->
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-user"></i> Guest Information</h3></div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                    <div><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Full Name</div><div style="font-weight:600;">{{ $booking->full_name }}</div></div>
                    <div><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Email</div><div>{{ $booking->email }}</div></div>
                    <div><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Phone</div><div>{{ $booking->phone }}</div></div>
                    <div><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Nationality</div><div>{{ $booking->nationality ?? '' }}</div></div>
                    <div><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Passport</div><div>{{ $booking->passport_number ?? '' }}</div></div>
                </div>
            </div>
        </div>

        <!-- Tour Info -->
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-route"></i> Tour Information</h3></div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                    <div><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Tour</div><div style="font-weight:600;">{{ $booking->tour->title_de }}</div></div>
                    <div><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Travel Date</div><div style="font-weight:600;">{{ $booking->travel_date->format('d.m.Y') }}</div></div>
                    <div><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Adults</div><div>{{ $booking->adults }}</div></div>
                    <div><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Children</div><div>{{ $booking->children }}</div></div>
                    @if($booking->accommodation)
                    <div><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Accommodation</div><div>{{ $booking->accommodation->name }}</div></div>
                    @endif
                    @if($booking->special_requests)
                    <div style="grid-column:span 2;"><div style="font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Special Requests</div><div style="color:#555;">{{ $booking->special_requests }}</div></div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Price Breakdown -->
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-dollar-sign"></i> Price Breakdown</h3></div>
            <div class="card-body">
                <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                    <span>Adults ({{ $booking->adults }} × €{{ number_format($booking->adult_price,0) }})</span>
                    <span style="font-weight:600;">€{{ number_format($booking->adult_price * $booking->adults,0) }}</span>
                </div>
                @if($booking->children > 0)
                <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                    <span>Children ({{ $booking->children }} × €{{ number_format($booking->child_price,0) }})</span>
                    <span style="font-weight:600;">€{{ number_format($booking->child_price * $booking->children,0) }}</span>
                </div>
                @endif
                @if($booking->accommodation_price > 0)
                <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                    <span>Accommodation</span>
                    <span style="font-weight:600;">€{{ number_format($booking->accommodation_price,0) }}</span>
                </div>
                @endif
                <div style="display:flex;justify-content:space-between;padding:14px 0;font-size:18px;font-weight:700;">
                    <span>Total</span>
                    <span style="color:var(--admin-green);">€{{ number_format($booking->total_amount,0) }} {{ $booking->currency }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Status & Actions -->
    <div>
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-edit"></i> Update Status</h3></div>
            <div class="card-body">
                <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="form-group">
                        <label class="form-label">Booking Status</label>
                        <select name="status" class="form-control">
                            @foreach(['pending','confirmed','cancelled','completed'] as $s)
                            <option value="{{ $s }}" {{ $booking->status==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-control">
                            @foreach(['unpaid','partial','paid','refunded'] as $s)
                            <option value="{{ $s }}" {{ $booking->payment_status==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Admin Notes</label>
                        <textarea name="admin_notes" class="form-control" rows="4">{{ $booking->admin_notes }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;"><i class="fas fa-save"></i> Update</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body" style="text-align:center;">
                <a href="mailto:{{ $booking->email }}" class="btn btn-outline" style="width:100%;justify-content:center;margin-bottom:10px;"><i class="fas fa-envelope"></i> Email Guest</a>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->phone) }}" target="_blank" class="btn btn-primary" style="width:100%;justify-content:center;background:#25D366;border-color:#25D366;"><i class="fab fa-whatsapp"></i> WhatsApp</a>
            </div>
        </div>
    </div>
</div>
@endsection
