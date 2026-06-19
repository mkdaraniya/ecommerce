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

        if ($vendor->status !== 'active') {
            abort(403, 'Your vendor account is ' . $vendor->status . '. Please contact support.');
        }

        return $next($request);
    }
}
