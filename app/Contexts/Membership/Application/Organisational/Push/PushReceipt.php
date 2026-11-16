<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/** PBDIGIT-354 S2-6 (D-248): one recorded outcome of a part, with the content it was decided on. Append-only. */
final readonly class PushReceipt
{
    public function __construct(
        public string $partId,
        public string $contentFingerprint,
        public PushedPartKind $kind,
        public PushOutcome $outcome,
    ) {
    }
}
