<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\AttestedPart;

/**
 * S-5 Step 4 (plan Rev 2.3 §C; D-473): the answer to "what does the cited part attest?" — `found(AttestedPart)`,
 * `notFound`, or `unknown(reason)` with one of the two listed reasons:
 * - `boundary-not-closed`: Governance's knowledge boundary could not close now (transient);
 * - `basis-not-established`: the stored attestation does not read (fail closed).
 * Any other reason is not an answer (the adapter throws `AttestationAnswerUnexpected`); constructing one is refused.
 */
final readonly class CitedPartAnswer
{
    public const BOUNDARY_NOT_CLOSED = 'boundary-not-closed';
    public const BASIS_NOT_ESTABLISHED = 'basis-not-established';
    private const FOUND = 'found';
    private const NOT_FOUND = 'not-found';
    private const UNKNOWN = 'unknown';

    private function __construct(private string $kind, public ?AttestedPart $part, public ?string $reason)
    {
    }

    public static function found(AttestedPart $part): self
    {
        return new self(self::FOUND, $part, null);
    }

    public static function notFound(): self
    {
        return new self(self::NOT_FOUND, null, null);
    }

    /** @throws \InvalidArgumentException a reason that is not one of the two listed */
    public static function unknown(string $reason): self
    {
        if (!self::isListedReason($reason)) {
            throw new \InvalidArgumentException("'{$reason}' is not a listed reason (boundary-not-closed, basis-not-established).");
        }

        return new self(self::UNKNOWN, null, $reason);
    }

    public static function isListedReason(string $reason): bool
    {
        return $reason === self::BOUNDARY_NOT_CLOSED || $reason === self::BASIS_NOT_ESTABLISHED;
    }

    public function isFound(): bool
    {
        return $this->kind === self::FOUND;
    }

    public function isNotFound(): bool
    {
        return $this->kind === self::NOT_FOUND;
    }

    public function isUnknown(): bool
    {
        return $this->kind === self::UNKNOWN;
    }
}
