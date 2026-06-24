<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Forbidden - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="mb-4">
                    <span class="display-1 fw-bold text-warning" style="font-size:8rem;">403</span>
                </div>
                <h2 class="fw-bold mb-3">Access Denied</h2>
                <p class="text-muted mb-4">{{ $exception->getMessage() ?: 'You do not have permission to access this page. If you believe this is an error, please contact the administrator.' }}</p>

                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-home me-2"></i>Go Home
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-lg px-4">
                        <i class="fas fa-envelope me-2"></i>Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
