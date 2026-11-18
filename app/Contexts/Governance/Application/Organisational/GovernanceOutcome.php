<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Domain\Organisational\Violation;

/** The result of one Governance command. Only `Recorded` changed anything. */
final readonly class GovernanceOutcome
{
    /** @param list<object> $events */
    private function __construct(
        public OutcomeKind $kind,
        public array $events = [],
        public ?Violation $violation = null,
        public ?ApplicationRefusal $refusal = null,
        public ?string $detail = null,
    ) {
    }

    /** @param list<object> $events */
    public static function recorded(array $events): self
    {
        return new self(OutcomeKind::Recorded, $events);
    }

    public static function replayed(): self
    {
        return new self(OutcomeKind::Replayed);
    }

    public static function refusedByRule(Violation $violation): self
    {
        return new self(OutcomeKind::Refused, violation: $violation);
    }

    public static function refused(ApplicationRefusal $refusal, ?string $detail = null): self
    {
        return new self(OutcomeKind::Refused, refusal: $refusal, detail: $detail);
    }

    public static function waiting(string $detail): self
    {
        return new self(OutcomeKind::Waiting, detail: $detail);
    }
}
