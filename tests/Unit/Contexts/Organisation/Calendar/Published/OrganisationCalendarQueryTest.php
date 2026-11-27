<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Published;

use App\Contexts\Organisation\Application\Published\CalendarRefusal;
use App\Contexts\Organisation\Application\Published\EstablishedExistenceAnswer;
use App\Contexts\Organisation\Application\Published\ExistenceBasis;
use App\Contexts\Organisation\Application\Published\LocalDateAnswer;
use App\Contexts\Organisation\Application\Published\OrganisationCalendarQuery;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\ConflictDeclaration;
use App\Contexts\Organisation\Domain\Calendar\EstablishedExistence;
use App\Contexts\Organisation\Domain\Calendar\EstablishmentBasis;
use App\Contexts\Organisation\Domain\Calendar\EvidenceRef;
use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\FixedOffsetZoneRules;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\IncrementingClock;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryEstablishedExistenceRepository;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryOrganisationTimeZoneRepository;

/** The published query (plan v4.1 §6, §7, §13 #5, #6, #12, #13, #17); D-369, D-371, D-374. */
final class OrganisationCalendarQueryTest extends TestCase
{
    private InMemoryOrganisationTimeZoneRepository $zones;
    private InMemoryEstablishedExistenceRepository $existences;

    protected function setUp(): void
    {
        $this->zones = new InMemoryOrganisationTimeZoneRepository();
        $this->existences = new InMemoryEstablishedExistenceRepository();
    }

    private function query(): OrganisationCalendarQuery
    {
        // PL-13 P2: the constructor gained the organisation clock (for today(); these P1 tests do not read it)
        return new OrganisationCalendarQuery($this->zones, $this->existences, new FixedOffsetZoneRules(), new IncrementingClock(0));
    }

    private function establish(TenantId $org, string $zone, string $atIso = '2026-01-10T12:00:00Z'): OrganisationTimeZone
    {
        $tz = OrganisationTimeZone::establish($org, ZoneId::fromString($zone), F::registrar(), F::at($atIso));
        $this->zones->seed($tz);

        return $tz;
    }

    private function recordExistence(TenantId $org, EstablishmentBasis $basis, int $y, int $m, int $d): void
    {
        $this->existences->seed(EstablishedExistence::record($org, CalendarDate::of($y, $m, $d), $basis, [EvidenceRef::fromString('ref')], ConflictDeclaration::noneKnown(), F::registrar(), F::at('2026-01-10T12:00:00Z')));
    }

    /** @param array{int, int, int} $ymd */
    private static function assertDate(array $ymd, LocalDateAnswer $answer): void
    {
        self::assertFalse($answer->isRefused(), 'expected a date, got ' . ($answer->refusal()?->name ?? ''));
        self::assertSame($ymd, [$answer->year(), $answer->month(), $answer->day()]);
    }

    public function test_neither_fact_gives_not_established_for_both_methods(): void
    {
        $this->assertSame(CalendarRefusal::NotEstablished, $this->query()->localDateAt(F::orgA(), F::micros('2026-02-01T00:00:00Z'))->refusal());
        $this->assertSame(CalendarRefusal::NotEstablished, $this->query()->establishedExistence(F::orgA())->refusal());
    }

    public function test_only_the_time_zone_gives_a_date_and_existence_not_established(): void
    {
        $this->establish(F::orgA(), 'Test/Plus02');

        self::assertDate([2026, 2, 1], $this->query()->localDateAt(F::orgA(), F::micros('2026-02-01T00:00:00Z')));
        $this->assertSame(CalendarRefusal::NotEstablished, $this->query()->establishedExistence(F::orgA())->refusal());
    }

    public function test_only_existence_gives_its_date_and_basis_and_no_local_date(): void
    {
        $this->recordExistence(F::orgA(), EstablishmentBasis::ExistenceEstablished, 2001, 6, 5);
        $answer = $this->query()->establishedExistence(F::orgA());

        $this->assertFalse($answer->isRefused());
        $this->assertSame([2001, 6, 5], [$answer->year(), $answer->month(), $answer->day()]);
        $this->assertSame(ExistenceBasis::ExistenceEstablished, $answer->basis());
        $this->assertSame(CalendarRefusal::NotEstablished, $this->query()->localDateAt(F::orgA(), F::micros('2026-02-01T00:00:00Z'))->refusal());
    }

    public function test_the_founding_basis_is_published_as_founding_established(): void
    {
        $this->recordExistence(F::orgA(), EstablishmentBasis::FoundingEstablished, 1998, 3, 12);

        $this->assertSame(ExistenceBasis::FoundingEstablished, $this->query()->establishedExistence(F::orgA())->basis());
    }

