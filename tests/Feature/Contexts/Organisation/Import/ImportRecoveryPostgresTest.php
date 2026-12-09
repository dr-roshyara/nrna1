<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Membership\Application\Organisational\CoverageKnownAt;
use App\Contexts\Membership\Application\Organisational\Ports\MembershipSourceOfTruthPort;
use App\Contexts\Membership\Application\Organisational\Ports\WorkingOrganisationPort;
use App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageInterval;
use App\Contexts\Membership\Domain\Organisational\Instant as LedgerInstant;
use App\Contexts\Membership\Domain\Organisational\PersonRef;
use App\Contexts\Membership\Infrastructure\Organisational\LedgerClockCloser;
use App\Contexts\Membership\Infrastructure\Organisational\LedgerClockCloserBoundary;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresLedgerClockReader;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImport;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImportHandler;
use App\Contexts\Organisation\Application\Import\ImportExecutionResult;
use App\Contexts\Organisation\Application\Import\ImportIdentifiers;
use App\Contexts\Organisation\Application\Import\ImportReport;
use App\Contexts\Organisation\Application\Import\Ports\AttestedMembershipRecorder;
use App\Contexts\Organisation\Application\Import\Ports\ImportRowStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\RecorderAnswer;
use App\Contexts\Organisation\Application\Import\ReportRowState;
use App\Contexts\Organisation\Application\People\Ports\PersonReferences;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Domain\Import\RowOutcome;
use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RowWaitingReason;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\QueryException;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

/**
 * S-5 Step 7, slice 7.1 (PBDIGIT-433; plan docs/plans/20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md Rev 2.1
 * §C.2 items 1–9 and 13; D-513, D-518) on the throwaway cluster, through the PRODUCTION wiring: the container-resolved
 * handler, the real S-3 and Identity, the real recorder over the routed S-4 with the real C-2, the routed stores.
 *
 * Faults are staged ONLY by one-shot, targeted, test-only container overrides (`instance()`) that delegate to the real
 * adapters; no production seam. Recovery is always a plain re-run. Synthetic data only.
 */
final class ImportRecoveryPostgresTest extends AttestationReadsPostgresTestCase
{
    private const ONE = 'synthetic-one-row-2026-11';
    private const E2E = 'synthetic-e2e-2026-11';

