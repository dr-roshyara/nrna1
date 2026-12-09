<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Published;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Membership\Application\Organisational\EndMembership;
use App\Contexts\Membership\Application\Organisational\EndMembershipHandler;
use App\Contexts\Membership\Application\Organisational\Ports\MemberRepositoryPort;
use App\Contexts\Membership\Application\Organisational\SuspendMembership;
use App\Contexts\Membership\Application\Organisational\SuspendMembershipHandler;
use App\Contexts\Membership\Domain\Organisational\PersonRef;
use App\Contexts\Membership\Infrastructure\Organisational\LedgerClockReader;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImport;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImportHandler;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\People\RecordPerson;
use App\Contexts\Organisation\Application\People\RecordPersonHandler;
use App\Contexts\Organisation\Application\Published\MemberOfScope;
use App\Contexts\Organisation\Application\Published\MembersOfScopeAnswer;
use App\Contexts\Organisation\Application\Published\MembersOfScopeAsAt;
use App\Contexts\Organisation\Application\Published\MembersOfScopeRefusal;
use App\Contexts\Organisation\Application\Published\RootUnitIdentity;
use App\Contexts\Organisation\Application\Published\ScopeInterval;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use Tests\Feature\Contexts\Organisation\Import\AttestationReadsPostgresTestCase;
use Tests\Support\ScriptedLedgerClockReader;
use Tests\Unit\Contexts\Membership\Application\Organisational\Support\FakeAuthority;

/**
 * PBDIGIT-445 K-4a.2 (plan Rev 2.2 §7 K-4a.2; D-536, D-542): `MembersOfScopeAsAt` END TO END on the routed organisation's
 * own database, through the production wiring — S-5's attested import (Organisation person records with R, Membership
 * facts through S-4), Membership's real End and Suspend, the calendar's real zone rules (Europe/Berlin), the C2 adapter.
 *
 * τ is PINNED: Membership's ledger clock is scripted (epoch microseconds from 2026-11-24T08:00Z), so the dates never
 * drift with the real day (review P445-18). Two τ: 2026-11-24T12:00Z (d = 2026-11-24) and 2026-11-25T12:00Z (d =
 * 2026-11-25), the day Bea's membership ends. Synthetic data only.
 *
 * Test fixtures, stated (K-4a.2b, review K42R-5): instance-bound are the SCRIPTED `LedgerClockReader`, the production
 * `PostgresServedOrganisationRepository` on `platform_central` (A registered as operational, the M-1 and S-6e
 * precedent) and the test's `OrganisationConnectionFactory`; Membership's End and Suspend handlers are built with
 * `FakeAuthority` (a unit-test double: the authority check is not exercised here; Membership PG precedent). The query,
 * the adapter, C2, the routed repositories, the registry check and the calendar are the production classes.
 * Ada carries two of the plan's expectations at once (in force AND suspended on d; K42R-4).
 */
final class MembersOfScopeAsAtPostgresTest extends AttestationReadsPostgresTestCase
{
    private const PACKAGE = 'synthetic-k4a-2026-11';
    private const TAU_24 = 1_795_521_600_000_000;   // 2026-11-24T12:00:00Z
    private const TAU_25 = 1_795_608_000_000_000;   // 2026-11-25T12:00:00Z
    private int $ledgerNow = 1_795_507_200_000_000;   // 2026-11-24T08:00:00Z: every recording reads after this

