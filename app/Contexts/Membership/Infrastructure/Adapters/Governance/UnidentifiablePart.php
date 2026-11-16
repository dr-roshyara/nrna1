<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Adapters\Governance;

/**
 * PBDIGIT-354 S2-6a: a delivered part without an organisation, a part id or a known kind. Nothing can be recorded for
 * it, so the delivery fails: the relay retries, then marks it `failed` for operators (no business outcome is invented).
 */
final class UnidentifiablePart extends \RuntimeException
{
}
