<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Application\Organisational;

use App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageKnownAtAnswer;
use App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageKnownAtRefusal;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * MEM-12 M1-T4 (plan Rev 2.4 §9, M12R-6; D-491; PBDIGIT-445): a refused C2 answer never yields "no members" (K-5).
 * A consumer that reads items() from a refused answer must fail loudly, never receive an empty list it could mistake for
 * "this organisation has no members at τ". Characterisation test over existing code: RED is shown by a planted fault
 * (items() returning [] on a refused answer), never committed.
 */
final class CoverageKnownAtAnswerTest extends TestCase
{
    /** @return iterable<string, array{CoverageKnownAtRefusal, ?int}> every refusal C2 has, so a new refusal is covered too */
    public static function refusals(): iterable
    {
        foreach (CoverageKnownAtRefusal::cases() as $refusal) {
            yield $refusal->value => [$refusal, null];
            yield $refusal->value . ' with closedThrough' => [$refusal, 7_000];
        }
    }

    #[DataProvider('refusals')]
    public function test_m1_t4_a_refused_answer_has_no_items_and_never_reads_as_no_members(CoverageKnownAtRefusal $refusal, ?int $closedThrough): void
    {
        $answer = CoverageKnownAtAnswer::refused($refusal, $closedThrough);

        $this->assertFalse($answer->isComplete(), 'a refused answer is not complete');
        $this->assertSame($refusal, $answer->refusal());

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('a refusal is never "not a member"');
        $answer->items();
    }

    public function test_m1_t4_only_a_complete_answer_may_carry_an_empty_item_list(): void
    {
        $answer = CoverageKnownAtAnswer::complete(7_000, []);

        $this->assertTrue($answer->isComplete());
        $this->assertNull($answer->refusal());
        $this->assertSame([], $answer->items(), 'empty is reserved for a complete answer');
    }
}
