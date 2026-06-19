<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Page Not Found - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="mb-4">
                    <span class="display-1 fw-bold text-primary" style="font-size:8rem;">404</span>
                </div>
                <h2 class="fw-bold mb-3">Oops! Page Not Found</h2>
                <p class="text-muted mb-4">The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>

                <form action="{{ route('search') }}" method="GET" class="mb-4">
                    <div class="input-group input-group-lg">
                        <input type="text" name="q" class="form-control" placeholder="Search our products..." required>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </div>
                </form>

                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-home me-2"></i>Go Home
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg px-4">
                        <i class="fas fa-store me-2"></i>Browse Products
                    </a>
                </div>

                <div class="mt-5">
                    <h6 class="fw-semibold mb-3">You might be looking for:</h6>
                    <div class="d-flex justify-content-center flex-wrap gap-2">
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">Shop</a>
                        <a href="{{ route('contact') }}" class="btn btn-sm btn-outline-secondary">Contact Us</a>
                        <a href="{{ route('blog.index') }}" class="btn btn-sm btn-outline-secondary">Blog</a>
                        <a href="{{ route('cart.index') }}" class="btn btn-sm btn-outline-secondary">Cart</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
