<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Organisation;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * PBDIGIT-383 S-13 (D-284), alias `organisation.bound`: every Eloquent model bound from the route (other than the
 * organisation itself) must belong to the organisation named by the URL's `{organisation}`; otherwise 404.
 *
 * Why it is needed: route-model binding runs before route middleware. Tenant-scoped models (`BelongsToTenant`) are
 * therefore bound under the SESSION's organisation, while the controller's policy authorises the URL's. For an account
 * administering two organisations, session A and URL B bound A's committee under B's authority. This check makes the
 * URL organisation, the authorised organisation and the bound models agree, and refuses otherwise. It never widens a
 * query and never switches the session; it runs before `ensure.organisation` (which does switch it).
 */
final class EnsureBoundModelsBelongToOrganisation
{
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $organisation = $route?->parameter('organisation');
        if (!$organisation instanceof Organisation) {
            abort(404);   // fail closed: this guard is only used on {organisation} routes with a bound organisation
        }

        foreach ($route->parameters() as $name => $value) {
            if ($name === 'organisation' || !$value instanceof Model) {
                continue;
            }
            if (!array_key_exists('organisation_id', $value->getAttributes()) || (string) $value->getAttribute('organisation_id') !== (string) $organisation->getKey()) {
                abort(404);
            }
        }

        return $next($request);
    }
}
