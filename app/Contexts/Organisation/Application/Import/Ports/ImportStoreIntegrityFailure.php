<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

/**
 * S-5 Step 3.2 (PBDIGIT-433; D-459; plan Rev 2.1 §6.1): a stored package or snapshot does not reproduce its stored
 * fingerprints, does not read under this code's rules, or a write met a rule this store does not know. FAIL CLOSED:
 * nothing stored is returned, repaired or re-validated (execution maps it to `refused (package-integrity)`).
 */
final class ImportStoreIntegrityFailure extends \RuntimeException
{
}
