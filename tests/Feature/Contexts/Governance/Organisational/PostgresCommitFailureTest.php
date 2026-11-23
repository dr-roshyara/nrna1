<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;

/**
 * PBDIGIT-399 (D-340 (2); Principal 2026-11-22: Option A, test-first): what `PostgresGovernanceStore::decide()` leaves
 * behind when COMMIT itself fails. Laravel 12's manual `commit()` lowers its transaction counter only after
 * `PDO::commit()` succeeds, so without cleanup the counter stays at 1 for the rest of the request or job attempt and
 * the F-R2 guard refuses every later decision on that connection.
 *
 * - G1: the DATABASE REJECTS the COMMIT (a test-only deferred constraint trigger). The server rolls the transaction
 *   back, so here the outcome is known: nothing is recorded.
 * - G2: the CONNECTION IS LOST BEFORE COMMIT IS SENT (the backend is terminated at the store's last write seam). The
 *   transaction never reached COMMIT, so its outcome is also known: rolled back. **G2 does NOT reproduce the genuinely
 *   ambiguous case** (PostgreSQL commits, the answer is lost); that case is not proven by any test here. A replay with
 *   the same request key is how an uncertain outcome is settled (existing coverage:
 *   PostgresGovernanceStoreTest::test_a_replay_is_recognised_and_writes_nothing).
 */
final class PostgresCommitFailureTest extends GovernancePostgresTestCase
{
    private const REJECTED_KEY = 'reject-at-commit';

    private function establish(Connection $db, string $organ, string $key, ?\Closure $afterWrite = null): GovernanceOutcome
    {
        $s = new \App\Contexts\Governance\Infrastructure\Organisational\PostgresGovernanceStore($db, $afterWrite);

        return (new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan(self::A, $organ, [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, $key));
    }

    private function recordings(Connection $db, string $key): int
    {
        return (int) $db->selectOne('SELECT count(*) AS n FROM gov_recordings WHERE idempotency_key = ?', [$key])->n;
    }

    public function test_g1_a_commit_the_database_rejects_is_rethrown_and_leaves_a_clean_usable_connection(): void
    {
        $db = $this->db(self::A);
        $db->unprepared(<<<'SQL'
            CREATE FUNCTION gov_test_reject_at_commit() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
                IF NEW.idempotency_key = 'reject-at-commit' THEN
                    RAISE EXCEPTION 'test: rejected at commit';
                END IF;
                RETURN NULL;
            END $$;
            CREATE CONSTRAINT TRIGGER gov_test_reject_at_commit AFTER INSERT ON gov_recordings
                DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE FUNCTION gov_test_reject_at_commit();
            SQL);
        try {
            $before = $this->counts(self::A);
            try {
                $this->establish($db, 'cc', self::REJECTED_KEY);
                $this->fail('the COMMIT was expected to be rejected');
            } catch (\PDOException $e) {
                $this->assertStringContainsString('test: rejected at commit', $e->getMessage(), 'the original commit failure is what the caller sees');
            }

            $this->assertSame(0, $db->transactionLevel(), 'no transaction is left open after a failed COMMIT');
            $this->assertSame($before, $this->counts(self::A), 'nothing of the rejected decision remains (organ, recording, DecisionLog, outbox)');
            $this->assertSame(0, $this->recordings($db, self::REJECTED_KEY), 'the key was not recorded as a success');

            self::assertRecorded($this->establish($db, 'cc2', $this->key()));   // the same connection decides again
        } finally {
            $db->unprepared('DROP TRIGGER IF EXISTS gov_test_reject_at_commit ON gov_recordings; DROP FUNCTION IF EXISTS gov_test_reject_at_commit();');
        }
    }

    public function test_g2_a_connection_lost_before_commit_is_sent_is_rethrown_and_a_replay_on_a_fresh_connection_records_once(): void
    {
        $name = $this->contexts[self::A]->connection->getName();
        $old = $this->db(self::A);
        $pid = (int) $old->selectOne('SELECT pg_backend_pid() AS pid')->pid;
        $killer = $name . '_killer';
        config(["database.connections.{$killer}" => config("database.connections.{$name}")]);
        $key = 'lost-before-commit';

        $remaining = null;   // backends with $pid still alive just before COMMIT (review finding 3: must be 0)
        $terminate = function (string $stage) use ($killer, $pid, &$remaining): void {
            if ($stage !== 'outbox') {
                return;   // after the store's LAST write, before COMMIT is sent
            }
            DB::connection($killer)->select('SELECT pg_terminate_backend(?)', [$pid]);
            $alive = static fn (): int => (int) DB::connection($killer)->selectOne('SELECT count(*) AS n FROM pg_stat_activity WHERE pid = ?', [$pid])->n;
            for ($i = 0; $i < 100 && $alive() > 0; $i++) {
                usleep(50_000);   // wait until the backend is really gone, so COMMIT cannot reach it
            }
            $remaining = $alive();
        };
        try {
            try {
                $this->establish($old, 'cc', $key, $terminate);
                $this->fail('the COMMIT was expected to fail on the lost connection');
            } catch (\PDOException $e) {
                $this->assertTrue((new \Illuminate\Database\LostConnectionDetector())->causedByLostConnection($e), 'the original lost-connection failure is rethrown: ' . $e->getMessage());
            }
            $this->assertSame(0, $remaining, 'the killed backend was really gone before COMMIT was attempted');
            $this->assertSame(0, $old->transactionLevel(), 'the old connection keeps no transaction count after the lost COMMIT');

            DB::purge($name);   // as the request or job attempt does when it ends (OrganisationConnectionFactory::release)
            $fresh = $this->db(self::A);
            $this->assertNotSame($pid, (int) $fresh->selectOne('SELECT pg_backend_pid() AS pid')->pid);

            // Known outcome here: the backend died before COMMIT was sent, so the first attempt rolled back.
            $this->assertSame(OutcomeKind::Recorded, $this->establish($fresh, 'cc', $key)->kind, 'the replay records the decision');
            $this->assertSame(1, $this->recordings($fresh, $key), 'exactly one recording for the key');
            $this->assertSame(OutcomeKind::Replayed, $this->establish($fresh, 'cc', $key)->kind, 'and a further retry replays it');
            $this->assertSame(1, $this->recordings($fresh, $key));
        } finally {
            DB::purge($killer);
            config(["database.connections.{$killer}" => null]);
        }
    }
}
