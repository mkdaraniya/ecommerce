<?php

namespace App\Listeners;

use App\Events\UserLoggedIn;
use App\Services\CacheService;

class CacheUserPermissionsOnLogin
{
    public function __construct(protected CacheService $cacheService) {}

    public function handle(UserLoggedIn $event): void
    {
        $this->cacheService->getUserPermissions($event->user->id);
        $this->cacheService->getUserRoles($event->user->id);
        $this->cacheService->getSettings();
    }
}