    /** @var array<string, array<string, string>> package → its six attested fields */
    private array $six = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->establishOrgan(self::A);
        $this->route(self::A);
        app(OrganisationTimeZoneRepository::class)->save(self::timeZone(self::A, 'Europe/Berlin', '2026-01-10T12:00:00Z'), null);
    }

    protected function tearDown(): void
    {
        foreach ([PersonReferences::class, AttestedMembershipRecorder::class, ImportRowStore::class, OrganisationClock::class] as $port) {
            $this->app->forgetInstance($port);
        }
        parent::tearDown();
    }

    // ---- fixtures ---------------------------------------------------------------------------------------------------

    private function submitAndAttest(string $package, PackageRow ...$rows): void
    {
        $this->route(self::A);
        $p = RegisterPackage::submit($package, '2026-11-01', ...$rows);
        $fp = new JcsPackageFingerprint();
        $v = ValidationSnapshot::of('snap-' . $package, $p, $fp->package($p), RegisterValidation::validate($p, []));
        app(ImportStore::class)->save(self::org(self::A), $p, $fp->package($p), $v, $fp->snapshot($v));
        $this->six[$package] = ['package' => $package, 'packageFingerprint' => $fp->package($p), 'referenceDate' => '2026-11-01',
            'snapshot' => $v->id, 'snapshotFingerprint' => $fp->snapshot($v), 'validationVersion' => $v->validationVersion];
        $this->seedAttestation(self::A, 'res-' . $package, 'p-att', GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 21), $this->six[$package]);
    }

    /** One Importable row (C.2 technique: no fresh intent is ever built on a later day). */
    private function oneRowPackage(): void
    {
        $this->submitAndAttest(self::ONE, new PackageRow('r-001', 'M-2001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'));
    }

    /** The end-to-end package: Importable (term), Importable (term ended), projected-lapsed, Held, Refused. */
    private function e2ePackage(): void
    {
        $this->submitAndAttest(self::E2E,
            new PackageRow('r-001', 'M-1001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRow('r-002', 'M-1002', 'Bea Example', '2019-01-01', '2025-12-31', null),
            new PackageRow('r-003', 'M-1003', null, '2021-06-01', null, null),
            new PackageRow('r-004', null, 'Cy Example', '2021-06-01', null, null),
            new PackageRow('r-005', 'M-1005', null, '2026-12-01', null, null),
        );
    }

    private function execute(string $package): ImportExecutionResult
    {
        $this->route(self::A);

        return app(ExecuteAttestedImportHandler::class)->handle(
            new ExecuteAttestedImport(self::org(self::A), $package, 'res-' . $package, 'p-att', ActorId::fromString('importer-1')));
    }

    /** A staged fault's exception: a transient one (class 08, the classifier's allow-list), so the row waits. */
    private static function transient(): \PDOException
    {
        $e = new \PDOException('connection lost (staged by the test)');
        $e->errorInfo = ['08006'];

        return $e;
    }

    /** @return array{result: ?string, intent: ?string} the row's latest result */
    private function latest(string $package, string $row): array
    {
        $r = $this->db(self::A)->selectOne('SELECT result, intent_id FROM org_import_row_results WHERE package = ? AND row_id = ? ORDER BY seq DESC LIMIT 1', [$package, $row]);

        return ['result' => $r?->result, 'intent' => $r === null ? null : $r->intent_id];
    }

    /** Not `count()`: that is PHPUnit's final method. */
    private function rowsIn(string $sql, array $bindings = []): int
    {
        return (int) $this->db(self::A)->selectOne("SELECT count(*) AS n FROM $sql", $bindings)->n;
    }

    private function personRef(string $package, string $row): ?string
    {
        return $this->db(self::A)->selectOne('SELECT person_ref FROM org_person_records WHERE import_package = ? AND import_row = ?', [$package, $row])?->person_ref;
    }

    // ---- C.2 items 1–2: windows a and b (S-3 and Identity) -----------------------------------------------------------

    public function test_window_a_identity_fails_after_s3_recorded_the_person_and_a_rerun_completes(): void
    {
        $this->oneRowPackage();
        $this->app->instance(PersonReferences::class, new RecoveryReferences(app(PersonReferences::class), 'before', self::transient()));

        $first = $this->execute(self::ONE);

        $this->assertSame([RunState::CompletedWithWaiting, 'person-store-unavailable'], [$first->state, $this->latest(self::ONE, 'r-001')['result']]);
        $this->assertSame([1, null], [$this->rowsIn('org_person_records WHERE import_package = ?', [self::ONE]), $this->personRef(self::ONE, 'r-001')],
            'window a: E recorded, no R');
        $this->assertSame(0, $this->rowsIn('org_memberships'));

        $second = $this->execute(self::ONE);

        $this->assertSame([RunState::Completed, 'recorded'], [$second->state, $this->latest(self::ONE, 'r-001')['result']]);
        $this->assertSame([1, 1], [$this->rowsIn('org_person_records WHERE import_package = ?', [self::ONE]), $this->rowsIn('org_memberships')], 'one E, one membership');
        $this->assertNotNull($this->personRef(self::ONE, 'r-001'));
    }

    public function test_window_b_identity_issued_r_but_s3_did_not_save_it_and_a_rerun_gets_the_same_r(): void
    {
        $this->oneRowPackage();
        $spy = new RecoveryReferences(app(PersonReferences::class), 'after', self::transient());
        $this->app->instance(PersonReferences::class, $spy);

        $first = $this->execute(self::ONE);

        $this->assertSame([RunState::CompletedWithWaiting, 'person-store-unavailable'], [$first->state, $this->latest(self::ONE, 'r-001')['result']]);
        $this->assertNotNull($spy->issued, 'Identity issued R before the staged failure');
        $this->assertNull($this->personRef(self::ONE, 'r-001'), 'window b: S-3 did not save R');

        $second = $this->execute(self::ONE);

        $this->assertSame([RunState::Completed, 'recorded'], [$second->state, $this->latest(self::ONE, 'r-001')['result']]);
        $this->assertSame($spy->issued, $this->personRef(self::ONE, 'r-001'), 'Identity is idempotent on (O, E): the same R (S-3 answers issued)');
        $this->assertSame(1, $this->rowsIn('org_memberships'));
    }

    // ---- C.2 items 3–4: window c (S-4 appended, then an exception), also on a later day --------------------------------

    public function test_window_c_s4_appended_then_failed_and_a_rerun_resends_the_kept_intent(): void
    {
        $this->oneRowPackage();
        $this->app->instance(AttestedMembershipRecorder::class, RecoveryRecorder::appendThenThrow(app(AttestedMembershipRecorder::class), self::transient()));

        $first = $this->execute(self::ONE);

        $this->assertSame([RunState::CompletedWithWaiting, 'membership-unavailable'], [$first->state, $this->latest(self::ONE, 'r-001')['result']]);
        $kept = $this->db(self::A)->selectOne('SELECT intent_id FROM org_import_row_intents WHERE package = ? AND row_id = ? AND released_at IS NULL', [self::ONE, 'r-001']);
        $this->assertNotNull($kept, 'the intent is kept');
        $this->assertSame([1, 1], [$this->rowsIn('org_memberships'), $this->rowsIn('org_membership_facts')], 'S-4 appended before the failure');

        $this->app->forgetInstance(AttestedMembershipRecorder::class);
        $counting = new CountingRowStore(app(ImportRowStore::class));   // D-520 R7-3: does the re-run freeze anything?
        $this->app->instance(ImportRowStore::class, $counting);
        $second = $this->execute(self::ONE);

        $this->assertSame([RunState::Completed, 'recorded', $kept->intent_id], [$second->state, ...array_values($this->latest(self::ONE, 'r-001'))],
            'the kept intent was resent; S-4 returned the original Appended');
        $this->assertSame(0, $counting->freezes, 'the kept intent governs: the re-run froze no new intent (not merely "first writer wins")');
        $this->assertSame([1, 1], [$this->rowsIn('org_memberships'), $this->rowsIn('org_membership_facts')], 'exactly one membership and one fact');
    }

    public function test_window_c_on_a_later_day_records_with_the_original_recording_date(): void
    {
        $this->oneRowPackage();
        $this->app->instance(AttestedMembershipRecorder::class, RecoveryRecorder::appendThenThrow(app(AttestedMembershipRecorder::class), self::transient()));
        $this->execute(self::ONE);
        $day = $this->db(self::A)->selectOne('SELECT recording_date::text AS d FROM org_import_row_intents WHERE package = ? AND row_id = ?', [self::ONE, 'r-001'])->d;
        $this->app->forgetInstance(AttestedMembershipRecorder::class);

        // the organisation's clock, one day later (a test double of the port; the database clock is not moved)
        $nowMicros = (int) $this->db(self::A)->selectOne('SELECT floor(extract(epoch FROM clock_timestamp()) * 1000000)::bigint AS us')->us;
        $later = $nowMicros + 86_400_000_000;
        $laterDay = (new \DateTimeImmutable('@' . intdiv($later, 1_000_000)))->setTimezone(new \DateTimeZone('Europe/Berlin'))->format('Y-m-d');
        $this->assertGreaterThan((new \DateTimeImmutable('2026-01-10T12:00:00Z'))->getTimestamp() * 1_000_000, $later, 'inside the zone history (plan §I)');
        $this->assertNotSame($day, $laterDay, 'the later instant is another organisation day');
        $clock = new FixedOrganisationClock(Instant::fromEpochMicros($later));
        $this->app->instance(OrganisationClock::class, $clock);
        $sent = RecoveryRecorder::spy(app(AttestedMembershipRecorder::class));   // D-520 R7-2: observe what run 2 sends
        $this->app->instance(AttestedMembershipRecorder::class, $sent);
        $second = $this->execute(self::ONE);

        $this->assertGreaterThanOrEqual(1, $clock->reads, 'run 2 read the organisation clock: the later day was in effect');
        $this->assertSame([$day], array_map(static fn (RowIntent $i): string => sprintf('%04d-%02d-%02d', $i->recordingDate->year(), $i->recordingDate->month(), $i->recordingDate->day()), $sent->sent),
            'on the later day, run 2 sent the intent frozen with the FIRST day (S5P-1)');
        $this->assertSame([RunState::Completed, 'recorded'], [$second->state, $this->latest(self::ONE, 'r-001')['result']]);
        $intents = $this->db(self::A)->select('SELECT recording_date::text AS d FROM org_import_row_intents WHERE package = ?', [self::ONE]);
        $this->assertSame([$day], array_map(static fn (object $r): string => $r->d, $intents), 'one intent');
        $this->assertSame([1, 1], [$this->rowsIn('org_memberships'), $this->rowsIn('org_membership_facts')]);
    }

    // ---- C.2 item 5: window d (the result write fails after the S-4 append) -------------------------------------------

    public function test_window_d_the_result_write_fails_the_run_and_a_rerun_records_the_row(): void
    {
        $this->oneRowPackage();
        $store = new RecoveryRowStore(app(ImportRowStore::class));
        $this->app->instance(ImportRowStore::class, $store);

        try {
            $this->execute(self::ONE);
            $this->fail('an own-store failure fails the run and propagates');
        } catch (\RuntimeException $e) {
            $this->assertSame($store->thrown, $e, 'the original propagates');
        }
        $run = $this->db(self::A)->selectOne('SELECT state, reason FROM org_import_runs WHERE package = ?', [self::ONE]);
        $this->assertSame(['failed', 'own-store-failure'], [$run->state, $run->reason]);
        $this->assertSame([null, 1], [$this->latest(self::ONE, 'r-001')['result'], $this->rowsIn('org_membership_facts')], 'no result; S-4 had appended');
        $this->assertSame(1, $this->rowsIn('org_import_row_intents WHERE package = ? AND released_at IS NULL', [self::ONE]),
            'D-520 R7-5: the intent is kept without a result (an exception never releases)');

        $this->app->forgetInstance(ImportRowStore::class);
        $second = $this->execute(self::ONE);

        $this->assertSame([RunState::Completed, 'recorded'], [$second->state, $this->latest(self::ONE, 'r-001')['result']]);
        $this->assertSame([1, 1, 1], [$this->rowsIn('org_memberships'), $this->rowsIn('org_membership_facts'),
            $this->rowsIn('org_import_row_results WHERE package = ?', [self::ONE])], 'one membership, one fact, one result');
    }

    // ---- C.2 items 6–7: an S-4 refusal through the handler; a run-failing refusal -----------------------------------

    public function test_an_authority_boundary_refusal_waits_releases_the_intent_and_a_rerun_records(): void
    {
        $this->oneRowPackage();
        $name = $this->contexts[self::A]->connection->getName();
        $this->app->instance(AttestedMembershipRecorder::class, RecoveryRecorder::around(app(AttestedMembershipRecorder::class),
            static function (\Closure $send) use ($name): RecorderAnswer {
                config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
                $holder = DB::connection("{$name}_holder");
                $holder->beginTransaction();
                $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');   // Governance's boundary is busy (D-474 cl. 3)
                try {
                    return $send();
                } finally {
                    $holder->rollBack();
                    DB::disconnect("{$name}_holder");
                    config(["database.connections.{$name}_holder" => null]);
                }
            }));

        $first = $this->execute(self::ONE);

        $this->assertSame([RunState::CompletedWithWaiting, 'authority-boundary'], [$first->state, $this->latest(self::ONE, 'r-001')['result']]);
        $this->assertSame(0, $this->rowsIn('org_import_row_intents WHERE package = ? AND released_at IS NULL', [self::ONE]), 'released with its result');
        $this->assertSame(0, $this->rowsIn('org_memberships'));

        $this->app->forgetInstance(AttestedMembershipRecorder::class);
        $second = $this->execute(self::ONE);

        $this->assertSame([RunState::Completed, 'recorded'], [$second->state, $this->latest(self::ONE, 'r-001')['result']]);
        $this->assertSame(1, $this->rowsIn('org_memberships'));
    }

    public function test_an_idempotency_key_conflict_fails_the_run_keeps_the_intent_and_the_report_says_outcome_unknown(): void
    {
        $this->oneRowPackage();
        // before the run: S-4 holds, under the S-5 key of r-001, a valid in-effect command from ANOTHER importer
        $ids = ImportIdentifiers::for(self::org(self::A), self::ONE, 'r-001');
        $six = $this->six[self::ONE];
        $other = RowIntent::of('0123456789abcdef0123456789abcdef', $ids->memberIdIfNew(), $ids->factId(), CalendarDate::of(2020, 1, 15),
            CalendarDate::of(2027, 1, 14), CalendarDate::of(2026, 12, 3), 'res-' . self::ONE, 'p-att', self::ONE, $six['packageFingerprint'],
            $six['snapshot'], $six['snapshotFingerprint'], '2026-11-01', 'importer-other', $ids->membershipIdempotencyKey(),
            'record-attested:' . str_repeat('3', 64));
        $this->route(self::A);
        $this->assertTrue(app(AttestedMembershipRecorder::class)->record(self::org(self::A), $other)->isAppended());

        $result = $this->execute(self::ONE);

        $run = $this->db(self::A)->selectOne('SELECT state, reason FROM org_import_runs WHERE package = ?', [self::ONE]);
        $this->assertSame([RunState::Failed, 'failed', 'idempotency-key-conflict'], [$result->state, $run->state, $run->reason]);
        $this->assertSame([1, null], [$this->rowsIn('org_import_row_intents WHERE package = ? AND released_at IS NULL', [self::ONE]),
            $this->latest(self::ONE, 'r-001')['result']], 'the intent is kept, no result (D-498 (1))');
        $this->route(self::A);
        $this->assertSame(ReportRowState::OutcomeUnknown, app(ImportReport::class)->of(self::org(self::A), self::ONE)->rows[0]->state);
    }

    // ---- C.2 item 8: C2 states the imported memberships as the register gives them -----------------------------------

    public function test_c2_states_each_imported_membership_as_the_register_gives_it(): void
    {
        $this->e2ePackage();
        $this->assertSame(RunState::Completed, $this->execute(self::E2E)->state);
        $refs = [];
        foreach (['r-001', 'r-002', 'r-003'] as $row) {
            $refs[$row] = (string) $this->personRef(self::E2E, $row);
        }

        // C2 built as its precedent builds it (AttestedMembershipStandingThroughC2Test::c2): the real repository and closer on
        // the organisation's connection, with the precedent's TEST-ONLY source-of-truth and working-organisation stubs
        $db = $this->db(self::A);
        $o = self::org(self::A);
        $c2 = new CoverageKnownAt(new PostgresMemberRepository($db, new PostgresLedgerClockReader()),
            new LedgerClockCloserBoundary(new LedgerClockCloser($db, new PostgresLedgerClockReader())),
            new class () implements MembershipSourceOfTruthPort {
                public function isLedger(TenantId $organisation): bool { return true; }
            },
            new class ($o) implements WorkingOrganisationPort {
                public function __construct(private TenantId $o) {}
                public function current(): ?TenantId { return $this->o; }
            });
        $people = array_map(static fn (string $r): PersonRef => PersonRef::fromString($r), array_values($refs));
        $boundary = $c2->byPersonRefs($o, $people, LedgerInstant::of(0))->closedThroughMicros();
        $answer = $c2->byPersonRefs($o, $people, LedgerInstant::of((int) $boundary));
        $this->assertTrue($answer->isComplete());
        $byRef = [];
        foreach ($answer->items() as $item) {
            $byRef[$item->personRef] = $item;
        }
        $dates = static fn (array $intervals): array => array_map(static fn (CoverageInterval $i): array => [$i->from, $i->to], $intervals);

        $this->assertSame([[['2020-01-15', null]], [['2020-01-15', '2027-01-14']]], [$dates($byRef[$refs['r-001']]->coverage), $dates($byRef[$refs['r-001']]->inForce)],
            'r-001: in force through 2027-01-14, so on the recording day');
        $this->assertSame([[['2019-01-01', null]], [['2019-01-01', '2025-12-31']]], [$dates($byRef[$refs['r-002']]->coverage), $dates($byRef[$refs['r-002']]->inForce)],
            'r-002: in force only through its term, which ended 2025-12-31');
        $this->assertSame([[['2021-06-01', null]], []], [$dates($byRef[$refs['r-003']]->coverage), $dates($byRef[$refs['r-003']]->inForce)],
            'r-003: no term recorded is covered but never in force (D-390)');
    }

    // ---- C.2 item 9: R5X-7 is unreachable on PostgreSQL --------------------------------------------------------------

    public function test_a_person_record_cannot_be_removed_so_r5x7_is_unreachable(): void
    {
        $this->oneRowPackage();
        $this->execute(self::ONE);

        try {
            $this->db(self::A)->delete('DELETE FROM org_person_records WHERE import_package = ?', [self::ONE]);
            $this->fail('a person record was deleted');
        } catch (QueryException $e) {
            // the trigger's own message (migration 500200 :82), not merely the table name: the FK from org_member_numbers
            // would also refuse this row (it has a member number), so a looser assertion could not tell which one fired
            $this->assertStringContainsString('org_person_records: a person record is never deleted (S-3)', $e->getMessage(), 'refused by the person-record trigger');
        }
        $this->assertSame(1, $this->rowsIn('org_person_records WHERE import_package = ?', [self::ONE]));
    }

    // ---- C.2 item 13: no personal data in exceptions, the report or the logs ------------------------------------------

    /**
     * Proves (D-520, narrowed by R7-1): the **logs** (every `MessageLogged`) and the **report** of a waiting and a failing
     * run carry no name or e-mail. The **exception** leg examines only the chain these runs propagate, which is the test's
     * staged exception: it does NOT prove that production exception text is free of personal data. A real S-3
     * `PersonRecordIntegrityFailure` chains a `QueryException` whose message carries the bindings (PBDIGIT-444, open).
     */
    public function test_waiting_and_failing_runs_leave_no_name_or_email_in_exceptions_report_or_logs(): void
    {
        $this->e2ePackage();
        $logged = [];
        Event::listen(MessageLogged::class, static function (MessageLogged $m) use (&$logged): void {
            $logged[] = $m->message . ' ' . json_encode($m->context);
        });
        $this->app->instance(PersonReferences::class, new RecoveryReferences(app(PersonReferences::class), 'before', self::transient()));
        $this->execute(self::E2E);                                  // r-001 waits (window a)
        $this->app->forgetInstance(PersonReferences::class);
        $store = new RecoveryRowStore(app(ImportRowStore::class));
        $this->app->instance(ImportRowStore::class, $store);
        $chain = [];
        try {
            $this->execute(self::E2E);                              // r-001's recorded result write fails (window d)
        } catch (\Throwable $e) {
            for ($x = $e; $x !== null; $x = $x->getPrevious()) {
                $chain[] = get_class($x) . ': ' . $x->getMessage();
            }
        }
        $this->assertNotSame([], $chain, 'the failing run threw');
        $this->app->forgetInstance(ImportRowStore::class);
        $this->route(self::A);
        $report = serialize(app(ImportReport::class)->of(self::org(self::A), self::E2E));

        foreach (['Ada Example', 'Bea Example', 'Cy Example', 'ada@synthetic-pilot.test'] as $personal) {
            $this->assertStringNotContainsString($personal, implode("\n", $chain), 'exception chain');
            $this->assertStringNotContainsString($personal, $report, 'report');
            $this->assertStringNotContainsString($personal, implode("\n", $logged), 'logs');
        }
    }

    // ---- slice 8.3 (D-527), R82-6 (D-526 (3)): a mapped reason through the REAL results CHECK --------------------------

    /**
     * R5X-5 on PostgreSQL. The staging: a COHERENT snapshot (its fingerprints agree, so `ImportStore::save` accepts it) that
     * declares r-001 Importable, although `RegisterValidation` refuses r-001 with `invalid-shape:startDate`. The submission
     * handler would never build such a V (it validates with the same pure rules), so this is reachable only through the
     * store port or a validation change under the same version (evidence 53). The run must store the row
     * `changed-since-attestation` with the MAPPED reason through `org_import_row_results_reason`, and complete.
     */
    public function test_a_shape_refusal_at_re_validation_is_stored_through_the_real_check_with_the_mapped_reason_r82_6(): void
    {
        $package = 'synthetic-shape-2026-11';
        $this->route(self::A);
        $p = RegisterPackage::submit($package, '2026-11-01', new PackageRow('r-001', 'M-3001', 'Ada Example', '15.01.2020', '2027-01-14', null));
        $this->assertSame('invalid-shape:startDate', RegisterValidation::validate($p, [])[0]->reason, 'the staging: re-validation refuses r-001');
        $fp = new JcsPackageFingerprint();
        $v = ValidationSnapshot::of('snap-shape', $p, $fp->package($p), [RowOutcome::of('r-001', OutcomeKind::Importable, null)]);
        app(ImportStore::class)->save(self::org(self::A), $p, $fp->package($p), $v, $fp->snapshot($v));
        $this->seedAttestation(self::A, 'res-' . $package, 'p-att', GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 21),
            ['package' => $package, 'packageFingerprint' => $fp->package($p), 'referenceDate' => '2026-11-01', 'snapshot' => $v->id,
                'snapshotFingerprint' => $fp->snapshot($v), 'validationVersion' => $v->validationVersion]);

        $result = $this->execute($package);

        $this->assertSame(['executed', RunState::Completed], [$result->outcome, $result->state], 'the run completes (that it failed own-store-failure before R5X-5 is inferred from the CHECK, not planted here; D-529 R8-5)');
        $stored = $this->db(self::A)->selectOne('SELECT result, reason FROM org_import_row_results WHERE package = ? AND row_id = ?', [$package, 'r-001']);
        $this->assertSame(['changed-since-attestation', 'invalid-shape-start-date'], [$stored?->result, $stored?->reason]);
        $this->assertSame(0, $this->rowsIn('org_import_row_intents WHERE package = ?', [$package]), 'the row was not executed');
        $check = $this->db(self::A)->selectOne("SELECT pg_get_constraintdef(oid) AS d FROM pg_constraint WHERE conname = 'org_import_row_results_reason'")?->d;
        $this->assertStringContainsString('^[a-z][a-z0-9_-]{0,63}$', (string) $check, 'the CHECK this test passes through');
    }
}

