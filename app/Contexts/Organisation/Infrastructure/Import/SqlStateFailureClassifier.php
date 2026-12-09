<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Application\Import\FailureClass;
use App\Contexts\Organisation\Application\Import\Ports\FailureClassifier;
use App\Contexts\Organisation\Application\Import\Ports\ImportLockLost;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreIntegrityFailure;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460 F4; plan Rev 2.1 §6.2 "Exception policy", S5V-1). In this order:
 * 1. ImportLockLost anywhere in the chain → LockLost (a connection error that CAUSED the loss does not make it transient);
 * 2. ImportStoreIntegrityFailure anywhere in the chain → Fatal;
 * 3. the SQLSTATE of the FIRST database error in the chain (QueryException / PDOException, read through wrappers such as
 *    ImportStoreUnavailable) → Transient only for class 08, 40001, 40P01, 55P03, 57014 (the plan's allow-list; never
 *    broadened);
 * 4. anything else → Fatal.
 */
final class SqlStateFailureClassifier implements FailureClassifier
{
    private const TRANSIENT = ['40001', '40P01', '55P03', '57014'];

    public function classify(\Throwable $failure): FailureClass
    {
        for ($e = $failure; $e !== null; $e = $e->getPrevious()) {
            if ($e instanceof ImportLockLost) {
                return FailureClass::LockLost;
            }
        }
        for ($e = $failure; $e !== null; $e = $e->getPrevious()) {
            if ($e instanceof ImportStoreIntegrityFailure) {
                return FailureClass::Fatal;
            }
        }
        for ($e = $failure; $e !== null; $e = $e->getPrevious()) {
            if ($e instanceof \PDOException || $e instanceof \Illuminate\Database\QueryException) {
                $state = self::sqlState($e);

                return str_starts_with($state, '08') || in_array($state, self::TRANSIENT, true) ? FailureClass::Transient : FailureClass::Fatal;
            }
        }

        return FailureClass::Fatal;
    }

    private static function sqlState(\Throwable $e): string
    {
        $info = $e instanceof \PDOException || $e instanceof \Illuminate\Database\QueryException ? $e->errorInfo : null;
        $state = is_array($info) && isset($info[0]) ? (string) $info[0] : (string) $e->getCode();

        return strlen($state) === 5 ? $state : '';
    }
}
