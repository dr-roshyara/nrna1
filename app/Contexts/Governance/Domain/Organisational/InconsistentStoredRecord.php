<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * S3-1c (D-332): a stored history that no sequence of Governance acts could have produced (structurally inconsistent).
 * Not a rule violation of a command: it means the store is corrupt, so it is never shown to a user as a refusal.
 */
final class InconsistentStoredRecord extends \RuntimeException
{
    public function __construct(public readonly string $aggregate, public readonly string $reason)
    {
        parent::__construct("inconsistent stored {$aggregate}: {$reason}");
    }
}