/**
 * A one-shot `PersonReferences` override: throws BEFORE asking Identity (window a) or AFTER Identity issued R (window b).
 * It fires on the first reference request, which is the first Importable row in V's order (D-520 R7-7: disclosed, not
 * targeted; a person entry is not known before S-3 creates it).
 */
final class RecoveryReferences implements PersonReferences
{
    public ?string $issued = null;
    private bool $armed = true;

    public function __construct(private readonly PersonReferences $inner, private readonly string $when, private readonly \Throwable $error)
    {
    }

    public function referenceFor(TenantId $organisation, PersonEntry $entry): IssuedPersonRef
    {
        if (!$this->armed) {
            return $this->inner->referenceFor($organisation, $entry);
        }
        $this->armed = false;
        if ($this->when === 'after') {
            $this->issued = $this->inner->referenceFor($organisation, $entry)->value();
        }
        throw $this->error;
    }
}

/**
 * A one-shot `AttestedMembershipRecorder` override around the real adapter. It fires on the first S-4 call; the packages
 * it is used with have ONE Importable row, so that call is that row's (D-520 R7-7: the row order is the only targeting).
 * `spy()` never fires; it only records what is sent.
 */
final class RecoveryRecorder implements AttestedMembershipRecorder
{
    private bool $armed = true;
    /** @var list<RowIntent> every intent sent through this override */
    public array $sent = [];

