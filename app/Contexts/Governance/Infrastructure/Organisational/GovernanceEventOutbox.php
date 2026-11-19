<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

/**
 * S3-1c (D-333 (1)): a Governance domain event as an outbox_events row, written **through the connection it is given,
 * inside the command's transaction** (as Membership's C1 writer; not the shared OutboxWriter, which uses the default
 * connection). event_type = the event's class name; aggregate_type 'Governance'; aggregate_id a deterministic UUID v5
 * per (organisation, aggregate). The payload carries eventId, organisationId, schemaVersion and the event's fields as
 * plain values. Delivery is the relay's job (at least once; step 5).
 */
final class GovernanceEventOutbox
{
    public const AGGREGATE_TYPE = 'Governance';
    public const SCHEMA_VERSION = 1;
    /** The fixed UUID v5 namespace for Governance aggregate ids in outbox_events. Never change it. */
    private const AGGREGATE_NAMESPACE = '7c41b2e8-5d3a-5f6e-9b1c-2a8d4e6f0b37';

    public static function write(Connection $db, TenantId $organisation, object $event): void
    {
        $eventId = (string) Str::uuid();
        $type = (new \ReflectionClass($event))->getShortName();
        $fields = [];
        foreach (get_object_vars($event) as $name => $value) {
            $fields[$name] = self::plain($value);
        }
        $payload = ['eventId' => $eventId, 'organisationId' => $organisation->value(), 'schemaVersion' => self::SCHEMA_VERSION] + $fields;

        $db->table('outbox_events')->insert([
            'id' => (string) Str::uuid(),
            'event_id' => $eventId,
            'organisation_id' => $organisation->value(),
            'aggregate_type' => self::AGGREGATE_TYPE,
            'aggregate_id' => self::aggregateId($organisation, $type, $fields),
            'event_type' => $type,
            'payload' => json_encode($payload, JSON_THROW_ON_ERROR),
            'status' => 'pending',
        ]);
    }

    /** @param array<string, mixed> $fields */
    private static function aggregateId(TenantId $organisation, string $type, array $fields): string
    {
        foreach (['organ', 'position', 'resolution'] as $key) {
            if (isset($fields[$key]) && is_string($fields[$key])) {
                return Uuid::uuid5(self::AGGREGATE_NAMESPACE, $organisation->value() . ':' . $key . ':' . $fields[$key])->toString();
            }
        }

        return Uuid::uuid5(self::AGGREGATE_NAMESPACE, $organisation->value() . ':' . $type)->toString();
    }

    private static function plain(mixed $value): mixed
    {
        return match (true) {
            $value === null, is_scalar($value) => $value,
            is_array($value) => array_map(self::plain(...), $value),
            $value instanceof \BackedEnum => $value->value,
            $value instanceof Day => $value->ordinal(),
            $value instanceof TenantId => $value->value(),
            $value instanceof Basis => $value->toString(),
            $value instanceof UnitRef => GovernanceRecordDecoder::encodeUnit($value),
            $value instanceof SittingRef => GovernanceRecordDecoder::encodeSitting($value),
            $value instanceof PositionKind => GovernanceRecordDecoder::encodeKind($value),
            method_exists($value, 'value') => $value->value(),
            default => throw new \LogicException('An unencodable Governance event field: ' . get_debug_type($value)),
        };
    }
}
