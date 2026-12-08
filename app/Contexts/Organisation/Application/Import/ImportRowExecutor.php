<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\AttestedMembershipRecorder;
use App\Contexts\Organisation\Application\Import\Ports\FailureClassifier;
use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportLock;
use App\Contexts\Organisation\Application\Import\Ports\ImportLockLost;
use App\Contexts\Organisation\Application\Import\Ports\ImportRowStore;
use App\Contexts\Organisation\Application\Import\Ports\NumberHoldings;
use App\Contexts\Organisation\Application\Import\Ports\RecorderAnswer;
use App\Contexts\Organisation\Application\Import\Ports\RowResultRecord;
use App\Contexts\Organisation\Application\Import\Ports\StoredRowIntent;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Application\People\IssuePersonReference;
use App\Contexts\Organisation\Application\People\IssuePersonReferenceHandler;
use App\Contexts\Organisation\Application\People\PersonCommandOutcome;
use App\Contexts\Organisation\Application\People\PersonCommandResult;
use App\Contexts\Organisation\Application\People\RecordPerson;
use App\Contexts\Organisation\Application\People\RecordPersonHandler;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use App\Contexts\Organisation\Domain\Import\IsoDate;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RowWaitingReason;
use App\Contexts\Organisation\Domain\Import\RunFailureReason;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 5, slice 5.3 (PBDIGIT-433; plan Rev 1.4.1 §C.2, §C.7; parent §6.2; D-498; D-500): executes the Importable rows
 * of an attested package, under the run lock the handover (slice 5.4) holds. The ONE class that names S-3 and the
 * recorder port (S5G-6).
 *
 * 1. **Re-validate once per run:** the holdings are read once; a row of V that is no longer Importable and whose latest
 *    result is not final becomes final `changed-since-attestation`, **unless it has a kept intent (S5R-3)**. A final row
 *    is never re-judged; a row never becomes Importable here.
 * 2. **Per row, in V's order, a → b → c0 → c → d** (parent §6.2): S-3 records the person; Identity issues R through S-3
 *    if missing; the write-ahead intent is frozen (first writer wins; a kept intent governs, S5V-3); its stored S-4
 *    fingerprint is asserted before EVERY send; S-4 answers; the result is written.
 * 3. **The mapping tables** (`STEP_A`, `STEP_B`, `S4_DOMAIN`, `S4_APPLICATION`) name every string literally; anything
 *    not listed fails the run `unlisted-answer` (S5V-6; R52-4).
 * 4. **Release:** an S-4 refusal whose table row is a ROW result releases the intent together with that result, in one
 *    `protect` (S5R-7). **A run-failing S-4 refusal keeps the intent and writes no row result (D-498 (1)).** No exception
 *    ever releases an intent.
 * 5. **Exceptions:** an external call's transient error (the existing `FailureClassifier`) makes the row wait, and the lock
 *    is proven again before the next external call (S5R-6). Every own-store read or write failure fails the run
 *    `own-store-failure`, even a transient one. Anything else fails it `unexpected-exception`, including the executor's
 *    own code (F12-4). A lost lock propagates with no further transition. Failure recording follows §C.2 item 6:
 *    `ImportRunEndFailed` for a secondary failure, a new `ImportLockLost` (carrying the original) for a lost lock.
 * 6. **Every own-store write is inside `ImportLock::protect`; S-3, Identity and S-4 are never called inside it** (§D;
 *    R51-5). The run, the intents and the results always name the lease's package (R51-6).
 * Not reentrant per call: each `execute` keeps its failure bookkeeping in local closures, never in properties.
 */
final class ImportRowExecutor
{
    /** D-498 (2): S-4's fingerprint excludes the recorder fingerprint, so the provisional intent carries this placeholder. */
    public const PROVISIONAL_FINGERPRINT = 'record-attested:0000000000000000000000000000000000000000000000000000000000000000';

