<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Audience\Published;

use App\Contexts\Organisation\Application\Audience\Ports\CoverageSpan;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoverageItem;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoveragePort;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoverageReading;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoverageRefusal;
use App\Contexts\Organisation\Application\Published\MembersOfScopeAnswer;
use App\Contexts\Organisation\Application\Published\MembersOfScopeAsAt;
use App\Contexts\Organisation\Application\Published\MembersOfScopeRefusal;
use App\Contexts\Organisation\Application\Published\OrganisationCalendarQuery;
use App\Contexts\Organisation\Application\Published\RootUnitIdentity;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\FixedOffsetZoneRules;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\IncrementingClock;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryEstablishedExistenceRepository;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryOrganisationTimeZoneRepository;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\InMemoryPersonRecordRepository;

/**
 * PBDIGIT-445 K-4a.2 (plan Rev 2.2 §5 "The query", §7; D-536, D-542): K-4a's interim ROOT audience. It extends the S4
 * succession contract (`MembersOfScopeAsAtContract`) and adds what is K-4a's own: only the root unit; the calendar's
 * refusals; the keys from Organisation's person records (`referencesCarried`); chunks of ≤ MAX_REFS at ONE τ; the
 * smallest closedThrough; any refused chunk refuses the whole; everything else propagates. Synthetic data only.
 */
final class MembersOfScopeAsAtTest extends MembersOfScopeAsAtContract
{
    private TenantId $org;
    private InMemoryOrganisationTimeZoneRepository $zones;
    private InMemoryPersonRecordRepository $people;
    private FakeMembershipCoverage $coverage;
    private int $entries = 0;

    protected function setUp(): void
    {
        $this->org = F::orgA();
        $this->zones = new InMemoryOrganisationTimeZoneRepository();
        $this->zones->seed(OrganisationTimeZone::establish($this->org, ZoneId::fromString('Test/Plus02'), F::registrar(), F::at('2025-01-10T12:00:00Z')));
        $this->people = new InMemoryPersonRecordRepository();
        $this->coverage = new FakeMembershipCoverage(self::CLOSED_THROUGH);
    }

    private function query(): MembersOfScopeAsAt
    {
        return new MembersOfScopeAsAt(
            new OrganisationCalendarQuery($this->zones, new InMemoryEstablishedExistenceRepository(), new FixedOffsetZoneRules(), new IncrementingClock(0)),
            $this->people,
            $this->coverage,
        );
    }

    private function person(?string $ref): void
    {
        $n = ++$this->entries;
        $this->people->save(PersonRecord::reconstitute($this->org, PersonEntry::fromString("person:p$n"), RecordingKey::fromString("key-$n"),
            null, null, null, null, null, $ref === null ? null : IssuedPersonRef::fromString($ref)), null);
    }

    private function root(int $tau = self::TAU): MembersOfScopeAnswer
    {
        return $this->query()->membersOf($this->org, RootUnitIdentity::rootUnitId($this->org), $tau);
    }

    // ---- the contract's arrangements -------------------------------------------------------------------------------

    protected function rootAnswering(array $people): \Closure
    {
        foreach ($people as $ref => $lists) {
            $this->person($ref);
            if ($lists !== null) {
                $this->coverage->states[$ref] = $lists;
            }
        }

        return fn (): MembersOfScopeAnswer => $this->root();
    }

    protected function rootRefusing(MembersOfScopeRefusal $reason): \Closure
    {
        $this->person(str_repeat('a', 32));
        match ($reason) {
            MembersOfScopeRefusal::CalendarNotEstablished => $this->zones = new InMemoryOrganisationTimeZoneRepository(),
            MembersOfScopeRefusal::CalendarBeforeCalendar => null,   // τ below the zone's effective instant: see below
            MembersOfScopeRefusal::CalendarUnavailable => $this->zones->unavailableOnFind = true,
            MembersOfScopeRefusal::BoundaryNotClosed => $this->coverage->refuse[0] = [MembershipCoverageRefusal::BoundaryNotClosed, 900],
            MembersOfScopeRefusal::SourceNotLedger => $this->coverage->refuse[0] = [MembershipCoverageRefusal::SourceNotLedger, null],
            MembersOfScopeRefusal::CrossOrganisation => $this->coverage->refuse[0] = [MembershipCoverageRefusal::CrossOrganisation, null],
            MembersOfScopeRefusal::PersonStoreUnavailable => $this->people->unavailable = true,
            MembersOfScopeRefusal::UnitNotSupported => throw new \LogicException('not part of the contract'),
        };

        return $reason === MembersOfScopeRefusal::CalendarBeforeCalendar
            ? fn (): MembersOfScopeAnswer => $this->root(F::micros('2025-01-01T00:00:00Z'))
            : fn (): MembersOfScopeAnswer => $this->root();
    }

    // ---- K-4a's own ------------------------------------------------------------------------------------------------

