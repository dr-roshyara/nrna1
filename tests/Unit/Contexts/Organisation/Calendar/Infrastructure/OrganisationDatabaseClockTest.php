<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Infrastructure;

use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Infrastructure\Calendar\OrganisationDatabaseClock;
use App\Contexts\Platform\Application\Published\RoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2, I-12, §7 P2-8; D-418): the organisation's "now" is ITS DATABASE's clock, read on the
 * routed organisation's own connection, never the application server's clock.
 *
 * The connection here is a test double returning a fixed past instant (2001-09-09T01:46:40Z = 1e15 µs): an adapter
 * that read the application's clock (microtime, time, …) would return today instead, and these tests fail. The real
 * `clock_timestamp()` query is exercised on PostgreSQL in the isolated harness.
 */
final class OrganisationDatabaseClockTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private const FIXED = 1_000_000_000_000_000;   // 2001-09-09T01:46:40Z, far from the application's now

    private static function routed(?string $organisation): RoutedOrganisation
    {
        $routed = Mockery::mock(RoutedOrganisation::class);
        $routed->shouldReceive('current')->andReturn($organisation === null ? null : TenantId::fromString($organisation));

        return $routed;
    }

    public function test_now_is_the_value_the_routed_organisation_database_returns(): void
    {
        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('selectOne')->once()->withArgs(fn (string $sql) => str_contains($sql, 'clock_timestamp()'))
            ->andReturn((object) ['us' => (string) self::FIXED]);
        $connections = Mockery::mock(RoutedOrganisationConnection::class);
        $connections->shouldReceive('connectionFor')->once()->withArgs(fn (TenantId $t) => $t->value() === F::ORG_A)->andReturn($connection);

        $now = (new OrganisationDatabaseClock(self::routed(F::ORG_A), $connections))->now();

        self::assertSame(self::FIXED, $now->epochMicros());
    }

    public function test_a_database_that_cannot_be_read_is_calendar_store_unavailable(): void
    {
        $connection = Mockery::mock(Connection::class);
        $connection->shouldReceive('selectOne')->andThrow(new \PDOException('connection lost (test double)'));
        $connections = Mockery::mock(RoutedOrganisationConnection::class);
        $connections->shouldReceive('connectionFor')->andReturn($connection);

        $this->expectException(CalendarStoreUnavailable::class);
        (new OrganisationDatabaseClock(self::routed(F::ORG_A), $connections))->now();
    }

    public function test_outside_a_routed_operation_there_is_no_organisation_clock(): void
    {
        $connections = Mockery::mock(RoutedOrganisationConnection::class);
        $connections->shouldNotReceive('connectionFor');

        $this->expectException(NotTheRoutedOrganisation::class);
        (new OrganisationDatabaseClock(self::routed(null), $connections))->now();
    }

    public function test_a_connection_routing_refusal_propagates(): void
    {
        $connections = Mockery::mock(RoutedOrganisationConnection::class);
        $connections->shouldReceive('connectionFor')->andThrow(new NotTheRoutedOrganisation('not routed (test double)'));

        $this->expectException(NotTheRoutedOrganisation::class);
        (new OrganisationDatabaseClock(self::routed(F::ORG_A), $connections))->now();
    }
}
