<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Calendar;

use App\Contexts\Organisation\Application\Published\CalendarRefusal;
use App\Contexts\Organisation\Application\Published\ExistenceBasis;
use App\Contexts\Organisation\Application\Published\OrganisationCalendarQuery;
use App\Contexts\Organisation\Infrastructure\Calendar\OrganisationDatabaseClock;
use App\Contexts\Organisation\Infrastructure\Calendar\PhpIanaZoneRules;
use App\Contexts\Organisation\Infrastructure\Calendar\RoutedEstablishedExistenceRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\RoutedOrganisationTimeZoneRepository;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use Psr\Log\NullLogger;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\SpyLogger;

/**
 * PL-13 P2 (plan Rev 2.3 §6 A, §7 P2-7, P2-8; D-369, D-371, D-374, D-418): the published query end to end on
 * PostgreSQL with the REAL adapters — the routed PostgreSQL repositories, PHP's IANA rules and the organisation
 * DATABASE's clock (`clock_timestamp()`).
 */
final class PostgresOrganisationCalendarQueryTest extends OrganisationCalendarPostgresTestCase
{
    private TestRouting $routing;

    protected function setUp(): void
    {
        parent::setUp();
        $this->routing = new TestRouting([self::A => $this->db(self::A), self::B => $this->db(self::B)], self::A);
    }

    private function query(): OrganisationCalendarQuery
    {
        return new OrganisationCalendarQuery(
            new RoutedOrganisationTimeZoneRepository($this->routing),
            new RoutedEstablishedExistenceRepository($this->routing),
            new PhpIanaZoneRules(new NullLogger()),
            new OrganisationDatabaseClock($this->routing, $this->routing),
        );
    }

    public function test_local_date_at_uses_the_stored_zone_and_the_real_tzdb(): void
    {
        (new RoutedOrganisationTimeZoneRepository($this->routing))->save(self::timeZone(self::A, 'Asia/Kathmandu', '2026-01-10T12:00:00Z'), null);
        $q = $this->query();

        $late = $q->localDateAt(self::org(self::A), self::at('2026-01-14T18:15:00Z')->epochMicros());   // 00:00 in Kathmandu
        self::assertSame([2026, 1, 15], [$late->year(), $late->month(), $late->day()]);
        self::assertSame(CalendarRefusal::BeforeCalendar, $q->localDateAt(self::org(self::A), self::at('2026-01-09T00:00:00Z')->epochMicros())->refusal());
    }

    public function test_today_is_answered_from_the_organisation_database_clock(): void
    {
        (new RoutedOrganisationTimeZoneRepository($this->routing))->save(self::timeZone(self::A, 'UTC', '2000-01-01T00:00:00Z'), null);
        $db = $this->db(self::A);

        $before = (string) $db->selectOne("SELECT to_char(clock_timestamp() AT TIME ZONE 'UTC', 'YYYY-MM-DD') AS d")->d;
        $today = $this->query()->today(self::org(self::A));
        $after = (string) $db->selectOne("SELECT to_char(clock_timestamp() AT TIME ZONE 'UTC', 'YYYY-MM-DD') AS d")->d;

        $answer = sprintf('%04d-%02d-%02d', $today->year(), $today->month(), $today->day());
        self::assertContains($answer, array_unique([$before, $after]), 'today is the date of the database clock reading');
    }

    public function test_the_database_clock_reading_lies_between_two_readings_of_clock_timestamp_on_the_same_connection(): void
    {
        $db = $this->db(self::A);
        $sql = 'SELECT floor(extract(epoch FROM clock_timestamp()) * 1000000)::bigint AS us';

        $t1 = (int) $db->selectOne($sql)->us;
        $now = (new OrganisationDatabaseClock($this->routing, $this->routing))->now()->epochMicros();
        $t2 = (int) $db->selectOne($sql)->us;

        self::assertGreaterThanOrEqual($t1, $now);
        self::assertLessThanOrEqual($t2, $now);
    }

    public function test_no_zone_and_no_existence_are_not_established(): void
    {
        $q = $this->query();

        self::assertSame(CalendarRefusal::NotEstablished, $q->today(self::org(self::A))->refusal());
        self::assertSame(CalendarRefusal::NotEstablished, $q->localDateAt(self::org(self::A), 0)->refusal());
        self::assertSame(CalendarRefusal::NotEstablished, $q->establishedExistence(self::org(self::A))->refusal());
    }

