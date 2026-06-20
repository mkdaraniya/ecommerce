@extends('layouts.vendor')

@section('title', 'Product Reviews')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Product Reviews</h4>
    <small class="text-muted">Customer reviews for your products</small>
</div>

<div class="card card-vendor">
    <div class="card-body">
        @forelse($reviews ?? [] as $review)
            <div class="d-flex gap-3 py-3 {{ $loop->first ? '' : 'border-top' }}">
                <div class="flex-shrink-0">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                        {{ substr($review->user->name ?? 'A', 0, 1) }}
                    </div>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>{{ $review->user->name ?? 'Anonymous' }}</strong>
                            <span class="text-muted ms-2 small">on {{ $review->product->name ?? 'N/A' }}</span>
                        </div>
                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                    </div>
                    <div class="my-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} text-warning"></i>
                        @endfor
                    </div>
                    <p class="mb-1">{{ $review->comment }}</p>
                    @if($review->reply)
                        <div class="bg-light rounded p-2 mt-2">
                            <small class="fw-semibold">Your reply:</small>
                            <p class="mb-0 small">{{ $review->reply }}</p>
                        </div>
                    @else
                        <form action="{{ route('vendor.reviews.reply', $review->id) }}" method="POST" class="mt-2">
                            @csrf
                            <div class="input-group input-group-sm">
                                <input type="text" name="reply" class="form-control" placeholder="Reply to this review..." required>
                                <button type="submit" class="btn btn-primary btn-sm">Reply</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center py-4 text-muted mb-0">No reviews yet</p>
        @endforelse
        <div class="mt-3">{{ $reviews->links() ?? '' }}</div>
    </div>
</div>
@endsection
