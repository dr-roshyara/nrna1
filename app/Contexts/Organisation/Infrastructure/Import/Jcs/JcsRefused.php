<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import\Jcs;

/**
 * S-5 (D-457 Q-S5-7 (a)): a value outside the restricted RFC 8785 subset — invalid UTF-8, a member name that is not
 * printable ASCII, a duplicate member name, or a member value that is not a node. Refused, never coerced.
 */
final class JcsRefused extends \InvalidArgumentException
{
}
