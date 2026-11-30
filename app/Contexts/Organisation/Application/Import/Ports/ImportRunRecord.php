<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\RunState;

/** S-5 Step 3.3: one stored run of a package. */
final readonly class ImportRunRecord
{
    public function __construct(
        public string $runId,
        public string $package,
        public RunState $state,
        public ?string $reason,
    ) {
    }
}
