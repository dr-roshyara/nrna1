<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Calendar;

use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Infrastructure\Calendar\PostgresEstablishedExistenceRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\PostgresOrganisationTimeZoneRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\RoutedEstablishedExistenceRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\RoutedOrganisationTimeZoneRepository;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;

/**
 * PL-13 P2 (plan Rev 2.3 §6 A, I-5, I-6, §7 P2-4, P2-6; F-9):
 * - a store that cannot be read or written is `CalendarStoreUnavailable` (never "none", never a conflict), and nothing
 *   partial is written;
 * - the routed store answers only for the routed organisation: routed to B, every call for A is
 *   `NotTheRoutedOrganisation`, and B's tables are unchanged; outside a routed operation every call is refused.
 */
final class PostgresCalendarFailureAndRoutingTest extends OrganisationCalendarPostgresTestCase
{
    public function test_an_unreachable_store_is_unavailable_for_every_method(): void
    {
        $zones = new PostgresOrganisationTimeZoneRepository($this->unreachable('pl13-p2-unreachable'));
        $existences = new PostgresEstablishedExistenceRepository($this->unreachable('pl13-p2-unreachable'));

        foreach ([
            fn () => $zones->find(self::org(self::A)),
            fn () => $zones->save(self::timeZone(self::A), null),
            fn () => $existences->find(self::org(self::A)),
            fn () => $existences->add(self::existence(self::A)),
        ] as $i => $call) {
            try {
                $call();
                self::fail("call {$i}: expected CalendarStoreUnavailable");
            } catch (CalendarStoreUnavailable) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_a_write_the_database_refuses_for_an_operational_reason_is_unavailable_and_nothing_is_written(): void
    {
        $db = $this->db(self::A);
        $db->statement('SET SESSION CHARACTERISTICS AS TRANSACTION READ ONLY');
        try {
            self::assertSame('on', (string) $db->selectOne('SHOW transaction_read_only')->transaction_read_only, 'precondition: the session is read-only');
            try {
                (new PostgresOrganisationTimeZoneRepository($db))->save(self::timeZone(self::A), null);
                self::fail('expected CalendarStoreUnavailable');
            } catch (CalendarStoreUnavailable) {
            }
            self::assertSame('on', (string) $db->selectOne('SHOW transaction_read_only')->transaction_read_only, 'precondition: the session is still read-only');
            $pid = (int) $db->selectOne('SELECT pg_backend_pid() AS p')->p;
            try {
                (new PostgresEstablishedExistenceRepository($db))->add(self::existence(self::A));
                self::fail('expected CalendarStoreUnavailable');
            } catch (CalendarStoreUnavailable) {
            }
            // The refusal is answered on the SAME session: no silent reconnect-and-retry on a writable one (evidence 05).
            self::assertSame($pid, (int) $db->selectOne('SELECT pg_backend_pid() AS p')->p);
        } finally {
            $db->statement('SET SESSION CHARACTERISTICS AS TRANSACTION READ WRITE');
        }

        self::assertSame(0, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_time_zones')->n);
        self::assertSame(0, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_time_zone_settings')->n);
        self::assertSame(0, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_established_existence')->n);
    }

    /**
     * Review P2-6: stored data the database accepts but the domain rejects (here a reference list of `[1, null]`) is a
     * fail-closed `CalendarStoreUnavailable` — the rebuild checks the stored types itself instead of letting a TypeError
     * pass for an outage.
     */
    public function test_stored_existence_with_malformed_references_fails_closed(): void
    {
        $db = $this->db(self::A);
        $db->insert(
            "INSERT INTO org_calendar_established_existence (organisation_id, established_on, basis, supporting_refs, conflicting_refs, recorded_by, recorded_at_us)
             VALUES (?, '1990-05-17', 'existence-established', '[1, null]', '[]', 'actor', 1)",
            [self::A],
        );

        $this->expectException(CalendarStoreUnavailable::class);
        (new PostgresEstablishedExistenceRepository($db))->find(self::org(self::A));
    }

    /** Review P2-6: a history head without any setting cannot be rebuilt: fail closed. */
    public function test_a_stored_history_without_settings_fails_closed(): void
    {
        $db = $this->db(self::A);
        $db->insert('INSERT INTO org_calendar_time_zones (organisation_id, version) VALUES (?, 1)', [self::A]);

        $this->expectException(CalendarStoreUnavailable::class);
        (new PostgresOrganisationTimeZoneRepository($db))->find(self::org(self::A));
    }

    public function test_routed_to_b_every_call_for_a_is_refused_and_b_is_unchanged(): void
    {
        $routing = new TestRouting([self::A => $this->db(self::A), self::B => $this->db(self::B)], self::B);
        $zones = new RoutedOrganisationTimeZoneRepository($routing);
        $existences = new RoutedEstablishedExistenceRepository($routing);

        foreach ([
            fn () => $zones->find(self::org(self::A)),
            fn () => $zones->save(self::timeZone(self::A), null),
            fn () => $existences->find(self::org(self::A)),
            fn () => $existences->add(self::existence(self::A)),
        ] as $i => $call) {
            try {
                $call();
                self::fail("call {$i}: expected NotTheRoutedOrganisation");
            } catch (NotTheRoutedOrganisation) {
            }
        }
        foreach ([self::A, self::B] as $organisation) {
            self::assertSame(0, (int) $this->db($organisation)->selectOne('SELECT count(*) AS n FROM org_calendar_time_zones')->n);
            self::assertSame(0, (int) $this->db($organisation)->selectOne('SELECT count(*) AS n FROM org_calendar_established_existence')->n);
        }
    }

    public function test_outside_a_routed_operation_every_call_is_refused(): void
    {
        $routing = new TestRouting([self::A => $this->db(self::A)], null);

        foreach ([
            fn () => (new RoutedOrganisationTimeZoneRepository($routing))->find(self::org(self::A)),
            fn () => (new RoutedEstablishedExistenceRepository($routing))->find(self::org(self::A)),
        ] as $i => $call) {
            try {
                $call();
                self::fail("call {$i}: expected NotTheRoutedOrganisation");
            } catch (NotTheRoutedOrganisation) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_routed_to_a_the_store_writes_and_reads_a_s_own_database(): void
    {
        $routing = new TestRouting([self::A => $this->db(self::A), self::B => $this->db(self::B)], self::A);
        $zones = new RoutedOrganisationTimeZoneRepository($routing);
        $existences = new RoutedEstablishedExistenceRepository($routing);

        $zones->save(self::timeZone(self::A), null);
        $existences->add(self::existence(self::A));

        self::assertSame(1, $zones->find(self::org(self::A))?->version);
        self::assertSame(1990, $existences->find(self::org(self::A))?->date()->year());
        self::assertSame(0, (int) $this->db(self::B)->selectOne('SELECT count(*) AS n FROM org_calendar_time_zones')->n);
    }
}
