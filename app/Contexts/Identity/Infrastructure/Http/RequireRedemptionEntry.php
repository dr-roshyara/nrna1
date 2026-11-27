<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Infrastructure\Http;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * PBDIGIT-419 S-6d: the redemption page's lock as route middleware, placed BEFORE `auth`, so a closed page answers
 * 404 to everyone (a guest is not even sent to sign-in: nothing tells that the page exists).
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
