<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Infrastructure\Adapters\Governance;

use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedPartKind;
use App\Contexts\Membership\Application\Organisational\Push\RejectedPart;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Infrastructure\Adapters\Governance\GovernanceMembershipPartPayload;
use App\Contexts\Membership\Infrastructure\Adapters\Governance\UnidentifiablePart;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-354 S2-6a (D-257 contract v1, §3): the inbound parser, JSON → Membership's own PushedPart (the
 * anti-corruption layer towards Governance).
 * - identifiable (organisationId, partId, a known kind) but invalid → RejectedPart (recorded as inapplicable);
 * - unidentifiable → UnidentifiablePart (nothing can be recorded; the relay retries and dead-letters it);
 * - the content fingerprint is CHECKED: SHA-256 over the canonical payload without it (keys sorted recursively, compact
 *   JSON, unescaped slashes and Unicode), written `sha256:<hex>`; a mismatch is `malformed`.
 */
final class GovernanceMembershipPartPayloadTest extends TestCase
{
    private const ORG = '7c1e4a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';

    /** @param array<string, mixed> $overrides */
    public static function payload(array $overrides = [], bool $sign = true): array
    {
        $p = array_replace([
            'schema' => 'publicdigit.governance.membership-part',
            'version' => 1,
            'organisationId' => self::ORG,
            'partId' => 'b0a4c1d2-0000-4000-8000-000000000001',
            'resolutionId' => '5d93c1d2-0000-4000-8000-000000000002',
            'kind' => 'exclusion',
            'decisionDate' => '2024-11-03',
            'effectiveDate' => '2024-11-03',
            'adoptedAt' => '2024-11-03T19:42:10Z',
            'organ' => ['organRef' => 'board', 'sittingRef' => 'sitting-2024-11-03'],
            'competence' => ['outcome' => 'authorised', 'kind' => 'worked-out', 'provision' => 'statute §12(3)', 'provisionVersion' => '2026-03',
                'evaluatedFor' => '2024-11-03', 'evaluatedAt' => '2024-11-03T19:41:55.123456Z', 'fingerprint' => 'sha256:9f2c'],
            'subject' => ['personRef' => 'P1', 'periodRef' => 'A1'],
            'group' => null,
            'remedy' => null,
        ], $overrides);
        unset($p['contentFingerprint']);
        if ($sign) {
            $p['contentFingerprint'] = GovernanceMembershipPartPayload::fingerprint($p);
        }

        return $p;
    }

    public function test_a_valid_exclusion_becomes_a_pushed_part(): void
    {
        $part = GovernanceMembershipPartPayload::parse(self::payload());

        $this->assertInstanceOf(PushedPart::class, $part);
        $this->assertSame(PushedPartKind::Exclusion, $part->kind);
        $this->assertSame(self::ORG, $part->organisationId);
        $this->assertSame(20_030, $part->decisionDate->ordinal());
        $this->assertSame(20_030, $part->effectiveDate->ordinal());
        $this->assertSame((1_730_662_930 * 1_000_000), $part->adoptedAt->ordinal());
        $this->assertSame((1_730_662_915 * 1_000_000) + 123_456, $part->competence->evaluatedAt->ordinal());
        $this->assertSame(CompetenceKind::WorkedOut, $part->competence->kind);
        $this->assertSame(['board', 'sitting-2024-11-03', 'P1', 'A1'], [$part->organRef, $part->sittingRef, $part->personRef, $part->periodRef]);
        $this->assertSame(self::payload()['contentFingerprint'], $part->contentFingerprint);
    }

    public function test_the_fingerprint_is_independent_of_key_order(): void
    {
        $p = self::payload(sign: false);
        $reordered = array_reverse($p, true);
        $reordered['competence'] = array_reverse($p['competence'], true);

        $this->assertSame(GovernanceMembershipPartPayload::fingerprint($p), GovernanceMembershipPartPayload::fingerprint($reordered));
        $this->assertMatchesRegularExpression('/\Asha256:[0-9a-f]{64}\z/', GovernanceMembershipPartPayload::fingerprint($p));
    }

