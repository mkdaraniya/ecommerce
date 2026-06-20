@extends('layouts.admin')

@section('title', 'Manage Contact Messages')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Contact Messages</h4>
    <small class="text-muted">View customer inquiries</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages ?? [] as $message)
                        <tr class="{{ $message->is_read ? '' : 'fw-bold' }}">
                            <td>{{ $message->name }}</td>
                            <td><small>{{ $message->email }}</small></td>
                            <td class="text-wrap" style="max-width:250px;">{{ Str::limit($message->subject ?? 'No subject', 60) }}</td>
                            <td>
                                <span class="badge bg-{{ $message->is_read ? 'secondary' : 'primary' }} badge-status">
                                    {{ $message->is_read ? 'Read' : 'New' }}
                                </span>
                            </td>
                            <td><small>{{ $message->created_at->format('M d, Y') }}</small></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.contacts.show', $message->id) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.contacts.destroy', $message->id) }}" data-message="Delete this message?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No messages found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $messages->links() ?? '' }}</div>
    </div>
</div>
@endsection