    /** S-3, step a (parent §6.2). `already-recorded` with no R → issue-reference; `recorded` with no R → integrity. */
    public const STEP_A = [
        'recorded' => 'continue',
        'recorded-reference-pending' => 'issue-reference',
        'already-recorded' => 'continue',
        'member-number-held-by-another-record' => 'final:changed-since-attestation',
        'invalid-input' => 'fail:integrity',
        'store-unavailable' => 'wait:person-store-unavailable',
    ];

    /** S-3 / Identity, step b (parent §6.2; `invalid-input` by S5R-13). */
    public const STEP_B = [
        'issued' => 'continue',
        'already-issued' => 'continue',
        'identity-unavailable' => 'wait:reference-pending',
        'store-unavailable' => 'wait:person-store-unavailable',
        'concurrent-change' => 'wait:person-concurrent-change',
        'no-such-record' => 'fail:integrity',
        'invalid-input' => 'fail:integrity',
    ];

    /** S-4, step c, domain refusals (parent §6.2). Appended is `final:recorded` and never released. */
    public const S4_DOMAIN = [
        'membership_already_recorded' => 'final:already-recorded',
        'membership_held_different_facts' => 'final:held',
        'open_ended_term_needs_determination' => 'fail:integrity',
        'effective_date_after_register_reference_date' => 'fail:integrity',
        'invalid_initial_term' => 'fail:integrity',
        'duplicate_fact_id' => 'fail:integrity',
        'admission_basis_missing' => 'fail:integrity',
        'effective_date_after_decision_date' => 'fail:integrity',
    ];

    /** S-4, step c, application refusals; `not_authorised` and `authority_undetermined` by the authority's own reason. */
    public const S4_APPLICATION = [
        'not_authorised' => [
            'part-not-yet-in-effect' => 'wait:authority-date',
            'before-decision' => 'wait:authority-date',
            'conflicting-attestations' => 'fail:conflicting-attestations',
            'no-such-attestation' => 'fail:attestation-contradicts-pre-check',
            'attestation-does-not-match' => 'fail:attestation-contradicts-pre-check',
            'competence-not-established' => 'fail:attestation-contradicts-pre-check',
        ],
        'authority_undetermined' => [
            'boundary-not-closed' => 'wait:authority-boundary',
            'basis-not-established' => 'final:refused-authority-basis-not-established',
            'competence-undetermined' => 'final:refused-authority-competence-undetermined',
        ],
        'concurrent_modification' => 'wait:membership-concurrent-modification',
        'record_time_unavailable' => 'wait:membership-record-time-unavailable',
        'idempotency_key_conflict' => 'fail:idempotency-key-conflict',
        'member_not_found' => 'fail:integrity',
        'valid_time_not_storable' => 'fail:integrity',
        'own_act_not_applicable' => 'fail:integrity',
        'declaration_not_found' => 'fail:integrity',
    ];

    public function __construct(
        private readonly ImportRowStore $rows,
        private readonly AttestedMembershipRecorder $recorder,
        private readonly RecordPersonHandler $recordPerson,
        private readonly IssuePersonReferenceHandler $issueReference,
        private readonly NumberHoldings $holdings,
        private readonly ImportLock $lock,
        private readonly ImportRunLifecycle $lifecycle,
        private readonly FailureClassifier $classifier,
    ) {
    }

    /**
     * The decision of a table for an answer: `continue`, `issue-reference`, `final:<RowResult>`, `wait:<RowWaitingReason>`
     * or `fail:<RunFailureReason>`; anything not listed → `fail:unlisted-answer`.
     *
     * @param array<string, string|array<string, string>> $table
     */
    public static function decision(array $table, string $answer, ?string $authority = null): string
    {
        $entry = $table[$answer] ?? null;
        if (is_array($entry)) {
            $entry = $authority === null ? null : ($entry[$authority] ?? null);
        }

        return is_string($entry) ? $entry : 'fail:' . RunFailureReason::UnlistedAnswer->value;
    }

