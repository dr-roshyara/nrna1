<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Application\Doubles;

use App\Contexts\Organisation\Application\People\PersonRecordConflict;
use App\Contexts\Organisation\Application\People\PersonRecordConflictKind;
use App\Contexts\Organisation\Application\People\PersonRecordIntegrityFailure;
use App\Contexts\Organisation\Application\People\PersonStoreUnavailable;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 test double: enforces the SAME rules the PostgreSQL store enforces — one record per entry, per recording key and
 * per import origin; a member number belongs to one record for ALL TIME (numbers are never removed: D-413); one R per
 * record and per organisation (a collision is an integrity failure); optimistic versions. Records are cloned in and
 * out, so a caller's aggregate is never the stored one. `beforeSave` lets a test stage a concurrent writer.
 */
final class InMemoryPersonRecordRepository implements PersonRecordRepository
{
    /** @var array<string, array{record: PersonRecord, version: int}> keyed "org|entry" */
    private array $rows = [];

    /** @var array<string, string> "org|number" → entry, never removed */
    private array $numbers = [];

    public bool $unavailable = false;

    public int $saves = 0;

    /** @var (\Closure(self): void)|null runs once, at the start of the next save (a concurrent writer) */
    public ?\Closure $beforeSave = null;

    public function find(TenantId $organisation, PersonEntry $entry): ?VersionedPersonRecord
    {
        $this->guard();
        $row = $this->rows[$organisation->value() . '|' . $entry->value()] ?? null;

        return $row === null ? null : new VersionedPersonRecord(clone $row['record'], $row['version']);
    }

    public function findByRecordingKey(TenantId $organisation, RecordingKey $key): ?VersionedPersonRecord
    {
        return $this->first($organisation, static fn (PersonRecord $r): bool => $r->recordingKey()->value() === $key->value());
    }

    public function findByImportOrigin(TenantId $organisation, ImportOrigin $origin): ?VersionedPersonRecord
    {
        return $this->first($organisation, static fn (PersonRecord $r): bool => $r->importOrigin()?->equals($origin) === true);
    }

    public function findByMemberNumber(TenantId $organisation, MemberNumber $number): ?VersionedPersonRecord
    {
        $this->guard();
        $entry = $this->numbers[$organisation->value() . '|' . $number->value()] ?? null;

        return $entry === null ? null : $this->find($organisation, PersonEntry::fromString($entry));
    }

    public function findByReference(TenantId $organisation, IssuedPersonRef $ref): ?PersonRecord
    {
        return $this->first($organisation, static fn (PersonRecord $r): bool => $r->personRef()?->equals($ref) === true)?->record;
    }

    /** PBDIGIT-445 K-4a.1: every R this organisation's records carry, ascending (as the PostgreSQL store orders them). */
    public function referencesCarried(TenantId $organisation): array
    {
        $this->guard();
        $refs = [];
        foreach ($this->rows as $key => $row) {
            $ref = $row['record']->personRef();
            if ($ref !== null && str_starts_with($key, $organisation->value() . '|')) {
                $refs[$ref->value()] = $ref;
            }
        }
        ksort($refs, SORT_STRING);

        return array_values($refs);
    }

    public function save(PersonRecord $record, ?int $expectedVersion): void
    {
        if ($this->beforeSave !== null) {
            $writer = $this->beforeSave;
            $this->beforeSave = null;
            $writer($this);
        }
        $this->guard();
        $org = $record->organisation()->value();
        $key = $org . '|' . $record->entry()->value();
        $stored = $this->rows[$key] ?? null;
        if ($expectedVersion === null) {
            if ($stored !== null || $this->findByRecordingKey($record->organisation(), $record->recordingKey()) !== null
                || ($record->importOrigin() !== null && $this->findByImportOrigin($record->organisation(), $record->importOrigin()) !== null)) {
                throw new PersonRecordConflict(PersonRecordConflictKind::AlreadyRecorded);
            }
        } elseif ($stored === null || $stored['version'] !== $expectedVersion) {
            throw new PersonRecordConflict(PersonRecordConflictKind::StaleVersion);
        }
        $number = $record->memberNumber();
        if ($number !== null) {
            $holder = $this->numbers[$org . '|' . $number->value()] ?? null;
            if ($holder !== null && $holder !== $record->entry()->value()) {
                throw new PersonRecordConflict(PersonRecordConflictKind::MemberNumberTaken);
            }
        }
        $ref = $record->personRef();
        if ($ref !== null) {
            $other = $this->findByReference($record->organisation(), $ref);
            if ($other !== null && !$other->entry()->equals($record->entry())) {
                throw new PersonRecordIntegrityFailure('two person records carry the same issued reference');
            }
        }
        if ($number !== null) {
            $this->numbers[$org . '|' . $number->value()] = $record->entry()->value();
        }
        $this->rows[$key] = ['record' => clone $record, 'version' => ($stored['version'] ?? 0) + 1];
        $this->saves++;
    }

    public function count(): int
    {
        return count($this->rows);
    }

    private function guard(): void
    {
        if ($this->unavailable) {
            throw new PersonStoreUnavailable('the person store is unavailable (test double)');
        }
    }

    /** @param \Closure(PersonRecord): bool $match */
    private function first(TenantId $organisation, \Closure $match): ?VersionedPersonRecord
    {
        $this->guard();
        foreach ($this->rows as $key => $row) {
            if (str_starts_with($key, $organisation->value() . '|') && $match($row['record'])) {
                return new VersionedPersonRecord(clone $row['record'], $row['version']);
            }
        }

        return null;
    }
}
