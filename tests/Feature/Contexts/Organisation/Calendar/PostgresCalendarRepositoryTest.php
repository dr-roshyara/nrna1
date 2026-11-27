<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Calendar;

use App\Contexts\Organisation\Application\Calendar\AlreadyRecorded;
use App\Contexts\Organisation\Application\Calendar\ConcurrentChange;
use App\Contexts\Organisation\Domain\Calendar\EstablishmentBasis;
use App\Contexts\Organisation\Domain\Calendar\EvidenceRef;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use App\Contexts\Organisation\Infrastructure\Calendar\PostgresEstablishedExistenceRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\PostgresOrganisationTimeZoneRepository;

/**
 * PL-13 P2 (plan Rev 2.3 §7 P2-2, P2-5; I-3, I-4; D-378): the P1 repository contract re-run on PostgreSQL — the same
 * cases as tests/Unit/Contexts/Organisation/Calendar/Application/RepositoryContractTest.php (the in-memory double) —
 * plus round trips of both aggregates. Each organisation's calendar lives in its own database.
 */
final class PostgresCalendarRepositoryTest extends OrganisationCalendarPostgresTestCase
{
    private function zones(string $organisation = self::A): PostgresOrganisationTimeZoneRepository
    {
        return new PostgresOrganisationTimeZoneRepository($this->db($organisation));
    }

    private function existences(string $organisation = self::A): PostgresEstablishedExistenceRepository
    {
        return new PostgresEstablishedExistenceRepository($this->db($organisation));
    }

    public function test_nothing_stored_is_null_not_an_error(): void
    {
        self::assertNull($this->zones()->find(self::org(self::A)));
        self::assertNull($this->existences()->find(self::org(self::A)));
    }

    public function test_time_zone_create_then_versioned_update_increments_the_version(): void
    {
        $tz = self::timeZone(self::A);
        $this->zones()->save($tz, null);
        $stored = $this->zones()->find(self::org(self::A));
        self::assertSame(1, $stored?->version);

        $changed = $stored->timeZone->change(ZoneId::fromString('Asia/Kathmandu'), self::at('2026-03-01T00:00:00Z'), 'the organisation moved', self::actor(), self::at('2026-02-01T00:00:00Z'));
        $this->zones()->save($changed, 1);

        $again = $this->zones()->find(self::org(self::A));
        self::assertSame(2, $again?->version);
        self::assertCount(2, $again->timeZone->settings());
    }

    public function test_time_zone_create_when_one_exists_is_a_concurrent_change(): void
    {
        $this->zones()->save(self::timeZone(self::A), null);

        $this->expectException(ConcurrentChange::class);
        $this->zones()->save(self::timeZone(self::A, 'Asia/Kathmandu'), null);
    }

    public function test_time_zone_save_with_a_stale_version_is_a_concurrent_change_and_keeps_the_stored_history(): void
    {
        $this->zones()->save(self::timeZone(self::A), null);
        $v1 = $this->zones()->find(self::org(self::A));
        $first = $v1->timeZone->change(ZoneId::fromString('Asia/Kathmandu'), self::at('2026-03-01T00:00:00Z'), 'first change', self::actor(), self::at('2026-02-01T00:00:00Z'));
        $this->zones()->save($first, 1);

        $second = $v1->timeZone->change(ZoneId::fromString('America/New_York'), self::at('2026-04-01T00:00:00Z'), 'second change on a stale read', self::actor(), self::at('2026-02-02T00:00:00Z'));
        try {
            $this->zones()->save($second, 1);
            self::fail('expected ConcurrentChange');
        } catch (ConcurrentChange) {
        }

        $stored = $this->zones()->find(self::org(self::A));
        self::assertSame(2, $stored?->version);
        self::assertSame('Asia/Kathmandu', $stored->timeZone->settings()[1]->zoneId->value());
    }

    /** Only the version compare-and-set protects this case (the history itself matches): the planted fault targets it. */
    public function test_a_stale_version_is_a_concurrent_change_even_when_the_history_is_unchanged(): void
    {
        $this->zones()->save(self::timeZone(self::A), null);
        $v1 = $this->zones()->find(self::org(self::A));
        $changed = $v1->timeZone->change(ZoneId::fromString('Asia/Kathmandu'), self::at('2026-03-01T00:00:00Z'), 'a change', self::actor(), self::at('2026-02-01T00:00:00Z'));
        $this->zones()->save($changed, 1);   // now version 2

        $this->expectException(ConcurrentChange::class);
        $this->zones()->save($changed, 1);   // the same history, with the stale version
    }

