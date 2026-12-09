<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\People;

use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 (D-233, D-339; P2's pattern): the person-record port in production, on the ROUTED organisation's own database
 * only, through Platform's published RoutedOrganisationConnection — asked on EVERY call, so any other organisation, or a
 * call outside a routed operation, is `NotTheRoutedOrganisation` and nothing is read or written.
 */
final class RoutedPersonRecordRepository implements PersonRecordRepository
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function find(TenantId $organisation, PersonEntry $entry): ?VersionedPersonRecord
    {
        return $this->on($organisation)->find($organisation, $entry);
    }

    public function findByRecordingKey(TenantId $organisation, RecordingKey $key): ?VersionedPersonRecord
    {
        return $this->on($organisation)->findByRecordingKey($organisation, $key);
    }

    public function findByImportOrigin(TenantId $organisation, ImportOrigin $origin): ?VersionedPersonRecord
    {
        return $this->on($organisation)->findByImportOrigin($organisation, $origin);
    }

    public function findByMemberNumber(TenantId $organisation, MemberNumber $number): ?VersionedPersonRecord
    {
        return $this->on($organisation)->findByMemberNumber($organisation, $number);
    }

    public function findByReference(TenantId $organisation, IssuedPersonRef $ref): ?PersonRecord
    {
        return $this->on($organisation)->findByReference($organisation, $ref);
    }

    public function referencesCarried(TenantId $organisation): array
    {
        return $this->on($organisation)->referencesCarried($organisation);
    }

    public function save(PersonRecord $record, ?int $expectedVersion): void
    {
        $this->on($record->organisation())->save($record, $expectedVersion);
    }

    private function on(TenantId $organisation): PostgresPersonRecordRepository
    {
        return new PostgresPersonRecordRepository($this->connections->connectionFor($organisation));
    }
}
