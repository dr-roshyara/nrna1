<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** The sitting (or decision method, D-33) at which a Resolution was decided, with its date and minutes evidence (D-60). */
final readonly class SittingRef
{
    private function __construct(public string $ref, public Day $date, public string $evidenceRef)
    {
        if (trim($ref) === '' || trim($evidenceRef) === '') {
            throw new \InvalidArgumentException('A sitting names its reference and its evidence.');
        }
    }

    public static function of(string $ref, Day $date, string $evidenceRef): self
    {
        return new self($ref, $date, $evidenceRef);
    }

    public function equals(self $other): bool
    {
        return $this->ref === $other->ref && $this->date->equals($other->date) && $this->evidenceRef === $other->evidenceRef;
    }
}