    /** @param ?\Closure(\Closure(): RecorderAnswer): RecorderAnswer $around */
    private function __construct(private readonly AttestedMembershipRecorder $inner, private readonly ?\Closure $around)
    {
    }

    /** D-520 R7-2: records every intent sent, and delegates unchanged. */
    public static function spy(AttestedMembershipRecorder $inner): self
    {
        return new self($inner, null);
    }

    /** Window c: the real S-4 appends, then the call fails. */
    public static function appendThenThrow(AttestedMembershipRecorder $inner, \Throwable $error): self
    {
        return new self($inner, static function (\Closure $send) use ($error): RecorderAnswer {
            $send();
            throw $error;
        });
    }

    /** @param \Closure(\Closure(): RecorderAnswer): RecorderAnswer $around */
    public static function around(AttestedMembershipRecorder $inner, \Closure $around): self
    {
        return new self($inner, $around);
    }

    public function fingerprintOf(TenantId $organisation, RowIntent $intent): string
    {
        return $this->inner->fingerprintOf($organisation, $intent);
    }

    public function record(TenantId $organisation, RowIntent $intent): RecorderAnswer
    {
        $this->sent[] = $intent;
        if (!$this->armed || $this->around === null) {
            return $this->inner->record($organisation, $intent);
        }
        $this->armed = false;

        return ($this->around)(fn (): RecorderAnswer => $this->inner->record($organisation, $intent));
    }
}

