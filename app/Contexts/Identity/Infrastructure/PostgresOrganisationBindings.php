<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Infrastructure;

use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\Ports\OrganisationBindings;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Domain\PersonId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;

/**
 * PBDIGIT-349 I-4 step 4 (I-TDD-02 §7, §18; D-363 (2)): Identity's read of its own bindings (central database).
 * READ ONLY: SELECTs on identity_persons and identity_bindings; it never writes (DD-1) and never caches (DD-4).
 *
 * A Person's bindings = those of the canonical Person and of every Person merged into it ("bindings resolve to the
 * survivor"). Predecessors are found backwards along `identity_persons.merged_into`, the existing merge
 * representation (one target per Person, a foreign key, never itself), with the SAME bound as the forward walk
 * (`PostgresAccountDirectory::MAX_MERGE_HOPS`): a predecessor that cannot reach its survivor within the bound is
 * outside the established model, so the answer is Unavailable (fail closed), never a partial list.
 * Each (organisation, reference) row is one reference (primary key), so no de-duplication is needed.
 */
final class PostgresOrganisationBindings implements OrganisationBindings
{
    /** The forward walk reaches its survivor in at most MAX_MERGE_HOPS - 1 steps (PostgresAccountDirectory). */
    private const MAX_MERGE_HOPS = 16;

    public function __construct(private readonly Connection $db)
    {
    }

    public function refsOf(PersonId $person, TenantId $organisation): array
    {
        $persons = $this->personAndPredecessors($person);
        try {
            $rows = $this->db->select(
                'SELECT person_ref FROM identity_bindings WHERE organisation_id = ? AND person_id = ANY (?::uuid[]) ORDER BY person_ref',
                [$organisation->value(), self::uuidArray($persons)],
            );
        } catch (QueryException $e) {
            throw new IdentityUnavailable('Identity could not read the bindings (' . $e::class . ').', previous: $e);
        }

        return array_map(static fn (object $r): OrganisationPersonRef => OrganisationPersonRef::fromString(trim((string) $r->person_ref)), $rows);
    }

    public function organisationsOf(PersonId $person): array
    {
        $persons = $this->personAndPredecessors($person);
        try {
            $rows = $this->db->select(
                'SELECT DISTINCT organisation_id FROM identity_bindings WHERE person_id = ANY (?::uuid[]) ORDER BY organisation_id',
                [self::uuidArray($persons)],
            );
        } catch (QueryException $e) {
            throw new IdentityUnavailable('Identity could not read the bindings (' . $e::class . ').', previous: $e);
        }

        return array_map(static fn (object $r): TenantId => TenantId::fromString((string) $r->organisation_id), $rows);
    }

    /**
     * The canonical Person and everyone merged into it, directly or along a chain.
     *
     * @return list<string>
     * @throws IdentityUnavailable the Person is unknown or itself merged (not canonical), or the chain exceeds the bound
     */
    private function personAndPredecessors(PersonId $person): array
    {
        try {
            $self = $this->db->selectOne('SELECT merged_into FROM identity_persons WHERE id = ?', [$person->value()]);
            if ($self === null || $self->merged_into !== null) {
                throw new IdentityUnavailable('R-1 needs the canonical Person; this one is unknown or merged.');
            }
            $rows = $this->db->select(
                'WITH RECURSIVE chain (id, depth) AS (
                     SELECT id, 0 FROM identity_persons WHERE id = ?
                     UNION ALL
                     SELECT p.id, c.depth + 1 FROM identity_persons p JOIN chain c ON p.merged_into = c.id WHERE c.depth < ?
                 )
                 SELECT id, depth FROM chain',
                [$person->value(), self::MAX_MERGE_HOPS],
            );
        } catch (QueryException $e) {
            throw new IdentityUnavailable('Identity could not read the merge chain (' . $e::class . ').', previous: $e);
        }
        $ids = [];
        foreach ($rows as $row) {
            if ((int) $row->depth >= self::MAX_MERGE_HOPS) {
                throw new IdentityUnavailable('Merge chain too long.');
            }
            $ids[] = (string) $row->id;
        }

        return array_values(array_unique($ids));
    }

    /** @param list<string> $ids */
    private static function uuidArray(array $ids): string
    {
        return '{' . implode(',', $ids) . '}';   // lower-case UUIDs from the database: no quoting needed
    }
}
