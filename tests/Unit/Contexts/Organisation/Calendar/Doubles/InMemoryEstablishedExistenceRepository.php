<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Doubles;

use App\Contexts\Organisation\Application\Calendar\AlreadyRecorded;
use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Application\Calendar\Ports\EstablishedExistenceRepository;
use App\Contexts\Organisation\Domain\Calendar\EstablishedExistence;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * In-memory spy (plan v4.1 §4.3, §9; F-1, F-3, F-4). `add` refuses with AlreadyRecorded when a record exists and never
 * overwrites. It records every call; switches simulate an unavailable store and a concurrent writer that wins between
 * the handler's find and its add.
 */
final class InMemoryEstablishedExistenceRepository implements EstablishedExistenceRepository
{
    /** @var list<string> */
    public array $calls = [];
    public bool $unavailableOnFind = false;
    public bool $unavailableOnAdd = false;
    public ?EstablishedExistence $concurrentWriterBeforeAdd = null;

    /** @var array<string, EstablishedExistence> */
    private array $rows = [];

    public function find(TenantId $organisation): ?EstablishedExistence
    {
        $this->calls[] = 'find';
        if ($this->unavailableOnFind) {
            throw new CalendarStoreUnavailable('existence store unavailable (test switch)');
        }

        return $this->rows[$organisation->value()] ?? null;
    }

    public function add(EstablishedExistence $existence): void
    {
        $this->calls[] = 'add';
        if ($this->unavailableOnAdd) {
            throw new CalendarStoreUnavailable('existence store unavailable (test switch)');
        }
        $key = $existence->organisation()->value();
        if ($this->concurrentWriterBeforeAdd !== null) {
            $this->rows[$key] ??= $this->concurrentWriterBeforeAdd;
        }
        if (isset($this->rows[$key])) {
            throw new AlreadyRecorded('established existence is already recorded for this organisation');
        }
        $this->rows[$key] = $existence;
    }

    /** Test set-up only. */
    public function seed(EstablishedExistence $existence): void
    {
        $this->rows[$existence->organisation()->value()] = $existence;
    }

    public function stored(TenantId $organisation): ?EstablishedExistence
    {
        return $this->rows[$organisation->value()] ?? null;
    }
}