    public function test_k4a2_a_unit_other_than_the_root_is_refused_without_reading_anything(): void
    {
        $this->person(str_repeat('a', 32));
        $this->people->unavailable = true;   // would refuse otherwise: proves nothing is read

        $answer = $this->query()->membersOf($this->org, 'unit:not-the-root', self::TAU);

        $this->assertSame(MembersOfScopeRefusal::UnitNotSupported, $answer->refusal());
        $this->assertSame([], $this->coverage->calls, 'Membership is not asked');
    }

    /** K-4a's own (moved out of the S4 contract in K-4a.2b, K42R-1): the keys come from Organisation's person records. */
    public function test_k4a2_an_unavailable_person_store_is_refused_never_an_empty_audience(): void
    {
        $answer = ($this->rootRefusing(MembersOfScopeRefusal::PersonStoreUnavailable))();

        $this->assertSame(MembersOfScopeRefusal::PersonStoreUnavailable, $answer->refusal());
        $this->assertSame([], $this->coverage->calls, 'Membership is not asked without the keys');
        $this->expectException(\LogicException::class);
        $answer->members();
    }

    /** K42R-8: only PersonStoreUnavailable becomes a refusal; anything else the person store throws propagates. */
    public function test_k4a2_any_other_person_store_failure_propagates(): void
    {
        $failure = new \RuntimeException('the person store failed otherwise');
        $query = new MembersOfScopeAsAt(
            new OrganisationCalendarQuery($this->zones, new InMemoryEstablishedExistenceRepository(), new FixedOffsetZoneRules(), new IncrementingClock(0)),
            new ThrowingPersonRecords($failure),
            $this->coverage,
        );

        try {
            $query->membersOf($this->org, RootUnitIdentity::rootUnitId($this->org), self::TAU);
            $this->fail('a failure became an answer');
        } catch (\RuntimeException $e) {
            $this->assertSame($failure, $e);
        }
    }

    public function test_k4a2_the_refusals_have_the_plans_closed_vocabulary(): void
    {
        $this->assertSame(['unit-not-supported', 'calendar-not-established', 'calendar-before-calendar', 'calendar-unavailable',
            'boundary-not-closed', 'source-not-ledger', 'cross-organisation', 'person-store-unavailable'],
            array_map(static fn (MembersOfScopeRefusal $r): string => $r->value, MembersOfScopeRefusal::cases()));
    }

    public function test_k4a2_a_calendar_refusal_never_asks_membership(): void
    {
        $this->person(str_repeat('a', 32));
        $this->zones->unavailableOnFind = true;

        $this->assertSame(MembersOfScopeRefusal::CalendarUnavailable, $this->root()->refusal());
        $this->assertSame([], $this->coverage->calls);
    }

    public function test_k4a2_the_local_date_is_the_organisations_not_utcs(): void
    {
        $this->person(str_repeat('a', 32));
        $this->coverage->states[str_repeat('a', 32)] = ['coverage' => [['2025-12-02', null]], 'inForce' => [], 'suspended' => []];

        // 2025-12-01T23:30Z is already 2025-12-02 at UTC+2 (Test/Plus02), so a coverage starting on the 2nd contains d
        $answer = $this->root(F::micros('2025-12-01T23:30:00Z'));

        $this->assertSame('2025-12-02', $answer->localDate());
        $this->assertCount(1, $answer->members());
    }

    public function test_k4a2_keys_are_every_r_carried_ascending_and_asked_at_one_tau(): void
    {
        foreach (['c', 'a', 'b'] as $c) {
            $this->person(str_repeat($c, 32));
        }
        $this->person(null);   // a record without R is not a key

        $this->root();

        $this->assertSame([[[str_repeat('a', 32), str_repeat('b', 32), str_repeat('c', 32)], self::TAU]], $this->coverage->calls,
            'one call; every R, ascending (the in-memory double orders as PostgreSQL does: K41R-7); the τ asked');
    }

    public function test_k4a2_more_than_one_chunk_pages_at_the_same_tau_and_keeps_the_smallest_boundary(): void
    {
        $refs = array_map(static fn (int $i): string => sprintf('%032x', $i), range(1, 2_500));
        foreach ($refs as $ref) {
            $this->person($ref);
            $this->coverage->states[$ref] = ['coverage' => [['2020-01-01', null]], 'inForce' => [], 'suspended' => []];
        }
        $this->coverage->closedThroughByCall = [self::TAU + 30, self::TAU + 10, self::TAU + 20];

        $answer = $this->root();

        $this->assertSame([1_000, 1_000, 500], array_map(static fn (array $c): int => count($c[0]), $this->coverage->calls), 'chunks of MAX_REFS');
        $this->assertSame([self::TAU, self::TAU, self::TAU], array_map(static fn (array $c): int => $c[1], $this->coverage->calls), 'one τ for every chunk');
        $this->assertCount(2_500, $answer->members());
        $this->assertSame(self::TAU + 10, $answer->closedThroughMicros(), 'the smallest closedThrough of the chunks');
    }

    public function test_k4a2_a_refused_later_chunk_refuses_the_whole_answer(): void
    {
        foreach (range(1, 1_001) as $i) {
            $this->person(sprintf('%032x', $i));
        }
        $this->coverage->refuse[1] = [MembershipCoverageRefusal::BoundaryNotClosed, self::TAU - 5];

        $answer = $this->root();

        $this->assertSame(MembersOfScopeRefusal::BoundaryNotClosed, $answer->refusal(), 'never a partial audience');
        $this->assertSame(self::TAU - 5, $answer->closedThroughMicros(), 'the boundary refusal carries its closedThrough');
    }

