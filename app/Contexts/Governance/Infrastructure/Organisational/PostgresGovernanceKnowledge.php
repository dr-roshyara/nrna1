<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\BoundaryReading;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;

/**
 * S3-1d-1: close-then-read on the organisation's own database. The request moment is the database clock, read in its
 * own statement BEFORE closing; the close is GovernanceDecisionLogCloser (S3-1c: NOWAIT on a busy head, no advance on
 * a clock regression, never inside an open transaction). Both values in epoch microseconds, as the closer reports.
 */
final class PostgresGovernanceKnowledge implements GovernanceKnowledge
{
    public function __construct(private readonly Connection $db)
    {
    }

    public function closeThenRead(TenantId $organisation): BoundaryReading
    {
        if ($this->db->transactionLevel() > 0) {
            throw new \LogicException('The Governance knowledge boundary is read outside any open transaction.');
        }
        $requestedAt = (int) $this->db->selectOne('SELECT (extract(epoch FROM clock_timestamp()) * 1000000)::bigint AS us')->us;

        return new BoundaryReading($requestedAt, (new GovernanceDecisionLogCloser($this->db))->closeOrRead($organisation));
    }
}
