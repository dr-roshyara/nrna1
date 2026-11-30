<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Ramsey\Uuid\Uuid;

/**
 * S-5 (PBDIGIT-433; D-457; plan Rev 2.1 §6.7; S5P-11, S5V-11): the deterministic identifiers of one register row, so a
 * re-run — in any later run, on any later day — derives exactly the same S-3 recording key, S-4 member id, fact id and
 * S-4 idempotency key (S-4's command fingerprint covers the ids; random ids would make a retry a key conflict).
 *
 *   name = "s5/v1/" + label + "/" + lower(O) + "/" + len(P) + ":" + P + "/" + row     (length-prefixed: no ambiguity)
 *   id   = UUIDv5(S5_IMPORT_NS_V1, name)                                                (ramsey/uuid; precedent RootUnitIdentity)
 *
 * The package id and row id must match ^[A-Za-z0-9._-]{1,64}$ (plan §5.0); anything else is refused, never encoded.
 * A pure derivation: no storage, no authority. Never placed in Domain (plan §6.7).
 */
final readonly class ImportIdentifiers
{
    /** Fixed once (2026-11-30). NEVER change it: every stored S-5 key and id depends on it. A new scheme is a new version. */
    public const S5_IMPORT_NS_V1 = '64351aa1-309b-4c26-a2f0-bb6765f38cba';

    private const ID = '/^[A-Za-z0-9._-]{1,64}$/D';

    private function __construct(private string $organisation, private string $package, private string $row)
    {
    }

    public static function for(TenantId $organisation, string $package, string $row): self
    {
        if (preg_match(self::ID, $package) !== 1 || preg_match(self::ID, $row) !== 1) {
            throw new \InvalidArgumentException('A package id and a row id match ^[A-Za-z0-9._-]{1,64}$ (S-5 contract).');
        }

        return new self(strtolower($organisation->value()), $package, $row);
    }

    /** S-3 `RecordPerson` recording key (fixed length 39). */
    public function personRecordingKey(): string
    {
        return 's5:' . $this->uuid('person-key');
    }

    /** S-4 `memberIdIfNew`. */
    public function memberIdIfNew(): string
    {
        return $this->uuid('member');
    }

    /** S-4 `factId`. */
    public function factId(): string
    {
        return $this->uuid('fact');
    }

    /** S-4 idempotency key (fixed length 39). */
    public function membershipIdempotencyKey(): string
    {
        return 's5:' . $this->uuid('s4-key');
    }

    private function uuid(string $label): string
    {
        $name = 's5/v1/' . $label . '/' . $this->organisation . '/' . strlen($this->package) . ':' . $this->package . '/' . $this->row;

        return Uuid::uuid5(self::S5_IMPORT_NS_V1, $name)->toString();
    }
}
