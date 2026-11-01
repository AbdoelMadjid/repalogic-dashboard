<?php

namespace App\Traits;

use Illuminate\Support\Facades\Gate;

trait AuthorizesMenuPermissions
{
    /**
     * Abort a request unless the authenticated user has the given menu permission.
     * Superadmin bypass is intentionally handled by the application's Gate::before.
     */
    protected function authorizeMenuPermission(string $action, string $target): void
    {
        Gate::authorize("{$action} {$target}");
    }
}
