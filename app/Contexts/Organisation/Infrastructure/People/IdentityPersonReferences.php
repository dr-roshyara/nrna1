<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\People;

use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\IssueReference;
use App\Contexts\Identity\Domain\LocalEntryRef;
use App\Contexts\Organisation\Application\People\PersonReferenceUnavailable;
use App\Contexts\Organisation\Application\People\Ports\PersonReferences;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 (D-446 Q-S3-5 a; D-389, D-392 (5)): Organisation's PersonReferences port answered by IDENTITY's own application
 * service IssueReference — never by Identity's tables. The consumer-owned-port pattern of Platform's
 * IdentityFoundingRegistrar (D-433 Q-4), accepted by D-446 as meeting D-389's "published ports" for this operation;
 * recorded in the architecture-ratchet baseline under D-446 and guarded by OrganisationPersonRecordBoundaryTest.
 * IdentityUnavailable becomes Organisation's PersonReferenceUnavailable: the record waits; no R is invented.
 */
final class IdentityPersonReferences implements PersonReferences
{
    public function __construct(private readonly IssueReference $references)
    {
    }

    public function referenceFor(TenantId $organisation, PersonEntry $entry): IssuedPersonRef
    {
        try {
            return IssuedPersonRef::fromString($this->references->issue($organisation, LocalEntryRef::fromString($entry->value()))->value());
        } catch (IdentityUnavailable $e) {
            throw new PersonReferenceUnavailable('Identity cannot issue the reference now; the record waits.', 0, $e);
        }
    }
}
