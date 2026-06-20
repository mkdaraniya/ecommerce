<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsVendorActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            abort(401, 'Unauthenticated');
        }

        $vendor = $request->user()->vendor;

        if (!$vendor) {
            abort(403, 'No vendor account found.');
        }

        if ($vendor->status === 'pending') {
            abort(403, 'Your vendor registration is pending review. Our team typically reviews applications within 5–7 business days. You will be notified once your account is approved.');
        }

        if ($vendor->status === 'suspended') {
            abort(403, 'Your vendor account has been suspended. Please contact support for more information.');
        }

        if ($vendor->status !== 'active') {
            abort(403, 'Your vendor account could not be verified. Please contact support for assistance.');
        }

        return $next($request);
    }
}
