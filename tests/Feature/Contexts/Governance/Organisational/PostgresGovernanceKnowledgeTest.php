<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\KnowledgeBoundaryQuery;
use App\Contexts\Governance\Application\Organisational\KnowledgeState;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Governance\Infrastructure\Organisational\PostgresGovernanceKnowledge;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;

/**
 * S3-1d-1 (plan 20261123-0904 §3 item 1, §5; D-216 A-01 / G-Q1; D-357): the knowledge boundary on PostgreSQL.
 * Close, then read, on the organisation's own database: the boundary covers everything recorded before the question;
 * a busy head is not waited for and gives NOT closed (T1-5 (i)); a clock regression gives NOT closed (T1-5 (ii));
 * never inside an open transaction; production wiring answers for the routed organisation only.
 */
final class PostgresGovernanceKnowledgeTest extends GovernancePostgresTestCase
{
    private function query(string $organisation = self::A): KnowledgeBoundaryQuery
    {
        return new KnowledgeBoundaryQuery(new PostgresGovernanceKnowledge($this->db($organisation)));
    }

    private function record(string $organ, string $key): void
    {
        $s = $this->store(self::A);
        self::assertRecorded((new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan(self::A, $organ, [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, $key)));
    }

    private function recordedAt(string $key): int
    {
        return (int) $this->db(self::A)->selectOne('SELECT (extract(epoch FROM recorded_at) * 1000000)::bigint AS us FROM gov_recordings WHERE idempotency_key = ?', [$key])->us;
    }

    protected function tearDown(): void
    {
        $this->app->forgetInstance(OrganisationContext::class);
        parent::tearDown();
    }

    public function test_close_then_read_is_closed_and_covers_everything_recorded_before_the_question(): void
    {
        $this->record('cc', 'k-1');

        $answer = $this->query()->asKnownNow(TenantId::fromString(self::A));

        $this->assertSame(KnowledgeState::Closed, $answer->state);
        $this->assertGreaterThanOrEqual($this->recordedAt('k-1'), $answer->closedThrough, 'the earlier recording is inside the boundary');
        $this->record('ec', 'k-2');
        $this->assertGreaterThan($answer->closedThrough, $this->recordedAt('k-2'), 'a later recording lies after the boundary read');
    }

    public function test_an_organisation_with_no_recording_yet_is_closed_by_the_question(): void
    {
        $this->assertSame(KnowledgeState::Closed, $this->query(self::B)->asKnownNow(TenantId::fromString(self::B))->state);
    }

    public function test_t1_5_i_a_busy_head_is_not_waited_for_and_the_answer_is_not_closed(): void
    {
        $this->record('cc', 'k-1');
        $this->query()->asKnownNow(TenantId::fromString(self::A));   // a first committed boundary

        $name = $this->contexts[self::A]->connection->getName();
        config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
        $holder = DB::connection("{$name}_holder");
        $holder->beginTransaction();
        $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');
        try {
            $started = microtime(true);
            $answer = $this->query()->asKnownNow(TenantId::fromString(self::A));
            $this->assertLessThan(1.0, microtime(true) - $started, 'NOWAIT: no wait on the busy head');
            $this->assertSame(KnowledgeState::NotClosed, $answer->state, 'the stored boundary is older than the question: never a guess');
            $this->assertNotNull($answer->closedThrough, 'the stored boundary is reported');
        } finally {
            $holder->rollBack();
            DB::disconnect("{$name}_holder");
            config(["database.connections.{$name}_holder" => null]);
        }
    }

    public function test_t1_5_ii_a_clock_regression_gives_no_advance_and_the_answer_is_not_closed(): void
    {
        $this->record('cc', 'k-1');
        // a recording time ahead of the database clock, as after a clock regression: the closer refuses to advance
        $this->db(self::A)->update("UPDATE gov_decision_log_heads SET last_recorded_at = clock_timestamp() + interval '1 day', closed_through = NULL");

        $answer = $this->query()->asKnownNow(TenantId::fromString(self::A));

        $this->assertSame(KnowledgeState::NotClosed, $answer->state);
        $this->assertNull($this->db(self::A)->selectOne('SELECT closed_through FROM gov_decision_log_heads')->closed_through, 'no advance');
    }

    public function test_an_earlier_knowledge_state_is_refused_on_the_real_database(): void
    {
        $this->record('cc', 'k-1');

        $this->assertSame(KnowledgeState::HistoryNotKept, $this->query()->asKnownAt(TenantId::fromString(self::A), $this->recordedAt('k-1'))->state, 'D-357');
    }

    public function test_the_question_is_never_asked_inside_an_open_transaction(): void
    {
        $db = $this->db(self::A);
        $db->beginTransaction();
        try {
            $this->query()->asKnownNow(TenantId::fromString(self::A));
            $this->fail('a close must commit on its own');
        } catch (\LogicException) {
            $this->assertSame(1, $db->transactionLevel(), "the caller's transaction is untouched");
        } finally {
            $db->rollBack();
        }
    }

    public function test_production_wiring_answers_for_the_routed_organisation_only(): void
    {
        $this->app->forgetScopedInstances();
        $this->app->instance(OrganisationContext::class, $this->contexts[self::A]);

        $this->assertSame(KnowledgeState::Closed, (new KnowledgeBoundaryQuery($this->app->make(GovernanceKnowledge::class)))->asKnownNow(TenantId::fromString(self::A))->state);

        $this->expectException(NotTheRoutedOrganisation::class);
        $this->app->make(GovernanceKnowledge::class)->closeThenRead(TenantId::fromString(self::B));
    }
}