    /**
     * The decision for an S-3 answer at step a (`$needsEntry`) or b, with the contract checks of evidence 31 §B reading 1
     * (D-501 (2), mutants M2/M10): `already-recorded` with no R → `issue-reference`; a person answer that continues or
     * issues with no E, or that continues with no R → `fail:integrity`.
     *
     * @param array<string, string> $table `STEP_A` or `STEP_B`
     */
    public static function personDecision(array $table, PersonCommandResult $result, bool $needsEntry): string
    {
        $decision = self::decision($table, $result->outcome->value);
        if ($decision === 'continue' && $result->outcome === PersonCommandOutcome::AlreadyRecorded && $result->personRef === null) {
            $decision = 'issue-reference';
        }
        if (in_array($decision, ['continue', 'issue-reference'], true) && $needsEntry && $result->entry === null) {
            return 'fail:' . RunFailureReason::Integrity->value;
        }
        if ($decision === 'continue' && $result->personRef === null) {
            return 'fail:' . RunFailureReason::Integrity->value;
        }

        return $decision;
    }

    /**
     * Executes the run `$run`, opened `running` under `$lease` by the handover, and ends it.
     *
     * @return array{state: RunState, ended: bool} the state the run was ended as; `ended` false on a lost compare-and-set
     * @throws ImportLockLost the lock was lost: no further transition was attempted
     * @throws ImportRunEndFailed the run failed and recording the failure failed too
     */
    public function execute(ImportLease $lease, string $run, StoredSubmission $stored, AttestedPart $cited, ActorId $importer, CalendarDate $today): array
    {
        $handled = null;
        $fail = function (RunFailureReason $reason, \Throwable $original) use ($lease, $run, &$handled): never {
            try {
                $this->lifecycle->end($lease, $run, RunState::Failed, $reason->value);
                $toThrow = $original;                                  // ended, or the compare-and-set was lost
            } catch (\Throwable $secondary) {
                $toThrow = $this->classifier->classify($secondary) === FailureClass::LockLost
                    ? new ImportLockLost("The run lock was lost while recording the failure ({$reason->value}): {$secondary->getMessage()}", 0, $original)
                    : new ImportRunEndFailed($original, $secondary);
            }
            $handled = $toThrow;
            throw $toThrow;
        };

        try {
            return $this->run($lease, $run, $stored, $cited, $importer, $today, $fail);
        } catch (ImportLockLost $e) {
            throw $e;
        } catch (\Throwable $e) {
            // R53-7 (D-515): a lost lock anywhere in the chain (as own(), external() and finish() classify) → no end
            if ($e === $handled || $this->classifier->classify($e) === FailureClass::LockLost) {
                throw $e;
            }
            $fail(RunFailureReason::UnexpectedException, $e);
        }
    }

    /** @return array{state: RunState, ended: bool} */
    private function run(ImportLease $lease, string $run, StoredSubmission $stored, AttestedPart $cited, ActorId $importer, CalendarDate $today, \Closure $fail): array
    {
        $o = $lease->organisation;
        $p = $lease->package;
        if ($stored->package->id !== $p || $stored->snapshot->packageId !== $p || $cited->package !== $p) {
            throw new \LogicException("The package, its snapshot and the cited part must all be the lease's package '{$p}' (R51-6).");
        }

        // 1. re-validate once per run
        $latest = $this->own(fn (): array => self::byRow($this->rows->latestResults($o, $p)), $fail);
        $kept = $this->own(fn (): array => self::keptByRow($this->rows->keptIntents($o, $p)), $fail);
        $holdings = $this->own(fn (): array => $this->holdings->of($o, $stored->package), $fail);
        $now = [];
        foreach (RegisterValidation::validate($stored->package, $holdings) as $outcome) {
            $now[$outcome->row] = $outcome;
        }
        $packageRows = [];
        foreach ($stored->package->rows() as $row) {
            $packageRows[$row->row] = $row;
        }
        $pending = [];
        foreach ($stored->snapshot->importableRows() as $row) {
            if (!isset($packageRows[$row])) {
                throw new \LogicException("The snapshot's row '{$row}' is not in the package.");
            }
            if (isset($latest[$row]) && $latest[$row]->isFinal()) {
                continue;                                              // never re-judged (F11-9)
            }
            if (!isset($kept[$row]) && !($now[$row] ?? null)?->kind->isImportable()) {
                $this->write($lease, fn (): int => $this->rows->appendResult($o, $p, $row, $run, RowResult::ChangedSinceAttestation,
                    self::storableReason($now[$row]?->reason), null, null), $fail);
                continue;
            }
            $pending[] = $row;
        }

        // 2. execute
        $needsProof = false;
        foreach ($pending as $row) {
            $stop = $this->executeRow($lease, $run, $packageRows[$row], $kept[$row] ?? null, $cited, $importer, $today, $needsProof, $fail);
            if ($stop !== null) {
                return $this->finish($lease, $run, RunState::Failed, $stop->value, $fail);
            }
        }

        // 3. end
        $final = $this->own(fn (): array => self::byRow($this->rows->latestResults($o, $p)), $fail);
        foreach ($stored->snapshot->importableRows() as $row) {
            if (!isset($final[$row]) || !$final[$row]->isFinal()) {
                return $this->finish($lease, $run, RunState::CompletedWithWaiting, null, $fail);
            }
        }

        return $this->finish($lease, $run, RunState::Completed, null, $fail);
    }

