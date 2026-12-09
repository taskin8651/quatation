<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

/**
 * Spatie's "teams" mode scopes every role/permission lookup to a team id.
 * Our team is the logged-in user's company — Super Admin (company_id null)
 * doesn't need one, since it bypasses role/permission checks entirely via
 * the Gate::before hook in AppServiceProvider.
 */
class SetPermissionsTeam
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user->isSuperAdmin() || $user->company_id !== null, 403);
        app(PermissionRegistrar::class)->setPermissionsTeamId($user->company_id);

        return $next($request);
    }
}
