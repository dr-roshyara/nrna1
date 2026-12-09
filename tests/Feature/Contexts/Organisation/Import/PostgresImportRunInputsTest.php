<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\ImportRunLifecycle;
use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use Illuminate\Database\Connection;

/**
 * S-5 Step 4, slice 4.3 (PBDIGIT-433; plan Rev 2.3 §D, §G "PostgreSQL, migration"; D-479 under D-478 F1–F3) on the
 * throwaway cluster: migration 500500 — the importer and the cited part on the run (D-460 (c)).
 *
 * Three layers, each proved on its own:
 * - **[CHECK]** `org_import_runs_inputs`, the trigger bypassed. **F2 discipline:** one case per explicit transaction,
 *   `SET LOCAL session_replication_role = replica`, ONE bound INSERT; an accepted row is read back before the rollback;
 *   nothing follows a refused statement; `rollBack()` in `finally`; never `$db->transaction(closure)`. Values are bound
 *   parameters only (no E-string anywhere). Accepted rows are `refused` with a reason and `ended_at`, so no other rule
 *   can refuse them; under `replica` the FK is not checked (no FK evidence is claimed here) but the unique index is.
 * - **Trigger, INSERT** (autocommit, normal path): state first, then the inputs → P0001 + message.
 * - **Trigger, UPDATE** (autocommit). **F1 discipline:** every identity case pairs its input change with an otherwise
 *   VALID transition (running → interrupted), so only the identity rule can refuse it, and pins "identity never changes".
 * Plus legacy recovery (a pre-500500 `running` row with NULL inputs is still interrupted) and the store writing the
 * inputs through the lifecycle. Synthetic data only.
 */
final class PostgresImportRunInputsTest extends ImportPostgresTestCase
{
    private const INSERT = 'INSERT INTO org_import_runs (organisation_id, package, state, reason, ended_at, importer, resolution_ref, part_ref)
        VALUES (?, ?, ?, ?, clock_timestamp(), ?, ?, ?)';
    private const INSERT_RUNNING = "INSERT INTO org_import_runs (organisation_id, package, state, importer, resolution_ref, part_ref)
        VALUES (?, ?, 'running', ?, ?, ?) RETURNING run_id";
    private const VALID = ['importer-1', 'res-a', 'p-att'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->route(self::A);
        foreach (['pkg-1', 'pkg-2'] as $package) {
            $p = self::goldenPackage($package);
            $fp = new JcsPackageFingerprint();
            $v = self::goldenSnapshot($p, $fp->package($p));
            app(ImportStore::class)->save(self::org(self::A), $p, $fp->package($p), $v, $fp->snapshot($v));
        }
    }

    private static function inputs(): RunInputs
    {
        return new RunInputs(ActorId::fromString('importer-1'), 'res-a', 'p-att');
    }

    /** @return array{0: ?string, 1: ?string, 2: ?string} the three input columns of one run */
    private function inputsOf(string $run): array
    {
        $row = $this->db(self::A)->selectOne('SELECT importer, resolution_ref, part_ref FROM org_import_runs WHERE run_id = ?', [$run]);

        return [$row->importer, $row->resolution_ref, $row->part_ref];
    }

    // ---- [CHECK]: the constraint alone, trigger bypassed (F2 discipline) ----------------------------------------------

    /** One case: its own transaction, replica, exactly one bound INSERT, rollback in finally. */
    private function belowTheTrigger(\Closure $case): void
    {
        $db = $this->db(self::A);
        $db->beginTransaction();
        try {
            $db->statement('SET LOCAL session_replication_role = replica');
            $case($db);
        } finally {
            $db->rollBack();
        }
    }

    /** @param array{0: ?string, 1: ?string, 2: ?string} $inputs */
    private function assertCheckRefuses(array $inputs): void
    {
        $this->belowTheTrigger(fn (Connection $db) => $this->assertRefusedByDatabase($db, self::INSERT,
            [self::A, 'pkg-1', 'refused', 'check-case', ...$inputs], '23514', 'org_import_runs_inputs'));
    }

