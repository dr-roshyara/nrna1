<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Application\Organisational\BoundaryReading;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1d-1 (plan 20261123-0904 §3 item 1; D-216 A-01 / G-Q1): close the organisation's `governanceClosedThrough`, then
 * read it. Reports the moment the request arrived (the organisation database's clock, taken BEFORE closing) and the
 * committed boundary after the close. Never waits on a busy head; never runs inside an open transaction
 * (\LogicException). Every Governance query (AuthorityCheck, OfficeCoverageAsAt, K-7) asks through this one port.
 */
interface GovernanceKnowledge
{
    public function closeThenRead(TenantId $organisation): BoundaryReading;
}
