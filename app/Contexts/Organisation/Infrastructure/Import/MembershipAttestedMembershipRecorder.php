<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Membership\Application\Organisational\CommandOutcome;
use App\Contexts\Membership\Application\Organisational\RecordAttestedMembership;
use App\Contexts\Membership\Application\Organisational\RecordAttestedMembershipHandler;
use App\Contexts\Membership\Domain\Organisational\AttestedCitation;
use App\Contexts\Organisation\Application\Import\Ports\AttestedMembershipRecorder;
use App\Contexts\Organisation\Application\Import\Ports\RecorderAnswer;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\IsoDate;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Contracts\Container\Container;

/**
 * S-5 Step 5, slice 5.2 (PBDIGIT-433; plan Rev 1.4.1 §C.4; D-494): the anti-corruption adapter from Organisation's
 * recorder port to Membership's S-4 (`RecordAttestedMembership`), over Membership's PUBLISHED language only (S5G-1:
 * the command, its handler, `CommandOutcome`, `ApplicationRefusal`, `AttestedCitation`; `RefusalReason` read only as
 * `->value`) plus Governance's published `GovernanceDays`.
 * - **Days:** an Organisation `CalendarDate` becomes a Membership day (days since 1970-01-01) as
 *   `GovernanceDays::dayOf(date) − GovernanceDays::dayOf(1970, 1, 1)` (parent §6.4, D-412): the one conversion, never
 *   other arithmetic. The register reference date (ISO) is parsed by `IsoDate` first.
 * - **The fingerprint is S-4's own** `RecordAttestedMembership::fingerprint()` of the command built for the organisation
 *   (D-494 (1)); the adapter never reads the routed organisation implicitly.
 * - **The handler is resolved from the container at each call**, so S-4 runs on the routed organisation's ledger with
 *   its production wiring (C-2 by Governance's real check, D-439). The call is never wrapped in a transaction and
 *   nothing is caught: `NotTheRoutedOrganisation`, Governance's open-transaction refusal, a malformed value's
 *   `InvalidArgumentException` and every database failure propagate unchanged for the executor to classify.
 * - **Translation:** appended, a domain refusal or an application refusal (with the authority's reason unchanged).
 *   It decides nothing; the mapping tables are the executor's (slice 5.3).
 */
final class MembershipAttestedMembershipRecorder implements AttestedMembershipRecorder
{
    public function __construct(private readonly Container $container)
    {
    }

    public function fingerprintOf(TenantId $organisation, RowIntent $intent): string
    {
        return $this->command($organisation, $intent)->fingerprint();
    }

    public function record(TenantId $organisation, RowIntent $intent): RecorderAnswer
    {
        $command = $this->command($organisation, $intent);

        return self::answerFrom($this->container->make(RecordAttestedMembershipHandler::class)->handle($command));
    }

    /** S-4's command for the intent, byte for byte, with Membership days. */
    public function command(TenantId $organisation, RowIntent $intent): RecordAttestedMembership
    {
        $referenceDate = IsoDate::parse($intent->referenceDate)
            ?? throw new \InvalidArgumentException('An import intent carries the register reference date as an ISO calendar day.');

        return new RecordAttestedMembership(
            $organisation->value(),
            $intent->personRef,
            $intent->memberIdIfNew,
            $intent->factId,
            self::membershipDay($intent->effectiveAt),
            self::membershipDay($intent->recordingDate),
            $intent->initialTermUntil === null ? null : self::membershipDay($intent->initialTermUntil),
            $intent->initialTermUnlimited(),
            AttestedCitation::of($intent->resolutionRef, $intent->partRef, $intent->package, $intent->packageFingerprint,
                $intent->snapshot, $intent->snapshotFingerprint, self::membershipDay($referenceDate)),
            $intent->importer,
            $intent->note(),
            $intent->idempotencyKey,
        );
    }

    /** S-4's outcome in Organisation's language; strings carried unchanged. */
    public static function answerFrom(CommandOutcome $outcome): RecorderAnswer
    {
        if ($outcome->isAppended()) {
            return RecorderAnswer::appended();
        }
        $domain = $outcome->domainRefusal();
        if ($domain !== null) {
            return RecorderAnswer::refusedByDomain($domain->value);
        }
        $application = $outcome->applicationRefusal()
            ?? throw new \LogicException('S-4 answered neither appended nor refused (fail closed).');

        return RecorderAnswer::refused($application->value, $outcome->authorityReason());
    }

    private static function membershipDay(CalendarDate $date): int
    {
        return GovernanceDays::dayOf($date->year(), $date->month(), $date->day()) - GovernanceDays::dayOf(1970, 1, 1);
    }
}
