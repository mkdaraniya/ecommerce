<?php

namespace App\Http\Middleware;

use App\Services\CacheService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    public function __construct(protected CacheService $cacheService) {}

    public function handle(Request $request, Closure $next, ...$permissions)
    {
        if (!Auth::check()) {
            abort(401);
        }

        $user = Auth::user();

        if ($user->hasRole('super-admin') || $user->hasRole('admin')) {
            return $next($request);
        }

        $userPermissions = $this->cacheService->getUserPermissions($user->id);

        foreach ($permissions as $permission) {
            if ($userPermissions->contains($permission)) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized action.');
    }
}
