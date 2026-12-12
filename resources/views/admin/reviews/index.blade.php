@extends('layouts.admin')
@section('title', 'Reviews')
@section('page-title', 'Manage Reviews')

@section('content')
<div class="page-header">
    <h1 class="page-title">Reviews</h1>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;">
            <select name="status" class="form-control" style="width:160px;" onchange="this.form.submit()">
                <option value="">All Reviews</option>
                <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
            </select>
        </form>
    </div>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Reviewer</th>
                    <th>Tour</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Approved</th>
                    <th>Featured</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:13px;">{{ $review->reviewer_name }}</div>
                        <div style="font-size:11px;color:#94a3b8;">{{ $review->reviewer_country }}</div>
                    </td>
                    <td style="font-size:12px;max-width:130px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $review->tour->title_de ?? '' }}</td>
                    <td>
                        <div style="color:#D4A017;font-size:12px;">
                            @for($i=1;$i<=5;$i++)<i class="{{ $i<=$review->rating?'fas':'far' }} fa-star"></i>@endfor
                        </div>
                    </td>
                    <td style="max-width:200px;font-size:12px;color:#555;">{{ Str::limit($review->content, 80) }}</td>
                    <td>
                        <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="badge {{ $review->is_approved?'badge-success':'badge-warning' }}" style="border:none;cursor:pointer;">
                                {{ $review->is_approved ? 'Approved' : 'Pending' }}
                            </button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('admin.reviews.feature', $review) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" style="background:none;border:none;cursor:pointer;font-size:16px;color:{{ $review->is_featured?'#D4A017':'#cbd5e1' }};">
                                <i class="fas fa-star"></i>
                            </button>
                        </form>
                    </td>
                    <td style="font-size:12px;color:#94a3b8;">{{ $review->created_at->format('d.m.Y') }}</td>
                    <td>
                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Delete this review?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:#94a3b8;">No reviews found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reviews->hasPages())<div style="padding:16px 20px;">{{ $reviews->links() }}</div>@endif
</div>
@endsection
