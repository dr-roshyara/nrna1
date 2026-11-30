<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\FailureClass;
use App\Contexts\Organisation\Application\Import\Ports\ImportLockLost;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreIntegrityFailure;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreUnavailable;
use App\Contexts\Organisation\Infrastructure\Import\SqlStateFailureClassifier;
use Illuminate\Database\QueryException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460 F4; plan Rev 2.1 §6.2 "Exception policy", S5V-1): FAIL CLOSED by default.
 * - Lock lost anywhere in the chain → LockLost (never waiting, never success — even when a connection error caused it).
 * - An import-store integrity failure anywhere in the chain → Fatal (never transient).
 * - Otherwise the SQLSTATE of the underlying database error decides: ONLY class 08, 40001, 40P01, 55P03 and 57014
 *   are Transient (the row may wait); every other state, and anything without a database error, is Fatal.
 */
final class SqlStateFailureClassifierTest extends TestCase
{
    private static function query(string $sqlState): QueryException
    {
        $pdo = new \PDOException("SQLSTATE[{$sqlState}]: planted");
        $pdo->errorInfo = [$sqlState, 7, 'planted'];

        return new QueryException('org', 'SELECT 1', [], $pdo);
    }

    /** @return iterable<string, array{string}> */
    public static function transientStates(): iterable
    {
        foreach (['08000', '08001', '08003', '08006', '08P01', '40001', '40P01', '55P03', '57014'] as $s) {
            yield $s => [$s];
        }
    }

    #[DataProvider('transientStates')]
    public function test_only_the_allow_listed_states_are_transient(string $state): void
    {
        $c = new SqlStateFailureClassifier();
        self::assertSame(FailureClass::Transient, $c->classify(self::query($state)));
        self::assertSame(FailureClass::Transient, $c->classify(new ImportStoreUnavailable('wrapped', 0, self::query($state))), 'read through the wrapper (F4)');
    }

    /** @return iterable<string, array{string}> */
    public static function fatalStates(): iterable
    {
        foreach (['23505', '23503', '23514', '42P01', '42703', '22021', 'P0001', '25P02', '40002', '55000', '57P01', '53300', 'XX000', '0A000', ''] as $s) {
            yield $s === '' ? 'empty' : $s => [$s];
        }
    }

    #[DataProvider('fatalStates')]
    public function test_every_other_state_fails_closed(string $state): void
    {
        $c = new SqlStateFailureClassifier();
        self::assertSame(FailureClass::Fatal, $c->classify(self::query($state)));
        self::assertSame(FailureClass::Fatal, $c->classify(new ImportStoreUnavailable('wrapped', 0, self::query($state))));
    }

    public function test_a_plain_pdo_exception_is_classified_by_its_own_state(): void
    {
        $pdo = new \PDOException('SQLSTATE[08006]: gone');
        $pdo->errorInfo = ['08006', 7, 'gone'];
        self::assertSame(FailureClass::Transient, (new SqlStateFailureClassifier())->classify($pdo));
    }

    public function test_anything_without_a_database_error_fails_closed(): void
    {
        $c = new SqlStateFailureClassifier();
        foreach ([new \RuntimeException('x'), new \LogicException('x'), new ImportStoreUnavailable('no database error kept'), new \TypeError('x')] as $e) {
            self::assertSame(FailureClass::Fatal, $c->classify($e), $e::class);
        }
    }

    public function test_lock_loss_wins_even_when_a_connection_error_caused_it(): void
    {
        $c = new SqlStateFailureClassifier();
        self::assertSame(FailureClass::LockLost, $c->classify(new ImportLockLost('lost', 0, self::query('08006'))));
        self::assertSame(FailureClass::LockLost, $c->classify(new \RuntimeException('outer', 0, new ImportLockLost('lost'))));
    }

    public function test_an_integrity_failure_is_never_transient(): void
    {
        $c = new SqlStateFailureClassifier();
        self::assertSame(FailureClass::Fatal, $c->classify(new ImportStoreIntegrityFailure('tampered', 0, self::query('08006'))));
        self::assertSame(FailureClass::Fatal, $c->classify(new \RuntimeException('outer', 0, new ImportStoreIntegrityFailure('x', 0, self::query('40001')))));
    }
}
