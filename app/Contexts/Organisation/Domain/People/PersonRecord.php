<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 (PBDIGIT-427; D-101, D-354, D-392, D-413, D-446): Organisation's own record of a person, kept within the
 * organisation. It holds only TC-8's minimum: an optional name, an optional member number, an optional contact e-mail,
 * the optional import origin — and the reference R once Identity issues it.
 *
 * The record's own rules:
 * - E never changes; R is set once (Q-S3-4);
 * - at most one member number; it may be assigned once to a record that has none, then never changes or disappears
 *   (Q-S3-10). "A number belongs to at most one record for all time" (D-413) spans records: it is the repository's and
 *   the database's rule, not this aggregate's;
 * - recording never creates the founding registrar's entry; only adoption does, without name, number or contact (Q-S3-6),
 *   and that record never carries a contact (Q-S3-11; its .test address is never stored, D-433 Q-5);
 * - the contact is replaced in place; only the source of the last change is kept (Q-S3-7a).
 */
final class PersonRecord
{
    public const REGISTRAR_RECORDING_KEY = 'adopt:founding:registrar';

    private function __construct(
        private readonly TenantId $organisation,
        private readonly PersonEntry $entry,
        private readonly RecordingKey $recordingKey,
        private readonly ?PersonName $name,
        private ?MemberNumber $memberNumber,
        private ?ContactEmail $contactEmail,
        private ?ContactSource $contactSource,
        private readonly ?ImportOrigin $importOrigin,
        private ?IssuedPersonRef $personRef,
    ) {
    }

    public static function record(TenantId $organisation, PersonEntry $entry, RecordingKey $key, ?PersonName $name, ?MemberNumber $number,
        ?ContactEmail $contact, ?ImportOrigin $origin): self
    {
        if ($entry->isFoundingRegistrar()) {
            throw new PersonRecordRefused('The founding registrar\'s entry is adopted, never recorded (D-446 Q-S3-6).');
        }
        if ($key->value() === self::REGISTRAR_RECORDING_KEY) {
            throw new PersonRecordRefused('The registrar\'s recording key is reserved for adoption (D-447, S3I-2).');
        }

        return new self($organisation, $entry, $key, $name, $number, $contact, $contact === null ? null : ContactSource::RecordPerson, $origin, null);
    }

    public static function adoptFoundingRegistrar(TenantId $organisation): self
    {
        return new self($organisation, PersonEntry::foundingRegistrar(), RecordingKey::fromString(self::REGISTRAR_RECORDING_KEY), null, null, null, null, null, null);
    }

    /** Rebuilds a stored record exactly as stored (no rule re-runs a change that already happened). */
    public static function reconstitute(TenantId $organisation, PersonEntry $entry, RecordingKey $key, ?PersonName $name, ?MemberNumber $number,
        ?ContactEmail $contact, ?ContactSource $source, ?ImportOrigin $origin, ?IssuedPersonRef $personRef): self
    {
        return new self($organisation, $entry, $key, $name, $number, $contact, $source, $origin, $personRef);
    }

    /** @return bool whether the record changed (false: it already had exactly this number) */
    public function assignMemberNumber(MemberNumber $number): bool
    {
        if ($this->memberNumber !== null) {
            if ($this->memberNumber->equals($number)) {
                return false;
            }
            throw new PersonRecordRefused('A person record\'s member number never changes (D-446 Q-S3-10).');
        }
        $this->memberNumber = $number;

        return true;
    }

    /** @return bool whether the record changed */
    public function setContactEmail(ContactEmail $contact): bool
    {
        if ($this->entry->isFoundingRegistrar()) {
            throw new PersonRecordRefused('The founding registrar\'s record carries no contact (D-446 Q-S3-11; D-433 Q-5).');
        }
        if ($this->contactEmail !== null && $this->contactEmail->equals($contact)) {
            return false;
        }
        $this->contactEmail = $contact;
        $this->contactSource = ContactSource::SetContactEmail;

        return true;
    }

    /** @return bool whether the record changed (false: this R was already stored) */
    public function attachPersonRef(IssuedPersonRef $ref): bool
    {
        if ($this->personRef !== null) {
            if ($this->personRef->equals($ref)) {
                return false;
            }
            throw new PersonRecordRefused('A person record\'s issued reference is set once and never replaced (D-446 Q-S3-4).');
        }
        $this->personRef = $ref;

        return true;
    }

    public function organisation(): TenantId
    {
        return $this->organisation;
    }

    public function entry(): PersonEntry
    {
        return $this->entry;
    }

    public function recordingKey(): RecordingKey
    {
        return $this->recordingKey;
    }

    public function name(): ?PersonName
    {
        return $this->name;
    }

    public function memberNumber(): ?MemberNumber
    {
        return $this->memberNumber;
    }

    public function contactEmail(): ?ContactEmail
    {
        return $this->contactEmail;
    }

    public function contactSource(): ?ContactSource
    {
        return $this->contactSource;
    }

    public function importOrigin(): ?ImportOrigin
    {
        return $this->importOrigin;
    }

    public function personRef(): ?IssuedPersonRef
    {
        return $this->personRef;
    }
}
