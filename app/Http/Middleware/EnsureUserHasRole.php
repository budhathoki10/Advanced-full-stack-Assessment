<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restricts a route to users holding one of the given roles: `role:agent` or `role:agent,customer`.
 *
 * Runs after `auth`; an authenticated user with the wrong role gets a 403, not a redirect.
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $role = $request->user()?->role?->value;

        abort_unless($role !== null && in_array($role, $roles, true), 403, 'You do not have access to this area.');

        return $next($request);
    }
}
