<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Platform;

use App\Contexts\Platform\Infrastructure\PostgresFoundingStepLog;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;

/**
 * PBDIGIT-419 S-6c-1 (I-TDD-02 §9.3, R8-02; D-166; D-433) on PostgreSQL: provisioning's own step log of bootstrap
 * operations, in the CENTRAL database.
 * - an operation id is recorded and COMMITTED before Identity is called (it never runs inside a transaction);
 * - the current operation is the latest one; a deliberate reissue starts a new one;
 * - the row holds only identifiers and times: no address, no code, no document (D-166);
 * - it is append-only: an operation is never deleted, and its delivery mark is set once and never cleared.
 */
final class PostgresFoundingStepLogTest extends MembershipPostgresTestCase
{
    private TenantId $o;

    protected function setUp(): void
    {
        parent::setUp();
        $this->o = TenantId::fromString((string) Str::uuid());
    }

    private static function log(): PostgresFoundingStepLog
    {
        return new PostgresFoundingStepLog(DB::connection());
    }

    public function test_an_organisation_without_operations_has_no_current_one(): void
    {
        $this->assertNull(self::log()->currentBootstrapOperation($this->o));
    }

    public function test_the_current_operation_is_the_latest_and_a_reissue_starts_a_new_one(): void
    {
        $first = self::log()->startBootstrapOperation($this->o);
        $this->assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $first);
        $this->assertSame(['opId' => $first, 'delivered' => false], self::log()->currentBootstrapOperation($this->o));

        $second = self::log()->startBootstrapOperation($this->o);
        $this->assertNotSame($first, $second);
        $this->assertSame(['opId' => $second, 'delivered' => false], self::log()->currentBootstrapOperation($this->o));
        $this->assertNull(self::log()->currentBootstrapOperation(TenantId::fromString((string) Str::uuid())), 'another organisation has none');
    }

    public function test_marking_delivered_is_recorded_once_and_an_unknown_operation_is_refused(): void
    {
        $op = self::log()->startBootstrapOperation($this->o);
        self::log()->markDelivered($this->o, $op);
        self::log()->markDelivered($this->o, $op);   // repeated: no change, no error

        $this->assertSame(['opId' => $op, 'delivered' => true], self::log()->currentBootstrapOperation($this->o));
        $this->expectException(\RuntimeException::class);
        self::log()->markDelivered($this->o, (string) Str::uuid());
    }

    public function test_an_operation_is_committed_before_identity_is_called_so_it_never_runs_inside_a_transaction(): void
    {
        DB::beginTransaction();
        try {
            self::log()->startBootstrapOperation($this->o);
            $this->fail('started inside a transaction');
        } catch (\LogicException) {
            $this->addToAssertionCount(1);
        } finally {
            DB::rollBack();
        }
        $this->assertNull(self::log()->currentBootstrapOperation($this->o));
    }

    public function test_the_log_holds_identifiers_and_times_only(): void
    {
        $columns = array_map(static fn (object $c): string => $c->column_name, DB::select(
            "SELECT column_name FROM information_schema.columns WHERE table_name = 'platform_founding_step_log' ORDER BY ordinal_position"));

        $this->assertSame(['organisation_id', 'seq', 'op_id', 'kind', 'started_at', 'delivered_at'], $columns, 'D-166: no address, no code, no document');
    }

    public function test_the_log_is_append_only_and_a_delivery_mark_is_never_cleared(): void
    {
        $op = self::log()->startBootstrapOperation($this->o);
        self::log()->markDelivered($this->o, $op);
        foreach ([
            'clear the mark' => fn () => DB::update('UPDATE platform_founding_step_log SET delivered_at = NULL WHERE op_id = ?::uuid', [$op]),
            'change the op id' => fn () => DB::update('UPDATE platform_founding_step_log SET op_id = gen_random_uuid() WHERE op_id = ?::uuid', [$op]),
            'delete' => fn () => DB::delete('DELETE FROM platform_founding_step_log WHERE op_id = ?::uuid', [$op]),
            'truncate' => fn () => DB::statement('TRUNCATE platform_founding_step_log'),
        ] as $what => $attempt) {
            try {
                DB::transaction($attempt);
                $this->fail("{$what} succeeded");
            } catch (QueryException $e) {
                $this->assertSame('P0001', $e->getCode(), "{$what}: refused by the trigger");
            }
        }
        $this->assertSame(['opId' => $op, 'delivered' => true], self::log()->currentBootstrapOperation($this->o));
    }
}
