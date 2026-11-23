<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\BoundaryReading;
use App\Contexts\Governance\Application\Organisational\KnowledgeBoundaryQuery;
use App\Contexts\Governance\Application\Organisational\KnowledgeState;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S3-1d-1 (plan 20261123-0904 §3 item 1; D-216 A-01 / G-Q1; D-357 Q-S3D-2 = A): the ONE knowledge boundary every
 * Governance query (AuthorityCheck, OfficeCoverageAsAt, K-7) reads. Close, then read:
 * - "closed" only when the committed boundary reaches the moment the request arrived;
 * - a busy head or a clock regression leaves an older boundary: NOT closed, never a guess (GQ-1, T1-5 (i), (ii));
 * - an earlier knowledge state (τ before the request moment) is refused: Governance keeps current state only (D-357).
 */
final class KnowledgeBoundaryQueryTest extends TestCase
{
    private const ORG = '11111111-1111-4111-8111-111111111111';

    private static function knowledge(int $requestedAt, ?int $closedThrough): GovernanceKnowledge
    {
        return new class ($requestedAt, $closedThrough) implements GovernanceKnowledge {
            public int $calls = 0;

            public function __construct(private readonly int $requestedAt, private readonly ?int $closedThrough)
            {
            }

            public function closeThenRead(TenantId $organisation): BoundaryReading
            {
                $this->calls++;

                return new BoundaryReading($this->requestedAt, $this->closedThrough);
            }
        };
    }

    private static function t(): TenantId
    {
        return TenantId::fromString(self::ORG);
    }

    public function test_a_boundary_that_reaches_the_request_moment_is_closed_and_carries_that_boundary(): void
    {
        $answer = (new KnowledgeBoundaryQuery(self::knowledge(1_000, 1_005)))->asKnownNow(self::t());

        $this->assertSame(KnowledgeState::Closed, $answer->state);
        $this->assertSame(1_005, $answer->closedThrough);
        $this->assertTrue($answer->isClosed());
    }

    public function test_a_boundary_equal_to_the_request_moment_is_closed(): void
    {
        $this->assertTrue((new KnowledgeBoundaryQuery(self::knowledge(1_000, 1_000)))->asKnownNow(self::t())->isClosed());
    }

    public function test_an_older_boundary_after_a_busy_head_or_a_clock_regression_is_not_closed(): void
    {
        $answer = (new KnowledgeBoundaryQuery(self::knowledge(1_000, 999)))->asKnownNow(self::t());

        $this->assertSame(KnowledgeState::NotClosed, $answer->state, 'never answered from incomplete knowledge (GQ-1, T1-5)');
        $this->assertFalse($answer->isClosed());
        $this->assertSame(999, $answer->closedThrough, 'the stored boundary is reported, not used as an answer');
    }

    public function test_an_organisation_never_closed_is_not_closed(): void
    {
        $answer = (new KnowledgeBoundaryQuery(self::knowledge(1_000, null)))->asKnownNow(self::t());

        $this->assertSame(KnowledgeState::NotClosed, $answer->state);
        $this->assertNull($answer->closedThrough);
    }

    public function test_an_earlier_knowledge_state_is_refused_because_governance_keeps_current_state_only(): void
    {
        $answer = (new KnowledgeBoundaryQuery(self::knowledge(1_000, 1_005)))->asKnownAt(self::t(), 999);

        $this->assertSame(KnowledgeState::HistoryNotKept, $answer->state, 'D-357 (Q-S3D-2 = A): refused, never guessed');
        $this->assertFalse($answer->isClosed());
    }

    public function test_a_knowledge_state_between_the_request_moment_and_the_boundary_is_closed(): void
    {
        $answer = (new KnowledgeBoundaryQuery(self::knowledge(1_000, 1_005)))->asKnownAt(self::t(), 1_003);

        $this->assertSame(KnowledgeState::Closed, $answer->state);
        $this->assertSame(1_005, $answer->closedThrough);
    }

    public function test_a_knowledge_state_beyond_the_boundary_is_not_closed(): void
    {
        $this->assertSame(KnowledgeState::NotClosed, (new KnowledgeBoundaryQuery(self::knowledge(1_000, 1_005)))->asKnownAt(self::t(), 1_006)->state);
        $this->assertSame(KnowledgeState::NotClosed, (new KnowledgeBoundaryQuery(self::knowledge(1_000, 999)))->asKnownAt(self::t(), 1_000)->state);
    }

    public function test_each_question_closes_once_then_reads(): void
    {
        $knowledge = self::knowledge(1_000, 1_005);
        $query = new KnowledgeBoundaryQuery($knowledge);
        $query->asKnownNow(self::t());
        $query->asKnownAt(self::t(), 1_003);

        $this->assertSame(2, $knowledge->calls, 'one close-then-read per question; no answer is cached (GQ-3 reads one boundary per question)');
    }
}
