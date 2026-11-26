<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

/**
 * PL-13 P1 (D-372): the registrar's REQUIRED declaration about conflicting evidence: none known, or known with the
 * conflicting references. It records what the registrar declares; the system draws no conclusion from it and
 * adjudicates nothing.
 */
final readonly class ConflictDeclaration
{
    /** @param list<EvidenceRef> $conflictingRefs */
    private function __construct(private array $conflictingRefs)
    {
    }

    public static function noneKnown(): self
    {
        return new self([]);
    }

    public static function known(EvidenceRef ...$conflictingRefs): self
    {
        if ($conflictingRefs === []) {
            throw new InvalidCalendarValue('A known conflict references the conflicting evidence (D-372).');
        }

        return new self(array_values($conflictingRefs));
    }

    public function isKnown(): bool
    {
        return $this->conflictingRefs !== [];
    }

    /** @return list<EvidenceRef> */
    public function conflictingRefs(): array
    {
        return $this->conflictingRefs;
    }
}
