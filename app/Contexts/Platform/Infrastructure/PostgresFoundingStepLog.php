<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure;

use App\Contexts\Platform\Application\Ports\FoundingStepLog;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Str;

/**
 * PBDIGIT-419 S-6c-1 (I-TDD-02 §9.3): the founding step log in the CENTRAL database (platform_founding_step_log).
 * - startBootstrapOperation writes ONE statement OUTSIDE any transaction, so the op id is committed before Identity is
 *   called (Identity's bootstrap issuance starts its own transaction and refuses to run inside another). Inside a
 *   transaction it refuses (LogicException): an uncommitted op id would be lost with a rollback.
 * - The next seq is computed in the same statement; two concurrent founding runs for one organisation collide on the
 *   primary key and the later one fails (fail closed), never sharing an op id.
 * - markDelivered sets the mark once; repeating it changes nothing; an unknown op id is an error.
 */
final class PostgresFoundingStepLog implements FoundingStepLog
{
    public function __construct(private readonly ConnectionInterface $central)
    {
    }

    public function currentBootstrapOperation(TenantId $organisation): ?array
    {
        $row = $this->central->selectOne(
            'SELECT op_id::text AS op_id, delivered_at IS NOT NULL AS delivered FROM platform_founding_step_log WHERE organisation_id = ?::uuid ORDER BY seq DESC LIMIT 1',
            [$organisation->value()]);

        return $row === null ? null : ['opId' => $row->op_id, 'delivered' => (bool) $row->delivered];
    }

    public function startBootstrapOperation(TenantId $organisation): string
    {
        if ($this->central->transactionLevel() > 0) {
            throw new \LogicException('A bootstrap operation id is committed before Identity is called; it is never recorded inside a transaction.');
        }
        $op = (string) Str::uuid();
        $this->central->insert(
            "INSERT INTO platform_founding_step_log (organisation_id, seq, op_id, kind)
             SELECT ?::uuid, COALESCE(MAX(seq), 0) + 1, ?::uuid, 'bootstrap-claim' FROM platform_founding_step_log WHERE organisation_id = ?::uuid",
            [$organisation->value(), $op, $organisation->value()]);

        return $op;
    }

    public function markDelivered(TenantId $organisation, string $opId): void
    {
        $row = $this->central->selectOne(
            'SELECT delivered_at IS NOT NULL AS delivered FROM platform_founding_step_log WHERE organisation_id = ?::uuid AND op_id = ?::uuid',
            [$organisation->value(), $opId]);
        if ($row === null) {
            throw new \RuntimeException("No founding step operation {$opId} is recorded for organisation {$organisation->value()}.");
        }
        if ((bool) $row->delivered) {
            return;
        }
        $this->central->update(
            'UPDATE platform_founding_step_log SET delivered_at = clock_timestamp() WHERE organisation_id = ?::uuid AND op_id = ?::uuid AND delivered_at IS NULL',
            [$organisation->value(), $opId]);
    }
}
