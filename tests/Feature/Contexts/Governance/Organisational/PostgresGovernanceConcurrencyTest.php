<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\ApplicationRefusal;
use App\Contexts\Governance\Application\Organisational\AttachUnit;
use App\Contexts\Governance\Application\Organisational\AttachUnitHandler;
use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrar;
use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrarHandler;
use App\Contexts\Governance\Application\Organisational\CreatePosition;
use App\Contexts\Governance\Application\Organisational\CreatePositionHandler;
use App\Contexts\Governance\Application\Organisational\EndOrgan;
use App\Contexts\Governance\Application\Organisational\EndOrganHandler;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\ConcurrentChange;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * S3-1c step 3 (F-1; D-335; plan §4 item 4, §5 task 5): concurrency on the REAL organisation database.
 * - a lost update is impossible: a write based on an outdated load is refused (version compare-and-set);
 * - uniqueness is enforced by the database, not by check-then-act: concurrent PROCESSES (pcntl_fork, each with its own
 *   connection, released together) can never produce two holders of an exclusive office, two founding registrars, two
 *   committees with one id, or two recordings of one key;
 * - a loser is refused cleanly (never an error) and a retry is evaluated again.
 */
final class PostgresGovernanceConcurrencyTest extends GovernancePostgresTestCase
{
    private const PROCESSES = 4;

    protected function setUp(): void
    {
        parent::setUp();
        if (!function_exists('pcntl_fork')) {
            $this->markTestSkipped('pcntl is not available');
        }
    }