    public function test_a_save_whose_earlier_settings_differ_from_the_stored_ones_rewrites_nothing(): void
    {
        $this->zones()->save(self::timeZone(self::A, 'Europe/Berlin'), null);
        $other = self::timeZone(self::A, 'Asia/Kathmandu')
            ->change(ZoneId::fromString('Europe/Berlin'), self::at('2026-03-01T00:00:00Z'), 'pretend history', self::actor(), self::at('2026-02-01T00:00:00Z'));

        try {
            $this->zones()->save($other, 1);
            self::fail('expected ConcurrentChange');
        } catch (ConcurrentChange) {
        }

        $stored = $this->zones()->find(self::org(self::A));
        self::assertSame(1, $stored?->version, 'the version is not advanced');
        self::assertCount(1, $stored->timeZone->settings());
        self::assertSame('Europe/Berlin', $stored->timeZone->settings()[0]->zoneId->value());
    }

    public function test_a_time_zone_history_round_trips_with_its_order_and_every_field(): void
    {
        $tz = self::timeZone(self::A, 'Europe/Berlin', '2026-01-10T12:00:00.123456Z')
            ->change(ZoneId::fromString('Asia/Kathmandu'), self::at('2026-03-01T00:00:00Z'), 'moved to Kathmandu', self::actor(), self::at('2026-02-01T00:00:00Z'))
            ->change(ZoneId::fromString('America/New_York'), self::at('2026-06-01T00:00:00Z'), 'moved to New York', self::actor(), self::at('2026-05-01T00:00:00Z'));
        $this->zones()->save($tz, null);

        $stored = $this->zones()->find(self::org(self::A))?->timeZone;
        self::assertNotNull($stored);
        self::assertSame(self::A, $stored->organisation()->value());
        self::assertEquals($tz->settings(), $stored->settings());
    }

    public function test_existence_add_when_a_record_exists_is_already_recorded_and_never_overwrites(): void
    {
        $this->existences()->add(self::existence(self::A, 1990));

        try {
            $this->existences()->add(self::existence(self::A, 1985));
            self::fail('expected AlreadyRecorded');
        } catch (AlreadyRecorded) {
        }

        self::assertSame(1990, $this->existences()->find(self::org(self::A))?->date()->year());
    }

    public function test_established_existence_round_trips_with_its_references_by_value(): void
    {
        $e = self::existence(self::A, 1990, conflict: true);
        $this->existences()->add($e);

        $stored = $this->existences()->find(self::org(self::A));
        self::assertNotNull($stored);
        self::assertSame([1990, 5, 17], [$stored->date()->year(), $stored->date()->month(), $stored->date()->day()]);
        self::assertSame(EstablishmentBasis::ExistenceEstablished, $stored->basis());
        self::assertSame(['minutes-1990-05-17', 'register-extract-7'], array_map(static fn (EvidenceRef $r) => $r->value(), $stored->supportingRefs()));
        self::assertTrue($stored->conflictDeclaration()->isKnown());
        self::assertSame(['letter-1989'], array_map(static fn (EvidenceRef $r) => $r->value(), $stored->conflictDeclaration()->conflictingRefs()));
        self::assertSame('test-actor-registrar', $stored->recordedBy()->value());
        self::assertSame($e->recordedAt()->epochMicros(), $stored->recordedAt()->epochMicros());
    }

    public function test_a_year_one_existence_date_and_no_known_conflict_round_trip(): void
    {
        $this->existences()->add(self::existence(self::A, 1));

        $stored = $this->existences()->find(self::org(self::A));
        self::assertSame(1, $stored?->date()->year());
        self::assertFalse($stored->conflictDeclaration()->isKnown());
    }

    public function test_each_organisation_database_holds_only_its_own_calendar(): void
    {
        $this->zones(self::A)->save(self::timeZone(self::A), null);
        $this->existences(self::A)->add(self::existence(self::A));

        self::assertNull($this->zones(self::B)->find(self::org(self::B)));
        self::assertNull($this->existences(self::B)->find(self::org(self::B)));
        self::assertSame(0, (int) $this->db(self::B)->selectOne('SELECT count(*) AS n FROM org_calendar_time_zones')->n);
    }
}
