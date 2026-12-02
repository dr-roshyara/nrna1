<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\AttestedPart;

/**
 * S-5 Step 4 (plan Rev 2.3 §C; D-473): every recorded attestation of one package, as known now — `none`,
 * `consistent(list)`, `conflicting(list)` (Governance's own verdict: different package fingerprints), or
 * `unknown(reason)` with a listed reason (as `CitedPartAnswer`).
 * - The list keeps Governance's order and carries every item unchanged; snapshot, reference-date and version
 *   differences are carried, not classified here (the pre-checks compare all six fields, Q-S5-10 (a), slice 4.2).
 * - A consistent or conflicting list is never empty; every item is an `AttestedPart`.
 */
final readonly class PackageAttestationsList
{
    private const NONE = 'none';
    private const CONSISTENT = 'consistent';
    private const CONFLICTING = 'conflicting';
    private const UNKNOWN = 'unknown';

    /** @param list<AttestedPart> $attestations */
    private function __construct(private string $kind, public array $attestations, public ?string $reason)
    {
    }

    public static function none(): self
    {
        return new self(self::NONE, [], null);
    }

    /** @param list<AttestedPart> $attestations */
    public static function consistent(array $attestations): self
    {
        return new self(self::CONSISTENT, self::nonEmpty($attestations), null);
    }

    /** @param list<AttestedPart> $attestations */
    public static function conflicting(array $attestations): self
    {
        return new self(self::CONFLICTING, self::nonEmpty($attestations), null);
    }

    /** @throws \InvalidArgumentException a reason that is not one of the two listed */
    public static function unknown(string $reason): self
    {
        if (!CitedPartAnswer::isListedReason($reason)) {
            throw new \InvalidArgumentException("'{$reason}' is not a listed reason (boundary-not-closed, basis-not-established).");
        }

        return new self(self::UNKNOWN, [], $reason);
    }

    public function isNone(): bool
    {
        return $this->kind === self::NONE;
    }

    public function isConsistent(): bool
    {
        return $this->kind === self::CONSISTENT;
    }

    public function isConflicting(): bool
    {
        return $this->kind === self::CONFLICTING;
    }

    public function isUnknown(): bool
    {
        return $this->kind === self::UNKNOWN;
    }

    /**
     * @param array<mixed> $attestations
     * @return list<AttestedPart>
     */
    private static function nonEmpty(array $attestations): array
    {
        if ($attestations === []) {
            throw new \InvalidArgumentException('A consistent or conflicting list names at least one attestation.');
        }
        foreach ($attestations as $item) {
            if (!$item instanceof AttestedPart) {
                throw new \InvalidArgumentException('Every listed attestation is an AttestedPart.');
            }
        }

        return array_values($attestations);
    }
}
