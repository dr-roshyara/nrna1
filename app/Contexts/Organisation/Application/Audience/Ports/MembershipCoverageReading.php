<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Audience\Ports;

/**
 * PBDIGIT-445 K-4a.1 (plan Rev 2.2 §5; D-539): the answer of `MembershipCoveragePort` — complete (every reference
 * answered at τ ≤ closedThrough) or refused. Never partial, and **a refusal is never "no members"** (K-5): reading the
 * items of a refused reading throws.
 */
final readonly class MembershipCoverageReading
{
    /** @param list<MembershipCoverageItem> $items */
    private function __construct(
        private ?MembershipCoverageRefusal $refusal,
        private ?int $closedThroughMicros,
        private array $items,
    ) {
    }

    /** @param list<MembershipCoverageItem> $items */
    public static function complete(int $closedThroughMicros, array $items): self
    {
        return new self(null, $closedThroughMicros, $items);
    }

    public static function refused(MembershipCoverageRefusal $reason, ?int $closedThroughMicros = null): self
    {
        return new self($reason, $closedThroughMicros, []);
    }

    public function isComplete(): bool
    {
        return $this->refusal === null;
    }

    public function refusal(): ?MembershipCoverageRefusal
    {
        return $this->refusal;
    }

    /** Epoch microseconds; on a refusal, only BoundaryNotClosed may carry it. */
    public function closedThroughMicros(): ?int
    {
        return $this->closedThroughMicros;
    }

    /** @return list<MembershipCoverageItem> */
    public function items(): array
    {
        if ($this->refusal !== null) {
            throw new \LogicException('A refused coverage reading has no items; a refusal is never "no members".');
        }

        return $this->items;
    }
}
