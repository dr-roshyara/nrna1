<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\BoundaryReading;
use App\Contexts\Governance\Application\Organisational\KnowledgeBoundaryQuery;
use App\Contexts\Governance\Application\Organisational\ParticipationRuleAsAt;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\ParticipationRule;
use App\Contexts\Governance\Domain\Organisational\StandingRequirement;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S3-1d-4 (plan 20261123-0904 §3 item 4; K-7, M-TDD-01 rev 4 :64; D-161, D-168, D-347; D-357; GQ-2): which
 * participation rule applies in organisation O on day d. While no written rule can be recorded (S3-2), the answer is
 * "platform default (D-161)": members in force and not suspended may post and receive newsletters; lapsed and
 * suspended members may still read where they belong. The rule itself is unchanged (D-347).
 * GQ-2: beyond the knowledge boundary the answer is REFUSED, never the default.
 * Database-free: vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance
 */
final class ParticipationRuleAsAtTest extends TestCase
{
    private int $knowledgeCalls = 0;

    private static function t(): TenantId
    {
        return TenantId::fromString('11111111-1111-4111-8111-111111111111');
    }

    private function query(?BoundaryReading $reading = null): ParticipationRuleAsAt
    {
        $calls = &$this->knowledgeCalls;
        $knowledge = new class ($reading ?? new BoundaryReading(1_000, 1_005), $calls) implements GovernanceKnowledge {
            public function __construct(private readonly BoundaryReading $reading, private int &$calls)
            {
            }

            public function closeThenRead(TenantId $organisation): BoundaryReading
            {
                $this->calls++;

                return $this->reading;
            }
        };

        return new ParticipationRuleAsAt(new KnowledgeBoundaryQuery($knowledge));
    }

    public function test_the_platform_default_rule_is_d161_unchanged(): void
    {
        $rule = ParticipationRule::platformDefault();

        $this->assertSame('platform-default-d161', $rule->source);
        $this->assertSame('platform default (D-161)', $rule->label, 'D-168: the default is labelled as such');
        $this->assertSame(StandingRequirement::InForceAndNotSuspended, $rule->toReceiveNewsletters);
        $this->assertSame(StandingRequirement::InForceAndNotSuspended, $rule->toPost);
        $this->assertSame(StandingRequirement::Belonging, $rule->toRead, 'D-161: lapsed and suspended members can still read where they belong');
    }

    public function test_within_the_boundary_the_answer_is_the_labelled_platform_default_for_the_day(): void
    {
        $answer = $this->query()->forOrganisation(self::t(), Day::of(25));

        $this->assertTrue($answer->isAnswered());
        $this->assertNull($answer->reason);
        $this->assertSame(1_005, $answer->closedThrough, 'the boundary the answer was read at');
        $this->assertSame(25, $answer->day);
        $this->assertSame('platform-default-d161', $answer->source);
        $this->assertSame('platform default (D-161)', $answer->label);
        $this->assertSame('in-force-and-not-suspended', $answer->toReceiveNewsletters);
        $this->assertSame('in-force-and-not-suspended', $answer->toPost);
        $this->assertSame('belonging', $answer->toRead);
        $this->assertSame(1, $this->knowledgeCalls, 'close, then read: once per question, no cache');
    }

    public function test_gq2_beyond_the_boundary_the_answer_is_refused_never_the_default(): void
    {
        $answer = $this->query(new BoundaryReading(1_000, 999))->forOrganisation(self::t(), Day::of(25));

        $this->assertFalse($answer->isAnswered());
        $this->assertSame('boundary-not-closed', $answer->reason);
        $this->assertSame(999, $answer->closedThrough);
        $this->assertNull($answer->source, 'GQ-2: absence of a visible rule is never treated as the D-161 default');
        $this->assertNull($answer->toReceiveNewsletters);
        $this->assertNull($answer->toPost);
        $this->assertNull($answer->toRead);
    }

    public function test_a_never_closed_boundary_is_refused(): void
    {
        $answer = $this->query(new BoundaryReading(1_000, null))->forOrganisation(self::t(), Day::of(25));

        $this->assertFalse($answer->isAnswered());
        $this->assertSame('boundary-not-closed', $answer->reason);
        $this->assertNull($answer->closedThrough);
    }

    public function test_the_only_inputs_are_the_organisation_and_the_day(): void
    {
        $types = array_map(static fn (\ReflectionParameter $p): string => (string) $p->getType(),
            (new \ReflectionMethod(ParticipationRuleAsAt::class, 'forOrganisation'))->getParameters());

        $this->assertSame([TenantId::class, Day::class], $types, 'the day comes from the caller (no calendar here); τ is the query moment (D-357)');
    }
}
