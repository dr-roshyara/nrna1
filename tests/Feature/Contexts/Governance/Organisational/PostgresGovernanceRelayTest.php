<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceFactRecorded;
use App\Contexts\Shared\Infrastructure\Outbox\ConnectionOutboxProcessor;
use App\Contexts\Shared\Infrastructure\Outbox\IntegrationEvent;
use Illuminate\Support\Facades\Event;

/**
 * S3-1c step 5 (D-333; plan §4 item 6, §5 task 7, cases 1–8): Governance events through the EXISTING per-organisation
 * relay (ConnectionOutboxProcessor) to a REGISTERED RECEIVER (a test harness; the Audit consumer is PBDIGIT-391).
 *
 * Transport is AT LEAST ONCE (a crash after processing redelivers). The receiver is IDEMPOTENT BY eventId with a
 * DURABLE record: its processed-event row and its effect are written in ONE transaction on the organisation's own
 * connection, so a repeated delivery has no second effect and no failure loses one. No exactly-once transport is claimed.
 * Case 1 (outbox written atomically with the Governance change) is proven in PostgresGovernanceStoreTest; it is
 * re-asserted here for the relay's input.
 */
final class PostgresGovernanceRelayTest extends GovernancePostgresTestCase
{
    /** 'none' | 'before' (fail before processing) | 'after' (fail after processing, before the acknowledgement) */
    private string $failure = 'none';
    /** @var list<GovernanceFactRecorded> */
    private array $received = [];

    protected function setUp(): void
    {
        parent::setUp();
        // the test receiver's own durable tables, in the organisation's database (test harness only)
        $this->db(self::A)->statement('CREATE TABLE test_gov_receipts (event_id uuid PRIMARY KEY)');
        $this->db(self::A)->statement('CREATE TABLE test_gov_effects (event_id uuid NOT NULL, organisation_id uuid NOT NULL, event_type text NOT NULL)');
        Event::listen(GovernanceFactRecorded::class, function (GovernanceFactRecorded $event): void {
            $this->received[] = $event;
            if ($this->failure === 'before') {
                $this->failure = 'none';
                throw new \RuntimeException('receiver failed before processing');
            }
            $db = $this->db($event->organisationId);
            $db->transaction(function () use ($db, $event): void {
                // the durable dedupe record and the effect: one transaction, one connection
                $first = $db->affectingStatement('INSERT INTO test_gov_receipts (event_id) VALUES (?) ON CONFLICT DO NOTHING', [$event->eventId]) === 1;
                if ($first) {
                    $db->insert('INSERT INTO test_gov_effects (event_id, organisation_id, event_type) VALUES (?, ?, ?)', [$event->eventId, $event->organisationId, $event->eventType]);
                }
            });
            if ($this->failure === 'after') {
                $this->failure = 'none';
                throw new \RuntimeException('crash after processing, before the acknowledgement');
            }
        });
    }