    public function test_k4a2_an_organisation_without_references_still_asks_membership_once(): void
    {
        $answer = $this->root();

        $this->assertSame([[[], self::TAU]], $this->coverage->calls, 'so the knowledge boundary and Membership\'s refusals still apply');
        $this->assertSame(self::CLOSED_THROUGH, $answer->closedThroughMicros());
    }

    public function test_k4a2_membership_refusals_map_one_to_one_and_only_the_boundary_carries_closed_through(): void
    {
        foreach ([[MembershipCoverageRefusal::SourceNotLedger, MembersOfScopeRefusal::SourceNotLedger],
                  [MembershipCoverageRefusal::CrossOrganisation, MembersOfScopeRefusal::CrossOrganisation]] as [$port, $published]) {
            $this->coverage = new FakeMembershipCoverage(self::CLOSED_THROUGH);
            $this->coverage->refuse[0] = [$port, null];
            $answer = $this->root();
            $this->assertSame([$published, null], [$answer->refusal(), $answer->closedThroughMicros()]);
        }
    }

    public function test_k4a2_a_routing_failure_propagates_and_is_never_a_refusal(): void
    {
        $this->coverage->throw = new NotTheRoutedOrganisation('routed elsewhere');

        $this->expectException(NotTheRoutedOrganisation::class);
        $this->root();
    }

    public function test_k4a2_a_failure_inside_membership_propagates_unconverted(): void
    {
        $failure = new \RuntimeException('the ledger cannot be closed');
        $this->coverage->throw = $failure;

        try {
            $this->root();
            $this->fail('a failure became an answer');
        } catch (\RuntimeException $e) {
            $this->assertSame($failure, $e);
        }
    }
}

/** K-4a.2b test double (K42R-8): a person store whose listing fails with something other than PersonStoreUnavailable. */
final class ThrowingPersonRecords implements \App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository
{
    public function __construct(private readonly \Throwable $failure)
    {
    }

    public function referencesCarried(TenantId $organisation): array
    {
        throw $this->failure;
    }

    public function find(TenantId $o, PersonEntry $e): ?\App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord { throw new \LogicException('not used'); }
    public function findByRecordingKey(TenantId $o, RecordingKey $k): ?\App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord { throw new \LogicException('not used'); }
    public function findByImportOrigin(TenantId $o, \App\Contexts\Organisation\Domain\People\ImportOrigin $i): ?\App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord { throw new \LogicException('not used'); }
    public function findByMemberNumber(TenantId $o, \App\Contexts\Organisation\Domain\People\MemberNumber $n): ?\App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord { throw new \LogicException('not used'); }
    public function findByReference(TenantId $o, IssuedPersonRef $r): ?PersonRecord { throw new \LogicException('not used'); }
    public function save(PersonRecord $record, ?int $expectedVersion): void { throw new \LogicException('not used'); }
}

/** K-4a.2 test double: Organisation's coverage port, answering from scripted states; records every call (refs, τ). */
final class FakeMembershipCoverage implements MembershipCoveragePort
{
    /** @var array<string, array{coverage: list<array{string, ?string}>, inForce: list<array{string, ?string}>, suspended: list<array{string, ?string}>}> */
    public array $states = [];
    /** @var array<int, array{MembershipCoverageRefusal, ?int}> call index => refusal */
    public array $refuse = [];
    /** @var list<int> */
    public array $closedThroughByCall = [];
    public ?\Throwable $throw = null;
    /** @var list<array{list<string>, int}> */
    public array $calls = [];

    public function __construct(private readonly int $closedThrough)
    {
    }

    public function byPersonRefs(TenantId $organisation, array $refs, Instant $tau): MembershipCoverageReading
    {
        if ($this->throw !== null) {
            throw $this->throw;
        }
        if (count($refs) > self::MAX_REFS) {
            throw new \InvalidArgumentException('more than MAX_REFS');
        }
        $i = count($this->calls);
        $this->calls[] = [array_map(static fn (IssuedPersonRef $r): string => $r->value(), $refs), $tau->epochMicros()];
        if (isset($this->refuse[$i])) {
            return MembershipCoverageReading::refused(...$this->refuse[$i]);
        }
        $spans = static fn (array $l): array => array_map(static fn (array $s): CoverageSpan => new CoverageSpan($s[0], $s[1]), $l);

        return MembershipCoverageReading::complete($this->closedThroughByCall[$i] ?? $this->closedThrough, array_map(function (IssuedPersonRef $r) use ($spans): MembershipCoverageItem {
            $s = $this->states[$r->value()] ?? ['coverage' => [], 'inForce' => [], 'suspended' => []];

            return new MembershipCoverageItem($r, $spans($s['coverage']), $spans($s['inForce']), $spans($s['suspended']));
        }, $refs));
    }
}
