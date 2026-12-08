<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImport;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImportHandler;
use App\Contexts\Organisation\Application\Import\ImportExecutionResult;
use App\Contexts\Organisation\Application\Import\ImportIdentifiers;
use App\Contexts\Organisation\Application\Import\Ports\AttestedMembershipRecorder;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\RecorderAnswer;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Organisation\Infrastructure\Import\PostgresSessionImportLock;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;

/**
 * S-5 Step 7, slice 7.2 (PBDIGIT-433; plan docs/plans/20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md Rev 2.1
 * §C.2 items 10–12; D-513 J-8, D-519) on the throwaway cluster, through the PRODUCTION wiring:
 * - the two-connection race at the handler (the lock held by another backend);
 * - two packages carrying one member number, interleaved and sequential, each with its single outcome;
 * - organisation B untouched by an import of A, end to end.
 * Staged only by a one-shot test-only recorder override (`instance()`) and a second connection; no production seam.
 * Synthetic data only.
 */
final class ImportConcurrencyIsolationPostgresTest extends AttestationReadsPostgresTestCase
{
    private const SECOND = 's5_concurrency_second_backend';

    protected function setUp(): void
    {
        parent::setUp();
        $this->establishOrgan(self::A);
        $this->route(self::A);
        app(OrganisationTimeZoneRepository::class)->save(self::timeZone(self::A, 'Europe/Berlin', '2026-01-10T12:00:00Z'), null);
        $config = $this->db(self::A)->getConfig();
        unset($config['name']);
        config(['database.connections.' . self::SECOND => $config]);
        DB::purge(self::SECOND);
    }

    protected function tearDown(): void
    {
        $this->app->forgetInstance(AttestedMembershipRecorder::class);
        DB::purge(self::SECOND);
        parent::tearDown();
    }

    // ---- fixtures ---------------------------------------------------------------------------------------------------

