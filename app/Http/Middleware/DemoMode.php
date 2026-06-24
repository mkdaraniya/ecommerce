<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $next($request);
        }

        $route = $request->route();
        $routeName = $route ? $route->getName() : '';

        $exemptRoutes = [
            'logout',
            'checkout.process',
            'checkout.index',
            'cart.add', 'cart.update', 'cart.remove',
            'cart.apply-coupon', 'cart.remove-coupon', 'cart.restore-session',
            'customer.wishlist.toggle',
            'customer.orders.cancel', 'customer.orders.return',
            'review.store',
            'login.post',
        ];

        if (in_array($routeName, $exemptRoutes)) {
            return $next($request);
        }

        $prefix = $request->segment(1);
        if (in_array($prefix, ['admin', 'vendor'])) {
            return redirect()->back()->with('error', 'This action is disabled in demo mode.');
        }

        return $next($request);
    }
}
