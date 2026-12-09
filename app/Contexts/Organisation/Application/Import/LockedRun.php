<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\LockRelease;

/**
 * S-5 Step 3.3 (D-460): the result of trying to run under the lock — either refused without the lock (nothing written,
 * D-460 (b)), or the body's value with the number of stale runs marked `interrupted` and the VERIFIED release outcome.
 */
final readonly class LockedRun
{
    private function __construct(
        public bool $acquired,
        public ?string $refusal,
        public mixed $value,
        public int $interrupted,
        public ?LockRelease $release,
    ) {
    }

    public static function refused(string $reason): self
    {
        return new self(false, $reason, null, 0, null);
    }

    public static function ran(mixed $value, int $interrupted, LockRelease $release): self
    {
        return new self(true, null, $value, $interrupted, $release);
    }
}
