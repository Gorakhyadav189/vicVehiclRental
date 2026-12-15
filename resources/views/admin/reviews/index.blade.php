@extends('layouts.admin')

@section('title', 'Reviews')

@section('content')
<style>
    .reviews-page { max-width:1200px; }
    .page-header { margin-bottom:22px; }
    .page-header h1 { margin:0; font-size:24px; color:#222; }
    .page-header p { margin:5px 0 0; color:#888; font-size:12px; }
    .review-panel { background:#fff; border:1px solid #eee; border-radius:10px; padding:22px; overflow-x:auto; }
    .review-table { width:100%; border-collapse:collapse; }
    .review-table th, .review-table td { padding:14px 10px; border-bottom:1px solid #eee; text-align:left; vertical-align:top; font-size:11px; }
    .review-table th { color:#777; font-size:10px; font-weight:500; }
    .review-stars { color:#f5a623; white-space:nowrap; }
    .review-comment { max-width:350px; color:#555; white-space:pre-line; }
    .review-status { display:inline-block; padding:5px 9px; border-radius:16px; font-size:9px; text-transform:capitalize; }
    .review-status.pending { background:#fff6df; color:#a66d00; }
    .review-status.approved { background:#e8f8ef; color:#159447; }
    .review-actions { display:flex; gap:7px; }
    .review-actions button { padding:7px 10px; border:0; border-radius:5px; font-size:10px; cursor:pointer; }
    .approve-btn { background:#e8f8ef; color:#15803d; }
    .delete-btn { background:#fff0f0; color:#c62828; }
    .success-message { margin-bottom:18px; padding:12px 16px; border-radius:7px; background:#eafaf0; color:#159447; font-size:11px; }
</style>

<div class="reviews-page">
    <div class="page-header">
        <h1>Customer Reviews</h1>
        <p>Approve reviews before they appear publicly, or remove them.</p>
    </div>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <div class="review-panel">
        <table class="review-table">
            <thead>
                <tr>
                    <th>CUSTOMER</th>
                    <th>VEHICLE / BOOKING</th>
                    <th>RATING</th>
                    <th>COMMENT</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                    <tr>
                        <td>
                            {{ $review->user->first_name ?? '' }}
                            {{ $review->user->last_name ?? '' }}
                            <br>
                            <span style="color:#999;">{{ $review->user->email ?? '' }}</span>
                        </td>
                        <td>
                            {{ $review->vehicle->vehicle_name ?? 'Vehicle removed' }}
                            <br>
                            <span style="color:#999;">{{ $review->booking->booking_number ?? 'Booking removed' }}</span>
                        </td>
                        <td>
                            <span class="review-stars" aria-label="{{ $review->rating }} out of 5">
                                @for($star = 1; $star <= 5; $star++)
                                    <i class="fa-solid fa-star" style="{{ $star <= $review->rating ? '' : 'opacity:.25;' }}"></i>
                                @endfor
                            </span>
                            <br>{{ $review->rating }} / 5
                        </td>
                        <td class="review-comment">{{ $review->comment ?: 'No comment' }}</td>
                        <td>
                            <span class="review-status {{ $review->status }}">{{ $review->status }}</span>
                        </td>
                        <td>
                            <div class="review-actions">
                                @if($review->status !== 'approved')
                                    <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="approve-btn" type="submit">Approve</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Delete this review?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-btn" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#888;padding:35px;">No reviews have been submitted.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:18px;">{{ $reviews->links() }}</div>
    </div>
</div>
@endsection