    protected function setUp(): void
    {
        parent::setUp();
        // Membership's real source-of-truth check (RegistryRoutedLedgerSource → Platform's registry) answers "ledger" only
        // for an OPERATIONAL served organisation: register A as one (the M-1 routing test's and S-6e's precedent)
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--database' => 'platform_central', '--force' => true, '--path' => [
            'database/migrations/2026_11_13_170000_create_platform_served_organisations.php',
            'database/migrations/2026_11_14_310000_add_founding_application_to_platform_served_organisations.php',
        ]]);
        $registry = new \App\Contexts\Platform\Infrastructure\PostgresServedOrganisationRepository(\Illuminate\Support\Facades\DB::connection('platform_central'));
        $registry->add(self::operational(self::A, new \App\Contexts\Platform\Domain\DatabaseLocator('test-cluster', 'platform_pg_org_a', 'env:ORG_TEST')));
        $this->app->instance(\App\Contexts\Platform\Application\Ports\ServedOrganisationRepository::class, $registry);
        $this->app->instance(\App\Contexts\Platform\Infrastructure\OrganisationConnectionFactory::class, $this->factory);
        $this->app->instance(LedgerClockReader::class, new ScriptedLedgerClockReader(fn (): int => ++$this->ledgerNow));
        $this->route(self::A);
        $this->establishOrgan(self::A);
        app(OrganisationTimeZoneRepository::class)->save(self::timeZone(self::A, 'Europe/Berlin', '2026-01-10T12:00:00Z'), null);
    }

    private static function operational(string $id, \App\Contexts\Platform\Domain\DatabaseLocator $locator): \App\Contexts\Platform\Domain\ServedOrganisation
    {
        $o = \App\Contexts\Platform\Domain\ServedOrganisation::register(self::org($id), new \App\Contexts\Platform\Domain\FoundingApplication('founding-evidence:test',
            '7e6d5c4b-3a29-4180-9f8e-7d6c5b4a3921', ['1a2b3c4d-5e6f-4a7b-8c9d-0e1f2a3b4c5d']));
        $o->recordCounterpartyVerified(new \App\Contexts\Platform\Domain\CounterpartyVerification('agreement:' . $id));
        $o->recordServiceOperationGrant(new \App\Contexts\Platform\Domain\ServiceOperationGrant('terms-2026-11', new \DateTimeImmutable('2026-11-14T10:00:00Z'), 'account:1', [str_repeat('a', 64)]));
        $o->startProvisioning();
        $o->assignLocator($locator);
        $o->markSchemaCurrent();
        $o->markOperational(new \App\Contexts\Platform\Domain\OperationalReadiness(true, true, true, 1));

        return $o;
    }

    private static function day(string $iso): int
    {
        return intdiv((new \DateTimeImmutable($iso . 'T00:00:00Z'))->getTimestamp(), 86_400);
    }

    /** S-5: Ada (term to 2027-01-14), Bea (term ended 2025-12-31: lapsed), Cy (no term: covered, not in force, D-390). */
    private function importTheRegister(): void
    {
        $p = RegisterPackage::submit(self::PACKAGE, '2026-11-01',
            new PackageRow('r-001', 'M-1001', 'Ada Example', '2020-01-15', '2027-01-14', null),
            new PackageRow('r-002', 'M-1002', 'Bea Example', '2019-01-01', '2025-12-31', null),
            new PackageRow('r-003', 'M-1003', 'Cy Example', '2021-06-01', null, null),
        );
        $fp = new JcsPackageFingerprint();
        $v = ValidationSnapshot::of('snap-k4a', $p, $fp->package($p), RegisterValidation::validate($p, []));
        app(ImportStore::class)->save(self::org(self::A), $p, $fp->package($p), $v, $fp->snapshot($v));
        $this->seedAttestation(self::A, 'res-k4a', 'p-att', GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 21),
            ['package' => self::PACKAGE, 'packageFingerprint' => $fp->package($p), 'referenceDate' => '2026-11-01',
                'snapshot' => $v->id, 'snapshotFingerprint' => $fp->snapshot($v), 'validationVersion' => $v->validationVersion]);
        $this->route(self::A);
        $result = app(ExecuteAttestedImportHandler::class)->handle(new ExecuteAttestedImport(self::org(self::A), self::PACKAGE, 'res-k4a', 'p-att', ActorId::fromString('importer-1')));
        $this->assertTrue($result->isExecuted(), 'the import ran: ' . ($result->refusal?->value ?? '-'));
    }

    private function refOf(string $row): string
    {
        return $this->db(self::A)->selectOne('SELECT person_ref FROM org_person_records WHERE import_package = ? AND import_row = ?', [self::PACKAGE, $row])->person_ref;
    }

    /** @return array{string, string} the membership id and its admission fact id, as Membership holds them */
    private function membershipOf(string $ref): array
    {
        $member = app(MemberRepositoryPort::class)->findByHolder(self::org(self::A), PersonRef::fromString($ref));

        return [$member->id()->value(), $member->log()[0]->fact()->id()->value()];
    }

    private function suspendAda(string $ref): void
    {
        [$id] = $this->membershipOf($ref);
        $outcome = (new SuspendMembershipHandler(app(MemberRepositoryPort::class), new FakeAuthority()))->handle(new SuspendMembership(self::A, $id, 'S-ADA',
            self::day('2026-11-20'), self::day('2026-11-20'), self::day('2026-12-05'), 'board-secretary', null, 'k-suspend-ada'));
        $this->assertTrue($outcome->isAppended(), 'Ada suspended');
    }

    private function endBeaOnThe25th(string $ref): void
    {
        [$id, $admission] = $this->membershipOf($ref);
        $outcome = (new EndMembershipHandler(app(MemberRepositoryPort::class), new FakeAuthority()))->handle(new EndMembership(self::A, $id, 'E-BEA', $admission,
            self::day('2026-11-25'), self::day('2026-11-25'), 'resignation', 'board-secretary', null, 'k-end-bea'));   // effective ≤ decision date (Member::decideEnd)
        $this->assertTrue($outcome->isAppended(), 'Bea ended, effective 2026-11-25: ' . ($outcome->domainRefusal()?->value ?? $outcome->applicationRefusal()?->value ?? '-'));
    }

    private function members(int $tau): MembersOfScopeAnswer
    {
        $this->route(self::A);
        $this->ledgerNow = max($this->ledgerNow, self::TAU_25 + 1_000);   // the closing step reads beyond τ

        return app(MembersOfScopeAsAt::class)->membersOf(self::org(self::A), RootUnitIdentity::rootUnitId(self::org(self::A)), $tau);
    }

    /** @param list<ScopeInterval> $i @return list<array{string, ?string}> */
    private static function raw(array $i): array
    {
        return array_map(static fn (ScopeInterval $s): array => [$s->from, $s->to], $i);
    }

    /** @param list<MemberOfScope> $members @return array<string, MemberOfScope> */
    private static function byRef(array $members): array
    {
        $out = [];
        foreach ($members as $m) {
            $out[$m->personRef] = $m;
        }

        return $out;
    }

    public function test_k4a2_the_audience_end_to_end_on_the_organisations_own_database(): void
    {
        $this->importTheRegister();
        [$ada, $bea, $cy] = [$this->refOf('r-001'), $this->refOf('r-002'), $this->refOf('r-003')];
        $this->suspendAda($ada);
        $this->endBeaOnThe25th($bea);
        $this->route(self::A);
        $noMembership = app(RecordPersonHandler::class)->handle(new RecordPerson(self::org(self::A), 'key-no-membership', 'Di Example', null, null, null, null))->personRef;

        $on24 = $this->members(self::TAU_24);

        $this->assertTrue($on24->isComplete(), 'refused: ' . ($on24->refusal()?->value ?? '-'));
        $this->assertSame('2026-11-24', $on24->localDate(), 'the organisation-local date of τ (Europe/Berlin)');
        $this->assertGreaterThanOrEqual(self::TAU_24, $on24->closedThroughMicros());
        $m = self::byRef($on24->members());
        $expected = [$ada, $bea, $cy];
        sort($expected);
        $this->assertSame($expected, array_keys($m), 'Ada (in force, suspended), Bea (lapsed), Cy (no term): members; the person without a membership is not; ascending R');
        $this->assertArrayNotHasKey($noMembership, $m);

        $this->assertSame([['2020-01-15', null]], self::raw($m[$ada]->coverage));
        $this->assertSame([['2020-01-15', '2027-01-14']], self::raw($m[$ada]->inForce), 'Ada in force for her term');
        $this->assertSame([['2026-11-20', '2026-12-05']], self::raw($m[$ada]->suspended), 'Ada suspended on d: still a member');
        $this->assertSame([['2019-01-01', '2026-11-25']], self::raw($m[$bea]->coverage), 'Bea covered until her end');
        $this->assertSame([['2019-01-01', '2025-12-31']], self::raw($m[$bea]->inForce), 'Bea lapsed on d: inside coverage, not in force');
        $this->assertSame([['2021-06-01', null]], self::raw($m[$cy]->coverage), 'Cy: a termless row is covered');
        $this->assertSame([], self::raw($m[$cy]->inForce), '… and not in force (D-390)');

        $on25 = $this->members(self::TAU_25);

        $this->assertSame('2026-11-25', $on25->localDate());
        $later = array_keys(self::byRef($on25->members()));
        $expected = [$ada, $cy];
        sort($expected);
        $this->assertSame($expected, $later, 'Bea ended effective 2026-11-25: the end day itself is outside [from, to)');

        // O-3: the count of records without R is asserted here, never computed at run time
        $this->assertSame([4, 0], [(int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_person_records WHERE person_ref IS NOT NULL')->n,
            (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_person_records WHERE person_ref IS NULL')->n],
            'four R carried (three imported, one recorded without a membership); no record without R');
    }

    public function test_k4a2_a_unit_other_than_the_root_is_refused_on_the_real_wiring(): void
    {
        $this->route(self::A);

        $answer = app(MembersOfScopeAsAt::class)->membersOf(self::org(self::A), 'unit:below-the-root', self::TAU_24);

        $this->assertSame(MembersOfScopeRefusal::UnitNotSupported, $answer->refusal());
    }

    public function test_k4a2_tau_beyond_the_ledgers_boundary_is_refused_never_empty(): void
    {
        $this->importTheRegister();
        $this->route(self::A);
        $this->ledgerNow = self::TAU_24 - 1_000_000;   // the closing step can close only to before τ

        $answer = app(MembersOfScopeAsAt::class)->membersOf(self::org(self::A), RootUnitIdentity::rootUnitId(self::org(self::A)), self::TAU_24);

        $this->assertSame(MembersOfScopeRefusal::BoundaryNotClosed, $answer->refusal());
        $this->assertLessThan(self::TAU_24, $answer->closedThroughMicros(), 'the refusal carries the boundary reached');
    }
}
