@extends('layouts.admin')

@section('title', 'Manage Reviews')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Reviews</h4>
    <small class="text-muted">Manage customer product reviews</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews ?? [] as $review)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('admin.products.edit', $review->product_id) }}" class="text-decoration-none">{{ $review->product->name ?? 'N/A' }}</a>
                            </td>
                            <td><small>{{ $review->user->name ?? 'N/A' }}</small></td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} text-warning" style="font-size:12px;"></i>
                                @endfor
                            </td>
                            <td class="text-wrap" style="max-width:300px;"><small>{{ Str::limit($review->comment, 100) }}</small></td>
                            <td>
                                <span class="badge bg-{{ $review->is_approved ? 'success' : 'warning' }} badge-status">
                                    {{ $review->is_approved ? 'Approved' : 'Pending' }}
                                </span>
                            </td>
                            <td><small>{{ $review->created_at->format('M d, Y') }}</small></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.reviews.show', $review->id) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                    @if(!$review->is_approved)
                                        <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Approve"><i class="bi bi-check-lg"></i></button>
                                        </form>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.reviews.destroy', $review->id) }}" data-message="Delete this review?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No reviews found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $reviews->links() ?? '' }}</div>
    </div>
</div>
@endsection
