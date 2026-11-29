<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Calendar;

use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAuthority;
use App\Contexts\Organisation\Application\Calendar\Ports\EstablishedExistenceRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Application\Published\OrganisationCalendarQuery;
use App\Contexts\Organisation\Infrastructure\Calendar\GovernanceFoundingRegistrarCalendarAuthority;
use App\Contexts\Organisation\Infrastructure\Calendar\OrganisationDatabaseClock;
use App\Contexts\Organisation\Infrastructure\Calendar\PhpIanaZoneRules;
use App\Contexts\Organisation\Infrastructure\Calendar\RoutedEstablishedExistenceRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\RoutedOrganisationTimeZoneRepository;
use App\Contexts\Organisation\Infrastructure\OrganisationServiceProvider;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;
use Tests\Support\PlatformPgIsolatedDatabases;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2 "Bindings"; D-288, D-376, D-416): the Organisation provider binds the calendar ports to
 * the routed PostgreSQL adapters, the IANA rules and the organisation database's clock, and the published query
 * resolves. Since S-6e (D-452) `CalendarAuthority` is bound to exactly the Governance-backed founding-registrar adapter;
 * no production code calls the calendar commands yet (OrganisationCalendarCallerTest).
 * Booted Laravel, so it runs in the isolated harness only.
 */
final class OrganisationServiceProviderTest extends MembershipPostgresTestCase
{
    protected function setUp(): void
    {
        if (!PlatformPgIsolatedDatabases::isIsolatedRun(getenv())) {
            $this->markTestSkipped(PlatformPgIsolatedDatabases::SKIP_REASON);
        }
        parent::setUp();
    }

    public function test_the_provider_is_registered(): void
    {
        self::assertNotNull(app()->getProvider(OrganisationServiceProvider::class));
    }

    public function test_the_calendar_ports_resolve_to_the_p2_adapters(): void
    {
        self::assertInstanceOf(RoutedOrganisationTimeZoneRepository::class, app(OrganisationTimeZoneRepository::class));
        self::assertInstanceOf(RoutedEstablishedExistenceRepository::class, app(EstablishedExistenceRepository::class));
        self::assertInstanceOf(PhpIanaZoneRules::class, app(ZoneRules::class));
        self::assertInstanceOf(OrganisationDatabaseClock::class, app(OrganisationClock::class));
        self::assertInstanceOf(OrganisationCalendarQuery::class, app(OrganisationCalendarQuery::class));
    }

    /** S-6e (D-452; S-6 plan R-4, S6EP-4): REPLACES "the calendar authority is not bound" — bound to exactly the decided adapter */
    public function test_the_calendar_authority_is_bound_to_exactly_the_governance_founding_registrar_adapter(): void
    {
        self::assertTrue(app()->bound(CalendarAuthority::class));
        self::assertSame(GovernanceFoundingRegistrarCalendarAuthority::class, app(CalendarAuthority::class)::class);
    }
}
