<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;

/**
 * The D-209 closing step (a), when more than one kind of due execution runs in the same close (PBDIGIT-354 S2-6b-2):
 * each in the given order, in the close's transaction. ORDER MATTERS: due scheduled resignations first, then held
 * Governance exclusions (D-240: the member's own scheduled resignation takes effect first). Any throw rolls the whole
 * close back, as for one executor (MI-10, LC-4).
 */
final class ClosingStepExecutions implements DueScheduledResignations
{
    /** @param list<DueScheduledResignations> $steps */
    public function __construct(private readonly array $steps)
    {
    }

    public function executeDue(Connection $db, TenantId $organisation, Instant $t): void
    {
        foreach ($this->steps as $step) {
            $step->executeDue($db, $organisation, $t);
        }
    }
}