    /** @param array{0: ?string, 1: ?string, 2: ?string} $inputs */
    private function assertCheckAccepts(array $inputs): void
    {
        $this->belowTheTrigger(function (Connection $db) use ($inputs): void {
            $db->insert(self::INSERT, [self::A, 'pkg-1', 'refused', 'check-case', ...$inputs]);
            $row = $db->selectOne("SELECT importer, resolution_ref, part_ref FROM org_import_runs WHERE reason = 'check-case'");
            self::assertSame($inputs, [$row->importer, $row->resolution_ref, $row->part_ref], 'stored byte for byte');
        });
    }

    public function test_check_refuses_every_partial_null_combination_and_null_mixed_with_blank(): void
    {
        [$i, $r, $p] = self::VALID;
        foreach ([[null, $r, $p], [$i, null, $p], [$i, $r, null], [null, null, $p], [null, $r, null], [$i, null, null],
            [null, '', $p], [null, null, '']] as $case) {
            $this->assertCheckRefuses($case);
        }
    }

    public function test_check_accepts_all_null_and_all_valid(): void
    {
        $this->assertCheckAccepts([null, null, null]);
        $this->assertCheckAccepts(self::VALID);
    }

    /** @return array<string, array{string, bool}> the plan §G matrix, [CHECK] column (each value in all three columns) */
    public static function checkMatrix(): array
    {
        return [
            'space' => [' ', false], 'tab' => ["\t", false], 'line feed' => ["\n", false], 'vertical tab' => ["\x0B", false],
            'form feed' => ["\f", false], 'carriage return' => ["\r", false],
            'empty' => ['', false], 'mixed whitespace' => [" \t\r\n", false],
            'letter v' => ['v', true], 'letter t' => ['t', true], 'letter n' => ['n', true], 'letter f' => ['f', true], 'letter r' => ['r', true],
            'text with whitespace' => [' a b ', true], 'U+2003' => ["\u{2003}", true], 'U+0085' => ["\u{0085}", true],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('checkMatrix')]
    public function test_check_character_matrix_in_all_three_columns(string $value, bool $accepted): void
    {
        $accepted ? $this->assertCheckAccepts([$value, $value, $value]) : $this->assertCheckRefuses([$value, $value, $value]);
    }

    /** @return array<string, array{int}> the column (0 importer, 1 resolution_ref, 2 part_ref) given a whitespace-only value */
    public static function singleColumn(): array
    {
        return ['importer only' => [0], 'resolution_ref only' => [1], 'part_ref only' => [2]];
    }

    /**
     * Review O-3 (D-480): each column's own regex term, on its own — one column whitespace-only, the other two valid.
     * The matrix above puts the same value in all three columns, so it cannot tell whether every column has its term.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('singleColumn')]
    public function test_check_refuses_whitespace_only_in_any_single_column(int $column): void
    {
        foreach ([' ', "\x0B", " \t\r\n"] as $whitespace) {
            $inputs = self::VALID;
            $inputs[$column] = $whitespace;
            $this->assertCheckRefuses($inputs);
        }
    }

    // ---- the trigger on INSERT (normal path, autocommit) -------------------------------------------------------------

    public function test_trigger_refuses_a_new_run_without_its_inputs_before_any_constraint(): void
    {
        $db = $this->db(self::A);
        [$i, $r, $p] = self::VALID;
        foreach ([[null, null, null], [null, $r, $p], [$i, null, $p], [$i, $r, null], [null, null, $p], [null, $r, null], [$i, null, null]] as $case) {
            $this->assertRefusedByDatabase($db, self::INSERT, [self::A, 'pkg-1', 'refused', 'trigger-case', ...$case], 'P0001',
                'names its importer and cited part');
        }
        $this->assertSame(0, (int) $db->selectOne('SELECT count(*) AS n FROM org_import_runs')->n);
    }

    public function test_trigger_checks_the_state_before_the_inputs(): void
    {
        $this->assertRefusedByDatabase($this->db(self::A), self::INSERT, [self::A, 'pkg-1', 'completed', null, null, null, null], 'P0001',
            'opens only as running or refused');
    }

    // ---- the trigger on UPDATE (F1 discipline: the input change rides on a valid transition) --------------------------

    private const TRANSITION = "UPDATE org_import_runs SET state = 'interrupted', ended_at = clock_timestamp(), %s WHERE run_id = ?";

    private function assertIdentityRefuses(string $run, string $set, array $bindings): void
    {
        $this->assertRefusedByDatabase($this->db(self::A), sprintf(self::TRANSITION, $set), [...$bindings, $run], 'P0001', 'identity never changes');
    }

    public function test_update_never_changes_the_inputs_of_a_run_with_inputs(): void
    {
        $db = $this->db(self::A);
        $run = $db->selectOne(self::INSERT_RUNNING, [self::A, 'pkg-1', ...self::VALID])->run_id;

        foreach (['importer', 'resolution_ref', 'part_ref'] as $column) {
            $this->assertIdentityRefuses($run, "{$column} = ?", [null]);           // value → NULL
            $this->assertIdentityRefuses($run, "{$column} = ?", ['other-value']);  // value → another value
        }
        $this->assertSame(self::VALID, $this->inputsOf($run));

        $db->update(sprintf(self::TRANSITION, 'importer = importer'), [$run]);     // value → the same value: accepted
        $this->assertSame('interrupted', $db->selectOne('SELECT state FROM org_import_runs WHERE run_id = ?', [$run])->state);
    }

    public function test_update_never_gives_a_legacy_run_inputs_and_null_stays_null(): void
    {
        $db = $this->db(self::A);
        $this->tamper($db, "INSERT INTO org_import_runs (organisation_id, package, state) VALUES ('" . self::A . "', 'pkg-2', 'running')");
        $run = $db->selectOne("SELECT run_id FROM org_import_runs WHERE package = 'pkg-2'")->run_id;

        $this->assertIdentityRefuses($run, 'importer = ?', ['']);
        $this->assertIdentityRefuses($run, 'resolution_ref = ?', [' ']);
        $this->assertIdentityRefuses($run, 'part_ref = ?', ['p-att']);
        $this->assertIdentityRefuses($run, 'importer = ?, resolution_ref = ?, part_ref = ?', self::VALID);   // the CHECK alone would accept this
        $this->assertSame([null, null, null], $this->inputsOf($run));

        $db->update(sprintf(self::TRANSITION, 'importer = NULL'), [$run]);         // NULL → NULL: accepted
        $this->assertSame('interrupted', $db->selectOne('SELECT state FROM org_import_runs WHERE run_id = ?', [$run])->state);
    }

    // ---- legacy recovery and the store -------------------------------------------------------------------------------

    public function test_a_pre_500500_running_run_is_still_interrupted_and_keeps_null_inputs(): void
    {
        $db = $this->db(self::A);
        $this->tamper($db, "INSERT INTO org_import_runs (organisation_id, package, state) VALUES ('" . self::A . "', 'pkg-1', 'running')");
        $legacy = $db->selectOne("SELECT run_id, state, reason, ended_at, importer, resolution_ref, part_ref FROM org_import_runs WHERE package = 'pkg-1'");
        $this->assertSame(['running', null, null, null, null, null], [$legacy->state, $legacy->reason, $legacy->ended_at, $legacy->importer,
            $legacy->resolution_ref, $legacy->part_ref], 'the legacy shape');

        $locked = app(ImportRunLifecycle::class)->underLock(self::org(self::A), 'pkg-1', static fn (ImportLease $lease): bool => true);

        $this->assertSame(1, $locked->interrupted);
        $after = $db->selectOne('SELECT state, ended_at FROM org_import_runs WHERE run_id = ?', [$legacy->run_id]);
        $this->assertSame('interrupted', $after->state);
        $this->assertNotNull($after->ended_at);
        $this->assertSame([null, null, null], $this->inputsOf($legacy->run_id));
    }

    public function test_the_lifecycle_records_a_refused_and_a_running_run_with_their_inputs(): void
    {
        $lifecycle = app(ImportRunLifecycle::class);
        $refused = $lifecycle->underLock(self::org(self::A), 'pkg-1',
            static fn (ImportLease $lease): string => $lifecycle->open($lease, RunState::Refused, 'attestation-mismatch', self::inputs()))->value;
        $running = $lifecycle->underLock(self::org(self::A), 'pkg-2',
            static fn (ImportLease $lease): string => $lifecycle->open($lease, RunState::Running, null, self::inputs()))->value;

        $this->assertSame(self::VALID, $this->inputsOf($refused));
        $this->assertSame(self::VALID, $this->inputsOf($running));
    }
}