/**
 * A one-shot `ImportRowStore` override: the first `recorded` result write OF THE NAMED ROW fails (inside `protect`, so
 * nothing commits). D-520 R7-7: targeted at a row, not at whichever row comes first.
 */
final class RecoveryRowStore implements ImportRowStore
{
    public ?\RuntimeException $thrown = null;

    public function __construct(private readonly ImportRowStore $inner, private readonly string $targetRow = 'r-001')
    {
    }

    public function keptIntent(TenantId $organisation, string $package, string $row): ?\App\Contexts\Organisation\Application\Import\Ports\StoredRowIntent
    {
        return $this->inner->keptIntent($organisation, $package, $row);
    }

    public function freeze(TenantId $organisation, string $package, string $row, string $run, RowIntent $intent): \App\Contexts\Organisation\Application\Import\Ports\StoredRowIntent
    {
        return $this->inner->freeze($organisation, $package, $row, $run, $intent);
    }

    public function releaseWithResult(TenantId $organisation, string $package, string $row, string $run, string $intentId,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry): bool
    {
        return $this->inner->releaseWithResult($organisation, $package, $row, $run, $intentId, $result, $reason, $entry);
    }

    public function appendResult(TenantId $organisation, string $package, string $row, string $run,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry, ?string $intentId): int
    {
        if ($this->thrown === null && $result === RowResult::Recorded && $row === $this->targetRow) {
            throw $this->thrown = new \RuntimeException('the result write failed (staged by the test)');
        }

        return $this->inner->appendResult($organisation, $package, $row, $run, $result, $reason, $entry, $intentId);
    }

