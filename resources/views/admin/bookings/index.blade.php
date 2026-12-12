@extends('layouts.admin')
@section('title', 'Bookings')
@section('page-title', 'Manage Bookings')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Bookings</h1>
        <p class="page-subtitle">Manage all tour bookings and reservations</p>
    </div>
</div>

<!-- Quick Stats -->
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-bottom:20px;">
    @foreach([['Total',$stats['total'],'#64748b','calendar'],['Pending',$stats['pending'],'#f59e0b','clock'],['Confirmed',$stats['confirmed'],'#3b82f6','check'],['Completed',$stats['completed'] ?? 0,'#10b981','check-circle'],['Revenue','€'.number_format($stats['revenue'],0),'#D4A017','dollar-sign']] as $stat)
    <div class="card" style="padding:16px;text-align:center;border-top:3px solid {{ $stat[2] }};">
        <div style="font-size:22px;font-weight:700;color:{{ $stat[2] }};">{{ $stat[1] }}</div>
        <div style="font-size:12px;color:#64748b;margin-top:4px;">{{ $stat[0] }}</div>
    </div>
    @endforeach
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ref, name, email..." class="form-control" style="width:220px;">
            <select name="status" class="form-control" style="width:150px;">
                <option value="">All Status</option>
                @foreach(['pending','confirmed','cancelled','completed'] as $s)
                <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <select name="payment_status" class="form-control" style="width:150px;">
                <option value="">Payment Status</option>
                @foreach(['unpaid','partial','paid','refunded'] as $s)
                <option value="{{ $s }}" {{ request('payment_status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
            @if(request()->anyFilled(['search','status','payment_status']))
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline btn-sm">Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Guest</th>
                    <th>Tour</th>
                    <th>Travel Date</th>
                    <th>Pax</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Booked</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td style="font-weight:700;font-size:13px;">{{ $booking->booking_ref }}</td>
                    <td>
                        <div style="font-size:13px;font-weight:600;">{{ $booking->full_name }}</div>
                        <div style="font-size:11px;color:#94a3b8;">{{ $booking->email }}</div>
                    </td>
                    <td style="font-size:12px;max-width:140px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $booking->tour->title_de ?? '' }}</td>
                    <td style="font-size:13px;">{{ $booking->travel_date->format('d.m.Y') }}</td>
                    <td style="font-size:13px;">{{ $booking->adults }}A {{ $booking->children > 0 ? '+ '.$booking->children.'C' : '' }}</td>
                    <td style="font-weight:700;">€{{ number_format($booking->total_amount, 0) }}</td>
                    <td>
                        @php $sc=['pending'=>'warning','confirmed'=>'success','completed'=>'info','cancelled'=>'danger']; @endphp
                        <span class="badge badge-{{ $sc[$booking->status]??'secondary' }}">{{ ucfirst($booking->status) }}</span>
                    </td>
                    <td>
                        @php $pc=['unpaid'=>'danger','partial'=>'warning','paid'=>'success','refunded'=>'secondary']; @endphp
                        <span class="badge badge-{{ $pc[$booking->payment_status]??'secondary' }}">{{ ucfirst($booking->payment_status) }}</span>
                    </td>
                    <td style="font-size:11px;color:#94a3b8;">{{ $booking->created_at->format('d.m.y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-outline btn-xs"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.bookings.pdf', $booking) }}" class="btn btn-outline btn-xs"><i class="fas fa-download"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" style="text-align:center;padding:40px;color:#94a3b8;">No bookings found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())
    <div style="padding:16px 20px;border-top:1px solid #f1f5f9;">{{ $bookings->links() }}</div>
    @endif
</div>
@endsection
