<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

use App\Contexts\Organisation\Application\People\PersonStoreUnavailable;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Domain\People\InvalidPersonValue;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 (PBDIGIT-427; D-354 (a), D-446 Q-S3-4): Organisation's published read for the newsletter (S-7) — the contact
 * address in Organisation's own person record for the reference R. Read-only; the organisation must be the routed one
 * (the routed store refuses any other). Organisation finds ITS OWN record by the R it stored; it never resolves R to a
 * Person (only Identity does, context map :373). Listed in published-language.json by its first consumer (D-408).
 *
 * Answers: `contact` (with the address) · `no-contact` (the record has none) · `unknown-person` (no record of this
 * organisation carries R) · `unavailable` (the store cannot answer — never read as "no contact").
 */
final readonly class PersonContactQuery
{
    public function __construct(private PersonRecordRepository $repository)
    {
    }

    /** @throws \InvalidArgumentException a malformed reference, before any read */
    public function contactFor(TenantId $organisation, string $personRef): ContactAnswer
    {
        try {
            $ref = IssuedPersonRef::fromString($personRef);
        } catch (InvalidPersonValue $e) {
            throw new \InvalidArgumentException('A person reference is 32 lower-case hexadecimal characters.', 0, $e);
        }
        try {
            $record = $this->repository->findByReference($organisation, $ref);
        } catch (PersonStoreUnavailable) {
            return ContactAnswer::of(ContactStatus::Unavailable);
        }
        if ($record === null) {
            return ContactAnswer::of(ContactStatus::UnknownPerson);
        }
        $contact = $record->contactEmail();

        return $contact === null ? ContactAnswer::of(ContactStatus::NoContact) : ContactAnswer::contact($contact->value());
    }
}
