<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application\Ports;

use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Domain\PersonId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-349 I-4 (I-TDD-02 §7, §18; D-363 (2)): Identity's own READ of its bindings (written only by I-3 redemption).
 * "A Person's bindings" are those of the canonical Person AND of every Person merged into it ("bindings resolve to
 * the survivor"). Read only: never creates a reference, a binding or a Person. No cache across requests (DD-4).
 */
interface OrganisationBindings
{
    /**
     * The references of organisation O bound to the Person or to a Person merged into it (only O's, DD-3).
     *
     * @return list<OrganisationPersonRef>
     * @throws IdentityUnavailable the bindings or the merge chain cannot be read (fail closed)
     */
    public function refsOf(PersonId $person, TenantId $organisation): array;

    /**
     * The organisations in which the Person (or a Person merged into it) holds at least one binding: ids only.
     *
     * @return list<TenantId>
     * @throws IdentityUnavailable
     */
    public function organisationsOf(PersonId $person): array;
}
