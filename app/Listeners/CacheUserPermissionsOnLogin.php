<?php

namespace App\Listeners;

use App\Services\CacheService;
use Illuminate\Auth\Events\Login;

class CacheUserPermissionsOnLogin
{
    public function __construct(protected CacheService $cacheService) {}

    public function handle(Login $event): void
    {
        $this->cacheService->getUserPermissions($event->user->id);
        $this->cacheService->getUserRoles($event->user->id);
        $this->cacheService->getSettings();
    }
}
