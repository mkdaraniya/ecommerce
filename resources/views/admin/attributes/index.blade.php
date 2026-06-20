@extends('layouts.admin')

@section('title', 'Manage Attributes')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Attributes</h4>
        <small class="text-muted">Manage product attributes</small>
    </div>
    <a href="{{ route('admin.attributes.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Attribute
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Values</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attributes ?? [] as $attribute)
                        <tr>
                            <td class="fw-semibold">{{ $attribute->name }}</td>
                            <td><span class="badge bg-info badge-status">{{ ucfirst($attribute->type) }}</span></td>
                            <td>
                                @foreach($attribute->values->take(3) as $value)
                                    <span class="badge bg-light text-dark me-1">{{ $value->value }}</span>
                                @endforeach
                                @if($attribute->values->count() > 3)
                                    <span class="badge bg-secondary">+{{ $attribute->values->count() - 3 }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $attribute->is_active ? 'success' : 'secondary' }} badge-status">
                                    {{ $attribute->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.attributes.edit', $attribute->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.attributes.destroy', $attribute->id) }}" data-message="Delete this attribute?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No attributes found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $attributes->links() ?? '' }}</div>
    </div>
</div>
@endsection
