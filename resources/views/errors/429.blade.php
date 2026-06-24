<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>429 - Too Many Requests - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="mb-4">
                    <span class="display-1 fw-bold text-secondary" style="font-size:8rem;">429</span>
                </div>
                <h2 class="fw-bold mb-3">Too Many Requests</h2>
                <p class="text-muted mb-4">You have made too many requests in a short period. Please wait a moment and try again.</p>

                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-home me-2"></i>Go Home
                    </a>
                    <button onclick="location.reload()" class="btn btn-outline-primary btn-lg px-4">
                        <i class="fas fa-sync me-2"></i>Try Again
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
