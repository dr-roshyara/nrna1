<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application;

use App\Contexts\Identity\Domain\OrganisationPersonRef;

/** PBDIGIT-349 I-4: Bound carries O's reference R; every other state carries none (there is nothing to read). */
final readonly class BindingAnswer
{
    private function __construct(public BindingState $state, private ?OrganisationPersonRef $ref)
    {
    }

    public static function bound(OrganisationPersonRef $ref): self
    {
        return new self(BindingState::Bound, $ref);
    }

    public static function of(BindingState $state): self
    {
        if ($state === BindingState::Bound) {
            throw new \LogicException('A Bound answer needs its reference.');
        }

        return new self($state, null);
    }

    public function isBound(): bool
    {
        return $this->state === BindingState::Bound;
    }

    public function ref(): OrganisationPersonRef
    {
        return $this->ref ?? throw new \LogicException("A {$this->state->value} answer has no reference.");
    }
}
