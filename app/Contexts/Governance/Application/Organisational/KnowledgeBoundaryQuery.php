<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1d-1 (plan 20261123-0904 §3 item 1; D-216 A-01 / G-Q1 (a)–(d); D-357 Q-S3D-2 = A): the ONE knowledge boundary
 * every Governance query reads. Each question closes, then reads, once (no cache), so AuthorityCheck, T-1 and K-7
 * asked together at one τ read one boundary (GQ-3).
 *
 * - Closed only when the committed boundary reaches the moment the question arrived: after it, nothing can still be
 *   recorded at or before that moment (A-01), so the current state is the knowledge as at it.
 * - A busy head (NOWAIT) or a clock regression leaves an older boundary: NotClosed, never a guess (GQ-1, T1-5).
 * - An earlier knowledge state is refused (HistoryNotKept): Governance stores current state only (D-357).
 */
final readonly class KnowledgeBoundaryQuery
{
    public function __construct(private GovernanceKnowledge $knowledge)
    {
    }

    public function asKnownNow(TenantId $organisation): KnowledgeBoundary
    {
        $reading = $this->knowledge->closeThenRead($organisation);

        return self::covers($reading, $reading->requestedAt)
            ? KnowledgeBoundary::closed((int) $reading->closedThrough)
            : KnowledgeBoundary::notClosed($reading->closedThrough);
    }

    /** @param int $tau the knowledge state asked for, in epoch microseconds of the organisation database's clock */
    public function asKnownAt(TenantId $organisation, int $tau): KnowledgeBoundary
    {
        $reading = $this->knowledge->closeThenRead($organisation);
        if ($tau < $reading->requestedAt) {
            return KnowledgeBoundary::historyNotKept($reading->closedThrough);
        }

        return self::covers($reading, $tau)
            ? KnowledgeBoundary::closed((int) $reading->closedThrough)
            : KnowledgeBoundary::notClosed($reading->closedThrough);
    }

    private static function covers(BoundaryReading $reading, int $moment): bool
    {
        return $reading->closedThrough !== null && $reading->closedThrough >= $moment;
    }
}
