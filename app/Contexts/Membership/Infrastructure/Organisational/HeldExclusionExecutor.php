<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Application\Organisational\IdempotencyKey;
use App\Contexts\Membership\Application\Organisational\Ports\AppendOutcome;
use App\Contexts\Membership\Application\Organisational\Ports\OrganisationCalendar;
use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedPartAuthority;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcome;
use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Membership\Domain\Organisational\PeriodId;
use App\Contexts\Membership\Domain\Organisational\Provenance;
use App\Contexts\Membership\Domain\Organisational\RefusalReason;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;

/**
 * The D-209 closing step (a) for held Governance exclusions (PBDIGIT-354 S2-6b-2; D-246, D-270; R-2 … R-6). Runs in
 * LedgerClockCloser's transaction on $db, which already holds the organisation's clock row, AFTER due scheduled
 * resignations (ClosingStepExecutions; D-240), BEFORE closedThrough = $t is written:
 *
 * 1. the organisation-local date of the close's own reading (D-239);
 * 2. this organisation's held parts with effective date ≤ that date and no final outcome;
 * 3. for each: the Member decides the End through D-205's second exception (`decideHeldExclusionEnd`):
 *    effective = the held date, the organ's provenance and adoption instant kept, never before the date;
 *    - a business refusal (the period already ended, R-3) → final `inapplicable(<reason>)`;
 *    - accepted → in a SAVEPOINT: CLAIM the final `applied` outcome first, then append with recordedAt = $t and the
 *      part's own command key. The claim is the compare-and-swap with a cancelling annulment (D-259, D-272): if the
 *      cancellation is committed, the claim records nothing and the part is skipped; if it is in flight, PostgreSQL
 *      waits for it. A domain refusal at record time (D-240) undoes the savepoint and records `inapplicable`.
 * 4. anything else THROWS: the close rolls back as a whole (fact, claim, closedThrough) and is retried (MI-10, LC-4).
 *
 * Fact id, command key and fingerprint derive from the part, so a re-run after a rollback writes the same End.
 * Production binding: none yet, as ScheduledResignationExecutor: it needs the Organisation calendar (D-239, R-7).
 */
final class HeldExclusionExecutor implements DueScheduledResignations
{
    public function __construct(private readonly OrganisationCalendar $calendar)
    {
    }

    public function executeDue(Connection $db, TenantId $organisation, Instant $t): void
    {
        $today = $this->calendar->localDateAt($organisation, $t);
        $receipts = new PostgresPushReceiptStore($db);
        $members = new PostgresMemberRepository($db, new PostgresLedgerClockReader());   // the reader is never used here: the close's $t is

        foreach ((new PostgresHeldPartStore($db))->due($organisation, $today) as $held) {
            $part = $held->part;
            $memberId = MemberId::fromString($held->memberId);
            $member = $members->load($organisation, $memberId)
                ?? throw new \RuntimeException("Held part {$part->partId}: its member {$held->memberId} is missing.");
            $decision = $member->decideHeldExclusionEnd(FactId::fromString($part->factId()), PeriodId::fromString((string) $part->periodRef),
                $part->decisionDate, $part->effectiveDate, $today, Provenance::decision($part->organRef, PushedPartAuthority::evidenceOf($part)), $part->adoptedAt);

            if (!$decision->isAccepted()) {
                $receipts->claimFinal($organisation, self::receipt($part, PushOutcome::inapplicable(self::reason($decision->refusal()))));
                continue;
            }

            $refusal = null;
            try {
                $db->transaction(static function () use ($receipts, $members, $organisation, $memberId, $part, $held, $decision, $t): void {
                    if (!$receipts->claimFinal($organisation, self::receipt($part, PushOutcome::applied($held->memberId, [$part->factId()])))) {
                        return;   // a cancelling annulment holds the part's one final outcome: nothing is appended
                    }
                    $appended = $members->appendWithinClose($organisation, $memberId, $decision, IdempotencyKey::fromString($part->idempotencyKey()), $part->contentFingerprint, $t);
                    if ($appended->outcome() === AppendOutcome::RefusedByDomain) {
                        throw new HeldExecutionRefused($appended->refusal() ?? throw new \LogicException('A domain refusal names its reason.'));
                    }
                    if ($appended->outcome() !== AppendOutcome::Appended) {
                        throw new \RuntimeException("Held part {$part->partId}: its End was not recorded ({$appended->outcome()->value}).");
                    }
                });
            } catch (HeldExecutionRefused $e) {
                $refusal = $e->reason;   // the savepoint is undone: no claim, no fact
            }
            if ($refusal !== null) {
                $receipts->claimFinal($organisation, self::receipt($part, PushOutcome::inapplicable(self::reason($refusal))));
            }
        }
    }

    private static function receipt(PushedPart $part, PushOutcome $outcome): PushReceipt
    {
        return new PushReceipt($part->partId, $part->contentFingerprint, $part->kind, $outcome);
    }

    /** The same names as an immediate exclusion's refusals (ApplyPushedPart), plus R-3's `no-open-period`. */
    private static function reason(?RefusalReason $reason): string
    {
        return match ($reason) {
            RefusalReason::PeriodAlreadyEnded, RefusalReason::PeriodNotFound => 'no-open-period',
            RefusalReason::ScheduledResignationTakesEffectFirst, RefusalReason::SupersededScheduledResignationTakesEffectFirst => 'pending-scheduled-resignation',
            null => throw new \LogicException('A refusal names its reason.'),
            default => 'refused:' . $reason->value,
        };
    }
}
