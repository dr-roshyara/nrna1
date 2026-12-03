<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

/**
 * S-5 Step 5, slice 5.2 (PBDIGIT-433; plan Rev 1.4.1 §C.4; D-494): S-4's answer to one recorded row, in Organisation's
 * own language — appended, or refused with S-4's own strings (Q-S5-13 (i): read only as their values):
 * - a **domain** refusal (`RefusalReason->value`, e.g. `membership_already_recorded`);
 * - an **application** refusal (`ApplicationRefusal->value`, e.g. `not_authorised`), with the authority's own reason
 *   unchanged where S-4 gave one (e.g. `boundary-not-closed`).
 * It decides nothing: the executor (slice 5.3) maps these strings by the parent §6.2 tables; an unlisted one fails the run.
 */
final readonly class RecorderAnswer
{
    private function __construct(
        private bool $appended,
        private ?string $domainRefusal,
        private ?string $applicationRefusal,
        private ?string $authorityReason,
    ) {
        foreach ([$domainRefusal, $applicationRefusal, $authorityReason] as $value) {
            if ($value !== null && ($value === '' || $value !== trim($value))) {
                throw new \InvalidArgumentException('A recorder answer names its refusal without blanks or padding.');
            }
        }
    }

    public static function appended(): self
    {
        return new self(true, null, null, null);
    }

    public static function refusedByDomain(string $reason): self
    {
        return new self(false, $reason, null, null);
    }

    public static function refused(string $reason, ?string $authorityReason): self
    {
        return new self(false, null, $reason, $authorityReason);
    }

    public function isAppended(): bool
    {
        return $this->appended;
    }

    public function domainRefusal(): ?string
    {
        return $this->domainRefusal;
    }

    public function applicationRefusal(): ?string
    {
        return $this->applicationRefusal;
    }

    public function authorityReason(): ?string
    {
        return $this->authorityReason;
    }
}