    private function establish(): void
    {
        $s = $this->store(self::A);
        self::assertRecorded((new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan(self::A, 'cc', [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    /** @return array{delivered: int, retried: int, dead_lettered: int} */
    private function relay(string $expected = self::A): array
    {
        return $this->app->make(ConnectionOutboxProcessor::class)->process($this->db(self::A), $expected);
    }

    private function makeDue(): void
    {
        $this->db(self::A)->update("UPDATE outbox_events SET available_at = now() - interval '1 second' WHERE status IN ('pending', 'processing')");
    }

    private function effects(): int
    {
        return (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM test_gov_effects')->n;
    }

    private function rowStatus(): string
    {
        return $this->db(self::A)->selectOne("SELECT status FROM outbox_events WHERE event_type = 'OrganEstablished'")->status;
    }

    public function test_case_1_and_2_a_committed_event_reaches_the_registered_receiver_and_is_completed(): void
    {
        $this->establish();
        $this->assertSame('pending', $this->rowStatus(), 'case 1: written with the change, pending');

        $report = $this->relay();

        $this->assertSame(['delivered' => 1, 'retried' => 0, 'dead_lettered' => 0], $report);
        $this->assertSame('completed', $this->rowStatus());
        $this->assertCount(1, $this->received);
        $this->assertSame('OrganEstablished', $this->received[0]->eventType);
        $this->assertSame('cc', $this->received[0]->fields['organ']);
        $this->assertSame(1, $this->effects());
    }

    public function test_case_3_the_same_event_id_processed_again_has_no_second_effect(): void
    {
        $this->establish();
        $this->relay();
        // a repeated delivery of the same row (as after a lost acknowledgement)
        $this->db(self::A)->update("UPDATE outbox_events SET status = 'pending', processed_at = NULL");
        $this->makeDue();

        $this->relay();

        $this->assertCount(2, $this->received, 'delivered twice: at least once');
        $this->assertSame($this->received[0]->eventId, $this->received[1]->eventId);
        $this->assertSame(1, $this->effects(), 'processed once: idempotent by eventId');
    }

    public function test_case_4_a_failure_before_processing_is_retried_safely_and_nothing_is_lost(): void
    {
        $this->establish();
        $this->failure = 'before';

        $this->assertSame(['delivered' => 0, 'retried' => 1, 'dead_lettered' => 0], $this->relay());
        $this->assertSame('pending', $this->rowStatus(), 'kept for a retry');
        $this->assertSame(0, $this->effects());

        $this->makeDue();
        $this->assertSame(['delivered' => 1, 'retried' => 0, 'dead_lettered' => 0], $this->relay());
        $this->assertSame(1, $this->effects());
    }

    public function test_case_5_a_failure_after_processing_before_the_acknowledgement_redelivers_without_a_duplicate_effect(): void
    {
        $this->establish();
        $this->failure = 'after';

        $this->assertSame(['delivered' => 0, 'retried' => 1, 'dead_lettered' => 0], $this->relay());
        $this->assertSame(1, $this->effects(), 'the receiver had committed its effect');

        $this->makeDue();
        $this->assertSame(['delivered' => 1, 'retried' => 0, 'dead_lettered' => 0], $this->relay());
        $this->assertCount(2, $this->received, 'redelivered');
        $this->assertSame(1, $this->effects(), 'no duplicate effect');
        $this->assertSame('completed', $this->rowStatus());
    }

    public function test_case_6_a_relay_restart_loses_no_pending_event(): void
    {
        $this->establish();
        // a relay crashed after claiming: the rows are 'processing' and their lease has run out
        $this->db(self::A)->update("UPDATE outbox_events SET status = 'processing'");
        $this->makeDue();

        $this->assertSame(['delivered' => 1, 'retried' => 0, 'dead_lettered' => 0], $this->relay(), 'a new relay claims the expired lease');
        $this->assertSame(1, $this->effects());
    }

    public function test_case_7_an_event_for_another_organisation_is_dead_lettered_never_delivered(): void
    {
        $this->establish();

        $report = $this->relay(self::B);   // this relay run is for organisation B, the row is A's

        $this->assertSame(['delivered' => 0, 'retried' => 0, 'dead_lettered' => 1], $report);
        $this->assertSame([], $this->received);
        $this->assertSame('failed', $this->rowStatus(), 'set aside, row kept');
    }

    public function test_case_8_the_originating_organisation_is_preserved_throughout(): void
    {
        $this->establish();
        $integration = [];
        Event::listen(IntegrationEvent::class, static function (IntegrationEvent $e) use (&$integration): void {
            $integration[] = $e;
        });

        $this->relay();

        $this->assertSame(self::A, $this->received[0]->organisationId);
        $this->assertSame(self::A, $integration[0]->organisationId);
        $this->assertSame(self::A, $this->db(self::A)->selectOne('SELECT organisation_id FROM test_gov_effects')->organisation_id);
    }
}
