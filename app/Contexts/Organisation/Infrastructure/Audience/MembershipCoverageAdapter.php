<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Audience;

use App\Contexts\Membership\Application\Organisational\CoverageKnownAt;
use App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageInterval;
use App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageKnownAtAnswer;
use App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageKnownAtItem;
use App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageKnownAtRefusal;
use App\Contexts\Membership\Domain\Organisational\Instant as MembershipInstant;
use App\Contexts\Membership\Domain\Organisational\PersonRef;
use App\Contexts\Organisation\Application\Audience\Ports\CoverageSpan;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoverageItem;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoveragePort;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoverageReading;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoverageRefusal;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-445 K-4a.1 (plan Rev 2.2 §5 "The adapter"; D-210, D-536 Q-3 and Q-A (b), D-539): Organisation's ONE way to
 * Membership — its published C2 `CoverageKnownAt`, in process, at the caller's τ. Exactly the seven published types of
 * Q-3 are used, and only here (allowlisted in MembershipLedgerIsolationTest; OrganisationAudienceAdapterTest bans any
 * Membership table name in this file).
 * - τ: both Instants are epoch microseconds, so the translation is the identity.
 * - C2's answer becomes Organisation's types: every interval raw, the three lists kept apart, one item per reference
 *   in the order asked. An answer that does not match the references asked fails closed (never a partial audience).
 * - C2's three refusals map one to one; BoundaryNotClosed keeps closedThrough.
 * - Everything C2 throws (routing, the closing step, the database, more than MAX_REFS keys) propagates unconverted.
 */
final class MembershipCoverageAdapter implements MembershipCoveragePort
{
    public function __construct(private readonly CoverageKnownAt $coverage)
    {
    }

    public function byPersonRefs(TenantId $organisation, array $refs, Instant $tau): MembershipCoverageReading
    {
        $refs = array_values($refs);
        $answer = $this->coverage->byPersonRefs(
            $organisation,
            array_map(static fn (IssuedPersonRef $ref): PersonRef => PersonRef::fromString($ref->value()), $refs),
            MembershipInstant::of($tau->epochMicros()),
        );

        return $answer->isComplete() ? self::complete($answer, $refs) : self::refused($answer);
    }

    /** @param list<IssuedPersonRef> $refs */
    private static function complete(CoverageKnownAtAnswer $answer, array $refs): MembershipCoverageReading
    {
        $items = $answer->items();
        if (count($items) !== count($refs)) {
            throw new \UnexpectedValueException('C2 answered a different number of references than were asked (fail closed).');
        }
        $mapped = [];
        foreach ($refs as $i => $ref) {
            $mapped[] = self::item($items[$i], $ref);
        }

        return MembershipCoverageReading::complete((int) $answer->closedThroughMicros(), $mapped);
    }

    private static function item(CoverageKnownAtItem $item, IssuedPersonRef $ref): MembershipCoverageItem
    {
        if ($item->personRef !== $ref->value()) {
            throw new \UnexpectedValueException('C2 answered for another reference than the one asked, at the same position (fail closed).');
        }

        return new MembershipCoverageItem($ref, self::spans($item->coverage), self::spans($item->inForce), self::spans($item->suspended));
    }

    /** @param list<CoverageInterval> $intervals @return list<CoverageSpan> */
    private static function spans(array $intervals): array
    {
        return array_map(static fn (CoverageInterval $i): CoverageSpan => new CoverageSpan($i->from, $i->to), $intervals);
    }

    private static function refused(CoverageKnownAtAnswer $answer): MembershipCoverageReading
    {
        return match ($answer->refusal()) {
            CoverageKnownAtRefusal::BoundaryNotClosed => MembershipCoverageReading::refused(MembershipCoverageRefusal::BoundaryNotClosed, $answer->closedThroughMicros()),
            CoverageKnownAtRefusal::SourceNotLedger => MembershipCoverageReading::refused(MembershipCoverageRefusal::SourceNotLedger),
            CoverageKnownAtRefusal::CrossOrganisation => MembershipCoverageReading::refused(MembershipCoverageRefusal::CrossOrganisation),
        };
    }
}
