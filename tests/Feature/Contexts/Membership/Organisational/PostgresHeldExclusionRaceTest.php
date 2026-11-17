<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Membership\Organisational;

use App\Contexts\Membership\Application\Organisational\AdmitMember;
use App\Contexts\Membership\Application\Organisational\AdmitMemberHandler;
use App\Contexts\Membership\Application\Organisational\Ports\OrganisationCalendar;
use App\Contexts\Membership\Application\Organisational\Push\ApplyPushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedCompetence;
use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushOutcomeStatus;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Membership\Infrastructure\Organisational\DueScheduledResignations;
use App\Contexts\Membership\Infrastructure\Organisational\HeldExclusionExecutor;
use App\Contexts\Membership\Infrastructure\Organisational\LedgerClockCloser;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresHeldPartStore;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresLedgerClockReader;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberOfFact;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberRepository;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresPushReceiptStore;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Group;
use Tests\Unit\Contexts\Membership\Application\Organisational\Support\FakeAuthority;

/**
 * PBDIGIT-354 S2-6b-2 (D-259, D-270, D-272; R-6): the executor and a cancelling annulment race for a held part's ONE
 * final outcome. Real concurrent processes (pcntl_fork), each with its own PostgreSQL connection and the real ledger
 * clock, released together at a barrier (as PostgresScheduledResignationRaceTest).
 *
 * The guarantee: exactly one of `applied` (one End written) and `cancelled` (no End) is the part's final outcome, and the
 * annulment's own outcome agrees: it cancelled (applied, no fact) or it annulled the written End by the normal route
 * (applied, its own fact). Never both, never neither, never a duplicate End.
 * How: the executor CLAIMS the final outcome before appending, in the close's transaction; the annulment records
 * `cancelled`. The partial unique index serialises the two inserts: the second waits for the first transaction, then
 * inserts nothing and re-reads the winner.
 */
#[Group('membership-race')]
final class PostgresHeldExclusionRaceTest extends MembershipPostgresTestCase
{
    private const ROUNDS = 6;
    private const DUE = 20_040;

    protected function setUp(): void
    {
        parent::setUp();
        if (!function_exists('pcntl_fork')) {
            $this->markTestSkipped('pcntl is not available');
        }
    }

    private static function executor(int $day = self::DUE): HeldExclusionExecutor
    {
        return new HeldExclusionExecutor(new class ($day) implements OrganisationCalendar {
            public function __construct(private int $day) {}
            public function localDateAt(TenantId $organisation, Instant $t): TimePoint
            {
                return TimePoint::of($this->day);
            }
        });
    }

    private static function members(): PostgresMemberRepository
    {
        return new PostgresMemberRepository(DB::connection(), new PostgresLedgerClockReader());
    }

    private static function useCase(): ApplyPushedPart
    {
        return new ApplyPushedPart(self::members(), new PostgresPushReceiptStore(DB::connection()), new PostgresMemberOfFact(DB::connection()),
            new PostgresHeldPartStore(DB::connection()), new \App\Contexts\Membership\Infrastructure\Organisational\PostgresGroupAppend(DB::connection(), self::members()));
    }

    private static function competence(): PushedCompetence
    {
        return new PushedCompetence('authorised', CompetenceKind::WorkedOut, 'statute §12(3)', '2026-03', TimePoint::of(20_030), Instant::of(1_730_662_000_000_000), 'sha256:9f2c');
    }

