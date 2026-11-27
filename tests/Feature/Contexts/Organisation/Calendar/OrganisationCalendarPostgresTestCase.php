<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Calendar;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\ConflictDeclaration;
use App\Contexts\Organisation\Domain\Calendar\EstablishedExistence;
use App\Contexts\Organisation\Domain\Calendar\EstablishmentBasis;
use App\Contexts\Organisation\Domain\Calendar\EvidenceRef;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use App\Contexts\Platform\Application\ResolvedOrganisation;
use App\Contexts\Platform\Domain\DatabaseLocator;
use App\Contexts\Platform\Infrastructure\EnvironmentDatabaseLogin;
use App\Contexts\Platform\Infrastructure\OrganisationConnectionFactory;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\OrganisationMigrations;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;
use Tests\Isolated\Pbdigit274\Support\DatabaseIdentityGuard;
use Tests\Support\MembershipPgIsolatedDatabase;
use Tests\Support\PlatformPgIsolatedDatabases;

/**
 * PL-13 P2 (plan Rev 2.3 §7 P2) on the throwaway cluster only (scripts/testing/membership-pg.sh): two REAL organisation
 * databases (platform_pg_org_a, platform_pg_org_b), migrated with the organisation migration set through Platform's
 * OrganisationMigrations (which now includes the Organisation calendar migration), each with its organisation_identity
 * row. Never the development database. Same set-up as GovernancePostgresTestCase.
 */
abstract class OrganisationCalendarPostgresTestCase extends MembershipPostgresTestCase
{
    protected const A = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    protected const B = '1c8f6b41-5d2e-4e6f-8b4a-3e6d9f2a5b71';

    protected OrganisationConnectionFactory $factory;
    /** @var array<string, OrganisationContext> */
    protected array $contexts = [];

    protected function setUp(): void
    {
        if (!PlatformPgIsolatedDatabases::isIsolatedRun(getenv())) {
            $this->markTestSkipped(PlatformPgIsolatedDatabases::SKIP_REASON);
        }
        parent::setUp();
        PlatformPgIsolatedDatabases::register(getenv());
        PlatformPgIsolatedDatabases::reset();
        $s = DatabaseIdentityGuard::connectionSettings(getenv(), MembershipPgIsolatedDatabase::CREDENTIAL_PREFIX);
        $this->factory = new OrganisationConnectionFactory(
            ['test-cluster' => ['host' => $s['host'], 'port' => $s['port'], 'sslmode' => 'prefer']],
            new EnvironmentDatabaseLogin(['ORG_TEST_USERNAME' => $s['username'], 'ORG_TEST_PASSWORD' => $s['password']]),
        );
        foreach ([self::A => 'platform_pg_org_a', self::B => 'platform_pg_org_b'] as $id => $database) {
            $context = $this->factory->establish(new ResolvedOrganisation(TenantId::fromString($id), new DatabaseLocator('test-cluster', $database, 'env:ORG_TEST')));
            app(OrganisationMigrations::class)->apply($context);
            $context->connection->insert('INSERT INTO organisation_identity (id) VALUES (?)', [$id]);
            $this->contexts[$id] = $context;
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->contexts as $context) {
            $this->factory->release($context);
        }
        foreach (array_keys(DB::getConnections()) as $name) {
            DB::disconnect($name);
        }
        parent::tearDown();
    }

    protected function db(string $organisation): Connection
    {
        return DB::connection($this->contexts[$organisation]->connection->getName());
    }

    protected static function org(string $id): TenantId
    {
        return TenantId::fromString($id);
    }

    protected static function actor(): ActorId
    {
        return ActorId::fromString('test-actor-registrar');
    }

    protected static function at(string $isoUtc): Instant
    {
        return Instant::fromEpochMicros((new \DateTimeImmutable($isoUtc, new \DateTimeZone('UTC')))->getTimestamp() * 1_000_000);
    }

    protected static function timeZone(string $organisation, string $zone = 'Europe/Berlin', string $at = '2026-01-10T12:00:00Z'): OrganisationTimeZone
    {
        return OrganisationTimeZone::establish(self::org($organisation), ZoneId::fromString($zone), self::actor(), self::at($at));
    }

    protected static function existence(string $organisation, int $year = 1990, bool $conflict = false): EstablishedExistence
    {
        return EstablishedExistence::record(
            self::org($organisation),
            CalendarDate::of($year, 5, 17),
            EstablishmentBasis::ExistenceEstablished,
            [EvidenceRef::fromString('minutes-1990-05-17'), EvidenceRef::fromString('register-extract-7')],
            $conflict ? ConflictDeclaration::known(EvidenceRef::fromString('letter-1989')) : ConflictDeclaration::noneKnown(),
            self::actor(),
            self::at('2026-01-11T09:00:00Z'),
        );
    }

    /**
     * Asserts that $sql is refused by a RULE of the database: an integrity constraint (SQLSTATE class 23: check,
     * unique, foreign key, not null) or a trigger's RAISE (P0001). Any other error — a missing table (42P01), a syntax
     * error, a lost connection — fails the assertion, so a refusal is never "proven" by a schema that does not exist.
     */
    protected function assertRefusedByDatabase(Connection $db, string $sql, array $bindings = []): void
    {
        try {
            $db->statement($sql, $bindings);
        } catch (\Illuminate\Database\QueryException $e) {
            $state = (string) ($e->errorInfo[0] ?? $e->getCode());
            self::assertTrue(
                str_starts_with($state, '23') || $state === 'P0001',
                "expected a constraint or trigger refusal, got SQLSTATE {$state}: {$e->getMessage()}",
            );

            return;
        }
        self::fail("the database accepted: {$sql}");
    }
}