    public function test_established_existence_is_answered_with_its_basis(): void
    {
        (new RoutedEstablishedExistenceRepository($this->routing))->add(self::existence(self::A, 1990));

        $answer = $this->query()->establishedExistence(self::org(self::A));

        self::assertFalse($answer->isRefused());
        self::assertSame([1990, 5, 17], [$answer->year(), $answer->month(), $answer->day()]);
        self::assertSame(ExistenceBasis::ExistenceEstablished, $answer->basis());
    }

    public function test_today_for_an_organisation_that_is_not_routed_is_refused(): void
    {
        $this->expectException(NotTheRoutedOrganisation::class);
        $this->query()->today(self::org(self::B));
    }

    /**
     * PBDIGIT-448 O-1, O-T7 (plan Rev 1.5.2 §6; O1P-1): end-to-end wiring only — now() through the real routed history
     * and the real database clock lies between two `clock_timestamp()` readings. Both test databases share one cluster
     * clock, so this cannot tell A from B or the application clock from the database's (O-T1 and O-T6 do that).
     */
    public function test_now_is_answered_from_the_organisation_database_clock(): void
    {
        (new RoutedOrganisationTimeZoneRepository($this->routing))->save(self::timeZone(self::A, 'UTC', '2000-01-01T00:00:00Z'), null);
        $db = $this->db(self::A);
        $sql = 'SELECT floor(extract(epoch FROM clock_timestamp()) * 1000000)::bigint AS us';

        $t1 = (int) $db->selectOne($sql)->us;
        $now = $this->query()->now(self::org(self::A));
        $t2 = (int) $db->selectOne($sql)->us;

        self::assertFalse($now->isRefused());
        self::assertGreaterThanOrEqual($t1, $now->epochMicros());
        self::assertLessThanOrEqual($t2, $now->epochMicros());
    }

    /** PBDIGIT-448 O-1, O-T7b (O1P-1, O1P-2): now(B) while routed to A is refused by the routed history read — the twin of the today() case. */
    public function test_now_for_an_organisation_that_is_not_routed_is_refused(): void
    {
        $this->expectException(NotTheRoutedOrganisation::class);
        $this->query()->now(self::org(self::B));
    }

    /**
     * Review P2-5 (plan §6 A, §7 P2-7; R2-3): a stored zone the installed tzdb no longer knows (written here as if a
     * tzdb upgrade had removed it) is `Unavailable`, with exactly ONE operator warning, through the real adapters.
     */
    public function test_a_stored_zone_the_installed_tzdb_no_longer_knows_is_unavailable_with_one_warning(): void
    {
        (new RoutedOrganisationTimeZoneRepository($this->routing))->save(self::timeZone(self::A, 'Europe/Atlantis', '2026-01-10T12:00:00Z'), null);
        $log = new SpyLogger();
        $query = new OrganisationCalendarQuery(
            new RoutedOrganisationTimeZoneRepository($this->routing),
            new RoutedEstablishedExistenceRepository($this->routing),
            new PhpIanaZoneRules($log),
            new OrganisationDatabaseClock($this->routing, $this->routing),
        );

        self::assertSame(CalendarRefusal::Unavailable, $query->localDateAt(self::org(self::A), self::at('2026-01-14T12:00:00Z')->epochMicros())->refusal());
        self::assertCount(1, $log->records);
        self::assertSame('Europe/Atlantis', $log->records[0][2]['zone_id'] ?? null);
    }

    /** Review P2-5: a store that cannot be reached is `Unavailable` through the published query, for every method. */
    public function test_an_unreachable_store_is_unavailable_through_the_query(): void
    {
        $routing = new TestRouting([self::A => $this->unreachable('pl13-p2-unreachable-q')], self::A);
        $query = new OrganisationCalendarQuery(
            new RoutedOrganisationTimeZoneRepository($routing),
            new RoutedEstablishedExistenceRepository($routing),
            new PhpIanaZoneRules(new NullLogger()),
            new OrganisationDatabaseClock($routing, $routing),
        );

        self::assertSame(CalendarRefusal::Unavailable, $query->today(self::org(self::A))->refusal());
        self::assertSame(CalendarRefusal::Unavailable, $query->localDateAt(self::org(self::A), 0)->refusal());
        self::assertSame(CalendarRefusal::Unavailable, $query->establishedExistence(self::org(self::A))->refusal());
    }
}
