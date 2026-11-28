<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\FunctionalAct;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\ConcurrentChange;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\FunctionalOffices;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\OrganRepository;
use App\Contexts\Governance\Application\Organisational\Ports\PositionRepository;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;

/**
 * S3-1c (D-335): the Governance ports on ONE organisation database (the connection it is given; RoutedGovernanceStore
 * supplies the routed one).
 *
 * `commit` is ONE transaction: the DecisionLog head (locked first; D-216 (1)), the aggregates, the recording (idempotency
 * key, fingerprint, authority evidence), its DecisionLog entry and an outbox row per event commit together or not at all. Reads rebuild through GovernanceRecordDecoder (D-332).
 * `$afterWrite` is a test seam only (failure injection after 'aggregates', 'recording', 'outbox'); production passes null.
 *
 * Concurrency (step 3, F-1): the version of every committee and office is remembered **per loaded object** (a WeakMap:
 * nothing leaks, no id is ever confused) and checked at commit with a compare-and-set; a new record is a plain INSERT.
 * A lost race (an outdated version, or a unique fact recorded meanwhile: an id, the founding registrar, the request key)
 * rolls the whole commit back and raises ConcurrentChange. One store instance per command or request
 * (RoutedGovernanceStore is bound `scoped`), so versions never leak between commands.
 */
class PostgresGovernanceStore implements OrganRepository, PositionRepository, ResolutionRepository, FoundingRegistrarRepository, GovernanceUnitOfWork, FunctionalOffices
{
    /** @var \WeakMap<object, int> the version each loaded committee or office was read at */
    private \WeakMap $versions;
    /** Amendment 1 (A2): the organisation whose decision transaction is open (its head is locked), or null */
    private ?string $deciding = null;
    private bool $committedInDecision = false;

    public function __construct(private readonly Connection $db, private readonly ?\Closure $afterWrite = null)
    {
        $this->versions = new \WeakMap();
    }

    public function findOrgan(TenantId $organisation, OrganId $id): ?Organ
    {
        $row = $this->db->selectOne('SELECT * FROM gov_organs WHERE organisation_id = ? AND id = ?', [$organisation->value(), $id->value()]);

        return $row === null ? null : $this->organFrom($organisation, $row);
    }

    public function findPosition(TenantId $organisation, PositionId $id): ?Position
    {
        $row = $this->db->selectOne('SELECT * FROM gov_positions WHERE organisation_id = ? AND id = ?', [$organisation->value(), $id->value()]);

        return $row === null ? null : $this->positionFrom($organisation, $row);
    }

    public function positionsOfOrgan(TenantId $organisation, OrganId $organ): array
    {
        $rows = $this->db->select('SELECT * FROM gov_positions WHERE organisation_id = ? AND organ_id = ? ORDER BY id', [$organisation->value(), $organ->value()]);

        return array_map(fn (object $row): Position => $this->positionFrom($organisation, $row), $rows);
    }

    /**
     * S3-1d-2 (D-360): the newsletter editor offices of the act's series (a pre-selection; the Application's
     * `FunctionalAct::isCoveredBy` decides exactly, including the unit). No forum query here (deferred to the Forum phase).
     */
    public function officesFor(TenantId $organisation, FunctionalAct $act): array
    {
        $rows = $this->db->select("SELECT * FROM gov_positions WHERE organisation_id = ? AND kind->>'kind' = ? AND kind->>'seriesRef' = ? ORDER BY id",
            [$organisation->value(), $act->officeKind(), $act->scopeRef]);

        return array_map(fn (object $row): Position => $this->positionFrom($organisation, $row), $rows);
    }

    public function findResolution(TenantId $organisation, ResolutionId $id): ?Resolution
    {
        $row = $this->db->selectOne('SELECT * FROM gov_resolutions WHERE organisation_id = ? AND id = ?', [$organisation->value(), $id->value()]);

        return $row === null ? null : GovernanceRecordDecoder::resolution($organisation, $row);
    }

    /**
     * GB-4 (PBDIGIT-425; D-443 Q-G5): a scan of this organisation's resolutions — no migration, no index (pilot scale).
     * It NARROWS to a superset; the application's reader decides part by part. GB4-1: a part matches when its package is
     * the string itself (`->>`, exact bytes under a deterministic collation, D-401) OR is a JSON number or boolean, whose
     * string form the reader compares exactly as C-1/C-2 read it — a number-typed package can never hide a conflict.
     * The `organisation_id` filter is the second isolation guard (after the routed connection and the schema). The
     * package id is a bound parameter, never interpolated.
     */
    public function findResolutionsAttestingPackage(TenantId $organisation, string $package): array
    {
        $rows = $this->db->select(<<<'SQL'
            SELECT r.* FROM gov_resolutions r
            WHERE r.organisation_id = ?
              AND EXISTS (
                SELECT 1 FROM jsonb_array_elements(r.parts) AS e(part)
                WHERE e.part->>'type' = 'attest-register-package'
                  AND (e.part->'content'->>'package' = ? OR jsonb_typeof(e.part->'content'->'package') IN ('number', 'boolean'))
              )
            ORDER BY r.decision_day, r.id
            SQL, [$organisation->value(), $package]);

        return array_values(array_map(static fn (object $row) => GovernanceRecordDecoder::resolution($organisation, $row), $rows));
    }

