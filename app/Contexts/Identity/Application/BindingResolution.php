<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application;

use App\Contexts\Identity\Application\Ports\OrganisationBindings;
use App\Contexts\Identity\Domain\PersonId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-349 I-4 (I-TDD-02 §7, §18; D-363 (2), (3)): the ONE rule from a Person's bindings in organisation O to an
 * answer, shared by R-1 (`ActingRef`, the session) and Platform's account check (`isBound`):
 * 0 references → NotBound · 1 → Bound(R) · 2 or more → Ambiguous (refused; one is never picked) · unreadable → Unavailable.
 */
final readonly class BindingResolution
{
    public function __construct(private OrganisationBindings $bindings)
    {
    }

    public function forPerson(PersonId $person, TenantId $organisation): BindingAnswer
    {
        try {
            $refs = $this->bindings->refsOf($person, $organisation);
        } catch (IdentityUnavailable) {
            return BindingAnswer::of(BindingState::Unavailable);
        }

        return match (count($refs)) {
            0 => BindingAnswer::of(BindingState::NotBound),
            1 => BindingAnswer::bound($refs[0]),
            default => BindingAnswer::of(BindingState::Ambiguous),
        };
    }
}
