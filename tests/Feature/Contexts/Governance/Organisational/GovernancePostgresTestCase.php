<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\BasisInput;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAnswer;
use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Part;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Governance\Infrastructure\Organisational\PostgresGovernanceStore;
use App\Contexts\Platform\Application\ResolvedOrganisation;
use App\Contexts\Platform\Domain\DatabaseLocator;
use App\Contexts\Platform\Infrastructure\EnvironmentDatabaseLogin;
use App\Contexts\Platform\Infrastructure\OrganisationConnectionFactory;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\OrganisationMigrations;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;
use Tests\Isolated\Pbdigit274\Support\DatabaseIdentityGuard;
use Tests\Support\MembershipPgIsolatedDatabase;
use Tests\Support\PlatformPgIsolatedDatabases;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryFiledDocuments;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryUnitsAsAt;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\StubRecordingAuthority;

/**
 * Governance S3-1c (D-335) on the throwaway cluster only (scripts/testing/membership-pg.sh): two REAL organisation
 * databases (platform_pg_org_a, platform_pg_org_b), migrated with the organisation migration set through Platform's
 * OrganisationMigrations, each with its organisation_identity row. Never the development database.
 */
abstract class GovernancePostgresTestCase extends MembershipPostgresTestCase
{
    protected const A = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    protected const B = '1c8f6b41-5d2e-4e6f-8b4a-3e6d9f2a5b71';
    protected const ROOT_A = '0b9e7a52-0000-5000-8000-000000000001';
    protected const DISTRICT_A = '0b9e7a52-0000-5000-8000-000000000002';
    protected const ROOT_B = '1c8f6b41-0000-5000-8000-000000000001';

    protected OrganisationConnectionFactory $factory;
    /** @var array<string, OrganisationContext> */
    protected array $contexts = [];
    protected InMemoryUnitsAsAt $units;
    protected StubRecordingAuthority $authority;
    protected InMemoryFiledDocuments $documents;
    private int $key = 0;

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
        $this->units = new InMemoryUnitsAsAt();
        $this->units->activate(UnitRef::of(self::A, self::ROOT_A), 0);
        $this->units->activate(UnitRef::of(self::A, self::DISTRICT_A), 0);
        $this->units->activate(UnitRef::of(self::B, self::ROOT_B), 0);
        $this->authority = new StubRecordingAuthority(RecordingAnswer::authorised('authority:registrar'));
        $this->documents = new InMemoryFiledDocuments();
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

    /** By connection NAME, so a forked child (after DB::purge) opens its own connection to the same database. */
    protected function db(string $organisation): Connection
    {
        return DB::connection($this->contexts[$organisation]->connection->getName());
    }

    /** A FRESH store on the organisation's own connection (one per command, as in production). */
    protected function store(string $organisation, ?\Closure $afterWrite = null): PostgresGovernanceStore
    {
        return new PostgresGovernanceStore($this->db($organisation), $afterWrite);
    }

    protected function key(): string
    {
        return 'k-' . ++$this->key;
    }

    protected static function evidence(string $ref = 'evidence:minutes-congress'): BasisInput
    {
        return BasisInput::registrarRecord($ref);
    }

    protected static function assertRecorded(GovernanceOutcome $outcome): void
    {
        self::assertSame(OutcomeKind::Recorded, $outcome->kind, 'refused: ' . ($outcome->violation?->value ?? $outcome->refusal?->value ?? (string) $outcome->detail));
    }

    /** A worked-out Resolution of the organ, recorded directly (RecordResolution's own path is covered in step 2's tests). */
    /** @param array<string, string>|null $content what the part decided (a designate-editor part names person, series, unit: D-361) */
    protected function seedResolution(string $organisation, Organ $organ, string $resolution, string $part, PartType $type, int $day, ?array $content = null): Resolution
    {
        $sitting = SittingRef::of('sitting-' . $resolution, Day::of($day), 'evidence:minutes-' . $resolution);
        $recorded = Resolution::record(ResolutionId::fromString($resolution), TenantId::fromString($organisation), $organ->id(), $sitting, Day::of($day),
            ['evidence:minutes-' . $resolution], PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString($part), $type, $content ?? ['decided' => 'yes'], Day::of($day), CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']))], $organ);
        $this->store($organisation)->commit(TenantId::fromString($organisation), IdempotencyKey::fromString('seed-' . $resolution), 'seed', new Changes(resolutions: [$recorded]), null);

        return $recorded;
    }

    /**
     * S-2a-2 (plan rev 6 §4): a register-attestation part with ANY competence evaluation, an asserted one included
     * (seedResolution seeds worked-out parts only). The sitting is the resolution's own, as an asserted part requires.
     *
     * @param \Closure(SittingRef): CompetenceEvaluation $evaluation
     * @param array<string, string> $content the six attested fields
     */
    protected function seedAttestation(string $organisation, Organ $organ, string $resolution, string $part, int $decisionDay, int $effectiveOn,
        \Closure $evaluation, array $content): Resolution
    {
        $sitting = SittingRef::of('sitting-' . $resolution, Day::of($decisionDay), 'evidence:minutes-' . $resolution);
        $recorded = Resolution::record(ResolutionId::fromString($resolution), TenantId::fromString($organisation), $organ->id(), $sitting, Day::of($decisionDay),
            ['evidence:procedure-' . $resolution], PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString($part), PartType::AttestRegisterPackage, $content, Day::of($effectiveOn), $evaluation($sitting))], $organ);
        $this->store($organisation)->commit(TenantId::fromString($organisation), IdempotencyKey::fromString('seed-' . $resolution), 'seed', new Changes(resolutions: [$recorded]), null);

        return $recorded;
    }

    protected function organ(string $organisation, string $id = 'cc'): Organ
    {
        return $this->store($organisation)->findOrgan(TenantId::fromString($organisation), OrganId::fromString($id)) ?? throw new \LogicException('no organ ' . $id);
    }

    /** @return array<string, int> row counts of every Governance table and of the outbox */
    protected function counts(string $organisation): array
    {
        $out = [];
        foreach (['gov_organs', 'gov_organ_attachments', 'gov_positions', 'gov_tenures', 'gov_resolutions', 'gov_founding_registrars', 'gov_recordings', 'gov_decision_log', 'outbox_events'] as $table) {
            $out[$table] = (int) $this->db($organisation)->selectOne("SELECT count(*) AS n FROM {$table}")->n;
        }

        return $out;
    }
}
