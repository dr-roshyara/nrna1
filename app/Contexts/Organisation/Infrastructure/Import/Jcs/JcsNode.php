<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import\Jcs;

/**
 * S-5 (PBDIGIT-433; D-457 Q-S5-7 (a); plan Rev 2.1 §6.3): one node of the typed tree the restricted RFC 8785 serialiser
 * works on. Only four kinds exist — object, array, string, null — so numbers and booleans can never be canonicalised
 * (the subset excludes them by construction) and a JSON object can never be confused with a PHP list.
 */
interface JcsNode
{
}
