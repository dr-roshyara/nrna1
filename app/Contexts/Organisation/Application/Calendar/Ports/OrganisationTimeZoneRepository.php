<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 P1 (plan v4.1 §4.3, F-1): one time-zone history per organisation. **The write-conflict guarantee is THIS
 * contract**, not a caller's earlier `find`:
 *
 * - `save($tz, null)` creates; it throws ConcurrentChange if a history already exists for the organisation.
 * - `save($tz, $v)` replaces version $v; it throws ConcurrentChange if the stored version is not $v. A successful
 *   write increments the version.
 * - Any method may throw CalendarStoreUnavailable (distinct from "not found", which is `null`).
 *
 * P1: an in-memory double (tests/). P2: PostgreSQL with a version compare-and-set.
 */
interface OrganisationTimeZoneRepository
{
    public function find(TenantId $organisation): ?VersionedTimeZone;

    public function save(OrganisationTimeZone $timeZone, ?int $expectedVersion): void;
}
