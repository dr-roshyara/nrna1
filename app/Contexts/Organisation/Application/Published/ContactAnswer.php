<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * S-3 (D-354; D-446): the published answer to "the contact for R" — the status and, only when there is one, the contact
 * address. Nothing else: no name, member number, entry or origin (D-101 data minimisation; pinned by an architecture test).
 * The consumer keeps no master copy of the address (D-354).
 */
final readonly class ContactAnswer
{
    private function __construct(public ContactStatus $status, public ?string $address)
    {
    }

    public static function contact(string $address): self
    {
        return new self(ContactStatus::Contact, $address);
    }

    public static function of(ContactStatus $status): self
    {
        return new self($status, null);
    }
}
