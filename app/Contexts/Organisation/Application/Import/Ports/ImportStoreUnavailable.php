<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

/**
 * S-5 Step 3.2 (PBDIGIT-433; D-459): the import store cannot be read or written. Never "not found" and never "not
 * stored": the caller fails closed. The database error is kept as the previous exception, so the run's exception
 * policy (plan Rev 2.1 §6.2) can still read its SQLSTATE.
 */
final class ImportStoreUnavailable extends \RuntimeException
{
}
