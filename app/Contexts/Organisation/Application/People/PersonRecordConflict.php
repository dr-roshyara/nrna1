<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

/** S-3 (S3P-6): a save refused by one of the store's rules — mapped by the handlers to a decided outcome, never leaked. */
final class PersonRecordConflict extends \RuntimeException
{
    public function __construct(public readonly PersonRecordConflictKind $kind, ?\Throwable $previous = null)
    {
        parent::__construct('person record conflict: ' . $kind->value, 0, $previous);
    }
}
