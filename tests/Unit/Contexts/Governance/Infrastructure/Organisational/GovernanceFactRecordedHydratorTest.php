<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceFactRecorded;
use App\Contexts\Governance\Infrastructure\Organisational\GovernanceFactRecordedHydrator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S3-1c step 5 (D-333): Governance is the one hydration authority for the events it produces. The payload is the
 * contract written by GovernanceEventOutbox; anything else fails loudly (InvalidArgumentException), so the relay retries
 * and finally marks the row failed instead of dispatching a guessed event.
 */
final class GovernanceFactRecordedHydratorTest extends TestCase
{
    private const ORG = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    private const EVENT = '9f1c2d3e-4b5a-4c6d-8e7f-0a1b2c3d4e5f';

    /** @return array<string, array{string, array<string, mixed>}> */
    public static function payloads(): array
    {
        $basis = 'registrar-record:evidence:minutes';

        return [
            'OrganEstablished'          => ['OrganEstablished', ['organ' => 'cc', 'organisation' => self::ORG, 'from' => 10, 'basis' => $basis]],
            'OrganAttachmentChanged'    => ['OrganAttachmentChanged', ['organ' => 'cc', 'unit' => ['organisationId' => self::ORG, 'unitId' => self::ORG], 'on' => 20, 'attached' => true, 'basis' => $basis]],
            'OrganEnded'                => ['OrganEnded', ['organ' => 'cc', 'on' => 30, 'basis' => $basis]],
            'PositionCreated'           => ['PositionCreated', ['position' => 'chair', 'organ' => 'cc', 'kind' => ['kind' => 'ordinary', 'title' => 'Chair'], 'exclusive' => true, 'from' => 10, 'basis' => $basis]],
            'PositionAbolished'         => ['PositionAbolished', ['position' => 'chair', 'on' => 30, 'basis' => $basis]],
            'TenureStarted'             => ['TenureStarted', ['position' => 'chair', 'tenure' => 't1', 'holder' => 'P-1', 'from' => 11, 'until' => null, 'basis' => $basis]],
            'TenureEnded'               => ['TenureEnded', ['position' => 'chair', 'tenure' => 't1', 'on' => 20, 'reason' => 'resignation', 'basis' => $basis]],
            'ResolutionRecorded'        => ['ResolutionRecorded', ['resolution' => 'r1', 'organisation' => self::ORG, 'decider' => 'cc', 'decisionDate' => 40, 'sitting' => ['ref' => 's', 'date' => 40, 'evidenceRef' => 'e'], 'parts' => ['p1'], 'recorder' => 'P-r', 'recordingAuthority' => 'registrar']],
            'FoundingRegistrarRecorded' => ['FoundingRegistrarRecorded', ['organisation' => self::ORG, 'office' => 'registrar', 'holder' => 'P-1', 'from' => 1, 'statutesRef' => 'doc:s', 'namingDecisionRef' => 'doc:n']],
        ];
    }

    /** @param array<string, mixed> $fields */
    #[DataProvider('payloads')]
    public function test_each_governance_event_is_hydrated_into_the_published_language(string $type, array $fields): void
    {
        $event = (new GovernanceFactRecordedHydrator($type))->hydrate(['eventId' => self::EVENT, 'organisationId' => self::ORG, 'schemaVersion' => 1] + $fields);

        $this->assertInstanceOf(GovernanceFactRecorded::class, $event);
        $this->assertSame([self::EVENT, self::ORG, $type, 1], [$event->eventId, $event->organisationId, $event->eventType, $event->schemaVersion]);
        $this->assertSame($fields, $event->fields);
    }

    public function test_one_hydrator_per_governance_event_type(): void
    {
        $this->assertSame(array_keys(self::payloads()), GovernanceFactRecordedHydrator::EVENT_TYPES);
        $this->assertSame('TenureEnded', (new GovernanceFactRecordedHydrator('TenureEnded'))->eventType());
        $this->expectException(\InvalidArgumentException::class);
        new GovernanceFactRecordedHydrator('SomethingElse');
    }

    /** @return array<string, array{array<string, mixed>}> */
    public static function malformed(): array
    {
        $ok = ['eventId' => self::EVENT, 'organisationId' => self::ORG, 'schemaVersion' => 1, 'organ' => 'cc', 'on' => 30, 'basis' => 'b'];

        return [
            'no event id'          => [['eventId' => ''] + $ok],
            'no organisation'      => [['organisationId' => null] + $ok],
            'another schema'       => [['schemaVersion' => 2] + $ok],
            'a missing field'      => [array_diff_key($ok, ['basis' => true])],
        ];
    }

    /** @param array<string, mixed> $payload */
    #[DataProvider('malformed')]
    public function test_a_malformed_payload_fails_loudly(array $payload): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new GovernanceFactRecordedHydrator('OrganEnded'))->hydrate($payload);
    }
}
