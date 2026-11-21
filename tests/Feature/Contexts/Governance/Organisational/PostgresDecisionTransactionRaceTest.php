<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\CreatePosition;
use App\Contexts\Governance\Application\Organisational\CreatePositionHandler;
use App\Contexts\Governance\Application\Organisational\DetachUnit;
use App\Contexts\Governance\Application\Organisational\DetachUnitHandler;
use App\Contexts\Governance\Application\Organisational\EndOrgan;
use App\Contexts\Governance\Application\Organisational\EndOrganHandler;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\EvaluationInput;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\PartInput;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\RecordResolution;
use App\Contexts\Governance\Application\Organisational\RecordResolutionHandler;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Infrastructure\Organisational\PostgresGovernanceStore;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * S3-1c Amendment 1, F-01 (A2 + D-337), on REAL organisation databases. Each race: command 1 runs through its real
 * handler and pauses AFTER its decision reads and BEFORE its first write (store test seam 'before-writes'); while it is
 * paused, command 2 runs through its real handler in a FORKED PROCESS with its OWN connection and its own store. The
 * test records whether command 2 had to WAIT on a database lock (pg_stat_activity) and had not finished during the
 * pause; then command 1 continues, command 2 completes, and the final state is reloaded through a fresh store.
 *
 * T1 CreatePosition vs EndOrgan · T1p the reviewer's probe P1 · T2 EndOrgan vs CreatePosition (probe P2) ·
 * T3 EndOrgan vs StartTenure · T4 EndOrgan vs RecordResolution (D-12) · T5 DetachUnit (last unit) vs CreatePosition.
 */
final class PostgresDecisionTransactionRaceTest extends GovernancePostgresTestCase
{
    private const PAUSE_US = 1_000_000;

