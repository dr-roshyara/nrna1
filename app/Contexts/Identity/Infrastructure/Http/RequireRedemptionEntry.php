<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Infrastructure\Http;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * PBDIGIT-419 S-6d: the redemption page's lock as route middleware, placed BEFORE `auth`, so a closed page answers a
 * GET with 404 for guests and signed-in persons alike (a guest is not sent to sign-in). The guarantee is that a
 * closed route DOES NOTHING. It does not hide the route entirely (review S6d-1): the CSRF check runs first, so a POST
 * without a valid token gets 419, and other methods get 405, because the routes are always registered (route:cache).
 */
final class RequireRedemptionEntry
{
    public function __construct(private readonly RedemptionEntryPermitted $entry)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($this->entry->permitted(), Response::HTTP_NOT_FOUND);

        return $next($request);
    }
}
