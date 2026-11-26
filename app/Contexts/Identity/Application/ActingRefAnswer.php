<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application;

use App\Contexts\Identity\Domain\OrganisationPersonRef;

/**
 * PBDIGIT-349 I-4: R-1's answer. Either the session is refused (`refusal`: not signed in, account not active), or the
 * Person's bindings in O were resolved (`binding`: Bound, NotBound, Ambiguous, Unavailable). Exactly one is set.
 * Only Bound carries O's reference R.
 */
final readonly class ActingRefAnswer
{
    private function __construct(
        public ?ActingRefRefusal $refusal,
        public ?BindingState $binding,
        private ?BindingAnswer $answer,
    ) {
    }

    public static function refused(ActingRefRefusal $refusal): self
    {
        return new self($refusal, null, null);
    }

    public static function resolved(BindingAnswer $answer): self
    {
        return new self(null, $answer->state, $answer);
    }

    public function isBound(): bool
    {
        return $this->answer?->isBound() ?? false;
    }

    public function ref(): OrganisationPersonRef
    {
        return $this->answer?->ref() ?? throw new \LogicException('A refused session has no reference.');
    }
}
