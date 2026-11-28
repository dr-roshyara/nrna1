<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational;

use App\Contexts\Membership\Domain\Organisational\RefusalReason;

/** Appended(…) or Refused(domain or application reason). */
final readonly class CommandOutcome
{
    private function __construct(
        private ?Appended $appended,
        private ?RefusalReason $domainRefusal,
        private ?ApplicationRefusal $applicationRefusal,
        private ?string $authorityReason = null,
    ) {
    }

    public static function ofAppended(Appended $appended): self
    {
        return new self($appended, null, null);
    }

    public static function refusedByDomain(RefusalReason $reason): self
    {
        return new self(null, $reason, null);
    }

    /**
     * @param string|null $authorityReason FWJ S-4 review S4-1 (D-405, additive): the authority's own reason for a
     *                                     NotAuthorised / Undetermined answer, carried unchanged so the caller can tell a
     *                                     transient answer from a permanent one
     */
    public static function refused(ApplicationRefusal $reason, ?string $authorityReason = null): self
    {
        return new self(null, null, $reason, $authorityReason);
    }

    public function isAppended(): bool
    {
        return $this->appended !== null;
    }

    public function appended(): Appended
    {
        return $this->appended ?? throw new \LogicException('The command was refused.');
    }

    public function domainRefusal(): ?RefusalReason
    {
        return $this->domainRefusal;
    }

    public function applicationRefusal(): ?ApplicationRefusal
    {
        return $this->applicationRefusal;
    }

    /** The authority's reason on an authority refusal (D-405), unchanged; null otherwise. */
    public function authorityReason(): ?string
    {
        return $this->authorityReason;
    }
}