    public function test_annulments_by_part_by_fact_and_by_remedy(): void
    {
        $byPart = GovernanceMembershipPartPayload::parse(self::payload(['kind' => 'annulment', 'subject' => ['target' => ['partId' => 'x-1']]]));
        $byFact = GovernanceMembershipPartPayload::parse(self::payload(['kind' => 'annulment', 'subject' => ['target' => ['factRef' => 'A1']],
            'remedy' => ['determinationRef' => 'adj-det-2027-004', 'remedyPartRef' => 'rem-1']]));

        $this->assertSame(['x-1', null], [$byPart->targetPartId, $byPart->targetFactRef]);
        $this->assertSame([null, 'A1', 'adj-det-2027-004', 'rem-1'], [$byFact->targetPartId, $byFact->targetFactRef, $byFact->remedy?->determinationRef, $byFact->remedy?->remedyPartRef]);
    }

    public function test_d262_an_annulment_target_may_name_the_person_and_the_fact(): void
    {
        $part = GovernanceMembershipPartPayload::parse(self::payload(['kind' => 'annulment', 'subject' => ['target' => ['personRef' => 'P1', 'factRef' => 'A1']]]));

        $this->assertSame(['P1', 'A1', null], [$part->targetPersonRef, $part->targetFactRef, $part->targetPartId]);
    }

    public function test_d262_a_person_reference_alone_or_with_a_part_is_malformed(): void
    {
        foreach ([['personRef' => 'P1'], ['personRef' => 'P1', 'partId' => 'x']] as $target) {
            $r = GovernanceMembershipPartPayload::parse(self::payload(['kind' => 'annulment', 'subject' => ['target' => $target]]));
            $this->assertInstanceOf(RejectedPart::class, $r);
            $this->assertSame('malformed', $r->reason);
        }
    }

    public function test_a_renewal_is_recognised(): void
    {
        $this->assertSame(PushedPartKind::Renewal, GovernanceMembershipPartPayload::parse(self::payload(['kind' => 'renewal',
            'subject' => ['items' => [['personRef' => 'P1', 'periodRef' => 'A1', 'until' => null]]]]))->kind);
    }

    public function test_s2_6c_a_grouped_renewal_carries_its_group_and_every_item_in_order(): void
    {
        $part = GovernanceMembershipPartPayload::parse(self::payload(['kind' => 'renewal', 'group' => ['groupId' => 'g-2027', 'size' => 2],
            'subject' => ['items' => [['personRef' => 'P1', 'periodRef' => 'A1', 'until' => '2027-12-31'], ['personRef' => 'P2', 'periodRef' => 'B1', 'until' => null]]]]));

        $this->assertSame(['g-2027', 2], [$part->group?->groupId, $part->group?->size]);
        $this->assertCount(2, $part->items);
        $this->assertSame(['P1', 'A1', 21_183], [$part->items[0]->personRef, $part->items[0]->periodRef, $part->items[0]->until->ordinal()]);
        $this->assertTrue($part->items[1]->until->isInfinite(), 'null = open-ended');
        $this->assertSame(['gov:' . $part->partId . '#1', 'gov:' . $part->partId . '#2'], [$part->itemFactId(1), $part->itemFactId(2)]);
    }

    public function test_s2_6c_an_ungrouped_renewal_has_exactly_one_item(): void
    {
        $part = GovernanceMembershipPartPayload::parse(self::payload(['kind' => 'renewal',
            'subject' => ['items' => [['personRef' => 'P1', 'periodRef' => 'A1', 'until' => null]]]]));

        $this->assertNull($part->group);
        $this->assertCount(1, $part->items);
    }

    /** @return iterable<string, array{array<string, mixed>}> */
    public static function malformedRenewals(): iterable
    {
        $item = ['personRef' => 'P1', 'periodRef' => 'A1', 'until' => null];
        yield 'ungrouped with two items' => [['group' => null, 'subject' => ['items' => [$item, $item]]]];
        yield 'no items' => [['group' => null, 'subject' => ['items' => []]]];
        yield 'group size differs from the items' => [['group' => ['groupId' => 'g', 'size' => 3], 'subject' => ['items' => [$item, $item]]]];
        yield 'group without id' => [['group' => ['groupId' => '', 'size' => 1], 'subject' => ['items' => [$item]]]];
        yield 'group size not a positive integer' => [['group' => ['groupId' => 'g', 'size' => '1'], 'subject' => ['items' => [$item]]]];
        yield 'item without person' => [['group' => null, 'subject' => ['items' => [['periodRef' => 'A1', 'until' => null]]]]];
        yield 'item until not a date' => [['group' => null, 'subject' => ['items' => [['personRef' => 'P1', 'periodRef' => 'A1', 'until' => '2027-02-30']]]]];
        yield 'items not a list' => [['group' => null, 'subject' => ['items' => ['a' => $item]]]];
    }

