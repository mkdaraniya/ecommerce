@extends('layouts.vendor')

@section('title', 'Documents')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Documents</h4>
        <small class="text-muted">Upload and manage verification documents</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadModal">
        <i class="bi bi-upload me-1"></i>Upload Document
    </button>
</div>

<div class="card card-vendor">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Document Type</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Uploaded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents ?? [] as $doc)
                        <tr>
                            <td class="fw-semibold">{{ $doc->type ?? 'N/A' }}</td>
                            <td><a href="{{ asset($doc->file_path) }}" target="_blank" class="text-decoration-none"><i class="bi bi-file-earmark me-1"></i>View</a></td>
                            <td>
                                <span class="badge bg-{{ $doc->is_verified ? 'success' : ($doc->status === 'pending' ? 'warning' : 'danger') }} badge-status">
                                    {{ $doc->is_verified ? 'Verified' : ucfirst($doc->status ?? 'pending') }}
                                </span>
                            </td>
                            <td><small>{{ $doc->created_at->format('M d, Y') }}</small></td>
                            <td>
                                <form action="{{ route('vendor.documents.delete', $doc->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm-delete data-message="Delete this document?"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No documents uploaded</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('vendor.documents.upload') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Upload Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Document Type</label>
                        <select name="type" class="form-select" required>
                            <option value="">Select Type</option>
                            @foreach($documentTypes ?? ['business_license', 'tax_id', 'id_proof', 'address_proof', 'other'] as $type)
                                <option value="{{ $type }}">{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File</label>
                        <input type="file" name="file" class="form-control" required>
                        <small class="text-muted">Accepted: PDF, JPG, PNG (max 10MB)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
