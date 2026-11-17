<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Application\Organisational\Ports\PushReceiptStorePort;
use App\Contexts\Membership\Application\Organisational\Push\FactRef;
use App\Contexts\Membership\Application\Organisational\Push\PushedPartKind;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcome;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcomeStatus;
use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\ConnectionInterface;

/**
 * PBDIGIT-354 S2-6a (D-248): `org_membership_push_receipts`, on the connection it is given (the organisation's own,
 * through RoutedPushReceiptStore). Append-only; the partial unique index keeps one FINAL outcome per part, and a
 * second final outcome is ignored here (ON CONFLICT DO NOTHING): the first stands.
 */
final class PostgresPushReceiptStore implements PushReceiptStorePort
{
    /** The same predicate as the index org_membership_push_receipts_one_final (S2-6b: `cancelled` is final, D-272). */
    public const FINAL = "(status IN ('applied', 'cancelled') OR (status = 'inapplicable' AND reason <> 'target-not-yet-applied'))";

    /**
     * S2-6b-2: record a FINAL outcome only if no final outcome exists for the part; true when this one was recorded.
     * The compare-and-swap between the held part's executor and a cancelling annulment: on a concurrent uncommitted
     * final row PostgreSQL waits for that transaction, then inserts (it rolled back) or does nothing (it committed).
     */
    public function claimFinal(TenantId $tenant, PushReceipt $receipt): bool
    {
        if (!$receipt->outcome->isFinal()) {
            throw new \InvalidArgumentException('Only a final outcome is claimed.');
        }
        $o = $receipt->outcome;

        return $this->db->selectOne(
            'INSERT INTO org_membership_push_receipts (organisation_id, part_id, content_fingerprint, kind, status, reason, membership_id, fact_ids)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?::jsonb) ON CONFLICT DO NOTHING RETURNING seq',
            [$tenant->value(), $receipt->partId, $receipt->contentFingerprint, $receipt->kind->value, $o->status->value, $o->reason, $o->memberId,
                json_encode($o->factIds, JSON_THROW_ON_ERROR)],
        ) !== null;
    }

    public function __construct(private readonly ConnectionInterface $db)
    {
    }

    public function record(TenantId $tenant, PushReceipt $receipt): void
    {
        $o = $receipt->outcome;
        $row = $this->db->selectOne(
            'INSERT INTO org_membership_push_receipts (organisation_id, part_id, content_fingerprint, kind, status, reason, membership_id, fact_ids)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?::jsonb) ON CONFLICT DO NOTHING RETURNING seq',
            [$tenant->value(), $receipt->partId, $receipt->contentFingerprint, $receipt->kind->value, $o->status->value, $o->reason, $o->memberId,
                json_encode($o->factIds, JSON_THROW_ON_ERROR)],
        );
        // S2-6c: a multi-record `applied` outcome names its (record, fact) pairs, foreign-keyed to the records. Written
        // only with the receipt that won; a caller in a transaction (PostgresGroupAppend) commits them together.
        if ($row !== null) {
            foreach ($o->spread as $n => $ref) {
                $this->db->insert('INSERT INTO org_membership_push_receipt_facts (organisation_id, part_id, ordinal, membership_id, fact_id) VALUES (?, ?, ?, ?, ?)',
                    [$tenant->value(), $receipt->partId, $n + 1, $ref->memberId, $ref->factId]);
            }
        }
    }

    public function outcomeOf(TenantId $tenant, string $partId): ?PushReceipt
    {
        $row = $this->db->selectOne(
            'SELECT part_id, content_fingerprint, kind, status, reason, membership_id, fact_ids::text AS fact_ids FROM org_membership_push_receipts
             WHERE organisation_id = ? AND part_id = ? AND ' . self::FINAL . ' ORDER BY seq LIMIT 1',
            [$tenant->value(), $partId],
        );
        if ($row === null) {
            return null;
        }

        $status = PushOutcomeStatus::from($row->status);
        $spread = $status === PushOutcomeStatus::Applied && $row->membership_id === null
            ? array_map(static fn (object $p): FactRef => new FactRef($p->membership_id, $p->fact_id), $this->db->select(
                'SELECT membership_id, fact_id FROM org_membership_push_receipt_facts WHERE organisation_id = ? AND part_id = ? ORDER BY ordinal',
                [$tenant->value(), $partId]))
            : [];

        return new PushReceipt($row->part_id, $row->content_fingerprint, PushedPartKind::from($row->kind),
            PushOutcome::of($status, $row->reason, $row->membership_id, json_decode($row->fact_ids, true, 4, JSON_THROW_ON_ERROR), $spread));
    }
}