    /** @param array<string, mixed> $override */
    #[DataProvider('malformedRenewals')]
    public function test_s2_6c_a_malformed_renewal_is_rejected(array $override): void
    {
        $r = GovernanceMembershipPartPayload::parse(self::payload(['kind' => 'renewal', ...$override]));

        $this->assertInstanceOf(RejectedPart::class, $r);
        $this->assertSame('malformed', $r->reason);
    }

    public function test_an_unknown_competence_kind_is_carried_as_none_and_so_never_applicable(): void
    {
        $part = GovernanceMembershipPartPayload::parse(self::payload(['competence' => ['outcome' => 'authorised', 'kind' => 'by-acclamation', 'provision' => 'x',
            'provisionVersion' => '1', 'evaluatedFor' => '2024-11-03', 'evaluatedAt' => '2024-11-03T19:41:55Z', 'fingerprint' => 'sha256:1']]));

        $this->assertNull($part->competence->kind);
        $this->assertFalse($part->competence->isApplicable());
    }

    /** @return iterable<string, array{array<string, mixed>, string, bool}> */
    public static function rejected(): iterable
    {
        yield 'unknown schema' => [['schema' => 'other'], 'unsupported-version', true];
        yield 'version 2' => [['version' => 2], 'unsupported-version', true];
        yield 'missing decision date' => [['decisionDate' => null], 'malformed', true];
        yield 'not a calendar date' => [['effectiveDate' => '2024-02-30'], 'malformed', true];
        yield 'instant without zone' => [['adoptedAt' => '2024-11-03T19:42:10'], 'malformed', true];
        yield 'exclusion without person' => [['subject' => ['periodRef' => 'A1']], 'malformed', true];
        yield 'annulment with two targets' => [['kind' => 'annulment', 'subject' => ['target' => ['partId' => 'x', 'factRef' => 'A1']]], 'malformed', true];
        yield 'organ missing' => [['organ' => null], 'malformed', true];
        yield 'remedy half-filled' => [['kind' => 'annulment', 'subject' => ['target' => ['partId' => 'x']], 'remedy' => ['determinationRef' => 'd']], 'malformed', true];
        yield 'fingerprint does not match' => [['contentFingerprint' => 'sha256:' . str_repeat('0', 64)], 'malformed', false];
        yield 'fingerprint missing' => [[], 'malformed', false];
    }

    /** @param array<string, mixed> $override */
    #[DataProvider('rejected')]
    public function test_an_identifiable_but_invalid_part_is_rejected_with_its_reason(array $override, string $reason, bool $sign): void
    {
        $p = self::payload($override, $sign);
        if (!$sign && isset($override['contentFingerprint'])) {
            $p['contentFingerprint'] = $override['contentFingerprint'];
        }

        $r = GovernanceMembershipPartPayload::parse($p);

        $this->assertInstanceOf(RejectedPart::class, $r);
        $this->assertSame($reason, $r->reason);
        $this->assertSame('b0a4c1d2-0000-4000-8000-000000000001', $r->partId);
        $this->assertSame(self::ORG, $r->organisationId);
        $this->assertMatchesRegularExpression('/\Asha256:/', $r->contentFingerprint);
    }

    /** @return iterable<string, array{array<string, mixed>}> */
    public static function unidentifiable(): iterable
    {
        yield 'no part id' => [['partId' => '']];
        yield 'no organisation' => [['organisationId' => null]];
        yield 'unknown kind' => [['kind' => 'promotion']];
    }

    /** @param array<string, mixed> $override */
    #[DataProvider('unidentifiable')]
    public function test_an_unidentifiable_part_cannot_be_recorded(array $override): void
    {
        $this->expectException(UnidentifiablePart::class);
        GovernanceMembershipPartPayload::parse(self::payload($override));
    }
}