    public function findFoundingRegistrar(TenantId $organisation): ?FoundingRegistrar
    {
        $row = $this->db->selectOne('SELECT * FROM gov_founding_registrars WHERE organisation_id = ?', [$organisation->value()]);

        return $row === null ? null : GovernanceRecordDecoder::foundingRegistrar($organisation, $row);
    }

    public function recall(TenantId $organisation, IdempotencyKey $key): ?string
    {
        $row = $this->db->selectOne('SELECT fingerprint FROM gov_recordings WHERE organisation_id = ? AND idempotency_key = ?', [$organisation->value(), $key->value()]);

        return $row?->fingerprint;
    }

    /**
     * Amendment 1 (F-01, A2): ONE transaction for the decision and its commit. The organisation's DecisionLog head is
     * created if absent and locked (FOR UPDATE) FIRST, before `$work` reads anything; it is held until the end. Under
     * READ COMMITTED (set for this transaction only) each later statement sees everything committed before it, so the
     * decision reads the latest Governance state. Commits only if `$work` called commit() successfully; a refusal, a
     * violation or any exception rolls everything back.
     */
    public function decide(TenantId $organisation, \Closure $work): mixed
    {
        if ($this->deciding !== null) {
            throw new \LogicException('A Governance decision transaction is never nested.');
        }
        // F-R2: never inside a caller's open transaction (it would become a savepoint: a "recorded" the caller can still
        // roll back). Same convention as GovernanceDecisionLogCloser.
        if ($this->db->transactionLevel() > 0) {
            throw new \LogicException('A Governance decision transaction never runs inside an open transaction.');
        }
        $o = $organisation->value();
        $this->db->beginTransaction();
        try {
            $this->db->statement('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');
            $this->db->statement('INSERT INTO gov_decision_log_heads (organisation_id) VALUES (?) ON CONFLICT (organisation_id) DO NOTHING', [$o]);
            $this->db->selectOne('SELECT 1 FROM gov_decision_log_heads WHERE organisation_id = ? FOR UPDATE', [$o]);
            $this->deciding = $o;
            $this->committedInDecision = false;
            $result = $work();
            $committed = $this->committedInDecision;
        } catch (\Throwable $e) {
            $this->deciding = null;
            $this->db->rollBack();
            throw $e;
        }
        $this->deciding = null;
        if (!$committed) {
            $this->db->rollBack();

            return $result;
        }
        try {
            $this->db->commit();
        } catch (\Throwable $commitFailure) {
            $this->forgetFailedCommit();
            throw $commitFailure;   // the caller sees the real COMMIT failure; no retry here (a replay by key settles it)
        }

        return $result;
    }

    /**
     * PBDIGIT-399: Laravel's manual commit() lowers its transaction count only after PDO::commit() succeeds, so a failed
     * COMMIT would leave the count at 1 and the F-R2 guard would refuse every later decision on this connection. If the
     * server rejected the COMMIT it has already ended the transaction (rollBack() then makes no PDO call and the count
     * returns to 0). If the connection is lost, rollBack() throws; Laravel resets the count to 0 **only when it
     * recognises that error as a lost connection** (LostConnectionDetector), otherwise the count can stay at 1 until the
     * connection is purged at the end of the request or job attempt. The rollback's exception is swallowed here so that
     * it cannot hide the COMMIT failure. Nothing is assumed about whether a lost COMMIT reached the database.
     */
    private function forgetFailedCommit(): void
    {
        try {
            $this->db->rollBack();
        } catch (\Throwable) {
            // the connection is unusable; the COMMIT failure being rethrown is what matters
        }
    }

