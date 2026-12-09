<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

use App\Contexts\Organisation\Application\Audience\Ports\CoverageSpan;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoverageItem;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoveragePort;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoverageRefusal;
use App\Contexts\Organisation\Application\People\PersonStoreUnavailable;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-445 K-4a.2 — K-4 `MembersOfScopeAsAt` in its interim ROOT form (plan Rev 2.2 §5 "The query"; D-354, D-536,
 * D-542; M-TDD-01 rev 4 :49, :147, :149, :205). The one authoritative audience: **the organisation's members on the
 * organisation-local date of τ, with their standing as Membership states it**. Membership owns standing (D-103);
 * Organisation reads it only through `MembershipCoveragePort` (C2, D-210). K-4 decides no right (K-7 is the consumer's).
 *
 * 1. Only the root unit (`RootUnitIdentity`); any other unit is refused before anything is read.
 * 2. d = the organisation-local date of τ (`OrganisationCalendarQuery::localDateAt`); its refusals are refusals here.
 * 3. The keys: every R Organisation's person records carry (`referencesCarried`; INV-K). The count of records without R
 *    is never computed at run time (Application may not log, A-2; the answer must not expose it).
 * 4. Membership is asked in chunks of ≤ MAX_REFS, **all at the same τ**, in no enclosing transaction; at least once,
 *    so the knowledge boundary and Membership's refusals apply to an organisation without references too. Any refused
 *    chunk refuses the whole answer: never a partial audience.
 * 5. A member is a person whose coverage, half-open [from, to), contains d: lapsed and suspended members are included,
 *    ended ones (also on the end day) and R without a membership are not. Their intervals are returned raw.
 * 6. closedThrough = the smallest of the chunks' boundaries (each ≥ τ).
 * 7. Everything else propagates unconverted (routing, the ledger's closing step, the database), like
 *    `OrganisationCalendarQuery` (I-6). Routed only: the legacy central table is never read.
 */
final class MembersOfScopeAsAt
{
    public function __construct(
        private readonly OrganisationCalendarQuery $calendar,
        private readonly PersonRecordRepository $people,
        private readonly MembershipCoveragePort $coverage,
    ) {
    }

    public function membersOf(TenantId $organisation, string $unitId, int $tauMicros): MembersOfScopeAnswer
    {
        if ($unitId !== RootUnitIdentity::rootUnitId($organisation)) {
            return MembersOfScopeAnswer::refused(MembersOfScopeRefusal::UnitNotSupported);
        }

        $date = $this->calendar->localDateAt($organisation, $tauMicros);
        if ($date->isRefused()) {
            return MembersOfScopeAnswer::refused(match ($date->refusal()) {
                CalendarRefusal::NotEstablished => MembersOfScopeRefusal::CalendarNotEstablished,
                CalendarRefusal::BeforeCalendar => MembersOfScopeRefusal::CalendarBeforeCalendar,
                CalendarRefusal::Unavailable => MembersOfScopeRefusal::CalendarUnavailable,
            });
        }
        $d = sprintf('%04d-%02d-%02d', $date->year(), $date->month(), $date->day());

        try {
            $refs = $this->people->referencesCarried($organisation);
        } catch (PersonStoreUnavailable) {
            return MembersOfScopeAnswer::refused(MembersOfScopeRefusal::PersonStoreUnavailable);
        }

        $tau = Instant::fromEpochMicros($tauMicros);
        $closedThrough = null;
        $members = [];
        foreach ($refs === [] ? [[]] : array_chunk($refs, MembershipCoveragePort::MAX_REFS) as $chunk) {
            $reading = $this->coverage->byPersonRefs($organisation, $chunk, $tau);
            if (!$reading->isComplete()) {
                return match ($reading->refusal()) {
                    MembershipCoverageRefusal::BoundaryNotClosed => MembersOfScopeAnswer::refused(MembersOfScopeRefusal::BoundaryNotClosed, $reading->closedThroughMicros()),
                    MembershipCoverageRefusal::SourceNotLedger => MembersOfScopeAnswer::refused(MembersOfScopeRefusal::SourceNotLedger),
                    MembershipCoverageRefusal::CrossOrganisation => MembersOfScopeAnswer::refused(MembersOfScopeRefusal::CrossOrganisation),
                };
            }
            $closedThrough = min($closedThrough ?? PHP_INT_MAX, (int) $reading->closedThroughMicros());
            foreach ($reading->items() as $item) {
                if (self::contains($item->coverage, $d)) {
                    $members[] = self::member($item);
                }
            }
        }

        return MembersOfScopeAnswer::complete($d, (int) $closedThrough, $members);
    }

    /** @param list<CoverageSpan> $spans  'YYYY-MM-DD' compares as a string */
    private static function contains(array $spans, string $d): bool
    {
        foreach ($spans as $span) {
            if ($span->from <= $d && ($span->to === null || $d < $span->to)) {
                return true;
            }
        }

        return false;
    }

    private static function member(MembershipCoverageItem $item): MemberOfScope
    {
        $raw = static fn (array $spans): array => array_map(static fn (CoverageSpan $s): ScopeInterval => new ScopeInterval($s->from, $s->to), $spans);

        return new MemberOfScope($item->personRef->value(), $raw($item->coverage), $raw($item->inForce), $raw($item->suspended));
    }
}
