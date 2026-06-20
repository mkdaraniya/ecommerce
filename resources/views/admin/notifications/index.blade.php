@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Notifications</h4>
        <small class="text-muted">System notifications and alerts</small>
    </div>
    <form action="{{ route('admin.notifications.markAllRead') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-check-all me-1"></i>Mark All Read</button>
    </form>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        @forelse($notifications ?? [] as $notification)
            <div class="d-flex align-items-start gap-3 py-3 {{ $loop->first ? '' : 'border-top' }} {{ $notification->read_at ? '' : 'bg-light rounded px-3' }}">
                <div class="flex-shrink-0">
                    <div class="bg-{{ $notification->type === 'order' ? 'primary' : ($notification->type === 'review' ? 'warning' : 'info') }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                        <i class="bi bi-{{ $notification->type === 'order' ? 'cart' : ($notification->type === 'review' ? 'star' : 'bell') }}"></i>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <p class="mb-1">{{ $notification->message ?? $notification->data['message'] ?? '' }}</p>
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
                <div>
                    @if(!$notification->read_at)
                        <form action="{{ route('admin.notifications.markRead', $notification->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-primary" title="Mark as read"><i class="bi bi-check"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center py-4 text-muted mb-0">No notifications</p>
        @endforelse
        <div class="mt-3">{{ $notifications->links() ?? '' }}</div>
    </div>
</div>
@endsection