    protected function setUp(): void
    {
        parent::setUp();
        if (!function_exists('pcntl_fork')) {
            $this->markTestSkipped('pcntl is not available');
        }
        $s = $this->store(self::A);
        self::assertRecorded((new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan(self::A, 'c', [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        $this->documents->file(TenantId::fromString(self::A), 'statutes-v3');
    }

    // ------------------------------------------------------------------ commands (each on the store it is given)

    private function createPosition(PostgresGovernanceStore $s, string $id, int $from): GovernanceOutcome
    {
        return (new CreatePositionHandler($s, $s, $s, $s, $this->authority))
            ->handle(new CreatePosition(self::A, $id, 'c', PositionKindInput::ordinary('Chair'), true, $from, self::evidence(), 'P-registrar', 'registrar', 200, 'cp-' . $id . '-' . $from));
    }

    private function endOrgan(PostgresGovernanceStore $s, int $on): GovernanceOutcome
    {
        return (new EndOrganHandler($s, $s, $s, $s, $this->authority))
            ->handle(new EndOrgan(self::A, 'c', $on, self::evidence(), 'P-registrar', 'registrar', 200, 'end-' . $on));
    }

    private function detachLastUnit(PostgresGovernanceStore $s, int $on): GovernanceOutcome
    {
        return (new DetachUnitHandler($s, $s, $s, $s, $this->authority))
            ->handle(new DetachUnit(self::A, 'c', self::ROOT_A, $on, self::evidence(), 'P-registrar', 'registrar', 200, 'detach-' . $on));
    }

    private function startTenure(PostgresGovernanceStore $s, string $position, int $from): GovernanceOutcome
    {
        return (new StartTenureHandler($s, $s, $s, $s, $this->authority))
            ->handle(new StartTenure(self::A, $position, 't1', 'P-1', $from, null, self::evidence(), 'P-registrar', 'registrar', 200, 'st-' . $from));
    }

    private function recordResolution(PostgresGovernanceStore $s, int $decisionDate): GovernanceOutcome
    {
        $part = new PartInput('p-1', 'appoint', ['position' => 'chair', 'person' => 'P-1'], $decisionDate, EvaluationInput::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']));

        return (new RecordResolutionHandler($s, $s, $this->documents, $s, $this->authority))
            ->handle(new RecordResolution(self::A, 'r-1', 'c', 'sitting-1', $decisionDate, 'evidence:minutes-1', $decisionDate, ['evidence:minutes-1'], [$part], 'P-registrar', 'registrar', 200, 'rr-' . $decisionDate));
    }

    // ------------------------------------------------------------------ the race harness

    /**
     * @param \Closure(PostgresGovernanceStore): GovernanceOutcome $first  run here, paused before its first write
     * @param \Closure(PostgresGovernanceStore): GovernanceOutcome $second run in a forked child while $first is paused
     * @return array{first: array{0: string, 1: string}, second: array{0: string, 1: string}, waitedOnLock: bool, secondFinishedDuringPause: bool}
     */
    private function race(\Closure $first, \Closure $second, ?string $secondSessionSetup = null): array
    {
        $dir = sys_get_temp_dir() . '/gov-a2-' . Str::random(8);
        mkdir($dir);
        $name = $this->contexts[self::A]->connection->getName();
        $clone = $name . '_second';
        config(["database.connections.{$clone}" => config("database.connections.{$name}")]);
        $launched = false;
        $child = null;
        $pause = [];

        $seam = function (string $stage) use (&$launched, &$child, &$pause, $second, $dir, $clone, $secondSessionSetup): void {
            if ($stage !== 'before-writes' || $launched) {
                return;
            }
            $launched = true;
            $pid = pcntl_fork();
            if ($pid === 0) {
                // the child never touches the parent's inherited connection; it ends with SIGKILL (no destructors)
                try {
                    if ($secondSessionSetup !== null) {
                        DB::connection($clone)->statement($secondSessionSetup);
                    }
                    $o = $second(new PostgresGovernanceStore(DB::connection($clone)));
                    $result = [$o->kind->value, $o->refusal?->value ?? $o->violation?->value ?? ''];
                } catch (\Throwable $e) {
                    $result = ['error', $e::class . ': ' . $e->getMessage()];
                }
                file_put_contents("{$dir}/second.json", json_encode($result));
                posix_kill(posix_getpid(), SIGKILL);
            }
            $child = $pid;
            usleep(self::PAUSE_US);
            $waiting = (int) $this->db(self::A)->selectOne("SELECT count(*) AS n FROM pg_stat_activity WHERE datname = current_database() AND wait_event_type = 'Lock'")->n;
            $pause = ['waitedOnLock' => $waiting > 0, 'secondFinishedDuringPause' => file_exists("{$dir}/second.json")];
        };

        $o = $first($this->store(self::A, $seam));
        $firstResult = [$o->kind->value, $o->refusal?->value ?? $o->violation?->value ?? ''];
        if ($child !== null) {
            pcntl_waitpid($child, $status);
        }
        $secondResult = json_decode((string) @file_get_contents("{$dir}/second.json"), true) ?? ['error', 'no result'];
        array_map('unlink', glob("{$dir}/*") ?: []);
        rmdir($dir);
        DB::purge($clone);

        return ['first' => $firstResult, 'second' => $secondResult] + ($pause + ['waitedOnLock' => false, 'secondFinishedDuringPause' => true]);
    }

    private function assertSerialised(array $r): void
    {
        $this->assertNotSame('error', $r['second'][0], 'no infrastructure error: ' . json_encode($r));
        $this->assertTrue($r['waitedOnLock'], 'command 2 waited on the organisation lock: ' . json_encode($r));
        $this->assertFalse($r['secondFinishedDuringPause'], 'command 2 could not decide while command 1 was deciding: ' . json_encode($r));
    }

    private function t(): TenantId
    {
        return TenantId::fromString(self::A);
    }

    private function recordingsOf(string $key): int
    {
        return (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM gov_recordings WHERE idempotency_key = ?', [$key])->n;
    }

    // ------------------------------------------------------------------ the races

    public function test_t1_an_office_recorded_first_is_ended_with_its_committee(): void
    {
        $r = $this->race(fn ($s) => $this->createPosition($s, 'chair', 20), fn ($s) => $this->endOrgan($s, 30));

        $this->assertSerialised($r);
        $this->assertSame(['recorded', 'recorded'], [$r['first'][0], $r['second'][0]], json_encode($r));
        $fresh = $this->store(self::A);
        $this->assertSame(30, $fresh->findOrgan($this->t(), OrganId::fromString('c'))?->endedOn()?->ordinal());
        $this->assertSame(30, $fresh->findPosition($this->t(), PositionId::fromString('chair'))?->abolishedOn()?->ordinal(), 'D-145');
    }

    public function test_t1p_the_reviewers_probe_p1_an_office_dated_after_a_concurrent_end_never_lands_in_an_ended_committee(): void
    {
        $r = $this->race(fn ($s) => $this->createPosition($s, 'chair', 40), fn ($s) => $this->endOrgan($s, 30));

        $this->assertSerialised($r);
        $this->assertSame(['recorded', ''], $r['first'], json_encode($r));
        $this->assertSame(['refused', 'later_fact_recorded'], $r['second'], 'D-304: the end may not precede the recorded office');
        $fresh = $this->store(self::A);
        $this->assertNull($fresh->findOrgan($this->t(), OrganId::fromString('c'))?->endedOn());
        $this->assertSame(0, $this->recordingsOf('end-30'), 'nothing partial');
    }

    public function test_t2_the_reviewers_probe_p2_an_office_submitted_while_the_committee_ends_is_refused(): void
    {
        $r = $this->race(fn ($s) => $this->endOrgan($s, 30), fn ($s) => $this->createPosition($s, 'late', 20));

        $this->assertSerialised($r);
        $this->assertSame(['recorded', ''], $r['first'], json_encode($r));
        $this->assertSame(['refused', 'organ_ended'], $r['second'], 'D-337 (Option A), even with an earlier date');
        $this->assertNull($this->store(self::A)->findPosition($this->t(), PositionId::fromString('late')));
        $this->assertSame(0, $this->recordingsOf('cp-late-20'), 'nothing partial');
    }

    public function test_t3_a_term_submitted_while_the_committee_ends_is_refused_and_no_holder_remains(): void
    {
        self::assertRecorded($this->createPosition($this->store(self::A), 'chair', 20));

        $r = $this->race(fn ($s) => $this->endOrgan($s, 30), fn ($s) => $this->startTenure($s, 'chair', 25));

        $this->assertSerialised($r);
        $this->assertSame(['recorded', ''], $r['first'], json_encode($r));
        $this->assertSame(['refused', 'position_abolished'], $r['second'], 'F-R7: the exact reason (the office ended with its committee, D-145)');
        $chair = $this->store(self::A)->findPosition($this->t(), PositionId::fromString('chair'));
        $this->assertSame([], $chair?->holdersAt(Day::of(100)));
        $this->assertSame(0, $this->recordingsOf('st-25'), 'nothing partial');
    }

    public function test_t4_a_resolution_decided_after_a_concurrent_end_is_refused_d12(): void
    {
        $r = $this->race(fn ($s) => $this->endOrgan($s, 30), fn ($s) => $this->recordResolution($s, 40));

        $this->assertSerialised($r);
        $this->assertSame(['recorded', ''], $r['first'], json_encode($r));
        $this->assertSame(['refused', 'organ_not_active'], $r['second'], 'D-12: the deciding organ is active on the decision date');
        $this->assertNull($this->store(self::A)->findResolution($this->t(), ResolutionId::fromString('r-1')));
    }

    public function test_t5_an_office_submitted_while_the_last_unit_is_detached_is_refused(): void
    {
        $r = $this->race(fn ($s) => $this->detachLastUnit($s, 30), fn ($s) => $this->createPosition($s, 'late', 20));

        $this->assertSerialised($r);
        $this->assertSame(['recorded', ''], $r['first'], json_encode($r));
        $this->assertSame(['refused', 'organ_ended'], $r['second'], json_encode($r));
        $fresh = $this->store(self::A);
        $this->assertSame(30, $fresh->findOrgan($this->t(), OrganId::fromString('c'))?->endedOn()?->ordinal(), 'round 7: the last unit ends the committee');
        $this->assertNull($fresh->findPosition($this->t(), PositionId::fromString('late')));
    }

    /** F-R2 (Principal: Option A): decide() inside a caller's open transaction is refused, never a silent savepoint. */
    public function test_f_r2_decide_inside_an_already_open_transaction_is_refused_and_a_top_level_decide_still_works(): void
    {
        $db = $this->db(self::A);
        $db->beginTransaction();
        try {
            $this->store(self::A)->decide($this->t(), static fn (): string => 'must not run');
            $this->fail('a decision transaction is never nested inside a caller transaction');
        } catch (\LogicException) {
            $this->assertSame(1, $db->transactionLevel(), "the caller's transaction is untouched and still under its control");
        } finally {
            $db->rollBack();
        }

        $this->assertSame('ran', $this->store(self::A)->decide($this->t(), static fn (): string => 'ran'));
        $this->assertSame(0, $db->transactionLevel());
    }

    /** F-R6 (Principal: Option A): the decision transaction itself is READ COMMITTED, whatever the session default. */
    public function test_f_r6_the_decision_transaction_is_read_committed_even_under_a_repeatable_read_session_default(): void
    {
        $db = $this->db(self::A);
        $db->statement('SET SESSION CHARACTERISTICS AS TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        try {
            $inside = $this->store(self::A)->decide($this->t(), fn (): string => $this->db(self::A)->selectOne('SHOW transaction_isolation')->transaction_isolation);
            $outside = $db->selectOne('SHOW transaction_isolation')->transaction_isolation;
        } finally {
            $db->statement('SET SESSION CHARACTERISTICS AS TRANSACTION ISOLATION LEVEL READ COMMITTED');
        }

        $this->assertSame('repeatable read', $outside, 'the session default really was different');
        $this->assertSame('read committed', $inside, 'set for the decision transaction itself');
    }

    /** F-R6, behaviour: a command waiting under a REPEATABLE READ session default still sees the winner's commit. */
    public function test_f_r6_a_waiting_command_with_a_repeatable_read_session_default_still_sees_the_winners_commit(): void
    {
        $r = $this->race(fn ($s) => $this->endOrgan($s, 30), fn ($s) => $this->createPosition($s, 'late', 20),
            'SET SESSION CHARACTERISTICS AS TRANSACTION ISOLATION LEVEL REPEATABLE READ');

        $this->assertSerialised($r);
        $this->assertSame(['refused', 'organ_ended'], $r['second'], 'it read the end committed while it waited: ' . json_encode($r));
    }

    public function test_the_lock_does_not_cross_organisations(): void
    {
        $other = $this->store(self::B);
        self::assertRecorded((new EstablishOrganHandler($other, $other, $this->units, $other, $this->authority))
            ->handle(new EstablishOrgan(self::B, 'c', [self::ROOT_B], 10, self::evidence(), 'P-registrar', 'registrar', 200, 'b-est')));

        $nameB = $this->contexts[self::B]->connection->getName();
        config(["database.connections.{$nameB}_b" => config("database.connections.{$nameB}")]);

        $r = $this->race(fn ($s) => $this->endOrgan($s, 30), function () {
            $s = new PostgresGovernanceStore(DB::connection($this->contexts[self::B]->connection->getName() . '_b'));

            return (new EndOrganHandler($s, $s, $s, $s, $this->authority))
                ->handle(new EndOrgan(self::B, 'c', 30, self::evidence(), 'P-registrar', 'registrar', 200, 'b-end'));
        });

        $this->assertTrue($r['secondFinishedDuringPause'], "organisation B never waits for A's lock: " . json_encode($r));
        $this->assertSame(['recorded', ''], $r['second'], json_encode($r));
    }
}
