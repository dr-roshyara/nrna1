<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Infrastructure;

use App\Contexts\Organisation\Application\Calendar\CalendarCommandOutcome;
use App\Contexts\Organisation\Application\Calendar\EstablishTimeZone;
use App\Contexts\Organisation\Application\Calendar\EstablishTimeZoneHandler;
use App\Contexts\Organisation\Infrastructure\Calendar\OrganisationDatabaseClock;
use App\Contexts\Organisation\Infrastructure\Calendar\PhpIanaZoneRules;
use App\Contexts\Organisation\Infrastructure\Calendar\PostgresEstablishedExistenceRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\PostgresOrganisationTimeZoneRepository;
use App\Contexts\Platform\Application\Published\RoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\IncrementingClock;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryOrganisationTimeZoneRepository;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\SpyLogger;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\StubCalendarAuthority;

/**
 * PL-13 P2 review follow-up.
 * - P2-6: the adapters turn DATABASE failures (QueryException / PDOException) into `CalendarStoreUnavailable`, but a
 *   programming error (here a LogicException from the connection) is NOT disguised as an outage: it propagates.
 * - P2-5: an unknown zone at the establish step, with the REAL `PhpIanaZoneRules`, is `UnknownZone` and writes no
 *   operator warning (R2-3: `isKnown` never warns).
 */
final class CalendarAdapterErrorClassesTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private static function connectionThrowing(\Throwable $e): Connection
    {
        $c = Mockery::mock(Connection::class);
        $c->shouldReceive('selectOne', 'select', 'insert', 'update', 'transaction')->andThrow($e);

        return $c;
    }

    public function test_a_programming_error_in_the_time_zone_repository_propagates(): void
    {
        $this->expectException(\LogicException::class);
        (new PostgresOrganisationTimeZoneRepository(self::connectionThrowing(new \LogicException('a bug (test double)'))))->find(F::orgA());
    }

    public function test_a_programming_error_in_the_existence_repository_propagates(): void
    {
        $this->expectException(\LogicException::class);
        (new PostgresEstablishedExistenceRepository(self::connectionThrowing(new \LogicException('a bug (test double)'))))->find(F::orgA());
    }

    public function test_a_programming_error_in_the_database_clock_propagates(): void
    {
        $routed = Mockery::mock(RoutedOrganisation::class);
        $routed->shouldReceive('current')->andReturn(TenantId::fromString(F::ORG_A));
        $connections = Mockery::mock(RoutedOrganisationConnection::class);
        $connections->shouldReceive('connectionFor')->andReturn(self::connectionThrowing(new \LogicException('a bug (test double)')));

        $this->expectException(\LogicException::class);
        (new OrganisationDatabaseClock($routed, $connections))->now();
    }

    public function test_an_unknown_zone_at_the_establish_step_is_unknown_zone_with_no_operator_warning(): void
    {
        $log = new SpyLogger();
        $repo = new InMemoryOrganisationTimeZoneRepository();
        $handler = new EstablishTimeZoneHandler(new IncrementingClock(F::micros('2026-01-10T12:00:00Z')), new StubCalendarAuthority(true), new PhpIanaZoneRules($log), $repo);

        self::assertSame(CalendarCommandOutcome::UnknownZone, $handler->handle(new EstablishTimeZone(F::orgA(), F::registrar(), 'Europe/Atlantis')));
        self::assertSame([], $log->records);
        self::assertNull($repo->stored(F::orgA()));
    }
}