    private function establish(string $id = 'cc', ?string $key = null): GovernanceOutcome
    {
        $s = $this->store(self::A);

        return (new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan(self::A, $id, [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, $key ?? $this->key()));
    }

    /** @return list<array{0: string, 1?: string}> each child's outcome: [kind, refusal|violation] or ['error', message] */
    private function race(\Closure $work): array
    {
        $dir = sys_get_temp_dir() . '/gov-race-' . Str::random(8);
        mkdir($dir);
        $barrier = "$dir/go";
        $name = $this->contexts[self::A]->connection->getName();
        DB::disconnect($name);

        $pids = [];
        for ($c = 0; $c < self::PROCESSES; $c++) {
            $pid = pcntl_fork();
            if ($pid === 0) {
                DB::purge($name);
                $deadline = microtime(true) + 5;
                while (!file_exists($barrier) && microtime(true) < $deadline) {
                    usleep(200);
                }
                try {
                    $o = $work($c);
                    $result = [$o->kind->value, $o->refusal?->value ?? $o->violation?->value ?? ''];
                } catch (\Throwable $e) {
                    $result = ['error', $e::class . ': ' . $e->getMessage()];
                }
                file_put_contents("$dir/$c.json", json_encode($result));
                DB::disconnect($name);
                posix_kill(posix_getpid(), SIGKILL);
            }
            $pids[] = $pid;
        }
        usleep(50_000);
        touch($barrier);
        foreach ($pids as $pid) {
            pcntl_waitpid($pid, $status);
        }
        DB::purge($name);

        $results = [];
        for ($c = 0; $c < self::PROCESSES; $c++) {
            $results[] = json_decode((string) @file_get_contents("$dir/$c.json"), true) ?? ['error', 'no result'];
        }
        array_map('unlink', glob("$dir/*") ?: []);
        rmdir($dir);

        return $results;
    }

    /** @param list<array> $results */
    private function assertOneWinnerAndCleanLosers(array $results, array $acceptedRefusals): void
    {
        $this->assertSame([], array_values(array_filter($results, static fn ($r) => $r[0] === 'error')), 'no error: ' . json_encode($results));
        $this->assertCount(1, array_filter($results, static fn ($r) => $r[0] === OutcomeKind::Recorded->value), 'one winner: ' . json_encode($results));
        foreach ($results as $r) {
            if ($r[0] !== OutcomeKind::Recorded->value) {
                $this->assertContains($r[1], $acceptedRefusals, 'a clean refusal: ' . json_encode($r));
            }
        }
    }

    public function test_a_write_based_on_an_outdated_load_is_refused_and_changes_nothing(): void
    {
        self::assertRecorded($this->establish());
        $t = TenantId::fromString(self::A);
        $first = $this->store(self::A);
        $second = $this->store(self::A);
        $organOfFirst = $first->findOrgan($t, OrganId::fromString('cc'));
        $organOfSecond = $second->findOrgan($t, OrganId::fromString('cc'));

        $organOfSecond->attach(UnitRef::of(self::A, self::DISTRICT_A), Day::of(20), \App\Contexts\Governance\Domain\Organisational\Basis::registrarRecord('e'),
            \App\Contexts\Governance\Domain\Organisational\ActiveUnits::asAt($t, Day::of(20), UnitRef::of(self::A, self::ROOT_A), UnitRef::of(self::A, self::DISTRICT_A)));
        $second->commit($t, IdempotencyKey::fromString('second'), 'f2', new Changes(organs: [$organOfSecond], events: $organOfSecond->releaseEvents()), 'e');
        $before = $this->counts(self::A);

        $organOfFirst->end(Day::of(30), \App\Contexts\Governance\Domain\Organisational\Basis::registrarRecord('e'));
        try {
            $first->commit($t, IdempotencyKey::fromString('first'), 'f1', new Changes(organs: [$organOfFirst], events: $organOfFirst->releaseEvents()), 'e');
            $this->fail('the outdated write must be refused');
        } catch (ConcurrentChange) {
            $this->assertTrue(true);
        }

        $this->assertSame($before, $this->counts(self::A), 'nothing of the losing write remains');
        $stored = $this->store(self::A)->findOrgan($t, OrganId::fromString('cc'));
        $this->assertNull($stored?->endedOn(), 'the lost update did not happen');
        $this->assertCount(2, $stored?->attachmentsAt(Day::of(25)), 'the winning write is intact');
    }

    public function test_concurrent_appointments_to_one_exclusive_office_give_exactly_one_holder(): void
    {
        self::assertRecorded($this->establish());
        $s = $this->store(self::A);
        self::assertRecorded((new CreatePositionHandler($s, $s, $s, $s, $this->authority))
            ->handle(new CreatePosition(self::A, 'chair', 'cc', PositionKindInput::ordinary('Chair'), true, 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));

        $results = $this->race(function (int $c): GovernanceOutcome {
            $s = $this->store(self::A);

            return (new StartTenureHandler($s, $s, $s, $s, $this->authority))
                ->handle(new StartTenure(self::A, 'chair', "t-$c", "P-$c", 11, null, self::evidence(), 'P-registrar', 'registrar', 200, "appoint-$c"));
        });

        $this->assertOneWinnerAndCleanLosers($results, [ApplicationRefusal::ConcurrentChange->value, 'exclusive_office_occupied']);
        $this->assertSame(1, (int) $this->db(self::A)->selectOne("SELECT count(*) AS n FROM gov_tenures WHERE position_id = 'chair'")->n, 'G-I1 on the database');
    }

    public function test_concurrent_founding_registrars_give_exactly_one(): void
    {
        $this->documents->file(TenantId::fromString(self::A), 'doc:statutes');
        $this->documents->file(TenantId::fromString(self::A), 'doc:naming');

        $results = $this->race(function (int $c): GovernanceOutcome {
            $s = $this->store(self::A);

            return (new BootstrapFoundingRegistrarHandler($s, $this->documents, $s))
                ->handle(new BootstrapFoundingRegistrar(self::A, 'registrar', "P-$c", 1, 'doc:statutes', 'doc:naming', "boot-$c"));
        });

        $this->assertOneWinnerAndCleanLosers($results, [ApplicationRefusal::ConcurrentChange->value, ApplicationRefusal::FoundingRegistrarAlreadyRecorded->value]);
        $this->assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM gov_founding_registrars')->n);
    }

    public function test_concurrent_committees_with_one_id_give_exactly_one(): void
    {
        $results = $this->race(fn (int $c): GovernanceOutcome => $this->establish('cc', "est-$c"));

        $this->assertOneWinnerAndCleanLosers($results, [ApplicationRefusal::ConcurrentChange->value, ApplicationRefusal::IdAlreadyUsed->value]);
        $this->assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM gov_organs')->n);
        $this->assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM gov_organ_attachments')->n);
    }

    public function test_one_key_sent_concurrently_is_recorded_once_and_a_retry_replays(): void
    {
        $results = $this->race(fn (int $c): GovernanceOutcome => $this->establish('cc', 'same-key'));

        $this->assertSame([], array_values(array_filter($results, static fn ($r) => $r[0] === 'error')), json_encode($results));
        $this->assertCount(1, array_filter($results, static fn ($r) => $r[0] === OutcomeKind::Recorded->value), json_encode($results));
        foreach ($results as $r) {
            $this->assertContains($r[0] . ':' . $r[1], ['recorded:', 'replayed:', 'refused:' . ApplicationRefusal::ConcurrentChange->value, 'refused:' . ApplicationRefusal::IdAlreadyUsed->value], json_encode($r));
        }
        $this->assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM gov_recordings')->n);
        $this->assertSame(OutcomeKind::Replayed, $this->establish('cc', 'same-key')->kind, 'a retry of the same key replays');
    }

    public function test_concurrent_end_and_attach_of_one_committee_never_both_apply(): void
    {
        self::assertRecorded($this->establish());

        $results = $this->race(function (int $c): GovernanceOutcome {
            $s = $this->store(self::A);
            if ($c % 2 === 0) {
                return (new AttachUnitHandler($s, $s, $this->units, $s, $this->authority))
                    ->handle(new AttachUnit(self::A, 'cc', self::DISTRICT_A, 20, self::evidence(), 'P-registrar', 'registrar', 200, "attach-$c"));
            }

            return (new EndOrganHandler($s, $s, $s, $s, $this->authority))
                ->handle(new EndOrgan(self::A, 'cc', 30, self::evidence(), 'P-registrar', 'registrar', 200, "end-$c"));
        });

        $this->assertSame([], array_values(array_filter($results, static fn ($r) => $r[0] === 'error')), json_encode($results));
        $organ = $this->store(self::A)->findOrgan(TenantId::fromString(self::A), OrganId::fromString('cc'));
        $attached = (int) $this->db(self::A)->selectOne("SELECT count(*) AS n FROM gov_organ_attachments WHERE unit_id = ?", [self::DISTRICT_A])->n;
        $this->assertLessThanOrEqual(1, $attached, 'B-1 on the database: at most one district period');
        $this->assertSame((int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM gov_recordings')->n - 1,
            count(array_filter($results, static fn ($r) => $r[0] === OutcomeKind::Recorded->value)), 'every recorded outcome has exactly one recording');
        $this->assertNotNull($organ);
    }
}
