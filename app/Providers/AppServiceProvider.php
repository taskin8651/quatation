<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Super Admin transcends every company/team, so it's a flag rather
        // than a Spatie role (roles are team-scoped and require a non-null
        // company_id under teams mode). This bypasses every ability/permission
        // check — including the `permission:*` route middleware, which checks
        // via Laravel's Gate under the hood.
        Gate::before(fn ($user, string $ability) => $user->is_super_admin ? true : null);
    }
}
