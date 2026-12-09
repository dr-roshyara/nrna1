<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\AttestationAnswerUnexpected;
use App\Contexts\Organisation\Application\Import\Ports\AttestationReads;
use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreIntegrityFailure;
use App\Contexts\Organisation\Application\Published\OrganisationCalendarQuery;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\IsoDate;
use App\Contexts\Organisation\Domain\Import\PreCheckRefusal;
use App\Contexts\Organisation\Domain\Import\RunState;

/**
 * S-5 Step 4, slice 4.4 (PBDIGIT-433; plan Rev 2.3 §C "ExecuteAttestedImportHandler (Step 4 part)", §E, §F; D-482):
 * the THIN coordinator of Step 4. It decides nothing itself — the rules live in `ImportPreChecks` (4.2), the reads in
 * `AttestationReads` (4.1), the run history and lock in `ImportRunLifecycle` (Step 3, 4.3).
 *
 * Inside `underLock` (no lock → `run-in-progress`, nothing recorded; stale `running` runs are marked first):
 * 1. `ImportStore::find` (fingerprints recomputed): null → `package-unknown`, nothing recorded (G5); an integrity
 *    failure **from `find` only** → refused `package-integrity`, recorded.
 * 2. The stored reference date parsed (`IsoDate`): unparseable → refused `package-integrity`, recorded, before any read
 *    (unreachable through submission; fails closed).
 * 3. C-1 → stage 1; 4. GB-4 → stage 2; 5. `today` read ONCE → stage 3. Each input is read only after the earlier stage
 *    passed (S4P-6). **R42-5: stages 2 and 3 are given exactly the part the C-1 read returned.**
 * 6. A refusal → `ImportRunLifecycle::open(Refused, reason, the command's RunInputs)` inside `protect`.
 * 7. A pass → `pre-checks-passed(attested, today, stored)`.
 *
 * **S-5 Step 5, slice 5.4 (plan Rev 1.4.1 §C.1, §C.5; D-489 Q-A, S5G-2, S5G-3; D-504):** in the SAME lock body, a pass
 * opens ONE `running` run (`open(Running)`, through `protect`; G3 superseded for Step 5) and hands it to
 * `ImportRowExecutor` with the pass's stored package, the C-1 part (R42-5), the command's importer and the pass's single
 * `today` (S5G-2). `ImportLockLost` from `open` propagates and nothing executes. The result is `ImportExecutionResult`:
 * the Step 4 outcomes unchanged, or `executed(run, state, ended)`; plus `interrupted` and the verified `release`
 * (S5G-3: the call result only, never the run state). No counts (D-504 G-1).
 *
 * Reads run outside any transaction (Governance's boundary close refuses one); only the run writes are protected.
 * Every other failure PROPAGATES — store unavailable, `NotTheRoutedOrganisation`, Governance's own refusals,
 * `AttestationAnswerUnexpected`, an out-of-range day, `ImportLockLost`, a rejected run write, and whatever the executor
 * lets propagate — and `underLock` releases the lock. No automatic retry. Development and test only; no production
 * caller (D-455).
 */
final readonly class ExecuteAttestedImportHandler
{
    public function __construct(
        private ImportRunLifecycle $lifecycle,
        private ImportStore $store,
        private AttestationReads $reads,
        private OrganisationCalendarQuery $calendar,
        private ImportPreChecks $checks,
        private ImportRowExecutor $executor,
    ) {
    }

    public function handle(ExecuteAttestedImport $command): ImportExecutionResult
    {
        $locked = $this->lifecycle->underLock($command->organisation, $command->package,
            fn (ImportLease $lease): ImportExecutionResult => $this->preCheckThenExecute($lease, $command));
        if (!$locked->acquired) {
            return ImportExecutionResult::runInProgress();
        }

        return $locked->value->withLock($locked->interrupted, $locked->release);
    }

    /** §C.1: one closure — the pre-checks, then, after a pass only, `open(Running)` and the executor. */
    private function preCheckThenExecute(ImportLease $lease, ExecuteAttestedImport $command): ImportExecutionResult
    {
        $pre = $this->preCheck($lease, $command);
        if (!$pre->isPassed()) {
            return ImportExecutionResult::fromPreCheck($pre);
        }
        $stored = $pre->stored ?? throw new \LogicException('A pass carries the stored package (unreachable).');
        $attested = $pre->attested ?? throw new \LogicException('A pass carries the C-1 part (unreachable).');
        $today = $pre->today ?? throw new \LogicException('A pass carries today (unreachable).');

        $run = $this->lifecycle->open($lease, RunState::Running, null, $command->inputs);   // first write; protect re-proves the lock
        $ended = $this->executor->execute($lease, $run, $stored, $attested, $command->inputs->importer, $today);

        return ImportExecutionResult::executed($run, $ended['state'], $ended['ended']);
    }

    private function preCheck(ImportLease $lease, ExecuteAttestedImport $command): PreCheckResult
    {
        try {
            $stored = $this->store->find($command->organisation, $command->package);
        } catch (ImportStoreIntegrityFailure) {
            return $this->refuse($lease, $command, PreCheckRefusal::PackageIntegrity);
        }
        if ($stored === null) {
            return PreCheckResult::packageUnknown();
        }
        $referenceDate = IsoDate::parse($stored->package->referenceDate);
        if ($referenceDate === null) {
            return $this->refuse($lease, $command, PreCheckRefusal::PackageIntegrity);
        }

        $answer = $this->reads->part($command->organisation, $command->inputs->resolutionRef, $command->inputs->partRef);
        $refusal = $this->checks->citedPart($answer, $stored);
        if ($refusal !== null) {
            return $this->refuse($lease, $command, $refusal);
        }
        // R42-5: from here on, the part C-1 returned — never rebuilt, re-read or taken from the GB-4 list
        $cited = $answer->part ?? throw new AttestationAnswerUnexpected('C-1 passed without a part (unreachable).');

        $refusal = $this->checks->packageAttestations($this->reads->ofPackage($command->organisation, $command->package), $cited);
        if ($refusal !== null) {
            return $this->refuse($lease, $command, $refusal);
        }

        $today = $this->calendar->today($command->organisation);
        $refusal = $this->checks->dates($today, $referenceDate, $cited);
        if ($refusal !== null) {
            return $this->refuse($lease, $command, $refusal);
        }

        return PreCheckResult::passed($cited, CalendarDate::of((int) $today->year(), (int) $today->month(), (int) $today->day()), $stored);
    }

    private function refuse(ImportLease $lease, ExecuteAttestedImport $command, PreCheckRefusal $reason): PreCheckResult
    {
        return PreCheckResult::refused($reason, $this->lifecycle->open($lease, RunState::Refused, $reason->value, $command->inputs));
    }
}
