<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * S3-1c (D-333): Governance's published language for a recorded Governance fact, as delivered by the per-organisation
 * relay to a registered receiver. One shape for all nine Governance event types: `eventType` names the fact
 * (OrganEstablished, …, FoundingRegistrarRecorded), `fields` carries its recorded values as plain data (days as Day
 * ordinals, a Basis as "kind:reference", units as {organisationId, unitId}).
 *
 * Delivery is AT LEAST ONCE: a receiver MUST be idempotent by `eventId`, with its processed-event record and its effect
 * in one transaction on one connection. No receiver exists in production yet; the Audit consumer is PBDIGIT-391.
 * Holds no person identity beyond the Governance references the fact itself records (PersonRef values).
 */
final readonly class GovernanceFactRecorded
{
    public const SCHEMA_VERSION = 1;

    /** @param array<string, mixed> $fields */
    public function __construct(
        public string $eventId,
        public string $organisationId,
        public string $eventType,
        public int $schemaVersion,
        public array $fields,
    ) {
    }
}
