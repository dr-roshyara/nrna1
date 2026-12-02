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
 * 7. A pass → `pre-checks-passed(attested, today)`; NO run is opened (G3).
 * Reads run outside any transaction (Governance's boundary close refuses one); only the refused-run write is protected.
 * Every other failure PROPAGATES — store unavailable, `NotTheRoutedOrganisation`, Governance's own refusals,
 * `AttestationAnswerUnexpected`, an out-of-range day, `ImportLockLost`, a rejected run write — nothing more is recorded
 * and `underLock` releases the lock. No automatic retry. Development and test only; no production caller (D-455).
 */
final readonly class ExecuteAttestedImportHandler
{
    public function __construct(
        private ImportRunLifecycle $lifecycle,
        private ImportStore $store,
        private AttestationReads $reads,
        private OrganisationCalendarQuery $calendar,
        private ImportPreChecks $checks,
    ) {
    }

    public function handle(ExecuteAttestedImport $command): PreCheckResult
    {
        $locked = $this->lifecycle->underLock($command->organisation, $command->package,
            fn (ImportLease $lease): PreCheckResult => $this->preCheck($lease, $command));
        if (!$locked->acquired) {
            return PreCheckResult::runInProgress();
        }

        return $locked->value->withInterrupted($locked->interrupted);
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

        return PreCheckResult::passed($cited, CalendarDate::of((int) $today->year(), (int) $today->month(), (int) $today->day()));
    }

    private function refuse(ImportLease $lease, ExecuteAttestedImport $command, PreCheckRefusal $reason): PreCheckResult
    {
        return PreCheckResult::refused($reason, $this->lifecycle->open($lease, RunState::Refused, $reason->value, $command->inputs));
    }
}
