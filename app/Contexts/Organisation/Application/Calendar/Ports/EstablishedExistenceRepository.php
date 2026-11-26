<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

use App\Contexts\Organisation\Domain\Calendar\EstablishedExistence;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 P1 (plan v4.1 §4.3, F-1; D-378): at most one established existence per organisation in EP-01. **The guarantee
 * is THIS contract**: `add` refuses ATOMICALLY with AlreadyRecorded when a record exists, and never overwrites.
 * Any method may throw CalendarStoreUnavailable (distinct from "not found", which is `null`).
 *
 * P1: an in-memory double (tests/). P2: PostgreSQL with a unique key per organisation.
 */
interface EstablishedExistenceRepository
{
    public function find(TenantId $organisation): ?EstablishedExistence;

    public function add(EstablishedExistence $existence): void;
}
