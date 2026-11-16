<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Application\Organisational\Ports\HeldPartStorePort;
use App\Contexts\Membership\Application\Organisational\Push\HeldPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedCompetence;
use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\ConnectionInterface;

/**
 * PBDIGIT-354 S2-6b (D-246): held parts in `org_membership_held_parts` (insert-only; one row per organisation and part).
 * The part is stored as Membership's own reading of it (ordinals, not the Governance payload): what is executed later
 * is exactly what was decided to hold. `effective_date` is a column for the executor's due query (S2-6b-2).
 */
final class PostgresHeldPartStore implements HeldPartStorePort
{
    public function __construct(private readonly ConnectionInterface $db)
    {
    }

    public function hold(TenantId $tenant, HeldPart $held): void
    {
        $p = $held->part;
        $c = $p->competence;
        $payload = [
            'resolutionId' => $p->resolutionId, 'decisionDate' => $p->decisionDate->ordinal(), 'effectiveDate' => $p->effectiveDate->ordinal(),
            'adoptedAt' => $p->adoptedAt->ordinal(), 'organRef' => $p->organRef, 'sittingRef' => $p->sittingRef,
            'personRef' => $p->personRef, 'periodRef' => $p->periodRef, 'contentFingerprint' => $p->contentFingerprint,
            'competence' => ['outcome' => $c->outcome, 'kind' => $c->kind?->value, 'provision' => $c->provision, 'provisionVersion' => $c->provisionVersion,
                'evaluatedFor' => $c->evaluatedFor->ordinal(), 'evaluatedAt' => $c->evaluatedAt->ordinal(), 'fingerprint' => $c->fingerprint],
        ];
        $this->db->insert(
            'INSERT INTO org_membership_held_parts (organisation_id, part_id, member_id, effective_date, payload) VALUES (?, ?, ?, ?, ?::jsonb) ON CONFLICT DO NOTHING',
            [$tenant->value(), $p->partId, $held->memberId, DateOrdinal::toDate($p->effectiveDate), json_encode($payload, JSON_THROW_ON_ERROR)],
        );
    }

    public function find(TenantId $tenant, string $partId): ?HeldPart
    {
        $row = $this->db->selectOne('SELECT part_id, member_id, payload::text AS payload FROM org_membership_held_parts WHERE organisation_id = ? AND part_id = ?',
            [$tenant->value(), $partId]);

        return $row === null ? null : self::fromRow($tenant, $row);
    }

    /**
     * S2-6b-2 (the executor, inside the ledger close): this organisation's held parts with effective date ≤ $today and
     * no final outcome yet, oldest date first. Not a lock: the final-outcome claim decides who wins.
     *
     * @return list<HeldPart>
     */
    public function due(TenantId $tenant, TimePoint $today): array
    {
        $rows = $this->db->select(
            'SELECT h.part_id, h.member_id, h.payload::text AS payload FROM org_membership_held_parts h
             WHERE h.organisation_id = ? AND h.effective_date <= ?
               AND NOT EXISTS (SELECT 1 FROM org_membership_push_receipts r WHERE r.organisation_id = h.organisation_id AND r.part_id = h.part_id AND '
            . PostgresPushReceiptStore::FINAL . ')
             ORDER BY h.effective_date, h.part_id',
            [$tenant->value(), DateOrdinal::toDate($today)],
        );

        return array_map(static fn (object $row): HeldPart => self::fromRow($tenant, $row), $rows);
    }

    private static function fromRow(TenantId $tenant, object $row): HeldPart
    {
        $p = json_decode($row->payload, true, 8, JSON_THROW_ON_ERROR);
        $c = $p['competence'];
        $competence = new PushedCompetence($c['outcome'], $c['kind'] === null ? null : CompetenceKind::from($c['kind']), $c['provision'], $c['provisionVersion'],
            TimePoint::of($c['evaluatedFor']), Instant::of($c['evaluatedAt']), $c['fingerprint']);

        return new HeldPart(PushedPart::exclusion($tenant->value(), $row->part_id, $p['resolutionId'], TimePoint::of($p['decisionDate']), TimePoint::of($p['effectiveDate']),
            Instant::of($p['adoptedAt']), $p['organRef'], $p['sittingRef'], $competence, $p['personRef'], $p['periodRef'], $p['contentFingerprint']), $row->member_id);
    }
}