    private function submitAndAttest(string $organisation, string $package, PackageRow ...$rows): void
    {
        $this->route($organisation);
        $p = RegisterPackage::submit($package, '2026-11-01', ...$rows);
        $fp = new JcsPackageFingerprint();
        $v = ValidationSnapshot::of('snap-' . $package, $p, $fp->package($p), RegisterValidation::validate($p, []));
        app(ImportStore::class)->save(self::org($organisation), $p, $fp->package($p), $v, $fp->snapshot($v));
        $this->seedAttestation($organisation, 'res-' . $package, 'p-att', GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 21),
            ['package' => $package, 'packageFingerprint' => $fp->package($p), 'referenceDate' => '2026-11-01',
                'snapshot' => $v->id, 'snapshotFingerprint' => $fp->snapshot($v), 'validationVersion' => $v->validationVersion]);
    }

    private function execute(string $package, string $organisation = self::A): ImportExecutionResult
    {
        $this->route($organisation);

        return app(ExecuteAttestedImportHandler::class)->handle(
            new ExecuteAttestedImport(self::org($organisation), $package, 'res-' . $package, 'p-att', ActorId::fromString('importer-1')));
    }

    /** @return array{result: ?string, reason: ?string} */
    private function latest(string $package, string $row): array
    {
        $r = $this->db(self::A)->selectOne('SELECT result, reason FROM org_import_row_results WHERE package = ? AND row_id = ? ORDER BY seq DESC LIMIT 1', [$package, $row]);

        return ['result' => $r?->result, 'reason' => $r?->reason];
    }

    /** @return list<string> the person-record entries holding $number in A */
    private function holdersOf(string $number): array
    {
        return array_map(static fn (object $r): string => $r->entry,
            $this->db(self::A)->select('SELECT entry FROM org_member_numbers WHERE member_number = ?', [$number]));
    }

    /** A second backend on A's database, with its own session lock (as PostgresImportRunLockTest::lockTwo). */
    private function lockOnSecondBackend(): PostgresSessionImportLock
    {
        $second = DB::connection(self::SECOND);

        return new PostgresSessionImportLock(new class($second) implements RoutedOrganisationConnection {
            public function __construct(private readonly Connection $connection)
            {
            }

            public function connectionFor(TenantId $organisation): Connection
            {
                if ($organisation->value() !== '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60') {
                    throw new NotTheRoutedOrganisation('test routing: organisation A only');
                }

                return $this->connection;
            }
        });
    }

    /** @return array<string, string> table → its rows' digest, for every base table of $organisation's database */
    private function fingerprintOfDatabase(string $organisation): array
    {
        $db = $this->db($organisation);
        $out = [];
        foreach ($db->select("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public' AND table_type = 'BASE TABLE' ORDER BY table_name") as $t) {
            $name = (string) $t->table_name;
            $out[$name] = (string) $db->selectOne("SELECT count(*)::text || ':' || coalesce(md5(string_agg(x::text, '|' ORDER BY x::text)), '-') AS d FROM \"$name\" x")->d;
        }

        return $out;
    }

    // ---- C.2 item 10: the two-connection race at the handler --------------------------------------------------------

    public function test_while_another_backend_holds_the_package_lock_the_import_is_run_in_progress_and_records_nothing(): void
    {
        $this->submitAndAttest(self::A, 'race-pkg', new PackageRow('r-001', 'M-5001', null, '2020-01-15', '2027-01-14', null));
        $second = $this->lockOnSecondBackend();
        $this->assertNotSame((int) $this->db(self::A)->selectOne('SELECT pg_backend_pid() AS p')->p,
            (int) DB::connection(self::SECOND)->selectOne('SELECT pg_backend_pid() AS p')->p,
            'D-520 R7-6: a genuinely different backend (the same session would refuse too, through HELD_HERE)');
        $lease = $second->acquire(self::org(self::A), 'race-pkg');
        $this->assertNotNull($lease, 'the second backend holds the package lock');

        $refused = $this->execute('race-pkg');

        $this->assertTrue($refused->isRunInProgress(), 'the handler on the first backend is refused');
        $this->assertSame([0, 0, 0], [
            (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_import_runs WHERE package = ?', ['race-pkg'])->n,
            (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_import_row_intents WHERE package = ?', ['race-pkg'])->n,
            (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_person_records WHERE import_package = ?', ['race-pkg'])->n,
        ], 'nothing recorded: no run, no intent, no person');

        $second->release($lease);
        $after = $this->execute('race-pkg');

        $this->assertSame([RunState::Completed, 'recorded'], [$after->state, $this->latest('race-pkg', 'r-001')['result']], 'after the release, a run succeeds');
    }

    // ---- C.2 item 11: two packages carrying one member number --------------------------------------------------------

    public function test_interleaved_package_two_takes_the_number_first_so_package_ones_row_is_refused_by_s3(): void
    {
        // package 1: r-001 (its own number) then r-002 (the shared M-6000); package 2: r-001 (the shared M-6000)
        $this->submitAndAttest(self::A, 'pkg-one', new PackageRow('r-001', 'M-6001', null, '2020-01-15', '2027-01-14', null),
            new PackageRow('r-002', 'M-6000', null, '2020-01-15', '2027-01-14', null));
        $this->submitAndAttest(self::A, 'pkg-two', new PackageRow('r-001', 'M-6000', null, '2021-01-15', '2027-01-14', null));
        $package2 = null;
        // one-shot, targeted (D-520 R7-7): on package 1's S-4 call FOR r-001, import package 2 completely, then send it
        $this->app->instance(AttestedMembershipRecorder::class, new InterleaveRecorder(app(AttestedMembershipRecorder::class),
            ImportIdentifiers::for(self::org(self::A), 'pkg-one', 'r-001')->memberIdIfNew(),
            function () use (&$package2): void {
                $package2 = $this->execute('pkg-two');
            }));

        $package1 = $this->execute('pkg-one');

        $this->assertSame([RunState::Completed, 'recorded'], [$package2?->state, $this->latest('pkg-two', 'r-001')['result']], 'package 2 took M-6000');
        $this->assertSame(['changed-since-attestation', 'member-number-held-by-another-record'], array_values($this->latest('pkg-one', 'r-002')),
            'package 1\'s shared row reached S-3 after package 2 took the number: S-3 refused it (re-validation ran before)');
        $this->assertSame([RunState::Completed, 'recorded'], [$package1->state, $this->latest('pkg-one', 'r-001')['result']]);
        $this->assertCount(1, $this->holdersOf('M-6000'), 'exactly one person holds the number');
        $this->assertSame(2, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_memberships')->n, 'pkg-one r-001 and pkg-two r-001');
    }

    public function test_sequential_the_second_package_is_refused_at_re_validation_number_already_held(): void
    {
        $this->submitAndAttest(self::A, 'seq-one', new PackageRow('r-001', 'M-7000', null, '2020-01-15', '2027-01-14', null));
        $this->submitAndAttest(self::A, 'seq-two', new PackageRow('r-001', 'M-7000', null, '2021-01-15', '2027-01-14', null));

        $this->assertSame(RunState::Completed, $this->execute('seq-one')->state);
        $second = $this->execute('seq-two');

        $this->assertSame(RunState::Completed, $second->state, 'a final row; the run completes');
        $this->assertSame(['changed-since-attestation', 'number-already-held'], array_values($this->latest('seq-two', 'r-001')),
            'both were attested before either ran; package 2 is refused at re-validation, before S-3');
        $this->assertSame(0, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_person_records WHERE import_package = ?', ['seq-two'])->n,
            'no person was recorded for package 2');
        $this->assertCount(1, $this->holdersOf('M-7000'));
        $this->assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_memberships')->n);
    }

    // ---- C.2 item 12: organisation B untouched -----------------------------------------------------------------------

    public function test_an_import_of_a_leaves_every_table_of_b_unchanged(): void
    {
        // B has its own organ, zone, package and a completed import, so its tables are not empty
        $this->establishOrgan(self::B);
        $this->route(self::B);
        app(OrganisationTimeZoneRepository::class)->save(self::timeZone(self::B, 'Europe/Berlin', '2026-01-10T12:00:00Z'), null);
        $this->submitAndAttest(self::B, 'b-pkg', new PackageRow('r-001', 'M-8000', null, '2020-01-15', '2027-01-14', null));
        $this->assertSame(RunState::Completed, $this->execute('b-pkg', self::B)->state);
        $this->submitAndAttest(self::A, 'a-pkg', new PackageRow('r-001', 'M-8000', null, '2020-01-15', '2027-01-14', null));
        $before = $this->fingerprintOfDatabase(self::B);
        $this->assertGreaterThan(0, (int) explode(':', $before['org_memberships'])[0], 'B holds a membership of its own');

        $this->assertSame(RunState::Completed, $this->execute('a-pkg')->state, 'A imports the same member number: no clash across organisations');

        $this->assertSame($before, $this->fingerprintOfDatabase(self::B), 'every table of B, row by row, is unchanged');
        $this->assertSame('recorded', $this->latest('a-pkg', 'r-001')['result']);
    }
}

/** One-shot, targeted: on the S-4 call for the named row (by its member id), run `$before`, then send the intent unchanged. */
final class InterleaveRecorder implements AttestedMembershipRecorder
{
    private bool $armed = true;

    public function __construct(private readonly AttestedMembershipRecorder $inner, private readonly string $targetMemberId,
        private readonly \Closure $before)
    {
    }

    public function fingerprintOf(TenantId $organisation, RowIntent $intent): string
    {
        return $this->inner->fingerprintOf($organisation, $intent);
    }

    public function record(TenantId $organisation, RowIntent $intent): RecorderAnswer
    {
        if ($this->armed && $intent->memberIdIfNew === $this->targetMemberId) {
            $this->armed = false;                                    // disarmed first: package 2's own S-4 calls pass straight through
            ($this->before)();
        }

        return $this->inner->record($organisation, $intent);
    }
}