    /** One row, steps a → d. Returns null to continue with the next row, or the reason that fails the run. */
    private function executeRow(ImportLease $lease, string $run, PackageRow $row, ?StoredRowIntent $kept, AttestedPart $cited,
        ActorId $importer, CalendarDate $today, bool &$needsProof, \Closure $fail): ?RunFailureReason
    {
        $o = $lease->organisation;
        $p = $lease->package;
        $id = $row->row;
        $ids = ImportIdentifiers::for($o, $p, $id);

        // a — S-3 records the person (contacts only at creation, §6.5; a blank name is absent, Q-S5-5)
        $name = $row->name === null || trim($row->name) === '' ? null : $row->name;
        $a = $this->external(fn (): PersonCommandResult => $this->recordPerson->handle(
            new RecordPerson($o, $ids->personRecordingKey(), $name, $row->memberNumber, $row->contactEmail, $p, $id)), $lease, $needsProof, $fail);
        if ($a === null) {
            return $this->result($lease, $run, $id, RowWaitingReason::PersonStoreUnavailable, null, null, null, $fail);
        }
        $decision = self::personDecision(self::STEP_A, $a, true);
        if (!in_array($decision, ['continue', 'issue-reference'], true)) {
            return $this->tableResult($lease, $run, $id, $decision, $a->outcome->value, self::entry($a), null, $fail);
        }
        $entry = (string) self::entry($a);                             // personDecision guarantees E here
        $personRef = $decision === 'continue' ? $a->personRef : null;

        // b — Identity issues R through S-3
        if ($personRef === null) {
            $b = $this->external(fn (): PersonCommandResult => $this->issueReference->handle(new IssuePersonReference($o, $entry)),
                $lease, $needsProof, $fail);
            if ($b === null) {
                return $this->result($lease, $run, $id, RowWaitingReason::PersonStoreUnavailable, null, $entry, null, $fail);
            }
            $decision = self::personDecision(self::STEP_B, $b, false);
            if ($decision !== 'continue') {
                return $this->tableResult($lease, $run, $id, $decision, $b->outcome->value, $entry, null, $fail);
            }
            $personRef = (string) $b->personRef;                       // personDecision guarantees R here
        }

        // c0 — the write-ahead intent: the kept one governs (S5V-3); otherwise built HERE, outside the protected write,
        // so a refusal while building it is the executor's own code (F12-4; R53-1), then frozen — first writer wins
        if ($kept !== null) {
            $intent = $kept;
        } else {
            $fresh = $this->newIntent($o, $p, $ids, $row, (string) $personRef, $cited, $importer, $today);
            $intent = $this->write($lease, fn (): StoredRowIntent => $this->rows->freeze($o, $p, $id, $run, $fresh), $fail);
        }

        // c — the stored S-4 fingerprint is asserted before EVERY send; then exactly the stored intent is sent
        if ($this->recorder->fingerprintOf($o, $intent->intent) !== $intent->intent->recorderFingerprint) {
            return RunFailureReason::Integrity;
        }
        $answer = $this->external(fn (): RecorderAnswer => $this->recorder->record($o, $intent->intent), $lease, $needsProof, $fail);
        if ($answer === null) {
            return $this->result($lease, $run, $id, RowWaitingReason::MembershipUnavailable, null, $entry, $intent->intentId, $fail);
        }

        // d — the result
        if ($answer->isAppended()) {
            return $this->result($lease, $run, $id, RowResult::Recorded, null, $entry, $intent->intentId, $fail);
        }
        $decision = $answer->domainRefusal() !== null
            ? self::decision(self::S4_DOMAIN, $answer->domainRefusal())
            : self::decision(self::S4_APPLICATION, (string) $answer->applicationRefusal(), $answer->authorityReason());
        [$kind, $value] = explode(':', $decision, 2);
        if ($kind === 'fail') {
            return RunFailureReason::from($value);                     // D-498 (1): the intent is kept, no row result
        }
        $result = $kind === 'final' ? RowResult::from($value) : RowWaitingReason::from($value);
        $reason = $answer->authorityReason() ?? $answer->applicationRefusal() ?? $answer->domainRefusal();
        $released = $this->write($lease, fn (): bool => $this->rows->releaseWithResult($o, $p, $id, $run, $intent->intentId, $result, $reason, $entry), $fail);

        return $released ? null : RunFailureReason::Integrity;        // the intent was no longer kept
    }

