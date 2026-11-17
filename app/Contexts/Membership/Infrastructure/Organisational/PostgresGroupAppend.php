<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Application\Organisational\Ports\AppendOutcome;
use App\Contexts\Membership\Application\Organisational\Ports\GroupAppendPort;
use App\Contexts\Membership\Application\Organisational\Ports\GroupAppendResult;
use App\Contexts\Membership\Application\Organisational\Ports\GroupMarker;
use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;

/**
 * PBDIGIT-354 S2-6c (D-177 C-3, H-2, M-8; contract §8): the all-or-nothing group append on the organisation's database.
 * One transaction, in the H-2 order:
 * 1. the organisation's ledger-clock row FOR UPDATE: every Membership append takes it first, so nothing interleaves
 *    with the group and no two groups deadlock;
 * 2. the group marker (resolutionId, groupId), INSERT … ON CONFLICT DO NOTHING, before any append: taken → nothing
 *    is written (M-8);
 * 3. per member, in item order: PostgresMemberRepository::appendWithinGroup (version compare-and-set, record-time
 *    checks, append, outbox). Anything but `appended` rolls the whole transaction back. `already applied` (the part's
 *    keys are committed) is reported as `markerTaken` by this part: the caller answers with the recorded outcome;
 * 4. the part's receipt, with its (record, fact) pairs.
 * An exception anywhere rolls everything back and propagates (the relay retries).
 */
final class PostgresGroupAppend implements GroupAppendPort
{
    public function __construct(private readonly Connection $db, private readonly PostgresMemberRepository $members)
    {
    }

    public function appendAll(TenantId $tenant, ?GroupMarker $marker, array $appends, PushReceipt $receipt): GroupAppendResult
    {
        if ($appends === []) {
            throw new \InvalidArgumentException('A group append names at least one member.');
        }
        // as append(): never nested; the clock row is created by its own committed statement BEFORE the transaction
        if ($this->db->transactionLevel() > 0) {
            throw AppendInsideTransactionRefused::atLevel($this->db->transactionLevel());
        }
        LedgerClockRow::ensure($this->db, $tenant);
        try {
            $this->db->transaction(function () use ($tenant, $marker, $appends, $receipt): void {
                $this->db->statement('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');
                $this->db->selectOne('SELECT 1 AS locked FROM org_membership_ledger_clocks WHERE organisation_id = ? FOR UPDATE', [$tenant->value()])
                    ?? throw new \RuntimeException("Ledger clock row missing for organisation {$tenant->value()} (fail closed).");

                if ($marker !== null) {
                    $won = $this->db->selectOne(
                        'INSERT INTO org_membership_push_groups (organisation_id, resolution_id, group_id, part_id) VALUES (?, ?, ?, ?)
                         ON CONFLICT DO NOTHING RETURNING part_id',
                        [$tenant->value(), $marker->resolutionId, $marker->groupId, $marker->partId],
                    );
                    if ($won === null) {
                        throw new GroupAppendAborted(GroupAppendResult::markerTaken((string) $this->db->table('org_membership_push_groups')
                            ->where('organisation_id', $tenant->value())->where('resolution_id', $marker->resolutionId)->where('group_id', $marker->groupId)->value('part_id')));
                    }
                }

                foreach ($appends as $i => $a) {
                    $result = $this->members->appendWithinGroup($tenant, $a->memberId, $a->decision, $a->key, $a->fingerprint);
                    match ($result->outcome()) {
                        AppendOutcome::Appended => null,
                        AppendOutcome::AlreadyApplied => throw new GroupAppendAborted(GroupAppendResult::markerTaken($receipt->partId)),
                        AppendOutcome::RefusedByDomain => throw new GroupAppendAborted(GroupAppendResult::refusedByDomain($i + 1,
                            $result->refusal() ?? throw new \LogicException('A domain refusal names its reason.'))),
                        default => throw new GroupAppendAborted(GroupAppendResult::failed($result->outcome())),
                    };
                }

                (new PostgresPushReceiptStore($this->db))->record($tenant, $receipt);
            });
        } catch (GroupAppendAborted $aborted) {
            return $aborted->result;   // the transaction was rolled back: nothing of the group remains
        }

        return GroupAppendResult::appended();
    }
}
