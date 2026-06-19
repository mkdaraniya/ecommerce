<?php

namespace App\Http\Middleware;

use App\Services\CacheService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CacheUserPermissions
{
    public function __construct(protected CacheService $cacheService) {}

    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $this->cacheService->getUserPermissions($user->id);
            $this->cacheService->getUserRoles($user->id);
        }

        return $next($request);
    }
}
