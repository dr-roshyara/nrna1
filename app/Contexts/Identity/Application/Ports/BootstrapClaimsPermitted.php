<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application\Ports;

/**
 * PBDIGIT-419 S-6a (D-244 (4), D-427 (3), D-428 (4), D-429 DD-5 (1)): may bootstrap claims be issued in this
 * environment at all? The production answer is always "no": bootstrap claims are authorised for development and test
 * only, for the synthetic pilot organisation. One of two independent locks; the other is the code delivery (S-6c).
 * Guarded by tests/Architecture/IdentityBootstrapProductionLockTest.php.
 */
interface BootstrapClaimsPermitted
{
    public function permitted(): bool;
}
