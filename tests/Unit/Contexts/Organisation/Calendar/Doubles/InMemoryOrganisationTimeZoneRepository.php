<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Doubles;

use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Application\Calendar\ConcurrentChange;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\VersionedTimeZone;
use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * In-memory spy (plan v4.1 §4.3, §9; F-1, F-3, F-4). It implements the port's write-conflict contract (a version per
 * organisation; "create" refused when one exists; a stale version refused) and records every call. Switches simulate
 * an unavailable store, and a concurrent writer that wins between the handler's find and its save.
 */
final class InMemoryOrganisationTimeZoneRepository implements OrganisationTimeZoneRepository
{
    /** @var list<string> */
    public array $calls = [];
    public bool $unavailableOnFind = false;
    public bool $unavailableOnSave = false;
    public bool $concurrentWriterBeforeSave = false;

    /** @var array<string, array{OrganisationTimeZone, int}> */
    private array $rows = [];

    public function find(TenantId $organisation): ?VersionedTimeZone
    {
        $this->calls[] = 'find';
        if ($this->unavailableOnFind) {
            throw new CalendarStoreUnavailable('time-zone store unavailable (test switch)');
        }
        $row = $this->rows[$organisation->value()] ?? null;

        return $row === null ? null : new VersionedTimeZone($row[0], $row[1]);
    }

    public function save(OrganisationTimeZone $timeZone, ?int $expectedVersion): void
    {
        $this->calls[] = 'save';
        if ($this->unavailableOnSave) {
            throw new CalendarStoreUnavailable('time-zone store unavailable (test switch)');
        }
        $key = $timeZone->organisation()->value();
        if ($this->concurrentWriterBeforeSave) {
            $this->rows[$key] ??= [$timeZone, 1];
        }
        $current = $this->rows[$key] ?? null;
        if ($expectedVersion === null) {
            if ($current !== null) {
                throw new ConcurrentChange('a time zone already exists for this organisation');
            }
            $this->rows[$key] = [$timeZone, 1];

            return;
        }
        if ($current === null || $current[1] !== $expectedVersion) {
            throw new ConcurrentChange('stale version');
        }
        $this->rows[$key] = [$timeZone, $expectedVersion + 1];
    }

    /** Test set-up only: store an aggregate without going through a handler. */
    public function seed(OrganisationTimeZone $timeZone): void
    {
        $this->rows[$timeZone->organisation()->value()] = [$timeZone, 1];
    }

    public function stored(TenantId $organisation): ?OrganisationTimeZone
    {
        return $this->rows[$organisation->value()][0] ?? null;
    }
}