    /** D-498 (2): the fingerprint is computed from a provisional intent, then frozen into the real one. */
    private function newIntent(TenantId $o, string $p, ImportIdentifiers $ids, PackageRow $row, string $personRef, AttestedPart $cited,
        ActorId $importer, CalendarDate $today): RowIntent
    {
        $start = IsoDate::parse($row->startDate) ?? throw new \LogicException("Row '{$row->row}' has no start date to record.");
        $until = $row->termEnd === null ? null
            : (IsoDate::parse($row->termEnd) ?? throw new \LogicException("Row '{$row->row}' has a term end that is not a calendar date."));
        $make = static fn (string $fingerprint): RowIntent => RowIntent::of($personRef, $ids->memberIdIfNew(), $ids->factId(), $start, $until,
            $today, $cited->resolutionRef, $cited->partRef, $cited->package, $cited->packageFingerprint, $cited->snapshot,
            $cited->snapshotFingerprint, $cited->referenceDate, $importer->value(), $ids->membershipIdempotencyKey(), $fingerprint);

        return $make($this->recorder->fingerprintOf($o, $make(self::PROVISIONAL_FINGERPRINT)));
    }

    /** A table decision that is a row result (final or waiting) or a run failure; S-3 results carry no intent. */
    private function tableResult(ImportLease $lease, string $run, string $row, string $decision, string $reason, ?string $entry,
        ?string $intentId, \Closure $fail): ?RunFailureReason
    {
        [$kind, $value] = explode(':', $decision, 2);

        return match ($kind) {
            'final' => $this->result($lease, $run, $row, RowResult::from($value), $reason, $entry, $intentId, $fail),
            'wait' => $this->result($lease, $run, $row, RowWaitingReason::from($value), $reason, $entry, $intentId, $fail),
            default => RunFailureReason::from($value),
        };
    }

    private function result(ImportLease $lease, string $run, string $row, RowResult|RowWaitingReason $result, ?string $reason,
        ?string $entry, ?string $intentId, \Closure $fail): null
    {
        $this->write($lease, fn (): int => $this->rows->appendResult($lease->organisation, $lease->package, $row, $run, $result, $reason,
            $entry, $intentId), $fail);

        return null;
    }

    /** R51-9: E is written only as a `PersonEntry` value; a malformed one refuses (an unexpected exception, F12-4). */
    private static function entry(PersonCommandResult $result): ?string
    {
        return $result->entry === null ? null : PersonEntry::fromString($result->entry)->value();
    }

