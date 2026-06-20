@extends('layouts.admin')

@section('title', 'SEO Settings')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">SEO Settings</h4>
    <small class="text-muted">Manage SEO settings and meta data</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.seo.update') }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Default Meta Title</label>
                    <input type="text" name="default_title" class="form-control" value="{{ old('default_title', $seoSettings['default_title'] ?? config('app.name')) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Default Meta Description</label>
                    <textarea name="default_description" class="form-control" rows="2">{{ old('default_description', $seoSettings['default_description'] ?? '') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Default Meta Keywords</label>
                    <input type="text" name="default_keywords" class="form-control" value="{{ old('default_keywords', $seoSettings['default_keywords'] ?? '') }}" placeholder="keyword1, keyword2, keyword3">
                </div>
                <div class="col-12">
                    <label class="form-label">Google Analytics ID</label>
                    <input type="text" name="google_analytics_id" class="form-control" value="{{ old('google_analytics_id', $seoSettings['google_analytics_id'] ?? '') }}" placeholder="G-XXXXXXXXXX">
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input type="hidden" name="enable_sitemap" value="0">
                        <input type="checkbox" name="enable_sitemap" class="form-check-input" value="1" {{ (old('enable_sitemap', $seoSettings['enable_sitemap'] ?? true)) ? 'checked' : '' }}>
                        <label class="form-check-label">Enable XML Sitemap</label>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Save Settings</button>
            </div>
        </form>
    </div>
</div>

@if(isset($pages) && count($pages))
    <div class="card card-dashboard mt-3">
        <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Page Meta</h6></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr>
                            <th>Page</th>
                            <th>Meta Title</th>
                            <th>Meta Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pages as $page)
                            <tr>
                                <td class="fw-semibold">{{ $page['name'] ?? $page }}</td>
                                <td><small>{{ $page['meta_title'] ?? '-' }}</small></td>
                                <td><small>{{ Str::limit($page['meta_description'] ?? '-', 60) }}</small></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
