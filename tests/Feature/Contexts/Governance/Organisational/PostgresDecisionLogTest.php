<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Infrastructure\Organisational\GovernanceDecisionLogCloser;
use App\Contexts\Governance\Infrastructure\Organisational\RecordingAtOrBeforeBoundaryRefused;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;

/**
 * S3-1c step 4 (D-216 (1); D-335; plan §4 item 5, §5 task 6): the per-organisation DecisionLog and its boundary.
 * - one ordered, append-only entry per successful commit (seq 1, 2, …), in the commit's transaction;
 * - `governanceClosedThrough`: every recording at or before it is committed and visible, and none can still be
 *   committed later; a recording at or before it is refused, nothing written;
 * - the closing step never waits on a busy head (FOR UPDATE NOWAIT → the last committed value) and never moves the
 *   boundary backwards (regression guard).
 */
final class PostgresDecisionLogTest extends GovernancePostgresTestCase
{
    private function establish(string $id, ?string $key = null): GovernanceOutcome
    {
        $s = $this->store(self::A);

        return (new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan(self::A, $id, [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, $key ?? $this->key()));
    }

    private function closer(string $organisation = self::A): GovernanceDecisionLogCloser
    {
        return new GovernanceDecisionLogCloser($this->db($organisation));
    }

    /** @return list<object> */
    private function log(string $organisation = self::A): array
    {
        return $this->db($organisation)->select('SELECT seq, idempotency_key FROM gov_decision_log ORDER BY seq');
    }

    public function test_every_successful_commit_appends_one_entry_in_order_and_nothing_else_does(): void
    {
        self::assertRecorded($this->establish('cc', 'k-1'));
        self::assertRecorded($this->establish('ec', 'k-2'));
        $this->assertSame(OutcomeKind::Replayed, $this->establish('cc', 'k-1')->kind);
        $this->assertSame(OutcomeKind::Refused, $this->establish('cc', 'k-3')->kind, 'id already used');

        $this->assertSame([[1, 'k-1'], [2, 'k-2']], array_map(static fn ($r) => [(int) $r->seq, $r->idempotency_key], $this->log()));
        $head = $this->db(self::A)->selectOne('SELECT last_seq FROM gov_decision_log_heads');
        $this->assertSame(2, (int) $head->last_seq);
    }

    public function test_a_failed_commit_appends_no_entry(): void
    {
        try {
            $this->store(self::A, static function (string $stage): void {
                if ($stage === 'outbox') {
                    throw new \RuntimeException('boom');
                }
            })->commit(TenantId::fromString(self::A), IdempotencyKey::fromString('k-x'), 'f', new Changes(), null);
        } catch (\RuntimeException) {
        }

        $this->assertSame([], $this->log());
    }

    public function test_the_log_and_the_recording_carry_the_same_recording_time(): void
    {
        self::assertRecorded($this->establish('cc', 'k-1'));

        $row = $this->db(self::A)->selectOne("SELECT l.recorded_at = r.recorded_at AS same FROM gov_decision_log l JOIN gov_recordings r USING (organisation_id, idempotency_key)");
        $this->assertTrue((bool) $row->same);
    }

    public function test_closing_covers_every_recording_and_a_later_recording_lies_after_the_boundary(): void
    {
        self::assertRecorded($this->establish('cc', 'k-1'));

        $closed = $this->closer()->closeOrRead(TenantId::fromString(self::A));
        $this->assertNotNull($closed);
        $last = (int) $this->db(self::A)->selectOne("SELECT (extract(epoch FROM recorded_at) * 1000000)::bigint AS us FROM gov_recordings WHERE idempotency_key = 'k-1'")->us;
        $this->assertGreaterThanOrEqual($last, $closed, 'everything recorded so far is at or before the boundary');

        self::assertRecorded($this->establish('ec', 'k-2'));
        $next = (int) $this->db(self::A)->selectOne("SELECT (extract(epoch FROM recorded_at) * 1000000)::bigint AS us FROM gov_recordings WHERE idempotency_key = 'k-2'")->us;
        $this->assertGreaterThan($closed, $next, 'a later recording lies after the boundary');
    }

    public function test_a_recording_at_or_before_the_boundary_is_refused_and_nothing_is_written(): void
    {
        self::assertRecorded($this->establish('cc', 'k-1'));
        // the boundary ahead of the database clock (as after a clock regression)
        $this->db(self::A)->update("UPDATE gov_decision_log_heads SET closed_through = clock_timestamp() + interval '1 day'");
        $before = $this->counts(self::A);

        try {
            $this->establish('ec', 'k-2');
            $this->fail('a recording at or before the boundary must be refused');
        } catch (RecordingAtOrBeforeBoundaryRefused) {
            $this->assertTrue(true);
        }
        $this->assertSame($before, $this->counts(self::A));
        $this->assertCount(1, $this->log());
    }

    public function test_the_boundary_never_moves_backwards(): void
    {
        $this->db(self::A)->statement('INSERT INTO gov_decision_log_heads (organisation_id) VALUES (?) ON CONFLICT DO NOTHING', [self::A]);
        $ahead = (int) $this->db(self::A)->selectOne("UPDATE gov_decision_log_heads SET closed_through = clock_timestamp() + interval '1 day' RETURNING (extract(epoch FROM closed_through) * 1000000)::bigint AS us")->us;

        $this->assertSame($ahead, $this->closer()->closeOrRead(TenantId::fromString(self::A)), 'a regression is not an advance');
        $this->assertSame($ahead, (int) $this->db(self::A)->selectOne('SELECT (extract(epoch FROM closed_through) * 1000000)::bigint AS us FROM gov_decision_log_heads')->us);
    }

    public function test_a_busy_head_is_not_waited_for_and_the_last_committed_boundary_is_returned(): void
    {
        self::assertRecorded($this->establish('cc', 'k-1'));
        $first = $this->closer()->closeOrRead(TenantId::fromString(self::A));

        $name = $this->contexts[self::A]->connection->getName();
        config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
        $holder = DB::connection("{$name}_holder");
        $holder->beginTransaction();
        $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');
        try {
            $started = microtime(true);
            $answer = $this->closer()->closeOrRead(TenantId::fromString(self::A));
            $this->assertLessThan(1.0, microtime(true) - $started, 'NOWAIT: no wait on the busy head');
            $this->assertSame($first, $answer, 'the last committed boundary');
        } finally {
            $holder->rollBack();
            DB::disconnect("{$name}_holder");
        }
    }

    public function test_closing_inside_a_transaction_is_refused(): void
    {
        $this->db(self::A)->beginTransaction();
        try {
            $this->expectException(\LogicException::class);
            $this->closer()->closeOrRead(TenantId::fromString(self::A));
        } finally {
            $this->db(self::A)->rollBack();
        }
    }

    public function test_an_organisation_never_closed_has_no_boundary_and_the_logs_are_separate(): void
    {
        self::assertRecorded($this->establish('cc', 'k-1'));

        $this->assertNull($this->db(self::B)->selectOne('SELECT closed_through FROM gov_decision_log_heads'));
        $this->assertSame([], $this->log(self::B));
        $this->assertCount(1, $this->log(self::A));
    }
}