    /**
     * An S-3, Identity or S-4 call: never inside `protect`. A transient error → null (the row waits) and the lock must be
     * proven again before the next external call; a lost lock propagates; anything else fails the run.
     *
     * @template T
     * @param \Closure(): T $call
     * @return T|null
     */
    private function external(\Closure $call, ImportLease $lease, bool &$needsProof, \Closure $fail): mixed
    {
        if ($needsProof) {
            $this->own(fn (): mixed => $this->lock->protect($lease, static fn (): mixed => null), $fail);
            $needsProof = false;
        }
        try {
            return $call();
        } catch (\Throwable $e) {
            $class = $this->classifier->classify($e);
            if ($class === FailureClass::LockLost) {
                throw $e;
            }
            if ($class === FailureClass::Transient) {
                $needsProof = true;

                return null;
            }
            $fail(RunFailureReason::UnexpectedException, $e);
        }
    }

    /**
     * An own-store read, or a protected write: any failure fails the run `own-store-failure` (S5R-6, F11-3), even a
     * transient one; a lost lock propagates.
     *
     * @template T
     * @param \Closure(): T $call
     * @return T
     */
    private function own(\Closure $call, \Closure $fail): mixed
    {
        try {
            return $call();
        } catch (\Throwable $e) {
            if ($this->classifier->classify($e) === FailureClass::LockLost) {
                throw $e;
            }
            $fail(RunFailureReason::OwnStoreFailure, $e);
        }
    }

    /**
     * @template T
     * @param \Closure(): T $write
     * @return T
     */
    private function write(ImportLease $lease, \Closure $write, \Closure $fail): mixed
    {
        return $this->own(fn (): mixed => $this->lock->protect($lease, $write), $fail);
    }

    /**
     * The run's end (§C.2 item 6): a lost lock propagates with no further transition; any other failure of the end itself
     * makes ONE `end(failed, own-store-failure)` attempt, after which the original propagates (or the lock-loss rule, or
     * `ImportRunEndFailed`); a lost compare-and-set is reported, never thrown.
     *
     * @return array{state: RunState, ended: bool}
     */
    private function finish(ImportLease $lease, string $run, RunState $to, ?string $reason, \Closure $fail): array
    {
        try {
            $ended = $this->lifecycle->end($lease, $run, $to, $reason);
        } catch (\Throwable $e) {
            if ($this->classifier->classify($e) === FailureClass::LockLost) {
                throw $e;
            }
            $fail(RunFailureReason::OwnStoreFailure, $e);
        }

        return ['state' => $to, 'ended' => $ended];
    }

    /**
     * @param list<RowResultRecord> $results
     * @return array<string, RowResultRecord>
     */
    private static function byRow(array $results): array
    {
        $out = [];
        foreach ($results as $r) {
            $out[$r->row] = $r;
        }

        return $out;
    }

    /**
     * @param list<StoredRowIntent> $intents
     * @return array<string, StoredRowIntent>
     */
    private static function keptByRow(array $intents): array
    {
        $out = [];
        foreach ($intents as $i) {
            $out[$i->row] = $i;
        }

        return $out;
    }

    /**
     * R5X-5 (D-525; plan Rev 2.1 §C.3 item 2, J-4 (a)): `RegisterValidation`'s reasons as the results store accepts them
     * (`^[a-z][a-z0-9_-]{0,63}$`, migration 500600). `:` becomes `-`, and each capital becomes `-` and its lower case:
     * `invalid-shape:startDate` → `invalid-shape-start-date`. A CHECK-safe reason passes unchanged. CHECK-safety is
     * guaranteed for the reasons the guard test pins, NOT for arbitrary strings (D-526 R82-5: e.g. `Foo` → `-foo`). The
     * mapping lives here, not in `RegisterValidation`, because the validation reason is part of fp(V)
     * (`ImportFingerprints`); so a report shows the snapshot's raw reason beside the stored mapped one (D-526 R82-1).
     */
    public static function storableReason(?string $reason): ?string
    {
        if ($reason === null) {
            return null;
        }

        return strtolower((string) preg_replace('/[A-Z]/', '-$0', str_replace(':', '-', $reason)));
    }
}
