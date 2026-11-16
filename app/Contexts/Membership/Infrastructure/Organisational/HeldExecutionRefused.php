<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Domain\Organisational\RefusalReason;

/** Internal to HeldExclusionExecutor: a record-time domain refusal (D-240) that undoes the savepoint. */
final class HeldExecutionRefused extends \RuntimeException
{
    public function __construct(public readonly RefusalReason $reason)
    {
        parent::__construct("Held exclusion refused at record time: {$reason->value}.");
    }
}
