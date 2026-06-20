@extends('layouts.admin')

@section('title', 'Manage Blog Posts')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Blog Posts</h4>
        <small class="text-muted">Manage blog content</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.blog.create') }}" data-title="Add Post">
        <i class="bi bi-plus-lg me-1"></i>Add Post
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="blog-table">
                <thead>
                    <tr>
                        <th data-column="image" data-orderable="false" style="width:60px;">Image</th>
                        <th data-column="title" data-searchable="true">Title</th>
                        <th data-column="author">Author</th>
                        <th data-column="categories">Categories</th>
                        <th data-column="is_published">Status</th>
                        <th data-column="published_at">Date</th>
                        <th data-column="actions" data-orderable="false" data-searchable="false" style="width:100px;">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    initDataTable('blog-table', '{{ route('admin.blog.index') }}', [
        { data: 'image', orderable: false, searchable: false },
        { data: 'title' },
        { data: 'author', defaultContent: 'N/A' },
        { data: 'categories', defaultContent: 'Uncategorized' },
        { data: 'is_published' },
        { data: 'published_at', defaultContent: '-' },
        { data: 'actions', orderable: false, searchable: false }
    ], { order: [[0, 'desc']] });
});
</script>
@endpush