    public function commit(TenantId $organisation, IdempotencyKey $key, string $fingerprint, Changes $changes, ?string $recordingEvidence): void
    {
        if ($this->deciding !== null && $this->deciding !== $organisation->value()) {
            throw new \LogicException('A commit joins only the decision transaction of its own organisation.');
        }
        try {
            $this->write($organisation, $key, $fingerprint, $changes, $recordingEvidence);
        } catch (QueryException $e) {
            if (($e->errorInfo[0] ?? null) === '23505') {   // unique_violation, by SQLSTATE (not by message)
                throw new ConcurrentChange($this->constraintOf($e));
            }
            throw $e;
        }
        if ($this->deciding !== null) {
            $this->committedInDecision = true;
        }
        // the committed objects are now at their new version (a second commit of the same objects is a new command)
        foreach ([...$changes->organs, ...$changes->positions] as $aggregate) {
            if (isset($this->versions[$aggregate])) {
                $this->versions[$aggregate] = $this->versions[$aggregate] + 1;
            }
        }
    }

    private function write(TenantId $organisation, IdempotencyKey $key, string $fingerprint, Changes $changes, ?string $recordingEvidence): void
    {
        $this->written('before-writes');   // test seam: after the decision's reads, before any write (Amendment 1 race tests)
        $inDecision = $this->deciding !== null;
        $body = function () use ($organisation, $key, $fingerprint, $changes, $recordingEvidence, $inDecision): void {
            $o = $organisation->value();
            // Step 4 (D-216 (1)): the DecisionLog head FIRST (one lock order for every commit), then ONE clock reading t.
            // Inside decide() the head is already locked by this transaction: it is read, not locked again.
            if (!$inDecision) {
                $this->db->statement('INSERT INTO gov_decision_log_heads (organisation_id) VALUES (?) ON CONFLICT (organisation_id) DO NOTHING', [$o]);
            }
            $head = $this->db->selectOne('SELECT last_seq, clock_timestamp()::text AS t,
                    (closed_through IS NOT NULL AND clock_timestamp() <= closed_through) AS at_or_before_boundary,
                    (last_recorded_at IS NOT NULL AND clock_timestamp() < last_recorded_at) AS regressed
                FROM gov_decision_log_heads WHERE organisation_id = ?' . ($inDecision ? '' : ' FOR UPDATE'), [$o]);
            if ($head->at_or_before_boundary || $head->regressed) {
                throw new RecordingAtOrBeforeBoundaryRefused("A recording at or before governanceClosedThrough (or before the last recording) is refused for {$o}.");
            }
            $t = $head->t;
            foreach ($changes->organs as $organ) {
                $this->writeOrgan($o, $organ);
            }
            foreach ($changes->positions as $position) {
                $this->writePosition($o, $position);
            }
            foreach ($changes->resolutions as $resolution) {
                $this->writeResolution($o, $resolution);
            }
            if ($changes->foundingRegistrar !== null) {
                $r = $changes->foundingRegistrar;
                $this->db->insert('INSERT INTO gov_founding_registrars (organisation_id, office, holder, from_day, statutes_ref, naming_decision_ref) VALUES (?, ?, ?, ?, ?, ?)',
                    [$o, $r->office->value(), $r->holder->value(), $r->from->ordinal(), $r->statutesRef, $r->namingDecisionRef]);
            }
            $this->written('aggregates');

            $this->db->insert('INSERT INTO gov_recordings (organisation_id, idempotency_key, fingerprint, recording_evidence, recorded_at) VALUES (?, ?, ?, ?, ?::timestamptz)',
                [$o, $key->value(), $fingerprint, $recordingEvidence, $t]);
            $seq = (int) $head->last_seq + 1;
            $this->db->insert('INSERT INTO gov_decision_log (organisation_id, seq, idempotency_key, recorded_at) VALUES (?, ?, ?, ?::timestamptz)', [$o, $seq, $key->value(), $t]);
            $this->db->update('UPDATE gov_decision_log_heads SET last_seq = ?, last_recorded_at = ?::timestamptz WHERE organisation_id = ?', [$seq, $t, $o]);
            $this->written('recording');

            foreach ($changes->events as $event) {
                GovernanceEventOutbox::write($this->db, $organisation, $event);
            }
            $this->written('outbox');
        };
        $inDecision ? $body() : $this->db->transaction($body);
    }

    private function written(string $stage): void
    {
        if ($this->afterWrite !== null) {
            ($this->afterWrite)($stage);
        }
    }

    private function organFrom(TenantId $organisation, object $row): Organ
    {
        $attachments = $this->db->select('SELECT * FROM gov_organ_attachments WHERE organisation_id = ? AND organ_id = ? ORDER BY seq', [$organisation->value(), $row->id]);
        $organ = GovernanceRecordDecoder::organ($organisation, $row, $attachments);
        $this->versions[$organ] = (int) $row->version;

        return $organ;
    }

    private function positionFrom(TenantId $organisation, object $row): Position
    {
        $tenures = $this->db->select('SELECT * FROM gov_tenures WHERE organisation_id = ? AND position_id = ? ORDER BY seq', [$organisation->value(), $row->id]);
        $position = GovernanceRecordDecoder::position($organisation, $row, $tenures);
        $this->versions[$position] = (int) $row->version;

        return $position;
    }

    /** Compare-and-set for a loaded record; a plain INSERT for a new one (a duplicate id is then a unique violation). */
    private function claim(string $table, string $o, string $id, object $aggregate, string $set, array $values, string $insert, array $insertValues): void
    {
        if (!isset($this->versions[$aggregate])) {
            $this->db->insert($insert, $insertValues);

            return;
        }
        $updated = $this->db->update("UPDATE {$table} SET {$set}, version = version + 1 WHERE organisation_id = ? AND id = ? AND version = ?",
            [...$values, $o, $id, $this->versions[$aggregate]]);
        if ($updated !== 1) {
            throw new ConcurrentChange($table);
        }
    }

    private function constraintOf(QueryException $e): string
    {
        return preg_match('/constraint "([a-z0-9_]+)"/', $e->getMessage(), $m) === 1 ? $m[1] : 'a unique key';
    }

    private function writeOrgan(string $o, Organ $organ): void
    {
        $this->claim('gov_organs', $o, $organ->id()->value(), $organ, 'ended_on = ?', [$organ->endedOn()?->ordinal()],
            'INSERT INTO gov_organs (organisation_id, id, established_on, ended_on) VALUES (?, ?, ?, ?)',
            [$o, $organ->id()->value(), $organ->establishedOn()->ordinal(), $organ->endedOn()?->ordinal()]);
        foreach ($organ->storedAttachments() as $i => $a) {
            $this->db->statement('INSERT INTO gov_organ_attachments (organisation_id, organ_id, seq, unit_organisation, unit_id, from_day, until_day) VALUES (?, ?, ?, ?, ?, ?, ?)
                ON CONFLICT (organisation_id, organ_id, seq) DO UPDATE SET until_day = EXCLUDED.until_day',
                [$o, $organ->id()->value(), $i + 1, $a->unit->organisationId(), $a->unit->unitId(), $a->from->ordinal(), $a->until?->ordinal()]);
        }
    }

    private function writePosition(string $o, Position $position): void
    {
        $this->claim('gov_positions', $o, $position->id()->value(), $position, 'abolished_on = ?', [$position->abolishedOn()?->ordinal()],
            'INSERT INTO gov_positions (organisation_id, id, organ_id, kind, exclusive, created_on, abolished_on) VALUES (?, ?, ?, ?::jsonb, ?, ?, ?)',
            [$o, $position->id()->value(), $position->organ()->value(), json_encode(GovernanceRecordDecoder::encodeKind($position->kind()), JSON_THROW_ON_ERROR),
                $position->isExclusive(), $position->createdOn()->ordinal(), $position->abolishedOn()?->ordinal()]);
        foreach ($position->storedTenures() as $i => $t) {
            // D-358: the basis is written with the term and never changed afterwards (only ended_on is updated)
            $this->db->statement('INSERT INTO gov_tenures (organisation_id, position_id, seq, tenure_id, holder, from_day, until_day, ended_on,
                    basis_kind, basis_reference, basis_resolution_id, basis_part_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON CONFLICT (organisation_id, position_id, seq) DO UPDATE SET ended_on = EXCLUDED.ended_on',
                [$o, $position->id()->value(), $i + 1, $t->id->value(), $t->holder->value(), $t->from->ordinal(), $t->until?->ordinal(), $t->endedOn?->ordinal(),
                    $t->basis?->kind->value, $t->basis?->reference(), $t->basis?->resolutionId()?->value(), $t->basis?->partId()?->value()]);
        }
    }

    private function writeResolution(string $o, Resolution $r): void
    {
        $this->db->insert('INSERT INTO gov_resolutions (organisation_id, id, decider, sitting, decision_day, procedure_evidence, recorder, recording_authority, parts)
            VALUES (?, ?, ?, ?::jsonb, ?, ?::jsonb, ?, ?, ?::jsonb)', [
            $o, $r->id()->value(), $r->decider()->value(), json_encode(GovernanceRecordDecoder::encodeSitting($r->sitting()), JSON_THROW_ON_ERROR),
            $r->decisionDate()->ordinal(), json_encode($r->procedureEvidence(), JSON_THROW_ON_ERROR), $r->recorder()->value(), $r->recordingAuthority()->value(),
            json_encode(array_map(GovernanceRecordDecoder::encodePart(...), $r->parts()), JSON_THROW_ON_ERROR),
        ]);
    }
}
