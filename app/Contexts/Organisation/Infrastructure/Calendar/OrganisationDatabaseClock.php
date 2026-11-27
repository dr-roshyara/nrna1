<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Calendar;

use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Platform\Application\Published\RoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use Illuminate\Database\QueryException;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2, I-12; D-418): the organisation's "now" is ITS OWN DATABASE's clock —
 * `clock_timestamp()` on the routed organisation's connection, the same clock as Governance's knowledge boundary
 * (`GovernanceDecisionLogCloser`). Never the application server's clock.
 *
 * - Outside a routed operation there is no organisation clock: `NotTheRoutedOrganisation` (I-6).
 * - A database that cannot be read: `CalendarStoreUnavailable` (I-5).
 * - Microseconds since 1970-01-01T00:00:00Z, floored (PostgreSQL's epoch extraction is exact numeric).
 */
final class OrganisationDatabaseClock implements OrganisationClock
{
    public function __construct(
        private readonly RoutedOrganisation $routed,
        private readonly RoutedOrganisationConnection $connections,
    ) {
    }

    public function now(): Instant
    {
        $organisation = $this->routed->current()
            ?? throw new NotTheRoutedOrganisation('The organisation clock is read only inside a routed operation.');
        $connection = $this->connections->connectionFor($organisation);   // NotTheRoutedOrganisation propagates

        try {
            $row = $connection->selectOne('SELECT floor(extract(epoch FROM clock_timestamp()) * 1000000)::bigint AS us');
        } catch (QueryException|\PDOException $e) {   // a database failure only; a programming error propagates (review P2-6)
            throw new CalendarStoreUnavailable('The organisation database clock cannot be read.', 0, $e);
        }
        if ($row === null || !is_numeric($row->us ?? null)) {
            throw new CalendarStoreUnavailable('The organisation database clock gave no reading.');
        }

        return Instant::fromEpochMicros((int) $row->us);
    }
}