    public function test_an_unavailable_time_zone_store_affects_only_local_date(): void
    {
        $this->establish(F::orgA(), 'Test/Plus02');
        $this->recordExistence(F::orgA(), EstablishmentBasis::ExistenceEstablished, 2001, 6, 5);
        $this->zones->unavailableOnFind = true;

        $this->assertSame(CalendarRefusal::Unavailable, $this->query()->localDateAt(F::orgA(), F::micros('2026-02-01T00:00:00Z'))->refusal());
        $this->assertFalse($this->query()->establishedExistence(F::orgA())->isRefused());
    }

    public function test_an_unavailable_existence_store_affects_only_established_existence(): void
    {
        $this->establish(F::orgA(), 'Test/Plus02');
        $this->existences->unavailableOnFind = true;

        $this->assertSame(CalendarRefusal::Unavailable, $this->query()->establishedExistence(F::orgA())->refusal());
        self::assertDate([2026, 2, 1], $this->query()->localDateAt(F::orgA(), F::micros('2026-02-01T00:00:00Z')));
    }

    public function test_before_the_establishment_instant_is_before_calendar_and_at_it_is_a_date(): void
    {
        $this->establish(F::orgA(), 'Test/Plus00');
        $t1 = F::micros('2026-01-10T12:00:00Z');

        $this->assertSame(CalendarRefusal::BeforeCalendar, $this->query()->localDateAt(F::orgA(), $t1 - 1)->refusal());
        self::assertDate([2026, 1, 10], $this->query()->localDateAt(F::orgA(), $t1));
    }

    public function test_the_transition_selects_the_setting_in_force_and_the_dates_differ_at_the_boundary(): void
    {
        $tz = $this->establish(F::orgA(), 'Test/Plus00')
            ->change(ZoneId::fromString('Test/Plus02'), F::at('2026-03-01T23:30:00Z'), 'moved office', F::registrar(), F::at('2026-02-01T09:00:00Z'));
        $this->zones->seed($tz);
        $t2 = F::micros('2026-03-01T23:30:00Z');

        self::assertDate([2026, 3, 1], $this->query()->localDateAt(F::orgA(), $t2 - 1)); // Plus00: still 1 March
        self::assertDate([2026, 3, 2], $this->query()->localDateAt(F::orgA(), $t2));     // Plus02: already 2 March
    }

    public function test_the_local_date_is_not_the_utc_date_when_the_offset_rolls_past_midnight(): void
    {
        $this->establish(F::orgA(), 'Test/Minus05');

        self::assertDate([2026, 2, 1], $this->query()->localDateAt(F::orgA(), F::micros('2026-02-02T03:00:00Z')));
    }

    public function test_two_organisations_never_see_each_others_calendar(): void
    {
        $this->establish(F::orgA(), 'Test/Plus02');
        $this->establish(F::orgB(), 'Test/Minus05');
        $this->recordExistence(F::orgA(), EstablishmentBasis::FoundingEstablished, 1998, 3, 12);
        $t = F::micros('2026-02-01T23:00:00Z');

        self::assertDate([2026, 2, 2], $this->query()->localDateAt(F::orgA(), $t));
        self::assertDate([2026, 2, 1], $this->query()->localDateAt(F::orgB(), $t));
        $this->assertSame(1998, $this->query()->establishedExistence(F::orgA())->year());
        $this->assertSame(CalendarRefusal::NotEstablished, $this->query()->establishedExistence(F::orgB())->refusal());
    }

    public function test_the_answers_are_published_types_that_expose_no_zone_evidence_or_actor(): void
    {
        $this->establish(F::orgA(), 'Test/Plus02');
        $this->recordExistence(F::orgA(), EstablishmentBasis::ExistenceEstablished, 2001, 6, 5);

        $local = $this->query()->localDateAt(F::orgA(), F::micros('2026-02-01T00:00:00Z'));
        $existence = $this->query()->establishedExistence(F::orgA());
        $this->assertInstanceOf(LocalDateAnswer::class, $local);
        $this->assertInstanceOf(EstablishedExistenceAnswer::class, $existence);

        foreach ([LocalDateAnswer::class, EstablishedExistenceAnswer::class] as $class) {
            $this->assertStringStartsWith('App\\Contexts\\Organisation\\Application\\Published\\', $class);
            $reflection = new \ReflectionClass($class);
            foreach ([...$reflection->getMethods(\ReflectionMethod::IS_PUBLIC), ...$reflection->getProperties(\ReflectionProperty::IS_PUBLIC)] as $member) {
                $this->assertDoesNotMatchRegularExpression('/zone|evidence|supporting|conflict|actor|recorded/i', $member->getName(), "$class exposes {$member->getName()}");
            }
            foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                $type = (string) $method->getReturnType();
                $this->assertStringNotContainsString('Domain\\', $type, "$class::{$method->getName()} returns a domain type");
            }
        }
    }
}
