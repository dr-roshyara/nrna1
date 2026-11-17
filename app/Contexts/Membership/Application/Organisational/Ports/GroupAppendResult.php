<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Ports;

use App\Contexts\Membership\Domain\Organisational\RefusalReason;

/**
 * PBDIGIT-354 S2-6c: the result of an all-or-nothing group append. Anything but `appended` means NOTHING was written:
 * - markerTaken: the group key is already used, by the part named (M-8);
 * - refusedByDomain: a record-time domain refusal of item $index (from 1), e.g. D-240;
 * - failed: a technical outcome (concurrency, clock); the caller may decide again.
 */
final readonly class GroupAppendResult
{
    private function __construct(public string $kind, public ?string $markerPartId = null, public ?int $index = null,
        public ?RefusalReason $refusal = null, public ?AppendOutcome $failure = null)
    {
    }

    public static function appended(): self
    {
        return new self('appended');
    }

    public static function markerTaken(string $byPartId): self
    {
        return new self('marker-taken', markerPartId: $byPartId);
    }

    public static function refusedByDomain(int $index, RefusalReason $reason): self
    {
        return new self('refused', index: $index, refusal: $reason);
    }

    public static function failed(AppendOutcome $outcome): self
    {
        return new self('failed', failure: $outcome);
    }

    public function isAppended(): bool
    {
        return $this->kind === 'appended';
    }
}