    public function latestResults(TenantId $organisation, string $package): array
    {
        return $this->inner->latestResults($organisation, $package);
    }

    public function keptIntents(TenantId $organisation, string $package): array
    {
        return $this->inner->keptIntents($organisation, $package);
    }
}

/** The organisation's clock at a fixed instant (C.2 item 4; the port's test double, `instance()`-bound); counts its reads (D-520 R7-2). */
final class FixedOrganisationClock implements OrganisationClock
{
    public int $reads = 0;

    public function __construct(private readonly Instant $at)
    {
    }

    public function now(): Instant
    {
        $this->reads++;

        return $this->at;
    }
}

/** D-520 R7-3: delegates unchanged and counts `freeze` calls, so a test sees whether a kept intent was re-frozen. */
final class CountingRowStore implements ImportRowStore
{
    public int $freezes = 0;

    public function __construct(private readonly ImportRowStore $inner)
    {
    }

    public function keptIntent(TenantId $organisation, string $package, string $row): ?\App\Contexts\Organisation\Application\Import\Ports\StoredRowIntent
    {
        return $this->inner->keptIntent($organisation, $package, $row);
    }

    public function freeze(TenantId $organisation, string $package, string $row, string $run, RowIntent $intent): \App\Contexts\Organisation\Application\Import\Ports\StoredRowIntent
    {
        $this->freezes++;

        return $this->inner->freeze($organisation, $package, $row, $run, $intent);
    }

    public function releaseWithResult(TenantId $organisation, string $package, string $row, string $run, string $intentId,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry): bool
    {
        return $this->inner->releaseWithResult($organisation, $package, $row, $run, $intentId, $result, $reason, $entry);
    }

    public function appendResult(TenantId $organisation, string $package, string $row, string $run,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry, ?string $intentId): int
    {
        return $this->inner->appendResult($organisation, $package, $row, $run, $result, $reason, $entry, $intentId);
    }

    public function latestResults(TenantId $organisation, string $package): array
    {
        return $this->inner->latestResults($organisation, $package);
    }

    public function keptIntents(TenantId $organisation, string $package): array
    {
        return $this->inner->keptIntents($organisation, $package);
    }
}
