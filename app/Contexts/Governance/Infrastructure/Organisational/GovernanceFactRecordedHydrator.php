<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceFactRecorded;
use App\Contexts\Shared\Infrastructure\Outbox\EventHydrator;

/**
 * S3-1c (D-333): Governance is the one hydration authority for the events it produces (GovernanceEventOutbox). One
 * instance per event type is registered in EventHydratorRegistry (GovernanceOrganisationalServiceProvider). The payload
 * is the producer's contract; anything else fails loudly (InvalidArgumentException), so the relay retries and finally
 * marks the row failed instead of dispatching a guessed event.
 */
final class GovernanceFactRecordedHydrator implements EventHydrator
{
    /** event type => the fields its payload must carry */
    private const FIELDS = [
        'OrganEstablished' => ['organ', 'organisation', 'from', 'basis'],
        'OrganAttachmentChanged' => ['organ', 'unit', 'on', 'attached', 'basis'],
        'OrganEnded' => ['organ', 'on', 'basis'],
        'PositionCreated' => ['position', 'organ', 'kind', 'exclusive', 'from', 'basis'],
        'PositionAbolished' => ['position', 'on', 'basis'],
        'TenureStarted' => ['position', 'tenure', 'holder', 'from', 'until', 'basis'],
        'TenureEnded' => ['position', 'tenure', 'on', 'reason', 'basis'],
        'ResolutionRecorded' => ['resolution', 'organisation', 'decider', 'decisionDate', 'sitting', 'parts', 'recorder', 'recordingAuthority'],
        'FoundingRegistrarRecorded' => ['organisation', 'office', 'holder', 'from', 'statutesRef', 'namingDecisionRef'],
    ];
    public const EVENT_TYPES = ['OrganEstablished', 'OrganAttachmentChanged', 'OrganEnded', 'PositionCreated', 'PositionAbolished',
        'TenureStarted', 'TenureEnded', 'ResolutionRecorded', 'FoundingRegistrarRecorded'];

    public function __construct(private readonly string $eventType)
    {
        if (!isset(self::FIELDS[$eventType])) {
            throw new \InvalidArgumentException("Not a Governance event type: {$eventType}");
        }
    }

    public function eventType(): string
    {
        return $this->eventType;
    }

    /** @param array<string, mixed> $payload */
    public function hydrate(array $payload): object
    {
        foreach (['eventId', 'organisationId'] as $field) {
            if (!is_string($payload[$field] ?? null) || $payload[$field] === '') {
                throw new \InvalidArgumentException("{$this->eventType} payload is missing \"{$field}\".");
            }
        }
        if (($payload['schemaVersion'] ?? null) !== GovernanceFactRecorded::SCHEMA_VERSION) {
            throw new \InvalidArgumentException("{$this->eventType} schemaVersion is not supported.");
        }
        $fields = [];
        foreach (self::FIELDS[$this->eventType] as $field) {
            if (!array_key_exists($field, $payload)) {
                throw new \InvalidArgumentException("{$this->eventType} payload is missing \"{$field}\".");
            }
            $fields[$field] = $payload[$field];
        }

        return new GovernanceFactRecorded($payload['eventId'], $payload['organisationId'], $this->eventType, GovernanceFactRecorded::SCHEMA_VERSION, $fields);
    }
}