    private function organisation(): string
    {
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 's26b2-race', 'slug' => 's26b2-race-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        $this->assertTrue((new AdmitMemberHandler(self::members(), new FakeAuthority()))->handle(
            new AdmitMember($org, 'P1', 'M1', 'A1', 20_000, 20_000, 20_365, false, 'registrar-1', 'decl-fixture', null, 'k-admit'))->isAppended());
        $held = PushedPart::exclusion($org, 'part-x', 'res-1', TimePoint::of(20_030), TimePoint::of(self::DUE), Instant::of(1_730_662_930_000_000), 'board', 'sitting-1',
            self::competence(), 'P1', 'A1', 'sha256:fx');
        $this->assertSame(PushOutcomeStatus::Held, self::useCase()->apply(TenantId::fromString($org), $held)->status);

        return $org;
    }

    /** @return array{0: string, 1?: mixed} */
    private static function annul(string $org, int $holdMs = 0): array
    {
        $part = PushedPart::annulment($org, 'part-an', 'res-2', TimePoint::of(20_035), TimePoint::of(20_035), Instant::of(1_731_000_000_000_000), 'board', 'sitting-2',
            self::competence(), 'part-x', null, null, 'sha256:an');
        if ($holdMs === 0) {
            $o = self::useCase()->apply(TenantId::fromString($org), $part);
        } else {
            // the cancellation written but NOT yet committed while the close runs (its final row is in flight)
            $o = DB::connection()->transaction(static function () use ($org, $part, $holdMs) {
                $o = self::useCase()->apply(TenantId::fromString($org), $part);
                usleep($holdMs * 1_000);

                return $o;
            });
        }

        return ['annulment', $o->status->value, $o->factIds];
    }

    /** @return array{0: string, 1: ?int} */
    private static function close(string $org, ?DueScheduledResignations $due = null): array
    {
        return ['closed', (new LedgerClockCloser(DB::connection(), new PostgresLedgerClockReader(), $due ?? self::executor()))->closeOrRead(TenantId::fromString($org))?->ordinal()];
    }

    /**
     * @param list<\Closure(): array> $work
     * @return list<array>
     */
    private function race(array $work): array
    {
        $dir = sys_get_temp_dir() . '/s26b2-race-' . Str::random(8);
        mkdir($dir);
        $barrier = "$dir/go";
        DB::disconnect();
        $pids = [];
        foreach ($work as $c => $job) {
            $pid = pcntl_fork();
            if ($pid === 0) {
                DB::purge();
                $deadline = microtime(true) + 5;
                while (!file_exists($barrier) && microtime(true) < $deadline) {
                    usleep(200);
                }
                try {
                    $result = $job();
                } catch (\Throwable $e) {
                    $result = ['error', $e::class . ': ' . $e->getMessage()];
                }
                file_put_contents("$dir/$c.json", json_encode($result));
                DB::disconnect();
                posix_kill(posix_getpid(), SIGKILL);   // no PHPUnit shutdown in the child
            }
            $pids[] = $pid;
        }
        usleep(50_000);
        touch($barrier);
        foreach ($pids as $pid) {
            pcntl_waitpid($pid, $status);
        }
        DB::reconnect();
        $results = [];
        foreach (array_keys($work) as $c) {
            $results[] = json_decode((string) @file_get_contents("$dir/$c.json"), true) ?? ['error', 'no result'];
        }
        array_map('unlink', glob("$dir/*") ?: []);
        rmdir($dir);

        return $results;
    }

    /** Exactly one winner, and the ledger and both outcomes agree with it. Returns the winner. */
    private function assertExactlyOne(string $org, array $annulment, string $round): string
    {
        $finals = DB::select("SELECT status, reason FROM org_membership_push_receipts WHERE organisation_id = ? AND part_id = 'part-x' AND "
            . PostgresPushReceiptStore::FINAL, [$org]);
        $ends = DB::table('org_membership_facts')->where('organisation_id', $org)->where('fact_id', 'gov:part-x')->count();
        $annuls = DB::table('org_membership_facts')->where('organisation_id', $org)->where('fact_id', 'gov:part-an')->count();
        $context = "$round " . json_encode([$annulment, $finals, $ends, $annuls]);
        $this->assertCount(1, $finals, "$context: one final outcome for the held part");
        $this->assertNotSame('error', $annulment[0], $context);

        if ($finals[0]->status === 'cancelled') {
            $this->assertSame('part-an', $finals[0]->reason, $context);
            $this->assertSame([0, 0], [$ends, $annuls], "$context: cancelled → no End, nothing to annul");
            $this->assertSame(['annulment', 'applied', []], $annulment, "$context: the annulment cancelled it (D-272)");

            return 'cancelled';
        }
        $this->assertSame('applied', $finals[0]->status, $context);
        $this->assertSame(1, $ends, "$context: exactly one End");
        $this->assertSame(['annulment', 'applied', ['gov:part-an']], $annulment, "$context: the loser re-read the winner and annulled the written End");
        $this->assertSame(1, $annuls, $context);

        return 'executed';
    }

    public function test_r6_an_execution_in_flight_makes_a_concurrent_annulment_follow_the_applied_route(): void
    {
        $org = $this->organisation();
        $slow = new class (self::executor()) implements DueScheduledResignations {
            public function __construct(private DueScheduledResignations $inner) {}
            public function executeDue(Connection $db, TenantId $organisation, Instant $t): void
            {
                $this->inner->executeDue($db, $organisation, $t);
                usleep(400_000);   // claimed and appended, not yet committed
            }
        };

        [$close, $annulment] = $this->race([
            fn (): array => self::close($org, $slow),
            function () use ($org): array { usleep(100_000); return self::annul($org); },
        ]);

        $this->assertNotNull($close[1], json_encode($close));
        $this->assertSame('executed', $this->assertExactlyOne($org, $annulment, 'execution first'));
    }

    public function test_r6_a_cancellation_in_flight_makes_a_concurrent_execution_write_nothing(): void
    {
        $org = $this->organisation();

        [$annulment, $close] = $this->race([
            fn (): array => self::annul($org, holdMs: 400),
            function () use ($org): array { usleep(100_000); return self::close($org); },
        ]);

        $this->assertNotNull($close[1], 'the close committed (it skipped the cancelled part): ' . json_encode($close));
        $this->assertSame('cancelled', $this->assertExactlyOne($org, $annulment, 'cancellation first'));
        self::close($org);
        $this->assertSame(0, DB::table('org_membership_facts')->where('organisation_id', $org)->where('fact_id', 'gov:part-x')->count(), 'a later close never executes it');
    }

    public function test_r6_released_together_exactly_one_wins_every_round(): void
    {
        $winners = [];
        for ($round = 1; $round <= self::ROUNDS; $round++) {
            $org = $this->organisation();
            [$close, $annulment] = $this->race([fn (): array => self::close($org), fn (): array => self::annul($org)]);
            $winners[] = $this->assertExactlyOne($org, $annulment, "round $round " . json_encode($close));
        }

        $this->assertCount(self::ROUNDS, $winners);
    }

    public function test_two_concurrent_closes_write_one_end(): void
    {
        $org = $this->organisation();

        $results = $this->race([fn (): array => self::close($org), fn (): array => self::close($org)]);

        $this->assertSame(1, DB::table('org_membership_facts')->where('organisation_id', $org)->where('fact_id', 'gov:part-x')->count(), json_encode($results));
        $this->assertSame(1, (int) DB::selectOne("SELECT count(*) AS n FROM org_membership_push_receipts WHERE organisation_id = ? AND part_id = 'part-x' AND status = 'applied'", [$org])->n);
    }

    /** Without the clock lock (two executors on their own transactions), the claim alone still allows one End. */
    public function test_two_executors_without_the_close_lock_still_write_one_end(): void
    {
        $org = $this->organisation();
        $run = static function () use ($org): array {
            DB::connection()->transaction(static fn () => self::executor()->executeDue(DB::connection(), TenantId::fromString($org), Instant::of((int) (microtime(true) * 1_000_000))));

            return ['done'];
        };

        $results = $this->race([$run, $run]);

        $this->assertSame(1, DB::table('org_membership_facts')->where('organisation_id', $org)->where('fact_id', 'gov:part-x')->count(), json_encode($results));
        $this->assertSame(1, (int) DB::selectOne("SELECT count(*) AS n FROM org_membership_push_receipts WHERE organisation_id = ? AND part_id = 'part-x' AND status = 'applied'", [$org])->n);
    }
}
