<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

/**
 * PL-13 P1 (plan v4.1 §3, §10; C-10): a REFERENCE to a piece of evidence, non-empty and trimmed. It is not evidence:
 * nothing is retrieved, verified, evaluated or adjudicated, and D-148's document-existence check is deferred.
 */
final readonly class EvidenceRef
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $value): self
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            throw new InvalidCalendarValue('An evidence reference is not empty.');
        }

        return new self($trimmed);
    }

    public function value(): string
    {
        return $this->value;
    }
}
