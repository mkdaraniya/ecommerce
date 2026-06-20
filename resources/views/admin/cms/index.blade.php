@extends('layouts.admin')

@section('title', 'Manage CMS Pages')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">CMS Pages</h4>
        <small class="text-muted">Manage static pages</small>
    </div>
    <a href="{{ route('admin.cms.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Page
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages ?? [] as $page)
                        <tr>
                            <td class="fw-semibold">{{ $page->title }}</td>
                            <td><small class="text-muted">{{ $page->slug }}</small></td>
                            <td>
                                <span class="badge bg-{{ $page->is_active ? 'success' : 'secondary' }} badge-status">
                                    {{ $page->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td><small>{{ $page->updated_at->format('M d, Y') }}</small></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.cms.edit', $page->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.cms.destroy', $page->id) }}" data-message="Delete this page?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No pages found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $pages->links() ?? '' }}</div>
    </div>
</div>
@endsection
