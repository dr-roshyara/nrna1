<?php

declare(strict_types=1);

namespace Tests\Support\Membership;

use App\Contexts\Membership\Infrastructure\Adapters\Governance\GovernanceMembershipPartHydrator;
use App\Contexts\Membership\Infrastructure\Adapters\Governance\GovernanceMembershipPartPayload;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Str;

/**
 * PBDIGIT-354 S2-6a TEST PRODUCER (tests only; contract §5): writes a D-257 v1 `governance.membership-part` event into
 * an organisation's own outbox, as Governance S3 will in the same transaction as its resolution. It is not a
 * substitute Governance: it decides nothing and holds no rule; it only builds the agreed message.
 */
final class TestGovernancePartProducer
{
    /**
     * @param array<string, mixed> $overrides payload fields to replace
     * @return array<string, mixed> the payload written
     */
    public static function write(ConnectionInterface $organisationDb, string $organisationId, array $overrides = [], bool $sign = true): array
    {
        $payload = self::payload($organisationId, $overrides, $sign);
        $organisationDb->table('outbox_events')->insert([
            'id' => (string) Str::uuid(),
            'event_id' => (string) Str::uuid(),
            'organisation_id' => $organisationId,
            'aggregate_type' => 'GovernanceResolution',
            'aggregate_id' => (string) Str::uuid(),
            'event_type' => GovernanceMembershipPartHydrator::EVENT_TYPE,
            'payload' => json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'status' => 'pending',
        ]);

        return $payload;
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    public static function payload(string $organisationId, array $overrides = [], bool $sign = true): array
    {
        $p = array_replace([
            'schema' => GovernanceMembershipPartPayload::SCHEMA,
            'version' => GovernanceMembershipPartPayload::VERSION,
            'organisationId' => $organisationId,
            'partId' => 'part-x',
            'resolutionId' => 'res-1',
            'kind' => 'exclusion',
            'decisionDate' => '2024-11-03',
            'effectiveDate' => '2024-11-03',
            'adoptedAt' => '2024-11-03T19:42:10Z',
            'organ' => ['organRef' => 'board', 'sittingRef' => 'sitting-2024-11-03'],
            'competence' => ['outcome' => 'authorised', 'kind' => 'worked-out', 'provision' => 'statute §12(3)', 'provisionVersion' => '2026-03',
                'evaluatedFor' => '2024-11-03', 'evaluatedAt' => '2024-11-03T19:41:55Z', 'fingerprint' => 'sha256:9f2c'],
            'subject' => ['personRef' => 'person-M1', 'periodRef' => 'A-M1'],
            'group' => null,
            'remedy' => null,
        ], $overrides);
        unset($p['contentFingerprint']);
        if ($sign) {
            $p['contentFingerprint'] = GovernanceMembershipPartPayload::fingerprint($p);
        }

        return $p;
    }
}
