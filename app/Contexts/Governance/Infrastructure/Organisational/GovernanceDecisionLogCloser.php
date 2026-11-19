<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

/**
 * S3-1c step 4: the `governanceClosedThrough` closing step (D-216 (1), extending GD-12), as Membership's ledger closer.
 *
 * governanceClosedThrough means: every Governance recording with recorded_at ≤ it is committed and visible, and none
 * can still be committed later. It holds because every commit takes the same head row FOR UPDATE and refuses a reading
 * at or before closed_through (PostgresGovernanceStore).
 *
 * - Free head: t = the database clock; if t is before last_recorded_at or closed_through, no advance (regression guard,
 *   logged); otherwise closed_through = t; commit.
 * - Busy head (FOR UPDATE NOWAIT, SQLSTATE 55P03): no wait; the last committed value is read in a new statement.
 * - Never inside an open transaction (a close must commit on its own).
 * Returns the committed boundary in epoch microseconds, or null when the organisation was never closed.
 * Consumers (S3-1d: AuthorityCheck, OfficeCoverageAsAt; K-7) close, then read; they are not built here.
 */
final class GovernanceDecisionLogCloser
{
    private const LOCK_NOT_AVAILABLE = '55P03';

    public function __construct(private readonly Connection $db)
    {
    }

    public function closeOrRead(TenantId $organisation): ?int
    {
        if ($this->db->transactionLevel() > 0) {
            throw new \LogicException('governanceClosedThrough is closed outside any open transaction.');
        }
        $o = $organisation->value();
        $this->db->statement("SET lock_timeout = '200ms'");
        try {
            $this->db->statement('INSERT INTO gov_decision_log_heads (organisation_id) VALUES (?) ON CONFLICT (organisation_id) DO NOTHING', [$o]);
        } catch (QueryException $e) {
            return $this->committed($o);   // a first commit is creating the head right now: fail closed to the committed value
        } finally {
            $this->db->statement('SET lock_timeout = 0');
        }
        try {
            $this->db->transaction(function () use ($o): void {
                $row = $this->db->selectOne('SELECT clock_timestamp()::text AS t,
                        (last_recorded_at IS NOT NULL AND clock_timestamp() < last_recorded_at)
                          OR (closed_through IS NOT NULL AND clock_timestamp() < closed_through) AS regressed
                    FROM gov_decision_log_heads WHERE organisation_id = ? FOR UPDATE NOWAIT', [$o]);
                if ($row->regressed) {
                    Log::warning('governance.decision_log.clock_regression', ['organisation_id' => $o, 'reading' => $row->t]);

                    return;   // no advance; nothing written
                }
                $this->db->update('UPDATE gov_decision_log_heads SET closed_through = ?::timestamptz WHERE organisation_id = ?', [$row->t, $o]);
            });
        } catch (QueryException $e) {
            if (($e->errorInfo[0] ?? null) !== self::LOCK_NOT_AVAILABLE) {
                throw $e;
            }
            // busy: transaction() rolled the aborted transaction back; the committed value is read below
        }

        return $this->committed($o);
    }

    private function committed(string $o): ?int
    {
        $row = $this->db->selectOne('SELECT (extract(epoch FROM closed_through) * 1000000)::bigint AS us FROM gov_decision_log_heads WHERE organisation_id = ?', [$o]);

        return $row?->us === null ? null : (int) $row->us;
    }
}
