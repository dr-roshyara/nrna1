<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * PBDIGIT-445 K-4a.2 (plan Rev 2.2 §5 step 6; D-536, D-542): the answer of `MembersOfScopeAsAt` — complete (the members,
 * the organisation-local date d of τ, and the knowledge boundary closedThrough) or refused. Never partial, and
 * **a refusal is never an empty audience**: reading the members of a refused answer throws.
 */
final readonly class MembersOfScopeAnswer
{
    /** @param list<MemberOfScope> $members */
    private function __construct(
        private ?MembersOfScopeRefusal $refusal,
        private ?string $localDate,
        private ?int $closedThroughMicros,
        private array $members,
    ) {
    }

    /** @param list<MemberOfScope> $members */
    public static function complete(string $localDate, int $closedThroughMicros, array $members): self
    {
        return new self(null, $localDate, $closedThroughMicros, $members);
    }

    public static function refused(MembersOfScopeRefusal $reason, ?int $closedThroughMicros = null): self
    {
        return new self($reason, null, $closedThroughMicros, []);
    }

    public function isComplete(): bool
    {
        return $this->refusal === null;
    }

    public function refusal(): ?MembersOfScopeRefusal
    {
        return $this->refusal;
    }

    /** d, 'YYYY-MM-DD': the organisation-local date of τ; null on a refusal. */
    public function localDate(): ?string
    {
        return $this->localDate;
    }

    /** Epoch microseconds: the smallest knowledge boundary of the answer (≥ τ); on a refusal, only boundary-not-closed may carry it. */
    public function closedThroughMicros(): ?int
    {
        return $this->closedThroughMicros;
    }

    /**
     * The members. **Order is not part of the contract** (K-4a.2b, K42R-7): K-4a happens to return them in ascending
     * person reference, but a consumer must not rely on any order (S4 may order otherwise).
     *
     * @return list<MemberOfScope>
     */
    public function members(): array
    {
        if ($this->refusal !== null) {
            throw new \LogicException('A refused audience has no members; a refusal is never an empty audience.');
        }

        return $this->members;
    }
}
