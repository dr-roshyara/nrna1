<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People\Ports;

use App\Contexts\Organisation\Application\People\PersonReferenceUnavailable;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 (D-446 Q-S3-5 a; D-389, D-392 (5)): Organisation's OWN port for the reference R that Identity alone issues for a
 * local entry E — idempotent on (O, E). Answered by Identity's IssueReference through an Infrastructure adapter (the
 * consumer-owned-port pattern of D-433 Q-4). When Identity cannot answer, the entry waits: no R is ever invented.
 */
interface PersonReferences
{
    /** @throws PersonReferenceUnavailable */
    public function referenceFor(TenantId $organisation, PersonEntry $entry): IssuedPersonRef;
}
