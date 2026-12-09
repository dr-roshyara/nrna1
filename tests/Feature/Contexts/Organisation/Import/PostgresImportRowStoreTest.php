<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\ImportRunLifecycle;
use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportLock;
use App\Contexts\Organisation\Application\Import\Ports\ImportRowStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreUnavailable;
use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RowWaitingReason;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §D, §G "Row store (5.1)"; D-491) on the throwaway cluster only
 * (scripts/testing/membership-pg.sh, pinned image): migration 500600 and the row store.
 *
 * - **The store** (through the container, routed; every write inside `ImportLock::protect`): first writer wins; the
 *   release compare-and-set; release + result atomic; append-only results with `seq`; the latest result per row with its
 *   cited intent; organisation scoping.
 * - **The database** (bound statements on the organisation's own connection): every trigger refusal pinned to SQLSTATE
 *   P0001 + its message; every key, foreign key and CHECK pinned to its SQLSTATE + constraint name; the nullable columns
 *   exactly as §D names them; `down()` forward-only.
 * Synthetic data only.
 */
final class PostgresImportRowStoreTest extends ImportPostgresTestCase
{
    private const PKG = 'pkg-1';
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';
    private const RECORDER = 'record-attested:3333333333333333333333333333333333333333333333333333333333333333';

    private const INSERT_INTENT = "INSERT INTO org_import_row_intents (organisation_id, package, row_id, run_id, person_ref, member_id_if_new,
        fact_id, effective_at, initial_term_until, recording_date, initial_term_unlimited, resolution_ref, part_ref, cited_package,
        package_fingerprint, snapshot, snapshot_fingerprint, reference_date, importer, idempotency_key, recorder_fingerprint)
        VALUES (?, ?, ?, ?::uuid, ?, ?, ?, ?::date, ?::date, ?::date, ?, ?, ?, ?, ?, ?, ?, ?::date, ?, ?, ?)";
    private const INSERT_RESULT = 'INSERT INTO org_import_row_results (organisation_id, package, row_id, seq, run_id, kind, result, reason, entry, intent_id)
        VALUES (?, ?, ?, ?, ?::uuid, ?, ?, ?, ?, ?::uuid)';

    /** @var array<string, array{0: ImportLease, 1: string}> per organisation: the held lease and its running run */
    private array $runs = [];

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([self::A, self::B] as $organisation) {
            $this->route($organisation);
            $p = self::goldenPackage(self::PKG);
            $fp = new JcsPackageFingerprint();
            $v = self::goldenSnapshot($p, $fp->package($p));
            app(ImportStore::class)->save(self::org($organisation), $p, $fp->package($p), $v, $fp->snapshot($v));
            $lease = app(ImportLock::class)->acquire(self::org($organisation), self::PKG) ?? self::fail('the lock is free');
            $run = app(ImportRunLifecycle::class)->open($lease, RunState::Running, null,
                new RunInputs(ActorId::fromString('importer-1'), 'res-a', 'p-att'));
            $this->runs[$organisation] = [$lease, $run];
        }
        $this->route(self::A);
    }

    private static function intent(string $person = '0123456789abcdef0123456789abcdef', ?CalendarDate $until = null): RowIntent
    {
        return RowIntent::of($person, '6a0f3c2e-8d41-5b7a-9c3e-2f1d4b6a8e01', '7b1e4d3f-9e52-5c8b-8d4f-3e2c5a7b9f12',
            CalendarDate::of(2020, 1, 15), $until, CalendarDate::of(2026, 12, 3), 'res-a', 'p-att', self::PKG,
            self::FP_P, 'snap-001', self::FP_V, '2026-11-01', 'importer-1', 's5:8c2f5e4a-0f63-5d9c-9e5a-4f3d6b8c0a23', self::RECORDER);
    }

    private function store(): ImportRowStore
    {
        return app(ImportRowStore::class);
    }

    private function runOf(string $organisation = self::A): string
    {
        return $this->runs[$organisation][1];
    }

    /**
     * @template T
     * @param \Closure(): T $write
     * @return T
     */
    private function protected(\Closure $write, string $organisation = self::A): mixed
    {
        return app(ImportLock::class)->protect($this->runs[$organisation][0], $write);
    }

    /** @return list<mixed> valid bindings for INSERT_INTENT, with $overrides by position */
    private function intentRow(array $overrides = []): array
    {
        return array_replace([self::A, self::PKG, 'r-001', $this->runOf(), '0123456789abcdef0123456789abcdef', 'm-1', 'f-1',
            '2020-01-15', null, '2026-12-03', false, 'res-a', 'p-att', self::PKG, self::FP_P, 'snap-001', self::FP_V, '2026-11-01',
            'importer-1', 'k-1', self::RECORDER], $overrides);
    }

    /** @return list<mixed> valid bindings for INSERT_RESULT, with $overrides by position */
    private function resultRow(array $overrides = []): array
    {
        return array_replace([self::A, self::PKG, 'r-001', 1, $this->runOf(), 'final', 'recorded', null, null, null], $overrides);
    }

    /** One refused statement in its own transaction, rolled back, so nothing else is affected (SQLSTATE + name pinned). */
    private function assertRefused(string $sql, array $bindings, string $state, string $name): void
    {
        $db = $this->db(self::A);
        $db->beginTransaction();
        try {
            $this->assertRefusedByDatabase($db, $sql, $bindings, $state, $name);
        } finally {
            $db->rollBack();
        }
    }

    private function assertAccepted(string $sql, array $bindings): void
    {
        $db = $this->db(self::A);
        $db->beginTransaction();
        try {
            $db->statement($sql, $bindings);
            self::assertTrue(true);
        } finally {
            $db->rollBack();
        }
    }

    // ---- the store ------------------------------------------------------------------------------------------------

    public function test_freeze_stores_the_intent_byte_for_byte_and_it_is_the_kept_intent(): void
    {
        $until = CalendarDate::of(2027, 1, 14);
        $stored = $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(), self::intent(until: $until)));

        $kept = $this->store()->keptIntent(self::org(self::A), self::PKG, 'r-001') ?? self::fail('a kept intent');
        self::assertSame($stored->intentId, $kept->intentId);
        self::assertSame(['r-001', $this->runOf(), false], [$kept->row, $kept->runId, $kept->released]);
        self::assertEquals(self::intent(until: $until), $kept->intent, 'every field read back byte for byte');
        self::assertNull($this->store()->keptIntent(self::org(self::A), self::PKG, 'r-002'), 'another row has none');
    }

    public function test_no_term_recorded_round_trips_as_null(): void
    {
        $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(), self::intent()));

        self::assertNull($this->store()->keptIntent(self::org(self::A), self::PKG, 'r-001')?->intent->initialTermUntil);
    }

    public function test_freeze_is_first_writer_wins(): void
    {
        $first = $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(), self::intent()));
        $second = $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(),
            self::intent('fedcba9876543210fedcba9876543210')));

        self::assertSame($first->intentId, $second->intentId, 'the second freeze returns the first writer\'s intent');
        self::assertSame('0123456789abcdef0123456789abcdef', $second->intent->personRef);
        self::assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_import_row_intents')->n);
    }

    public function test_release_with_result_releases_and_appends_in_one_go_and_a_new_intent_may_follow(): void
    {
        $kept = $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(), self::intent()));

        $released = $this->protected(fn () => $this->store()->releaseWithResult(self::org(self::A), self::PKG, 'r-001', $this->runOf(),
            $kept->intentId, RowWaitingReason::AuthorityDate, 'part-not-yet-in-effect', 'E-1'));

        self::assertTrue($released);
        self::assertNull($this->store()->keptIntent(self::org(self::A), self::PKG, 'r-001'), 'no kept intent after the release');
        [$latest] = $this->store()->latestResults(self::org(self::A), self::PKG);
        self::assertSame(['r-001', 1, RowWaitingReason::AuthorityDate, 'part-not-yet-in-effect', 'E-1', false],
            [$latest->row, $latest->seq, $latest->result, $latest->reason, $latest->entry, $latest->isFinal()]);
        self::assertSame($kept->intentId, $latest->intent?->intentId, 'the result cites the released intent');
        self::assertTrue($latest->intent->released);

        $next = $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(),
            self::intent('fedcba9876543210fedcba9876543210')));
        self::assertNotSame($kept->intentId, $next->intentId, 'after a release the next run freezes a fresh intent');
        self::assertSame([$next->intentId], array_map(static fn ($i) => $i->intentId, $this->store()->keptIntents(self::org(self::A), self::PKG)));
    }

    public function test_release_is_compare_and_set_and_a_lost_one_writes_nothing(): void
    {
        $kept = $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(), self::intent()));
        $this->protected(fn () => $this->store()->releaseWithResult(self::org(self::A), self::PKG, 'r-001', $this->runOf(),
            $kept->intentId, RowWaitingReason::AuthorityDate, null, null));

        $again = $this->protected(fn () => $this->store()->releaseWithResult(self::org(self::A), self::PKG, 'r-001', $this->runOf(),
            $kept->intentId, RowResult::Held, null, null));

        self::assertFalse($again, 'the intent is no longer kept');
        self::assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_import_row_results')->n, 'no second result');
    }

    public function test_release_and_result_are_written_together_or_not_at_all(): void
    {
        $kept = $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(), self::intent()));

        try {
            $this->protected(fn () => $this->store()->releaseWithResult(self::org(self::A), self::PKG, 'r-001', $this->runOf(),
                $kept->intentId, RowWaitingReason::AuthorityDate, 'Not A Valid Reason', null));
            self::fail('the result row must be refused by its reason CHECK');
        } catch (\RuntimeException) {
        }

        self::assertSame($kept->intentId, $this->store()->keptIntent(self::org(self::A), self::PKG, 'r-001')?->intentId,
            'the release was rolled back with the refused result');
        self::assertSame([], $this->store()->latestResults(self::org(self::A), self::PKG));
    }

    public function test_release_with_result_refuses_to_run_outside_a_transaction(): void
    {
        $kept = $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(), self::intent()));

        $this->expectException(\LogicException::class);
        $this->store()->releaseWithResult(self::org(self::A), self::PKG, 'r-001', $this->runOf(), $kept->intentId,
            RowWaitingReason::AuthorityDate, null, null);
    }

    public function test_results_are_appended_with_rising_seq_and_the_latest_per_row_is_reported_with_its_intent(): void
    {
        $kept = $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(), self::intent()));
        $seqs = [
            $this->protected(fn () => $this->store()->appendResult(self::org(self::A), self::PKG, 'r-001', $this->runOf(),
                RowWaitingReason::PersonStoreUnavailable, 'store-unavailable', null, null)),
            $this->protected(fn () => $this->store()->appendResult(self::org(self::A), self::PKG, 'r-001', $this->runOf(),
                RowWaitingReason::MembershipConcurrentModification, 'concurrent_modification', 'E-1', $kept->intentId)),
            $this->protected(fn () => $this->store()->appendResult(self::org(self::A), self::PKG, 'r-001', $this->runOf(),
                RowResult::Recorded, null, 'E-1', $kept->intentId)),
            $this->protected(fn () => $this->store()->appendResult(self::org(self::A), self::PKG, 'r-002', $this->runOf(),
                RowResult::ChangedSinceAttestation, 'member-number-held-by-another-record', null, null)),
        ];

        self::assertSame([1, 2, 3, 1], $seqs);
        $latest = $this->store()->latestResults(self::org(self::A), self::PKG);
        self::assertSame([['r-001', 3, RowResult::Recorded, true], ['r-002', 1, RowResult::ChangedSinceAttestation, true]],
            array_map(static fn ($r) => [$r->row, $r->seq, $r->result, $r->isFinal()], $latest));
        self::assertSame($kept->intentId, $latest[0]->intent?->intentId);
        self::assertNull($latest[1]->intent, 'a result without an intent cites none');
    }

    public function test_each_organisation_sees_only_its_own_rows(): void
    {
        $this->protected(fn () => $this->store()->freeze(self::org(self::A), self::PKG, 'r-001', $this->runOf(), self::intent()));
        $this->protected(fn () => $this->store()->appendResult(self::org(self::A), self::PKG, 'r-001', $this->runOf(),
            RowResult::Recorded, null, null, null));

        $this->route(self::B);
        self::assertNull($this->store()->keptIntent(self::org(self::B), self::PKG, 'r-001'));
        self::assertSame([], $this->store()->latestResults(self::org(self::B), self::PKG));
        $b = $this->protected(fn () => $this->store()->freeze(self::org(self::B), self::PKG, 'r-001', $this->runOf(self::B),
            self::intent('fedcba9876543210fedcba9876543210')), self::B);
        self::assertSame('fedcba9876543210fedcba9876543210', $b->intent->personRef, 'B freezes its own row independently');
        self::assertSame(0, (int) $this->db(self::B)->selectOne('SELECT count(*) AS n FROM org_import_row_results')->n);
        self::assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_import_row_results')->n);
        self::assertSame(0, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_import_row_intents WHERE organisation_id = ?', [self::B])->n);
    }

    // ---- the database: triggers ---------------------------------------------------------------------------------------

    public function test_an_intent_never_changes_and_is_released_only_once(): void
    {
        $db = $this->db(self::A);
        $id = (string) $db->selectOne(self::INSERT_INTENT . ' RETURNING intent_id', $this->intentRow())->intent_id;

        $this->assertRefused('UPDATE org_import_row_intents SET person_ref = ? WHERE intent_id = ?::uuid',
            ['fedcba9876543210fedcba9876543210', $id], 'P0001', 'an intent is never changed, only released once');
        $this->assertRefused('UPDATE org_import_row_intents SET recording_date = ?::date WHERE intent_id = ?::uuid',
            ['2026-12-04', $id], 'P0001', 'an intent is never changed, only released once');
        $db->update('UPDATE org_import_row_intents SET released_at = clock_timestamp() WHERE intent_id = ?::uuid', [$id]);
        $this->assertRefused('UPDATE org_import_row_intents SET released_at = clock_timestamp() WHERE intent_id = ?::uuid',
            [$id], 'P0001', 'an intent is never changed, only released once');
        $this->assertRefused('UPDATE org_import_row_intents SET released_at = NULL WHERE intent_id = ?::uuid',
            [$id], 'P0001', 'an intent is never changed, only released once');
    }

    /**
     * R51-1 (D-492): a RELEASE made together with any other change is refused — only the composite comparison of the
     * trigger (`kept <> OLD`) decides these cases, since each one does set `released_at` once. The NULL ↔ value cases
     * prove the comparison treats NULL against a value as a change (composite-value semantics, never an unknown result).
     */
    public function test_a_release_together_with_any_other_change_is_refused(): void
    {
        $db = $this->db(self::A);
        $kept = (string) $db->selectOne(self::INSERT_INTENT . ' RETURNING intent_id', $this->intentRow())->intent_id;
        $withTerm = (string) $db->selectOne(self::INSERT_INTENT . ' RETURNING intent_id', $this->intentRow([2 => 'r-002', 8 => '2027-01-14']))->intent_id;
        $release = 'UPDATE org_import_row_intents SET released_at = clock_timestamp(), ';
        $message = 'an intent is never changed, only released once';

        $this->assertRefused($release . 'person_ref = ? WHERE intent_id = ?::uuid', ['fedcba9876543210fedcba9876543210', $kept], 'P0001', $message);
        $this->assertRefused($release . 'initial_term_until = ?::date WHERE intent_id = ?::uuid', ['2027-01-14', $kept], 'P0001', $message);
        $this->assertRefused($release . 'initial_term_until = NULL WHERE intent_id = ?::uuid', [$withTerm], 'P0001', $message);
        $this->assertRefused($release . 'run_id = ?::uuid WHERE intent_id = ?::uuid', ['00000000-0000-4000-8000-000000000000', $kept], 'P0001', $message);
        $this->assertRefused($release . "frozen_at = frozen_at - interval '1 day' WHERE intent_id = ?::uuid", [$kept], 'P0001', $message);

        // the release alone is accepted, with a NULL term and with a recorded one
        $this->assertAccepted('UPDATE org_import_row_intents SET released_at = clock_timestamp() WHERE intent_id = ?::uuid', [$kept]);
        $this->assertAccepted('UPDATE org_import_row_intents SET released_at = clock_timestamp() WHERE intent_id = ?::uuid', [$withTerm]);
    }

    /** R51-3 (D-492): a CASCADE truncate of the runs is refused by the RUNS' own trigger, not by a cascaded table's. */
    public function test_a_cascade_truncate_of_the_runs_is_refused_by_the_runs_own_trigger(): void
    {
        $this->assertRefused('TRUNCATE org_import_runs CASCADE', [], 'P0001', 'org_import_runs: an import run is never removed');
    }

    public function test_an_intent_is_never_deleted_or_truncated(): void
    {
        $id = (string) $this->db(self::A)->selectOne(self::INSERT_INTENT . ' RETURNING intent_id', $this->intentRow())->intent_id;

        $this->assertRefused('DELETE FROM org_import_row_intents WHERE intent_id = ?::uuid', [$id], 'P0001', 'an intent is never removed');
        $this->assertRefused('TRUNCATE org_import_row_intents CASCADE', [], 'P0001', 'an intent is never removed');
    }

    /** The parents' own triggers still refuse a CASCADE truncate (PostgresImportRunLockTest, PostgresImportStoreTest). */
    public function test_a_plain_truncate_of_a_referenced_parent_is_refused_by_the_new_foreign_keys(): void
    {
        $this->assertRefused('TRUNCATE org_import_runs', [], '0A000', 'org_import_row_intents');
        $this->assertRefused('TRUNCATE org_import_package_rows', [], '0A000', 'org_import_row_intents');
    }

    public function test_a_result_is_never_changed_deleted_or_truncated(): void
    {
        $this->db(self::A)->insert(self::INSERT_RESULT, $this->resultRow());

        $this->assertRefused("UPDATE org_import_row_results SET result = 'held'", [], 'P0001', 'a row result is never changed or removed');
        $this->assertRefused('DELETE FROM org_import_row_results', [], 'P0001', 'a row result is never changed or removed');
        $this->assertRefused('TRUNCATE org_import_row_results', [], 'P0001', 'a row result is never changed or removed');
    }

    // ---- the database: keys and foreign keys --------------------------------------------------------------------------

    public function test_at_most_one_kept_intent_per_row(): void
    {
        $this->db(self::A)->insert(self::INSERT_INTENT, $this->intentRow());

        $this->assertRefused(self::INSERT_INTENT, $this->intentRow([19 => 'k-2']), '23505', 'org_import_row_intents_one_kept');
        $this->assertAccepted(self::INSERT_INTENT, $this->intentRow([2 => 'r-002']));
    }

    public function test_an_intent_belongs_to_a_stored_row_and_an_existing_run(): void
    {
        $this->assertRefused(self::INSERT_INTENT, $this->intentRow([2 => 'r-999']), '23503', 'org_import_row_intents_row_fk');
        $this->assertRefused(self::INSERT_INTENT, $this->intentRow([3 => '00000000-0000-4000-8000-000000000000']), '23503',
            'org_import_row_intents_run_fk');
    }

    public function test_a_result_belongs_to_a_stored_row_an_existing_run_and_only_its_own_rows_intent(): void
    {
        $db = $this->db(self::A);
        $intentR1 = (string) $db->selectOne(self::INSERT_INTENT . ' RETURNING intent_id', $this->intentRow())->intent_id;

        $this->assertRefused(self::INSERT_RESULT, $this->resultRow([2 => 'r-999']), '23503', 'org_import_row_results_row_fk');
        $this->assertRefused(self::INSERT_RESULT, $this->resultRow([4 => '00000000-0000-4000-8000-000000000000']), '23503',
            'org_import_row_results_run_fk');
        $this->assertRefused(self::INSERT_RESULT, $this->resultRow([2 => 'r-002', 9 => $intentR1]), '23503',
            'org_import_row_results_intent_fk');
        $this->assertAccepted(self::INSERT_RESULT, $this->resultRow([9 => $intentR1]));
    }

    public function test_seq_is_the_rows_primary_key_and_starts_at_one(): void
    {
        $this->db(self::A)->insert(self::INSERT_RESULT, $this->resultRow());

        $this->assertRefused(self::INSERT_RESULT, $this->resultRow(), '23505', 'org_import_row_results_pk');
        $this->assertRefused(self::INSERT_RESULT, $this->resultRow([3 => 0]), '23514', 'org_import_row_results_seq');
    }

    // ---- the database: CHECKs and NOT NULL ----------------------------------------------------------------------------

    public function test_kind_and_result_must_agree_and_come_from_the_closed_sets(): void
    {
        foreach ([['final', 'authority-date'], ['waiting', 'recorded'], ['final', 'not-a-result'], ['done', 'recorded']] as [$kind, $result]) {
            $this->assertRefused(self::INSERT_RESULT, $this->resultRow([5 => $kind, 6 => $result]), '23514', 'org_import_row_results_kind_result');
        }
        foreach (RowResult::cases() as $r) {
            $this->assertAccepted(self::INSERT_RESULT, $this->resultRow([5 => 'final', 6 => $r->value]));
        }
        foreach (RowWaitingReason::cases() as $r) {
            $this->assertAccepted(self::INSERT_RESULT, $this->resultRow([5 => 'waiting', 6 => $r->value]));
        }
    }

    public function test_the_reason_check_is_format_only(): void
    {
        foreach (['Concurrent_Modification', 'boundary not closed', '-leading', str_repeat('a', 65), ''] as $bad) {
            $this->assertRefused(self::INSERT_RESULT, $this->resultRow([7 => $bad]), '23514', 'org_import_row_results_reason');
        }
        foreach (['concurrent_modification', 'boundary-not-closed', 'superseded_scheduled_resignation_takes_effect_first', str_repeat('a', 64)] as $good) {
            $this->assertAccepted(self::INSERT_RESULT, $this->resultRow([7 => $good]));
        }
    }

    public function test_the_intent_checks(): void
    {
        $this->assertRefused(self::INSERT_INTENT, $this->intentRow([14 => 'sha256:' . str_repeat('A', 64)]), '23514', 'org_import_row_intents_fingerprints');
        $this->assertRefused(self::INSERT_INTENT, $this->intentRow([16 => str_repeat('2', 64)]), '23514', 'org_import_row_intents_fingerprints');
        $this->assertRefused(self::INSERT_INTENT, $this->intentRow([20 => self::FP_P]), '23514', 'org_import_row_intents_recorder_fingerprint');
        $this->assertRefused(self::INSERT_INTENT, $this->intentRow([10 => true]), '23514', 'org_import_row_intents_term_unlimited');

        $db = $this->db(self::A);
        $id = (string) $db->selectOne(self::INSERT_INTENT . ' RETURNING intent_id', $this->intentRow())->intent_id;
        $this->assertRefused("UPDATE org_import_row_intents SET released_at = frozen_at - interval '1 second' WHERE intent_id = ?::uuid",
            [$id], '23514', 'org_import_row_intents_released_after_frozen');
    }

    public function test_only_the_columns_named_in_the_plan_are_nullable(): void
    {
        $nullable = fn (string $table): array => array_map(static fn ($r) => $r->column_name, $this->db(self::A)->select(
            "SELECT column_name FROM information_schema.columns WHERE table_name = ? AND is_nullable = 'YES' ORDER BY column_name", [$table]));

        self::assertSame(['initial_term_until', 'released_at'], $nullable('org_import_row_intents'));
        self::assertSame(['entry', 'intent_id', 'reason'], $nullable('org_import_row_results'));
        $this->assertRefused(self::INSERT_INTENT, $this->intentRow([4 => null]), '23502', 'person_ref');
        $this->assertRefused(self::INSERT_RESULT, $this->resultRow([4 => null]), '23502', 'run_id');
    }

    public function test_the_migration_is_forward_only(): void
    {
        $migration = require base_path('app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_12_04_500600_create_organisation_import_rows.php');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('forward-only');
        $migration->down();
    }

    /** R51-4 (D-492): exactly ImportStoreUnavailable, with the database error (23503) kept for the classifier. */
    public function test_the_store_reports_a_database_failure_as_store_unavailable_never_as_an_answer(): void
    {
        try {
            $this->protected(fn () => $this->store()->appendResult(self::org(self::A), self::PKG, 'r-999', $this->runOf(),
                RowResult::Recorded, null, null, null));
            self::fail('the foreign key must refuse a result for a row that is not stored');
        } catch (ImportStoreUnavailable $e) {
            $previous = $e->getPrevious();
            self::assertInstanceOf(QueryException::class, $previous);
            self::assertSame('23503', (string) ($previous->errorInfo[0] ?? $previous->getCode()));
        }
    }
}
